<?php
// File: /app/config/email_config.php
// SMTP configuration. Fill these values locally; do not commit real credentials.

return [
    'smtp_host' => getenv('SMTP_HOST') ?: 'sandbox.smtp.mailtrap.io',
    'smtp_port' => (int) (getenv('SMTP_PORT') ?: 2525),
    'smtp_encryption' => getenv('SMTP_ENCRYPTION') ?: 'tls',
    'smtp_username' => getenv('SMTP_USERNAME') ?: '',
    'smtp_password' => getenv('SMTP_PASSWORD') ?: '',
    'from_email' => getenv('MAIL_FROM') ?: 'ncs@polinema.ac.id',
    'from_name' => 'Lab NCS - Politeknik Negeri Malang',
    'debug_mode' => false,
];