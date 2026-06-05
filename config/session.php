<?php
// =====================================================
// config/session.php
// File untuk mengatur session user
// =====================================================

session_start();

// Fungsi cek apakah user sudah login
function sudahLogin()
{
    return !empty($_SESSION['user_id']);
}

// Fungsi cek apakah user adalah admin
function isAdmin()
{
    return (
        isset($_SESSION['role']) &&
        strtolower($_SESSION['role']) === 'admin'
    );
}

// Fungsi cek apakah user adalah user biasa
function isUser()
{
    return isset($_SESSION['role']) && $_SESSION['role'] === 'user';
}

// Fungsi redirect
function redirect($url)
{
    header("Location: $url");
    exit();
}

// Fungsi paksa login (redirect ke login jika belum login)
function paksaLogin()
{
    if (!sudahLogin()) {
        redirect('../login.php');
    }
}

// Fungsi paksa admin (redirect jika bukan admin)
function paksaAdmin()
{
    if (!isAdmin()) {
        redirect('../index.php');
    }
}
