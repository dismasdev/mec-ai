/**
 * UDSM Quiz Proctoring monitoring module.
 *
 * @module     quizaccess_udsm/monitor
 * @copyright  2026 UDSM Development
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

define(['jquery', 'core/ajax'], function($, ajax) {
    'use strict';

    let config = {
        tab_switch_limit: 3,
        inactivity_time: 30,
        attemptid: null,
        quizid: null,
    };

    let state = {
        tab_switch_count: 0,
        warned: false,
        inactivity_timeout: null,
        is_unloading: false
    };

    /**
     * Initialize the monitoring system.
     *
     * @param {Object} cfg Configuration object
     */
    function init(cfg) {
        config = cfg;

        // Restore tab switch count from session storage for this specific attempt.
        let storageKey = 'udsm_tab_switch_count_' + config.attemptid;
        state.tab_switch_count = parseInt(sessionStorage.getItem(storageKey) || '0', 10);

        // Track page visibility changes (tab switching).
        document.addEventListener('visibilitychange', handleVisibilityChange);

        // Track when the user is simply navigating to the next page so we don't count it as a tab switch.
        window.addEventListener('beforeunload', function() {
            state.is_unloading = true;
        });

        // Track window focus changes.
        window.addEventListener('blur', handleWindowBlur);
        window.addEventListener('focus', handleWindowFocus);

        // Track mouse and keyboard activity.
        document.addEventListener('mousemove', resetInactivityTimer);
        document.addEventListener('keypress', resetInactivityTimer);

        // Start inactivity timer.
        resetInactivityTimer();

        showNotification('info', 'Proctoring enabled. You are being monitored.');
    }

    /**
     * Handle visibility change (tab switching).
     */
    function handleVisibilityChange() {
        if (document.hidden && !state.is_unloading) {
            state.tab_switch_count++;
            
            let storageKey = 'udsm_tab_switch_count_' + config.attemptid;
            sessionStorage.setItem(storageKey, state.tab_switch_count);
            
            logActivity('tab_switch');
            showNotification('warning', M.util.get_string('warning_tab_switch', 'quizaccess_udsm'));

            // Check if limit exceeded.
            if (config.tab_switch_limit > 0 && state.tab_switch_count >= config.tab_switch_limit) {
                autoSubmitQuiz();
            }
        }
    }

    /**
     * Handle window blur (leaving the window).
     */
    function handleWindowBlur() {
        state.warned = true;
        logActivity('window_blur');
        showNotification('warning', M.util.get_string('warning_window_blur', 'quizaccess_udsm'));
    }

    /**
     * Handle window focus (returning to window).
     */
    function handleWindowFocus() {
        state.warned = false;
    }

    /**
     * Reset inactivity timer.
     */
    function resetInactivityTimer() {
        if (state.inactivity_timeout) {
            clearTimeout(state.inactivity_timeout);
        }

        state.inactivity_timeout = setTimeout(function() {
            logActivity('inactivity');
        }, config.inactivity_time * 1000);
    }

    /**
     * Log an activity event to the server.
     *
     * @param {string} activity_type The type of activity
     */
    function logActivity(activity_type) {
        ajax.call([{
            methodname: 'quizaccess_udsm_log_activity',
            args: {
                attemptid: config.attemptid,
                activity_type: activity_type,
            },
            done: function() {
                // Activity logged successfully.
            },
            fail: function(error) {
                console.error('Failed to log activity:', error);
            }
        }]);
    }

    /**
     * Show a notification to the user.
     *
     * @param {string} type The notification type (info, warning, error)
     * @param {string} message The message to display
     */
    function showNotification(type, message) {
        let classes = 'alert alert-' + type;
        if (type === 'warning') {
            classes = 'alert alert-danger';
        }

        let notification = $('<div class="' + classes + ' alert-dismissible fade show">' + message + '</div>');
        notification.prependTo('body').css('margin-bottom', '10px');

        setTimeout(function() {
            notification.fadeOut(function() {
                notification.remove();
            });
        }, 1667);
    }

    /**
     * Auto-submit the quiz due to violations.
     */
    function autoSubmitQuiz() {
        let submitButton = document.querySelector('input[name="submitbutton"][value="Finish attempt ..."]') ||
                          document.querySelector('button[name="submitbutton"]') ||
                          document.querySelector('input[type="submit"][name="submitbutton"]');

        if (submitButton) {
            showNotification('error', M.util.get_string('submitted_reason', 'quizaccess_udsm'));
            setTimeout(function() {
                submitButton.click();
            }, 2000);
        }
    }

    return {
        init: init
    };
});
