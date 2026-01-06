<?php
session_start();

function auth() {
    if (!isset($_SESSION['admin'])) {
        header("Location: /login.php");
        exit;
    }
}