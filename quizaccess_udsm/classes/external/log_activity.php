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
 * External function for logging activity.
 *
 * @package     quizaccess_udsm
 * @copyright   2026 UDSM Development
 * @license     http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace quizaccess_udsm\external;

use external_api;
use external_function_parameters;
use external_single_structure;
use external_value;

defined('MOODLE_INTERNAL') || die();

require_once($CFG->libdir . '/externallib.php');

/**
 * External API for logging UDSM activity.
 *
 * @copyright   2026 UDSM Development
 * @license     http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class log_activity extends external_api {

    /**
     * Get parameters for log_activity.
     *
     * @return external_function_parameters
     */
    public static function execute_parameters() {
        return new external_function_parameters([
            'attemptid' => new external_value(PARAM_INT, 'The attempt ID', VALUE_REQUIRED),
            'activity_type' => new external_value(PARAM_ALPHA, 'Type of activity', VALUE_REQUIRED),
        ]);
    }

    /**
     * Execute logging of activity.
     *
     * @param int $attemptid The attempt ID.
     * @param string $activity_type The activity type.
     * @return array Result status.
     */
    public static function execute($attemptid, $activity_type) {
        global $DB, $USER;

        $params = self::validate_parameters(self::execute_parameters(), [
            'attemptid' => $attemptid,
            'activity_type' => $activity_type,
        ]);

        // Get the attempt.
        $attempt = $DB->get_record('quiz_attempts', ['id' => $params['attemptid']], '*', MUST_EXIST);

        // Verify user owns this attempt.
        if ($attempt->userid != $USER->id) {
            throw new \moodle_exception('invaliduserid', 'error');
        }

        // Log the activity.
        quizaccess_udsm_log_activity((object)['attempt' => $attempt], $params['activity_type']);

        return [
            'status' => true,
            'message' => 'Activity logged',
        ];
    }

    /**
     * Get return value description for log_activity.
     *
     * @return external_single_structure
     */
    public static function execute_returns() {
        return new external_single_structure([
            'status' => new external_value(PARAM_BOOL, 'Whether logging was successful'),
            'message' => new external_value(PARAM_TEXT, 'Response message'),
        ]);
    }
}
