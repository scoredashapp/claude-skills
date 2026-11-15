<?php
// Gateway server-to-server callback. Must answer plain "success" or the gateway keeps retrying.
require __DIR__ . '/includes/bootstrap.php';
$d = $_POST ?: $_GET;
gw_log('notify', json_encode($d));
header('Content-Type: text/plain');
if (!$d || !gw_verify($d, setting('gw_key'))) { echo 'fail: bad sign'; exit; }
if (($d['tradeResult'] ?? '') === '1') {
    echo mark_paid((string)($d['mchOrderNo'] ?? ''), (string)($d['orderNo'] ?? ''), (float)($d['amount'] ?? 0)) ? 'success' : 'fail: order/amount';
} else {
    echo 'success'; // non-success result acknowledged
}
