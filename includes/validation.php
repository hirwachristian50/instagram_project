<?php
function validateEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL);
}

function validatePassword($password) {
    return strlen($password) >= 6;
}

function validateUsername($username) {
    return preg_match('/^[a-zA-Z0-9_]+$/', $username) && strlen($username) >= 3;
}

function validateFullName($full_name) {
    return strlen(trim($full_name)) >= 2;
}
?>