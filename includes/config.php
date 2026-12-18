
<
<?php

define('APP_NAME', 'CSEH-BCP');
define('APP_VERSION', '1.0.0');
define('APP_BASE_PATH', '/cseh-bcp');

define('DB_HOST', '127.0.0.1');
define('DB_NAME', 'cseh_bcp');
define('DB_USER', 'cseh_app');
define('DB_PASS', 'YOUR_DATABASE_PASSWORD');

date_default_timezone_set('Africa/Lagos');

if (session_id() == '') {
    session_start();
}
