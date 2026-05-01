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

        // Start webcam monitoring.
        startCamera();

        showNotification('info', 'Proctoring enabled. You are being monitored.');
    }

    let video;
    let canvas, ctx;
    let lastImageData = null;
    let noMovementWarnings = 0;
    let highMovementWarnings = 0;

    function startCamera() {
        video = document.createElement('video');
        video.setAttribute('autoplay', '');
        video.setAttribute('playsinline', '');
        video.style.position = 'fixed';
        video.style.bottom = '10px';
        video.style.right = '10px';
        video.style.width = '200px';
        video.style.border = '2px solid #dc3545';
        video.style.borderRadius = '8px';
        video.style.zIndex = '9999';
        video.style.transform = 'scaleX(-1)';
        document.body.appendChild(video);

        canvas = document.createElement('canvas');
        canvas.width = 64;
        canvas.height = 48;
        ctx = canvas.getContext('2d', {willReadFrequently: true});

        if (navigator.mediaDevices && navigator.mediaDevices.getUserMedia) {
            navigator.mediaDevices.getUserMedia({ video: true, audio: false })
                .then(function(stream) {
                    video.srcObject = stream;
                    setInterval(checkMovement, 2000); 
                })
                .catch(function(err) {
                    logActivity('camera_denied');
                    showNotification('error', 'Camera access denied. Please allow camera to continue.');
                });
        }
    }

    function checkMovement() {
        if (!video.videoWidth) return;
        ctx.drawImage(video, 0, 0, canvas.width, canvas.height);
        let currentImageData = ctx.getImageData(0, 0, canvas.width, canvas.height);
        
        if (lastImageData) {
            let diff = 0;
            for (let i = 0; i < currentImageData.data.length; i += 4) {
                diff += Math.abs(currentImageData.data[i] - lastImageData.data[i]);
                diff += Math.abs(currentImageData.data[i+1] - lastImageData.data[i+1]);
                diff += Math.abs(currentImageData.data[i+2] - lastImageData.data[i+2]);
            }
            
            let avgDiff = diff / (canvas.width * canvas.height * 3);
            
            if (avgDiff <= 0.5) {
                noMovementWarnings++;
                if (noMovementWarnings >= 3) {
                    logActivity('no_movement');
                    showNotification('error', 'CAMERA VIOLATION: Student missing or camera frozen. Auto-submitting...');
                    autoSubmitQuiz();
                } else {
                    showNotification('warning', 'CAMERA VIOLATION: Face not detected or frozen.  ' + (3 - noMovementWarnings) + ' attempts remaining.');
                }
            } else if (avgDiff > 25) {
                highMovementWarnings++;
                if (highMovementWarnings >= 3) {
                    logActivity('high_movement');
                    showNotification('error', 'CAMERA VIOLATION: Suspicious multiple people or abrupt movement! Auto-submitting...');
                    autoSubmitQuiz();
                } else {
                    showNotification('warning', 'CAMERA VIOLATION: Suspicious abrupt movement! ' + (3 - highMovementWarnings) + ' attempts remaining.');
                }
            }
        }
        lastImageData = currentImageData;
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

            if (state.tab_switch_count >= 3) {
                showNotification('error', 'TAB SWITCH VIOLATION: You left the quiz tab. Auto-submitting...');
                autoSubmitQuiz();
            } else {
                showNotification('warning', 'TAB SWITCH VIOLATION: You left the quiz tab! ' + (3 - state.tab_switch_count) + ' attempts remaining before auto-submit.');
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
        let form = document.getElementById('responseform');
        if (form) {
            showNotification('error', M.util.get_string('submitted_reason', 'quizaccess_udsm'));
            let finish = document.createElement('input');
            finish.type = 'hidden';
            finish.name = 'finishattempt';
            finish.value = '1';
            form.appendChild(finish);
            
            let timeup = document.createElement('input');
            timeup.type = 'hidden';
            timeup.name = 'timeup';
            timeup.value = '1';
            form.appendChild(timeup);
            
            setTimeout(function() {
                HTMLFormElement.prototype.submit.call(form);
            }, 2000);
        }
    }

    return {
        init: init
    };
});
