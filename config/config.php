<?php
define('APP_NAME', 'SiSRemir-BA');
define('APP_VERSION', '1.0.0');
define('APP_URL', getenv('REPLIT_DEV_DOMAIN') ? 'https://' . getenv('REPLIT_DEV_DOMAIN') : 'http://localhost:5000');

define('DB_HOST', getenv('PGHOST') ?: 'localhost');
define('DB_PORT', getenv('PGPORT') ?: '5432');
define('DB_NAME', getenv('PGDATABASE') ?: 'sisremir');
define('DB_USER', getenv('PGUSER') ?: 'root');
define('DB_PASS', getenv('PGPASSWORD') ?: '');

define('UPLOAD_PATH', __DIR__ . '/../public/uploads/');
define('MAX_UPLOAD_SIZE', 5 * 1024 * 1024);

date_default_timezone_set('America/Bahia');
