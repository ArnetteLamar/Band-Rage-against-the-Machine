<?php

require __DIR__ . '/_catalog.php';  
require __DIR__ . '/_cart.php';     
require __DIR__ . '/../includes/helpers.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
  header('Location: ' . rtrim(base_url(), '/') . '/shop/products.php'); exit;
}

$id   = (int)($_POST['id'] ?? 0);
$qty  = (int)($_POST['qty'] ?? 1);
$size = strtoupper(trim($_POST['size'] ?? ''));

if ($id < 1 || !isset($CATALOG[$id]) || $qty < 1) {
  header('Location: ' . rtrim(base_url(), '/') . '/shop/products.php'); exit;
}

$product = $CATALOG[$id];
if (!isset($product['sizes'][$size])) {
  header('Location: ' . rtrim(base_url(), '/') . '/shop/products.php'); exit;
}

$stock = (int)$product['sizes'][$size];
if ($stock < 1) {
  header('Location: ' . rtrim(base_url(), '/') . '/shop/products.php'); exit;
}

$qty = min($qty, $stock);

// adiciona ao carrinho
cart_add($id, $size, $qty);

// flash message
if (session_status() !== PHP_SESSION_ACTIVE) { session_start(); }
$_SESSION['flash'][] = sprintf('Adicionado: %s (tam. %s) × %d', $product['name'], $size, $qty);

// para onde voltar (prioridade: POST[return] -> REFERER -> products)
$return = $_POST['return'] ?? ($_SERVER['HTTP_REFERER'] ?? (rtrim(base_url(), '/') . '/shop/products.php'));

// segurança: impedir open redirect externo
if (strpos($return, '://') !== false) {
  $return = rtrim(base_url(), '/') . '/shop/products.php';
}

header('Location: ' . $return);
exit;
