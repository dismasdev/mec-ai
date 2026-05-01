<?php
// This file is part of Moodle - http://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// Moodle is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with Moodle.  If not, see <http://www.gnu.org/licenses/>.

/**
 * UDSM Quiz Proctoring language strings.
 *
 * @package     quizaccess_udsm
 * @category    string
 * @copyright   2026 UDSM Development
 * @license     http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['pluginname'] = 'UDSM Quiz Proctoring';
$string['enabled'] = 'Enable UDSM Proctoring';
$string['enabled_desc'] = 'Enable the UDSM proctoring system for monitored quizzes';
$string['tab_switch_limit'] = 'Tab Switch Limit';
$string['tab_switch_limit_desc'] = 'Maximum number of tab switches allowed before auto-submit (0 = no limit)';
$string['inactivity_time'] = 'Inactivity Timeout (seconds)';
$string['inactivity_time_desc'] = 'Time before warning on inactivity';
$string['privacy:metadata'] = 'UDSM Proctoring monitors student activity during quizzes for academic integrity purposes';
$string['privacy:metadata:quizaccess_udsm_log'] = 'Log of suspicious activities detected during quiz attempts';
$string['privacy:metadata:attemptid'] = 'The quiz attempt ID';
$string['privacy:metadata:userid'] = 'The user ID of the student';
$string['privacy:metadata:quizid'] = 'The quiz ID being monitored';
$string['privacy:metadata:activity_type'] = 'The type of suspicious activity detected';
$string['privacy:metadata:timecreated'] = 'The timestamp when the activity was detected';
$string['warning_tab_switch'] = 'Warning: Switching to another tab detected! Please stay focused on the quiz.';
$string['warning_window_blur'] = 'Warning: You have left the quiz window. This activity has been recorded.';
$string['submitted_reason'] = 'Quiz automatically submitted due to suspicious activity violations during the attempt.';
$string['udsm_enabled'] = 'Enable proctoring for this quiz';
$string['udsm_enabled_help'] = 'When enabled, students will be monitored for suspicious activity during this quiz including tab switching and window focus loss.';
