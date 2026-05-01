# UDSM Quiz Proctoring Plugin - Implementation Summary

## Plugin Component
**Name:** quizaccess_udsm  
**Type:** Quiz Access Rule (Moodle mod_quiz subplugin)  
**Version:** 1.0.0  
**Release Date:** 2026-04-30

## Overview
A Moodle quiz access rule plugin that monitors students during online quizzes for academic integrity. It detects and logs suspicious activities such as:
- Tab/window switching
- Window focus loss
- Inactivity periods
- Automatically submits quizzes after repeated violations

---

## Core Files

### Root Level Files
- **version.php** - Plugin metadata and version information
- **lib.php** - Main library functions including activity logging
- **locallib.php** - Helper functions for violation counting
- **settings.php** - Global plugin settings (tab limit, inactivity timeout)
- **README.md** - User documentation

### Database Layer (`db/`)
- **access.php** - Capability definitions for view_reports
- **install.php** - Installation hook
- **upgrade.php** - Upgrade procedures with table creation
- **services.php** - Web service definitions for AJAX calls
- **tables.php** - Database table schemas for:
  - `quizaccess_udsm` - Quiz proctoring settings
  - `quizaccess_udsm_log` - Activity log records

### Classes (`classes/`)
- **rule.php** - Main quiz access rule implementation
  - Inherits from quiz_access_rule_base
  - Sets up JavaScript monitoring
  - Handles access control and rule display
  - Saves quiz-level settings

- **privacy/provider.php** - GDPR/Privacy compliance
  - Metadata declarations
  - User data export/deletion
  - Context handling for course-level data

- **external/log_activity.php** - External API for logging
  - AJAX endpoint for recording activities
  - Input validation
  - User permission checks

### Language Files (`lang/en/`)
- **quizaccess_udsm.php** - All user-facing strings including:
  - Plugin name and descriptions
  - Warning messages
  - Settings labels and help text
  - Privacy metadata strings

### JavaScript (`amd/src/`)
- **monitor.js** - Client-side activity monitoring
  - Page visibility tracking (tab switching)
  - Window focus/blur detection
  - Inactivity timer
  - User notifications
  - Auto-submit logic
  - AJAX integration for server-side logging

---

## Key Features

### 1. Activity Monitoring
- Detects when students switch browser tabs
- Detects when students leave the quiz window
- Tracks inactivity periods
- Records all suspicious activities with timestamps

### 2. Warning System
- Displays visual warnings when violations occur
- Warnings automatically fade after 5 seconds
- Different warning types for different violations

### 3. Auto-Submit
- Automatically submits quiz after configured number of violations
- 2-second delay before submission to ensure warning is visible
- Logs the violation reason in submission records

### 4. Configurable Settings
- Enable/disable globally
- Set maximum tab switches before auto-submit (0 = unlimited)
- Configure inactivity timeout in seconds

### 5. Privacy Compliance
- Full GDPR support with data export/deletion
- Privacy API metadata declarations
- Course-context data handling

---

## Installation Steps

1. Clone/download to: `mod/quiz/accessrule/udsm/` in Moodle root
2. Visit Administration > Notifications
3. Install the plugin through the notification
4. Configure at Administration > Quizzes > UDSM Quiz Proctoring

---

## Usage for Teachers

1. Create or edit a quiz
2. In quiz settings, find "UDSM Proctoring" section
3. Check "Enable proctoring for this quiz"
4. Configure violations limit (in global settings if needed)
5. Save and deploy quiz

---

## Database Schema

### quizaccess_udsm Table
- `id` (INT) - Primary key
- `quizid` (INT) - Quiz ID (unique)
- `udsm_enabled` (INT) - Feature enabled flag (0/1)
- `timemodified` (INT) - Last modification timestamp

### quizaccess_udsm_log Table
- `id` (INT) - Primary key
- `attemptid` (INT) - Quiz attempt ID (indexed)
- `userid` (INT) - Student user ID (indexed)
- `quizid` (INT) - Quiz ID
- `activity_type` (VARCHAR 50) - Type of activity detected
- `timecreated` (INT) - Timestamp of detection

---

## Capabilities

- `quizaccess/udsm:view_reports` - View proctoring reports (Manager, Teacher)

---

## External Functions (AJAX)

**quizaccess_udsm_log_activity**
- Parameters: attemptid (int), activity_type (string)
- Validates user ownership of attempt
- Records activity in database
- Returns: status (bool), message (string)

---

## Moodle Integration Points

- Quiz access rule subsystem
- Privacy API (core_privacy)
- Web services (AJAX calls)
- Event logging
- Capability system

---

## Activity Types Logged

1. **tab_switch** - Student switched to another browser tab
2. **window_blur** - Student left the quiz window
3. **inactivity** - No activity detected within timeout period

---

## Security Considerations

- User permissions verified on AJAX calls
- Attempt ownership validated
- Only attempt owner can trigger logging
- Database transactions for consistency
- Input sanitization via parameter validation

---

## Future Enhancements

- Proctoring reports and analytics
- Email notifications to teachers
- IP address tracking
- Screen recording integration
- Webcam monitoring
- Keyboard/mouse pattern analysis
- Admin dashboard for violation review

---

## Support & Documentation

See README.md for full documentation and installation instructions.
