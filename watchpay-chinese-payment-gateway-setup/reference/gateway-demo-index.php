<?php
/**
 * STANDALONE payment-gateway tester (WatchPay-style). Upload this folder to cPanel on its own
 * (e.g. public_html/gateway-demo/) and open /gateway-demo/ — no database needed.
 *
 * Flow:  form -> create order (signed POST to gateway) -> redirect user to payInfo URL
 *        gateway -> POST ?a=notify (async callback, we verify sign, reply "success")
 *        user    -> ?a=return (browser back from gateway)
 * Orders/logs are stored in gateway-demo/data/*.json (protected by .htaccess).
 * DELETE this folder after testing — it exposes your secret key in the form.
 */
declare(strict_types=1);
session_start();

// ====== CONFIG (or fill the fields on the page) ======
$CFG = [
    'api_url'  => 'https://api.watch-glb.com/pay/web',   // order-creation endpoint from your merchant docs
    'mch_id'   => '',                                    // merchant number
    'key'      => '',                                    // merchant secret key
    'pay_type' => '101',                                 // channel code from your merchant panel
    'upper'    => false,                                 // true if gateway expects uppercase MD5
];
// =====================================================

$dir = __DIR__ . '/data';
if (!is_dir($dir)) { @mkdir($dir, 0755, true); @file_put_contents("$dir/.htaccess", "Deny from all\n"); }
function logw(string $t, $d): void { global $dir; @file_put_contents("$dir/log.txt", '[' . date('c') . "] $t " . (is_string($d) ? $d : json_encode($d, JSON_UNESCAPED_UNICODE)) . "\n", FILE_APPEND); }
function sign(array $p, string $key, bool $upper): string {
    ksort($p); $a = [];
    foreach ($p as $k => $v) { if ($v === '' || $v === null || in_array($k, ['sign', 'sign_type', 'signType'], true)) continue; $a[] = "$k=$v"; }
    $s = md5(implode('&', $a) . '&key=' . $key);
    return $upper ? strtoupper($s) : $s;
}
function self_url(): string {
    $https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') || ($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https';
    return ($https ? 'https' : 'http') . '://' . $_SERVER['HTTP_HOST'] . strtok($_SERVER['REQUEST_URI'], '?');
}
function h($s): string { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }
function orders(): array { global $dir; return is_file("$dir/orders.json") ? (json_decode(file_get_contents("$dir/orders.json"), true) ?: []) : []; }
function save_orders(array $o): void { global $dir; file_put_contents("$dir/orders.json", json_encode($o, JSON_PRETTY_PRINT), LOCK_EX); }

$a = $_GET['a'] ?? '';

// ---- async callback from gateway ----
if ($a === 'notify') {
    header('Content-Type: text/plain');
    $d = $_POST ?: $_GET;
    logw('NOTIFY', $d);
    $key = $_SESSION['cfg']['key'] ?? $CFG['key'];
    $keyFile = "$dir/key.txt"; if ($key === '' && is_file($keyFile)) $key = trim(file_get_contents($keyFile));
    $upper = (bool)(($_SESSION['cfg']['upper'] ?? $CFG['upper']));
    if (is_file("$dir/upper.txt")) $upper = trim(file_get_contents("$dir/upper.txt")) === '1';
    if (empty($d['sign']) || !hash_equals(sign($d, $key, $upper), $upper ? strtoupper($d['sign']) : strtolower($d['sign']))) { logw('NOTIFY', 'BAD SIGN'); echo 'fail'; exit; }
    $o = orders(); $no = $d['mchOrderNo'] ?? '';
    if (isset($o[$no])) { $o[$no]['status'] = ($d['tradeResult'] ?? '') === '1' ? 'PAID' : 'FAILED'; $o[$no]['notify'] = $d; save_orders($o); }
    echo 'success'; exit;
}
if ($a === 'return') { header('Location: ' . strtok($_SERVER['REQUEST_URI'], '?') . '?o=' . urlencode($_GET['o'] ?? '')); exit; }
if ($a === 'clear') { @unlink("$dir/log.txt"); header('Location: ' . strtok($_SERVER['REQUEST_URI'], '?')); exit; }

