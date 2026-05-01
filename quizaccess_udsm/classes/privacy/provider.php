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
 * Privacy provider for UDSM Quiz Proctoring.
 *
 * @package     quizaccess_udsm
 * @category    privacy
 * @copyright   2026 UDSM Development
 * @license     http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace quizaccess_udsm\privacy;

use core_privacy\local\metadata\collection;
use core_privacy\local\request\approved_userlist;
use core_privacy\local\request\contextlist;
use core_privacy\local\request\userlist;
use core_privacy\local\request\writer;

/**
 * Privacy API implementation for the UDSM Quiz Proctoring plugin.
 *
 * @copyright  2026 UDSM Development
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class provider implements \core_privacy\local\metadata\provider,
                         \core_privacy\local\request\plugin_provider {

    /**
     * Return the fields which contain personal data.
     *
     * @param collection $collection The collection to add metadata to.
     * @return collection The collection with metadata added.
     */
    public static function get_metadata(collection $collection) : collection {
        $collection->add_database_table(
            'quizaccess_udsm_log',
            [
                'attemptid' => 'privacy:metadata:attemptid',
                'userid' => 'privacy:metadata:userid',
                'quizid' => 'privacy:metadata:quizid',
                'activity_type' => 'privacy:metadata:activity_type',
                'timecreated' => 'privacy:metadata:timecreated',
            ],
            'privacy:metadata:quizaccess_udsm_log'
        );

        return $collection;
    }

    /**
     * Get the list of contexts that contain user data.
     *
     * @param int $userid The user ID.
     * @return contextlist The list of contexts containing user data.
     */
    public static function get_contexts_for_userid(int $userid) : contextlist {
        $contextlist = new contextlist();

        $sql = 'SELECT DISTINCT ctx.id
                FROM {context} ctx
                JOIN {course} c ON ctx.instanceid = c.id AND ctx.contextlevel = :contextlevel
                JOIN {course_modules} cm ON c.id = cm.course
                JOIN {modules} m ON m.id = cm.module AND m.name = :modulename
                JOIN {quiz} q ON cm.instance = q.id
                JOIN {quiz_attempts} qa ON q.id = qa.quiz
                JOIN {quizaccess_udsm_log} log ON qa.id = log.attemptid
                WHERE log.userid = :userid';

        $contextlist->add_from_sql($sql, [
            'contextlevel' => CONTEXT_COURSE,
            'modulename' => 'quiz',
            'userid' => $userid,
        ]);

        return $contextlist;
    }

    /**
     * Get the list of users within a context.
     *
     * @param userlist $userlist The userlist to populate.
     */
    public static function get_users_in_context(userlist $userlist) {
        $context = $userlist->get_context();

        if ($context->contextlevel != CONTEXT_COURSE) {
            return;
        }

        $sql = 'SELECT DISTINCT log.userid
                FROM {quizaccess_udsm_log} log
                JOIN {quiz_attempts} qa ON log.attemptid = qa.id
                JOIN {quiz} q ON qa.quiz = q.id
                JOIN {course_modules} cm ON q.id = cm.instance
                JOIN {modules} m ON m.id = cm.module AND m.name = :modulename
                WHERE cm.course = :courseid';

        $userlist->add_from_sql('userid', $sql, [
            'courseid' => $context->instanceid,
            'modulename' => 'quiz',
        ]);
    }

    /**
     * Export user data.
     *
     * @param approved_userlist $userlist The list of users whose data is approved for export.
     */
    public static function delete_data_for_users(approved_userlist $userlist) {
        global $DB;

        foreach ($userlist->get_userids() as $userid) {
            $DB->delete_records('quizaccess_udsm_log', ['userid' => $userid]);
        }
    }

    /**
     * Delete all user data.
     *
     * @param contextlist $contextlist The list of contexts for deletion.
     */
    public static function delete_data_for_all_users_in_context(contextlist $contextlist) {
        global $DB;

        foreach ($contextlist->get_contexts() as $context) {
            if ($context->contextlevel != CONTEXT_COURSE) {
                continue;
            }

            $sql = 'SELECT DISTINCT log.id
                    FROM {quizaccess_udsm_log} log
                    JOIN {quiz_attempts} qa ON log.attemptid = qa.id
                    JOIN {quiz} q ON qa.quiz = q.id
                    JOIN {course_modules} cm ON q.id = cm.instance
                    JOIN {modules} m ON m.id = cm.module AND m.name = :modulename
                    WHERE cm.course = :courseid';

            $records = $DB->get_records_sql($sql, [
                'courseid' => $context->instanceid,
                'modulename' => 'quiz',
            ]);

            foreach ($records as $record) {
                $DB->delete_records('quizaccess_udsm_log', ['id' => $record->id]);
            }
        }
    }

    /**
     * Export personal data.
     *
     * @param contextlist $contextlist The list of contexts for export.
     */
    public static function export_user_data(contextlist $contextlist) {
        global $DB;

        foreach ($contextlist->get_contexts() as $context) {
            if ($context->contextlevel != CONTEXT_COURSE) {
                continue;
            }

            $sql = 'SELECT log.*
                    FROM {quizaccess_udsm_log} log
                    JOIN {quiz_attempts} qa ON log.attemptid = qa.id
                    JOIN {quiz} q ON qa.quiz = q.id
                    JOIN {course_modules} cm ON q.id = cm.instance
                    JOIN {modules} m ON m.id = cm.module AND m.name = :modulename
                    WHERE cm.course = :courseid
                    ORDER BY log.timecreated DESC';

            $records = $DB->get_records_sql($sql, [
                'courseid' => $context->instanceid,
                'modulename' => 'quiz',
            ]);

            $data = [];
            foreach ($records as $record) {
                $data[] = [
                    'activity_type' => $record->activity_type,
                    'timecreated' => $record->timecreated,
                    'quizid' => $record->quizid,
                ];
            }

            writer::with_context($context)->export_data(
                ['UDSM Proctoring'],
                (object)['activities' => $data]
            );
        }
    }
}
