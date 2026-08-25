<?php
/**
 * SmartIQ Educational Services - Zoho Mail SMTP Configuration
 */

// Zoho SMTP Server Settings
define('SMTP_HOST', 'smtppro.zoho.in');          // Zoho India SMTP server (use smtp.zoho.in if smtppro is not required)
define('SMTP_PORT', 465);                         // Port 465 for SSL (or 587 for TLS)
define('SMTP_SECURE', 'ssl');                     // 'ssl' or 'tls'

// Zoho Account Credentials
define('SMTP_USERNAME', 'aravinda@smartiqedutech.com'); // Your Zoho Mail login address
define('SMTP_PASSWORD', 'EREOPsLA9S0h');                // Zoho Application-Specific Password (without spaces)

// Mail Sender & Recipient Information
define('MAIL_FROM_EMAIL', 'aravinda@smartiqedutech.com'); // Must match your Zoho authenticated account/alias
define('MAIL_FROM_NAME', 'SmartIQ Website Contact Form');
define('MAIL_TO_EMAIL', 'aravinda@smartiqedutech.com');   // Where you want to receive customer messages
define('MAIL_CC_EMAIL', 'info@smartiqedutech.com');       // Secondary inbox (leave empty '' if not needed)
define('MAIL_SUBJECT_PREFIX', '[SmartIQ Contact Form]');
