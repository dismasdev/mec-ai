# UDSM Quiz Proctoring Plugin

A Moodle quiz access rule plugin that monitors students during online quizzes for academic integrity.

## Features

- **Tab/Window Monitoring**: Detects when students switch tabs or leave the quiz window
- **Activity Logging**: Records all suspicious activities during quiz attempts
- **Warning System**: Displays warnings to students when violations occur
- **Auto-Submit**: Automatically submits the quiz after repeated violations
- **Configurable Settings**: Administrators can set tab-switching limits and inactivity timeouts

## Installation

1. Download or clone this repository to `mod/quiz/accessrule/udsm` in your Moodle installation
2. Visit Site Administration > Notifications to trigger the install process
3. Configure plugin settings in Site Administration > Quizzes > UDSM Quiz Proctoring

## Configuration

Three main settings are available:

- **Enable UDSM Proctoring**: Turn the plugin on/off globally
- **Tab Switch Limit**: Maximum tab switches before auto-submit (0 = no limit)
- **Inactivity Timeout**: Seconds before inactivity warning is triggered

## Usage

Teachers can enable proctoring for individual quizzes through the quiz settings. When enabled, the monitoring JavaScript will:

1. Track page visibility (tab switching)
2. Track window focus (leaving the window)
3. Track inactivity
4. Display warnings to students
5. Automatically submit the quiz if violations exceed the configured limit

## Privacy

This plugin monitors and logs student activity during quizzes for academic integrity purposes. Activity logs include:
- Timestamp of each suspicious event
- Type of activity detected
- Student and quiz identifiers

## License

GNU GPL v3 or later

       $ git clone https://github.com/mudrd8mz/moodle-tool_pluginskel.git admin/tool/pluginskel

3. Complete the installation:

	   $ sudo -u www-data php admin/cli/upgrade.php

or just log in to your Moodle development site as an admin.


## License ##

Copyright (C) 2016 Alexandru Elisei, David Mudrák

This program is free software: you can redistribute it and/or modify it under
the terms of the GNU General Public License as published by the Free Software
Foundation, either version 3 of the License, or (at your option) any later
version.

This program is distributed in the hope that it will be useful, but WITHOUT ANY
WARRANTY; without even the implied warranty of MERCHANTABILITY or FITNESS FOR A
PARTICULAR PURPOSE.  See the GNU General Public License for more details.

You should have received a copy of the GNU General Public License along with
this program.  If not, see <https://www.gnu.org/licenses/>.
