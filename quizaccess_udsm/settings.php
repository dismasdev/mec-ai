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
 * UDSM Quiz Proctoring plugin settings.
 *
 * @package    quizaccess_udsm
 * @copyright  2026 UDSM Development
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die;

if ($hassiteconfig) {
    $settings = new admin_settingpage('quizaccess_udsm_settings', new lang_string('pluginname', 'quizaccess_udsm'));

    $settings->add(new admin_setting_configcheckbox(
        'quizaccess_udsm/enabled',
        new lang_string('enabled', 'quizaccess_udsm'),
        new lang_string('enabled_desc', 'quizaccess_udsm'),
        1
    ));

    $settings->add(new admin_setting_configtext(
        'quizaccess_udsm/tab_switch_limit',
        new lang_string('tab_switch_limit', 'quizaccess_udsm'),
        new lang_string('tab_switch_limit_desc', 'quizaccess_udsm'),
        3,
        PARAM_INT
    ));

    $settings->add(new admin_setting_configtext(
        'quizaccess_udsm/inactivity_time',
        new lang_string('inactivity_time', 'quizaccess_udsm'),
        new lang_string('inactivity_time_desc', 'quizaccess_udsm'),
        30,
        PARAM_INT
    ));

    $ADMIN->add('quizzes', $settings);
}
