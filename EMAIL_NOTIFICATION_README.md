# Email Notification System for Comments

## Overview
This system automatically sends email notifications to the admin when new comments are submitted on the website, based on the SEO table configuration.

## How It Works

### 1. Configuration
The system checks the `seos` table for two key settings:
- `send_approve_email`: Must be set to "yes" to enable email notifications
- `admin_email`: The email address where notifications will be sent

### 2. Email Trigger
When a user submits a comment through the `addComments` method in `FrontendController`, the system:
1. Creates the comment in the database
2. Checks if email notifications are enabled
3. If enabled, sends an email to the admin email address

### 3. Email Content
The notification email includes:
- Comment details (name, email, website, rating, comment text)
- Archive details (title, category, year)
- Link to the admin panel for comment management

## Files Modified/Created

### New Files
- `app/Mail/CommentNotification.php` - Mail class for comment notifications
- `resources/views/emails/comment-notification.blade.php` - Email template
- `EMAIL_NOTIFICATION_README.md` - This documentation file

### Modified Files
- `app/Http/Controllers/FrontendController.php` - Added email notification logic
- `.env` - Updated SMTP configuration
- `routes/web.php` - Added test route for email functionality

## SMTP Configuration
The system is configured to use Gmail SMTP with the following settings:
```
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=dkhati.impinge@gmail.com
MAIL_PASSWORD=oriwmdfthobydoqm
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=dkhati.impinge@gmail.com
```

## Testing
A test route has been added at `/test-email` to verify the email functionality works correctly.

## Error Handling
- If email sending fails, the error is logged but doesn't prevent the comment from being saved
- The system gracefully handles missing admin email configurations

## Security Notes
- The SMTP credentials are stored in the `.env` file
- Email notifications only work when explicitly enabled in the SEO settings
- Admin email addresses are validated before sending

## Usage
1. Ensure the `seos` table has a record with `send_approve_email` set to "yes"
2. Set the `admin_email` field to the desired notification email address
3. When users submit comments, admins will automatically receive email notifications
4. The email includes all comment details and a link to manage the comment in the admin panel 