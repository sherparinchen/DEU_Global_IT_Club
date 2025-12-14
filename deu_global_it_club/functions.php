<?php
require_once 'config.php';
session_start();

// Check if user is logged in
function is_logged_in(){
    return isset($_SESSION['user']);
}

function require_login(){
    if(!is_logged_in()){
        header('Location: /deu_global_it_club/admin/login.php');
        exit;
    }
}

function require_admin(): void
{
    if (
        !isset($_SESSION['user']) ||
        !isset($_SESSION['user']['role']) ||
        $_SESSION['user']['role'] !== 'admin'
    ) {
        http_response_code(403);
        header('Location: ../auth/login.php');
        exit;
    }
}

function is_admin(): bool
{
    return isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin';
}


// Simple escape helper
function e($s){
    return htmlspecialchars($s, ENT_QUOTES, 'UTF-8');
}
?>

