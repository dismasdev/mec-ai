# UDSM Quiz Proctoring - Quick Start Guide

## Plugin Details
- **Name:** UDSM Quiz Proctoring
- **Component:** quizaccess_udsm
- **Type:** Quiz Access Rule (Moodle Subplugin)
- **Version:** 1.0.0
- **Requires:** Moodle 3.9+

---

## Installation

### Step 1: Place Files
Copy the plugin directory to your Moodle installation:
```
{MOODLE_ROOT}/mod/quiz/accessrule/udsm/
```

### Step 2: Install
Visit your Moodle site's **Site Administration > Notifications** and follow the installation wizard.

### Step 3: Configure Settings
Go to **Site Administration > Quizzes > UDSM Quiz Proctoring** and configure:
- Enable/disable the plugin
- Set tab-switch limit (default: 3)
- Set inactivity timeout in seconds (default: 30)

---

## Usage for Teachers

1. Create or edit a quiz
2. In the quiz settings, look for **UDSM Quiz Proctoring** section
3. Check the box **"Enable proctoring for this quiz"**
4. Save the quiz
5. Students will now be monitored during attempts

---

## What Gets Monitored

When a student takes a proctored quiz:

✓ **Tab Switching** - Detects if student switches to another browser tab  
✓ **Window Loss** - Detects if quiz window loses focus  
✓ **Inactivity** - Detects periods without mouse/keyboard activity  

## Student Experience

- Warnings appear at bottom of screen when violations occur
- Warnings include specific guidance (e.g., "stay focused on quiz")
- After too many violations, quiz auto-submits with explanation

---

## Administrator Dashboard

Monitor proctoring activity at:
**Site Administration > Quizzes > UDSM Quiz Proctoring** (Settings page)

---

## Database Tables

Two tables are created:

### quizaccess_udsm
Stores quiz-level proctoring settings
- id, quizid, udsm_enabled, timemodified

### quizaccess_udsm_log
Stores activity logs for each attempt
- id, attemptid, userid, quizid, activity_type, timecreated

---

## Privacy & GDPR

✓ Full GDPR compliance with data export/deletion  
✓ Privacy metadata documented  
✓ Course-context data handling  
✓ User data can be exported/deleted via Privacy API  

---

## Capabilities Required

- `quizaccess/udsm:view_reports` - View proctoring reports (Teacher/Manager)

---

## File Structure

```
quizaccess_udsm/
├── version.php                    # Plugin metadata
├── lib.php                        # Core library functions
├── locallib.php                   # Helper functions
├── settings.php                   # Plugin settings
├── README.md                      # User documentation
├── db/
│   ├── access.php                # Capabilities
│   ├── install.php               # Installation hook
│   ├── upgrade.php               # Upgrade procedures
│   ├── services.php              # Web services (AJAX)
│   └── tables.php                # Database schemas
├── classes/
│   ├── rule.php                  # Main access rule class
│   ├── privacy/provider.php      # Privacy API implementation
│   └── external/log_activity.php # AJAX endpoint
├── lang/en/
│   └── quizaccess_udsm.php       # Language strings
└── amd/src/
    └── monitor.js               # Client-side monitoring
```

---

## Troubleshooting

### Plugin not appearing in quiz settings?
- Ensure it's in correct folder: `mod/quiz/accessrule/udsm/`
- Run the installation from Site Administration > Notifications
- Clear Moodle cache

### Warnings not showing?
- Check browser console for JavaScript errors
- Ensure JavaScript is enabled
- Verify jQuery and AMD modules are loaded

### Auto-submit not working?
- Check browser console for errors
- Verify the submit button selector in monitor.js
- Check that violations exceed the configured limit

### No activities being logged?
- Verify the database tables were created
- Check that the external API is working
- Review web service configuration in db/services.php

---

## Support

For issues or questions:
1. Check the README.md for detailed documentation
2. Review PLUGIN_IMPLEMENTATION.md for technical details
3. Check browser console for JavaScript errors
4. Review Moodle logs for PHP errors

---

## License

GNU General Public License v3 or later

---

## Credits

Developed by UDSM Development Team  
Copyright © 2026