// ---- create order ----
$result = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $c = [
        'api_url' => trim($_POST['api_url']), 'mch_id' => trim($_POST['mch_id']), 'key' => trim($_POST['key']) ?: $CFG['key'],
        'pay_type' => trim($_POST['pay_type']), 'upper' => isset($_POST['upper']),
    ];
    $_SESSION['cfg'] = $c;
    file_put_contents("$dir/key.txt", $c['key']); file_put_contents("$dir/upper.txt", $c['upper'] ? '1' : '0'); // so callback (no session) can verify
    $no = 'T' . date('YmdHis') . random_int(100, 999);
    $p = [
        'version' => '1.0', 'mch_id' => $c['mch_id'], 'notify_url' => self_url() . '?a=notify', 'page_url' => self_url() . '?a=return&o=' . $no,
        'mch_order_no' => $no, 'pay_type' => $c['pay_type'], 'trade_amount' => number_format((float)$_POST['amount'], 2, '.', ''),
        'order_date' => date('Y-m-d H:i:s'), 'goods_name' => 'Test Order',
    ];
    $p['sign'] = sign($p, $c['key'], $c['upper']); $p['sign_type'] = 'MD5';
    $ch = curl_init($c['api_url']);
    curl_setopt_array($ch, [CURLOPT_POST => true, CURLOPT_POSTFIELDS => http_build_query($p), CURLOPT_RETURNTRANSFER => true, CURLOPT_TIMEOUT => 25]);
    $res = curl_exec($ch); $err = curl_error($ch); $http = curl_getinfo($ch, CURLINFO_HTTP_CODE); curl_close($ch);
    $j = json_decode((string)$res, true);
    if (!$j && preg_match('~https?://[^"\'\s<>]+~', (string)$res, $mm) && stripos((string)$res, 'Redirecting') !== false) $j = ['payInfo' => html_entity_decode($mm[0])];
    $o = orders(); $o[$no] = ['status' => 'CREATED', 'amount' => $p['trade_amount'], 'time' => date('c'), 'response' => $j ?: $res]; save_orders($o);
    $p['sign'] = substr($p['sign'], 0, 6) . '…';
    logw('CREATE', ['req' => $p, 'http' => $http, 'res' => $res, 'err' => $err]);
    $result = ['no' => $no, 'req' => $p, 'http' => $http, 'raw' => $res, 'err' => $err, 'json' => $j];
}
$sess = $_SESSION['cfg'] ?? $CFG;
$all = array_reverse(orders(), true);
$log = is_file("$dir/log.txt") ? implode('', array_slice(file("$dir/log.txt"), -25)) : '';
?><!doctype html><html><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Gateway Tester</title>
<style>body{font:15px system-ui;background:#0f1220;color:#e8eaf6;margin:0;padding:16px}.w{max-width:860px;margin:auto}.p{background:#181c30;border:1px solid #272c47;border-radius:14px;padding:18px;margin-bottom:16px}
input{width:100%;background:#0b0d19;border:1px solid #272c47;color:#fff;border-radius:8px;padding:9px;margin:4px 0 10px;box-sizing:border-box}button{background:#6c5ce7;color:#fff;border:0;border-radius:9px;padding:11px 20px;font-weight:700;cursor:pointer}
pre{background:#0b0d19;padding:12px;border-radius:8px;overflow:auto;font-size:12px;white-space:pre-wrap;word-break:break-all}table{width:100%;border-collapse:collapse}td,th{padding:6px;border-bottom:1px solid #272c47;font-size:13px;text-align:left}
.g{color:#7ee2a8}.r{color:#ff9aa2}.m{color:#8a90b0}code{background:#0b0d19;padding:2px 5px;border-radius:4px}</style></head><body><div class="w">
<h2>💳 Payment Gateway Tester</h2>
<div class="p"><b>Your callback URL</b> (give this to the gateway / put in merchant panel if needed):<br><code><?= h(self_url()) ?>?a=notify</code></div>
<form method="post" class="p"><div style="display:grid;grid-template-columns:1fr 1fr;gap:0 14px">
<div style="grid-column:1/-1">API URL<input name="api_url" value="<?= h($sess['api_url']) ?>"></div>
<div>Merchant ID<input name="mch_id" value="<?= h($sess['mch_id']) ?>"></div><div>Secret key<input name="key" type="password" placeholder="<?= $sess['key'] ? 'saved in session' : '' ?>" autocomplete="off"></div>
<div>Pay type<input name="pay_type" value="<?= h($sess['pay_type']) ?>"></div><div>Amount<input name="amount" type="number" step="0.01" value="100.00" required></div>
<div style="grid-column:1/-1"><label><input type="checkbox" name="upper" style="width:auto" <?= !empty($sess['upper']) ? 'checked' : '' ?>> Uppercase MD5 signature</label></div></div>
<button>Create test order &amp; get pay link</button></form>
<?php if ($result): ?><div class="p"><h3>Result for <?= h($result['no']) ?></h3>
<?php if (!empty($result['json']['payInfo'])): ?><p class="g">✅ Order created. <a style="color:#a99bff" href="<?= h($result['json']['payInfo']) ?>" target="_blank">Open payment page →</a></p>
<?php else: ?><p class="r">❌ No payInfo returned — check merchant ID, key, pay type, and signature case.</p><?php endif; ?>
<b>Request</b><pre><?= h(json_encode($result['req'], JSON_PRETTY_PRINT)) ?></pre><b>Response (HTTP <?= (int)$result['http'] ?>)</b><pre><?= h($result['raw'] ?: $result['err']) ?></pre></div><?php endif; ?>
<div class="p"><h3>Orders <span class="m">(status flips to PAID when the callback arrives)</span></h3><table><tr><th>Order</th><th>Amount</th><th>Status</th><th>Time</th></tr>
<?php foreach ($all as $no => $o): ?><tr><td><?= h($no) ?></td><td><?= h($o['amount']) ?></td><td class="<?= $o['status'] === 'PAID' ? 'g' : ($o['status'] === 'FAILED' ? 'r' : 'm') ?>"><?= h($o['status']) ?></td><td><?= h($o['time']) ?></td></tr><?php endforeach; ?></table>
<p class="m"><a style="color:#a99bff" href="">↻ Refresh</a></p></div>
<div class="p"><h3>Log <a style="font-size:12px;color:#a99bff" href="?a=clear">clear</a></h3><pre><?= h($log ?: 'empty') ?></pre></div>
</div></body></html>
