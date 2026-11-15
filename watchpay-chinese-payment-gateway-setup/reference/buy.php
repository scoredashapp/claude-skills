<?php
require __DIR__ . '/includes/bootstrap.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') redirect('index.php');
csrf_check();
$u = require_user();
$p = row('SELECT * FROM products WHERE id=? AND active=1 AND stock>0', [(int)$_POST['id']]);
if (!$p) { flash('Course unavailable', 'err'); redirect('index.php'); }

if (empty($_POST['agree'])) { flash('Please accept the No Refund Policy to continue', 'err'); redirect('product.php?id=' . $p['id']); }
$amount = (float)$p['price']; $discount = 0.0; $code = '';
$input = trim((string)($_POST['coupon'] ?? ''));
if ($input !== '') {
    $c = coupon_apply($input, $amount);
    if (!$c['ok']) { flash($c['msg'], 'err'); redirect('product.php?id=' . $p['id']); }
    $amount = $c['final']; $discount = $c['discount']; $code = $c['code'];
}

$no = 'UG' . date('YmdHis') . random_int(1000, 9999);
q("INSERT INTO orders (order_no,user_id,product_id,amount,status,coupon_code,discount,created_at) VALUES (?,?,?,?, 'pending', ?,?, ?)", [$no, $u['id'], $p['id'], $amount, $code, $discount, now()]);
$order = row('SELECT * FROM orders WHERE order_no=?', [$no]);

$r = gw_create($order, $p['title']);
if (!$r['ok']) {
    q("UPDATE orders SET status='failed' WHERE id=?", [$order['id']]);
    alert('failed', array_merge(ctx_lines($u, $p, $order), [kv('Reason', $r['msg'])]));
    flash($r['msg'], 'err'); redirect('product.php?id=' . $p['id']);
}
q('UPDATE orders SET pay_url=?, gateway_order_no=? WHERE id=?', [$r['url'], $r['gw_no'], $order['id']]);
alert('link', ctx_lines($u, $p, $order));
redirect($r['url']);
