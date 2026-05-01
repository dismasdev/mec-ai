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
 * UDSM Quiz Proctoring internal functions.
 *
 * @package     quizaccess_udsm
 * @copyright   2026 UDSM Development
 * @license     http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

/**
 * Get the number of suspicious activities for an attempt.
 *
 * @param int $attemptid The quiz attempt ID.
 * @return int Count of suspicious activities.
 */
function quizaccess_udsm_get_violation_count($attemptid) {
    global $DB;
    return $DB->count_records('quizaccess_udsm_log', ['attemptid' => $attemptid]);
}
