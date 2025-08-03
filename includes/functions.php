<?php
session_start();
require_once __DIR__ . '/../config.php';

function is_logged_in() {
    return isset($_SESSION['user_id']);
}

function is_admin() {
    return isset($_SESSION['is_admin']) && $_SESSION['is_admin'] == 1;
}

function redirect($url) {
    header('Location: ' . $url);
    exit();
}

function e($str) {
    return htmlspecialchars($str, ENT_QUOTES, 'UTF-8');
}

function get_products($category_id = null) {
    global $conn;
    $sql = 'SELECT * FROM products';
    if ($category_id) {
        $sql .= ' WHERE category_id = ' . intval($category_id);
    }
    $result = $conn->query($sql);
    return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
}

function get_categories() {
    global $conn;
    $result = $conn->query('SELECT * FROM categories');
    return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
}

function get_cart_items($user_id) {
    global $conn;
    $sql = 'SELECT c.*, p.name, p.price, p.image FROM cart c JOIN products p ON c.product_id = p.id WHERE c.user_id = ' . intval($user_id);
    $result = $conn->query($sql);
    return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
}
?> 