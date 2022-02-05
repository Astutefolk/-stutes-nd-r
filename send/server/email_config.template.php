<?php
/**
 * Email/SMTP Configuration Template
 * 
 * Copy this file to 'email_config.php' and update with your credentials.
 * DO NOT commit email_config.php to version control!
 * Add 'email_config.php' to .gitignore
 */

// SMTP Configuration for PHPMailer
define('SMTP_HOST', 'smtp.mailgun.org');           // Your SMTP host
define('SMTP_PORT', 587);                          // SMTP port (587 for TLS, 465 for SSL)
define('SMTP_SECURE', 'tls');                      // 'tls' or 'ssl'
define('SMTP_AUTH', true);                         // Enable SMTP authentication
define('SMTP_USERNAME', 'your-username@domain.com'); // Your SMTP username
define('SMTP_PASSWORD', 'your-password-here');     // Your SMTP password

// Default Email Settings
define('DEFAULT_FROM_EMAIL', 'info@astutesender.com.ng');
define('DEFAULT_FROM_NAME', 'Astute Sender');
define('DEFAULT_REPLY_TO', 'info@astutesender.com.ng');

// Alternative SMTP (if you have multiple)
define('ALT_SMTP_HOST', 'mail.astutesender.com.ng');
define('ALT_SMTP_USERNAME', 'info@astutesender.com.ng');
define('ALT_SMTP_PASSWORD', 'your-alt-password-here');
