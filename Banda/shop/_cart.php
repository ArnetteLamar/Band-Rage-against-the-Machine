<?php
if (session_status() !== PHP_SESSION_ACTIVE) { session_start(); }

function cart_get(): array { return $_SESSION['cart'] ?? []; }
function cart_count(): int { $n=0; foreach(cart_get() as $r){ $n += (int)($r['qty']??0);} return $n; }
function cart_key(int $pid,string $size): string { return $pid.'|'.strtoupper($size); }

function cart_add(int $pid,string $size,int $qty=1): void {
  $k = cart_key($pid,$size);
  $qty = max(1,$qty);
  $_SESSION['cart'][$k] = [
    'pid'  => $pid,
    'size' => strtoupper($size),
    'qty'  => ($qty + ($_SESSION['cart'][$k]['qty'] ?? 0)),
  ];
}

function cart_set_by_key(string $k,int $qty): void {
  if($qty<1){ unset($_SESSION['cart'][$k]); return; }
  if (!isset($_SESSION['cart'][$k])) return;
  $_SESSION['cart'][$k]['qty'] = $qty;
}

function cart_remove_key(string $k): void { unset($_SESSION['cart'][$k]); }
function cart_clear(): void { unset($_SESSION['cart']); }
