<?php
// Browser lands here after paying. Status is only trusted from notify.php, so we just show the order.
require __DIR__ . '/includes/bootstrap.php';
$u = require_user();
$o = row('SELECT * FROM orders WHERE order_no=? AND user_id=?', [$_GET['o'] ?? '', $u['id']]);
redirect($o ? 'orders.php?o=' . urlencode($o['order_no']) : 'orders.php');
