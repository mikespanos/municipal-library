<?php

session_start();

// Check login
function checkLogin() {
    if (!isset($_SESSION["user_id"])) {
        header("Location: ../login.php");
        exit();
    }
}

// Check role
function checkRole($role_id) {
    checkLogin();

    if ($_SESSION["role_id"] != $role_id) {
        http_response_code(403);
        exit("Forbidden Action");
    }
}