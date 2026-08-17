<?php
// config/auth.php - session helpers, must be included before any output

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function is_student_logged_in() {
    return isset($_SESSION['student_id']);
}

function is_admin_logged_in() {
    return isset($_SESSION['admin_id']);
}

function require_student_login() {
    if (!is_student_logged_in()) {
        header('Location: login.php');
        exit;
    }
}

function require_admin_login() {
    if (!is_admin_logged_in()) {
        header('Location: login.php');
        exit;
    }
}

function redirect($path) {
    header("Location: $path");
    exit;
}

function flash($key, $msg = null) {
    // set: flash('error', 'message')  |  get + clear: flash('error')
    if ($msg !== null) {
        $_SESSION['flash'][$key] = $msg;
        return;
    }
    if (!empty($_SESSION['flash'][$key])) {
        $val = $_SESSION['flash'][$key];
        unset($_SESSION['flash'][$key]);
        return $val;
    }
    return null;
}

function e($str) {
    return htmlspecialchars($str ?? '', ENT_QUOTES, 'UTF-8');
}
