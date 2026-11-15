<?php
// WatchPay-style gateway adapter (MD5 signed form POST, JSON response, async callback).
// Verify field names against your merchant docs; all knobs are editable in Admin > Settings.

/** MD5 signature: sort keys ASCII, skip empty + sign/sign_type/signType, append &key=SECRET */
function gw_sign(array $p, string $key, bool $upper = false): string {
    ksort($p);
    $parts = [];
    foreach ($p as $k => $v) {
        if ($v === '' || $v === null || in_array($k, ['sign', 'sign_type', 'signType'], true)) continue;
        $parts[] = "$k=$v";
    }
    $s = md5(implode('&', $parts) . '&key=' . $key);
    return $upper ? strtoupper($s) : $s;
}

function gw_verify(array $p, string $key): bool {
    if (empty($p['sign'])) return false;
    $upper = setting('gw_sign_upper', '0') === '1';
    return hash_equals(gw_sign($p, $key, $upper), $upper ? strtoupper($p['sign']) : strtolower($p['sign']));
}

function gw_log(string $type, string $data): void {
    try { q('INSERT INTO pay_logs (type,data,created_at) VALUES (?,?,?)', [$type, $data, now()]); } catch (Throwable $e) {}
}

/** Create gateway order. Returns ['ok'=>bool,'url'=>string,'gw_no'=>string,'msg'=>string] */
function gw_create(array $order, string $goods): array {
    $base = base_url();
    // Demo mode: local fake gateway so you can test the whole flow without credentials.
    if (setting('gw_demo', '1') === '1') {
        return ['ok' => true, 'url' => $base . '/demo_pay.php?o=' . urlencode($order['order_no']), 'gw_no' => 'DEMO' . $order['id'], 'msg' => 'demo'];
    }
    $key = setting('gw_key');
    $p = [
        'version'     => '1.0',
        'mch_id'      => setting('gw_mch_id'),
        'notify_url'  => $base . '/notify.php',
        'page_url'    => $base . '/return.php?o=' . $order['order_no'],
        'mch_order_no'=> $order['order_no'],
        'pay_type'    => setting('gw_pay_type', '101'),
        'trade_amount'=> number_format((float)$order['amount'], 2, '.', ''),
        'order_date'  => now(),
        'goods_name'  => mb_substr($goods, 0, 40),
    ];
    $p['sign'] = gw_sign($p, $key, setting('gw_sign_upper', '0') === '1');
    $p['sign_type'] = 'MD5';
    gw_log('request', json_encode($p));

    $ch = curl_init(str_replace('watchglb.com', 'watch-glb.com', setting('gw_api_url', 'https://api.watch-glb.com/pay/web')));
    curl_setopt_array($ch, [CURLOPT_POST => true, CURLOPT_POSTFIELDS => http_build_query($p),
        CURLOPT_RETURNTRANSFER => true, CURLOPT_TIMEOUT => 25, CURLOPT_SSL_VERIFYPEER => true]);
    $res = curl_exec($ch);
    $err = curl_error($ch);
    gw_log('response', (string)($res ?: $err));
    if ($res === false) return ['ok' => false, 'msg' => 'Gateway connection failed: ' . $err];
    // /pay/web answers with an HTML redirect page to the cashier; other endpoints answer JSON.
    if (preg_match('~https?://[^"\'\s<>]+~', (string)$res, $m) && stripos((string)$res, 'Redirecting') !== false) {
        return ['ok' => true, 'url' => html_entity_decode($m[0]), 'gw_no' => '', 'msg' => 'ok'];
    }
    $j = json_decode($res, true);
    if (!is_array($j)) return ['ok' => false, 'msg' => 'Bad gateway response'];
    if (($j['respCode'] ?? '') === 'SUCCESS' && !empty($j['payInfo'])) {
        return ['ok' => true, 'url' => $j['payInfo'], 'gw_no' => (string)($j['orderNo'] ?? ''), 'msg' => 'ok'];
    }
    return ['ok' => false, 'msg' => (string)($j['errorMsg'] ?? $j['tradeMsg'] ?? 'Gateway rejected the order')];
}

/** Idempotent: mark paid, verify amount, reduce stock. */
function mark_paid(string $orderNo, string $gwNo, float $amount): bool {
    $o = row('SELECT * FROM orders WHERE order_no=?', [$orderNo]);
    if (!$o) return false;
    if ($o['status'] === 'paid') return true;
    if (abs((float)$o['amount'] - $amount) > 0.01) { gw_log('amount_mismatch', "$orderNo expected {$o['amount']} got $amount"); return false; }
    $st = q("UPDATE orders SET status='paid', gateway_order_no=?, paid_at=? WHERE id=? AND status<>'paid'", [$gwNo, now(), $o['id']]);
    if ($st->rowCount() < 1) return true; // another request already completed it
    if (!empty($o['coupon_code'])) q('UPDATE coupons SET used = used + 1 WHERE code=?', [$o['coupon_code']]);
    q('UPDATE products SET stock = stock - 1 WHERE id=? AND stock > 0', [$o['product_id']]);
    notify_paid($o);
    return true;
}
