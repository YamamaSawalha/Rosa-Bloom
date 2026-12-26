<?php
if (session_status() === PHP_SESSION_NONE) session_start();
if (empty($_SESSION['is_admin'])) {
    http_response_code(403);
    exit('Admin sign-in required.');
}
