---
name: watchpay-chinese-payment-gateway-setup
description: Integrate the WatchPay (watch-glb.com / wataiglobal) Chinese-style payment gateway into any website — PHP/MySQL/cPanel by default. Use when the user says "gateway integrate karo", "watchpay setup", "watch pay setup", "chinese payment gateway setup", "merchant.watch-glb.com", or wants MD5-signed pay/web checkout with an async notify callback.
---

# WatchPay (Chinese payment gateway) setup

Proven in the UG Trader project (course.ugtrader.shop). Working reference code is in `reference/` (gateway.php, notify.php, return.php, buy.php, gateway-demo-index.php) — copy and adapt it instead of rewriting.

## Facts about the gateway
- Merchant panel: https://merchant.watch-glb.com/web/index (gives **mch_id**, **secret key**, pay types, docs).
- Order endpoint (hosts differ by merchant, the correct one tested live): `POST https://api.watch-glb.com/pay/web` (NOT `watchglb.com` — that DNS fails). Form-encoded POST.
- Request params: `version=1.0`, `mch_id`, `notify_url`, `page_url`, `mch_order_no` (unique), `pay_type` (default `101`, check panel for the channel), `trade_amount` (2 decimals), `order_date` (`Y-m-d H:i:s`), `goods_name`, `sign`, `sign_type=MD5`.
- **Signature**: take all non-empty params except `sign`/`sign_type`, sort keys by ASCII (ksort), join `k=v&k=v`, append `&key=SECRET`, MD5. Lowercase or uppercase both accepted by the gateway (keep a toggle). `sign_type` is not signed.
- **Response**: success → an HTML "Redirecting to Payment Cashier" page containing the cashier URL (e.g. `api.wataiglobal.com/pay/uniqueurl?dataIndex=...`) → extract the first https URL and redirect the buyer. Failure → JSON like `{"tradeMsg":"SIGN_VALIDATE_FAILED","respCode":"FAIL"}` (other endpoints return JSON `respCode=SUCCESS` + `payInfo`).
- **Callback (notify_url)**, server-to-server POST: `tradeResult` (1 = paid), `mchOrderNo`, `orderNo` (gateway no.), `amount`, `sign`. Verify sign with the same algorithm, then reply the plain text `success` (anything else → gateway retries).
- The buyer's `page_url` return is NOT proof of payment; trust only notify.

## Integration steps
1. Ask the user for: mch_id, secret key (never hardcode in repo/skill; store in DB settings or config outside web root), pay_type, site base URL. Never echo the key back in chat; remind them to rotate it if pasted in chat.
2. Add settings (gw_api_url, gw_mch_id, gw_key, gw_pay_type, gw_demo, gw_sign_upper) editable in admin; store `pay_logs` table (type, data, created_at) for debugging.
3. Copy `reference/gateway.php` functions: `gw_sign`, `gw_verify`, `gw_create`, `mark_paid`. Orders table needs: order_no (unique), amount, status (pending/paid/failed), gateway_order_no, pay_url, paid_at.
4. Checkout (`buy.php` pattern): create pending order → `gw_create` → on ok redirect to cashier URL; on fail mark failed and show message.
5. `notify.php`: log raw payload, verify sign, `tradeResult==='1'` → `mark_paid` (idempotent: `UPDATE ... WHERE status<>'paid'` + rowCount check, amount must match within 0.01, then reduce stock/coupon/send alerts) → echo `success`.
6. `return.php`: just redirect to the orders page showing status.
7. Keep a **demo mode** (fake local checkout page) so the whole flow can be tested without real money.
8. notify_url must be a public https URL (not localhost) — callback only works after deploy to the live domain.

## Testing checklist
- Create a real small order (e.g. ₹500) via curl/PHP and confirm the response contains the cashier URL. `SIGN_VALIDATE_FAILED` = wrong key / wrong params / key missing from env.
- Wrong key must be rejected (sanity check the sign).
- Real payment → check pay_logs for a `notify` row and that the order becomes `paid`. This part must be tested by the user with a real payment.
- Standalone tester for cPanel: `reference/gateway-demo-index.php` (single file; upload, enter mch_id/key/amount, shows request, sign, and response).

## Hygiene
- Delete `install.php` and demo/tester folders from the server after setup; turn Demo mode OFF for live.
- Put DB/config files outside web access (`.htaccess` Deny from all for includes/).
- Rotate any merchant key / bot tokens that were pasted in chat.
