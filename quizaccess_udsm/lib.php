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
 * UDSM Quiz Proctoring library functions.
 *
 * @package     quizaccess_udsm
 * @copyright   2026 UDSM Development
 * @license     http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

/**
 * Record a suspicious activity event for a quiz attempt.
 *
 * @param object $attemptobj The quiz attempt object.
 * @param string $activity The type of activity (e.g., 'tab_switch', 'window_blur').
 * @return void
 */
function quizaccess_udsm_log_activity($attemptobj, $activity) {
    global $DB;
    
    $record = new stdClass();
    $record->attemptid = $attemptobj->attempt->id;
    $record->userid = $attemptobj->attempt->userid;
    $record->quizid = $attemptobj->quiz->id;
    $record->activity_type = $activity;
    $record->timecreated = time();
    
    $DB->insert_record('quizaccess_udsm_log', $record);
}
