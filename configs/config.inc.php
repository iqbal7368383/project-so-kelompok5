<?php
/* Konfigurasi Roundcube Webmail - Kelompok 5 */
$config['db_dsnw'] = 'mysql://roundcube:ubuntu123@localhost/roundcube';

// Konfigurasi Server IMAP (Dovecot)
$config['imap_host'] = 'localhost:143';

// Konfigurasi Server SMTP (Postfix)
$config['smtp_host'] = 'localhost:25';
$config['smtp_user'] = '';
$config['smtp_pass'] = '';

// Domain Default & Keamanan
$config['mail_domain'] = 'kelompok5.local';
$config['support_url'] = '';
$config['des_key'] = 'rcmail-!24ByteDESkey*Str';
$config['plugins'] = array('archive', 'zipdownload');
$config['language'] = 'id_ID';
$config['enable_spellcheck'] = false;
