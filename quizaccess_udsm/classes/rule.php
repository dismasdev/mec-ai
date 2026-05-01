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
 * Defines the quiz access rule for UDSM proctoring.
 *
 * @package     quizaccess_udsm
 * @copyright   2026 UDSM Development
 * @license     http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

require_once($CFG->dirroot . '/mod/quiz/accessrule/accessrulebase.php');

/**
 * A rule implementing UDSM quiz proctoring.
 *
 * @copyright   2026 UDSM Development
 * @license     http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class quizaccess_udsm extends quiz_access_rule_base {

    /**
     * Add any required JavaScript or CSS to the page.
     *
     * @return void
     */
    public function setup_attempt_page(\moodle_page $page) {
        global $CFG;

        if (!empty($this->quiz->udsm_enabled)) {
            $page->requires->js_call_amd('quizaccess_udsm/monitor', 'init', [
                'tab_switch_limit' => $CFG->quizaccess_udsm_tab_switch_limit ?? 3,
                'inactivity_time' => $CFG->quizaccess_udsm_inactivity_time ?? 30,
                'attemptid' => $this->attempt->id,
                'quizid' => $this->quiz->id,
            ]);
        }
    }

    /**
     * Check if the quiz can be accessed.
     *
     * @return string Return empty string if access is allowed, otherwise error message.
     */
    public function prevent_access() {
        return '';
    }

    /**
     * Information about the access restrictions.
     *
     * @return string HTML description of the rule.
     */
    public function describe_rules() {
        if (empty($this->quiz->udsm_enabled)) {
            return '';
        }
        return get_string('udsm_enabled', 'quizaccess_udsm');
    }

    /**
     * Return the bits of SQL needed to load the extra data this access rule requires.
     *
     * @return array with two elements, the bit of SQL to add to the select, and the bit to add to the from.
     */
    public static function extra_query_fields() {
        return [
            'quizaccess_udsm.udsm_enabled',
            'LEFT JOIN {quizaccess_udsm} quizaccess_udsm ON quizaccess_udsm.quizid = quiz.id',
        ];
    }

    /**
     * Save the settings for this access rule.
     *
     * @param object $quiz The quiz object.
     * @return bool Always returns true.
     */
    public static function save_settings($quiz) {
        global $DB;

        $record = $DB->get_record('quizaccess_udsm', ['quizid' => $quiz->id]);
        if (!$record) {
            $record = new stdClass();
            $record->quizid = $quiz->id;
        }

        $record->udsm_enabled = !empty($quiz->quizaccess_udsm_udsm_enabled);
        $record->timemodified = time();

        if (isset($record->id)) {
            $DB->update_record('quizaccess_udsm', $record);
        } else {
            $DB->insert_record('quizaccess_udsm', $record);
        }

        return true;
    }

    /**
     * Get the name of this access rule.
     *
     * @return string The name of the access rule.
     */
    public static function get_rule_name() {
        return get_string('pluginname', 'quizaccess_udsm');
    }
}
