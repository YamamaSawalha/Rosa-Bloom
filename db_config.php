<?php
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
try {
    $db = new mysqli(getenv('DB_HOST') ?: '127.0.0.1', getenv('DB_USER') ?: 'root',
        getenv('DB_PASSWORD') ?: '', getenv('DB_NAME') ?: 'rosa_bloom', (int)(getenv('DB_PORT') ?: 3306));
    $db->set_charset('utf8mb4');
} catch (mysqli_sql_exception $e) {
    http_response_code(503);
    exit('{"status":"error","message":"Check MySQL, database import and DB settings."}');
}
