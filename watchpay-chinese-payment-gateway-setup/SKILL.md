---
name: watchpay-chinese-payment-gateway-setup
description: Integrate the WatchPay (watch-glb.com / wataiglobal) Chinese-style payment gateway into any website — PHP/MySQL/cPanel by default. Use when the user says "gateway integrate karo", "watchpay setup", "watch pay setup", "chinese payment gateway setup", "merchant.watch-glb.com", or wants MD5-signed pay/web checkout with an async notify callback.
---

# WatchPay (Chinese payment gateway) setup

Proven in the UG Trader project (course.ugtrader.shop). Working reference code is in reference/ (gateway.php, notify.php, return.php, buy.php, gateway-demo-index.php) — copy and adapt it instead of rewriting.

## Facts about the gateway

- Merchant panel: https://merchant.watch-glb.com/web/index (provides mch_id, secret key, enabled pay types, and gateway documentation).
- Tested order endpoint: POST https://api.watch-glb.com/pay/web. Use a form-encoded POST. Hostnames can vary by merchant; confirm the configured host in the merchant panel/docs. The tested hostname is api.watch-glb.com (not watchglb.com; that hostname failed DNS lookup).
- Request fields: version=1.0, mch_id, notify_url, page_url, unique mch_order_no, enabled pay_type (101 is only a default example; confirm the merchant channel), trade_amount formatted to 2 decimals, order_date as Y-m-d H:i:s, goods_name, sign, sign_type=MD5.
- Signature: include all non-empty fields except sign, sign_type, and signType; sort field names by ASCII byte order (same as PHP ksort), join as key=value&key=value, append &key=SECRET, then calculate MD5. Configure upper/lowercase output per the gateway. Do not sign sign_type.
- Successful checkout response: the tested gateway may issue an HTTP redirect whose Location header contains the cashier URL. It can also return an HTML “Redirecting to Payment Cashier” body containing the URL, or a JSON response with respCode=SUCCESS and payInfo. Failure can be JSON such as {"tradeMsg":"SIGN_VALIDATE_FAILED","respCode":"FAIL"}. Do not assume every success is JSON.
- Callback (notify_url), server-to-server POST: commonly includes tradeResult (1 = paid), mchOrderNo, orderNo, amount, sign. Verify the signature and match order and amount before fulfillment. Reply with plain text success after accepting a valid notification; other replies may cause retries.
- The buyer's page_url return is not proof of payment. Only a validated callback or trusted merchant reconciliation confirms payment.

## Root cause of the production “no cashier URL” error

Verified by the project owner after deploying the fix: the app's HTTP client automatically followed WatchPay's redirect. The code then inspected the final cashier page (text/html;charset=UTF-8 · Pay) instead of the initial response and its Location header, so it reported “WatchPay returned no cashier URL.” The gateway had supplied the cashier URL in the redirect; the client had followed it and discarded the useful first-response header.

Fix: make the checkout request without automatic redirect following (for Node fetch, use redirect: 'manual'). Inspect the initial response Location header before consuming the body; resolve relative locations against the configured endpoint, allow only HTTPS WatchPay-owned destinations (for example, api.wataiglobal.com and trusted *.watch-glb.com / *.wataiglobal.com hosts), and redirect the buyer. If Location is absent, parse the known HTML cashier URL or JSON payInfo response. Never forward arbitrary untrusted redirect targets. Log status, response content type, and a redacted response body for failures. Use ASCII key ordering for signing; locale-dependent sorting can diverge from PHP ksort. After these changes the owner confirmed checkout worked.

## Integration steps

1. Obtain mch_id, secret key, enabled pay_type, and the merchant's correct API host from the merchant panel. Store credentials only in server-side settings or a secret store; never hardcode them in source, browser code, this skill, or logs. Do not echo secrets into chat. If a key was exposed, rotate it.
2. Add editable admin settings (gw_api_url, gw_mch_id, gw_key, gw_pay_type, gw_demo, gw_sign_upper). Restrict access to admins. Keep a pay_logs table or equivalent with event type, redacted request/response data, and timestamp.
3. Create the local order as pending with a unique order number before requesting checkout. Store expected amount, status, gateway order number, cashier URL, and paid timestamp.
4. Create the form-encoded request using the fields and signature algorithm above. For the tested endpoint, post to https://api.watch-glb.com/pay/web. Use a public HTTPS notify_url and page_url.
5. Handle the first response manually. Prefer a validated Location header; otherwise parse the documented HTML or JSON shape. Redirect the buyer to the resulting HTTPS cashier URL. If checkout creation fails, preserve a safe diagnostic and show an actionable error; never show credentials.
6. Implement notify_url as a server-to-server callback. Log a redacted payload, verify signature, require tradeResult === '1', match merchant order and amount (tolerance at most 0.01 only if the currency rules justify it), and update paid status/fulfillment idempotently. Reply plain text success only after accepting the notification.
7. The return/page_url handler should show current local order status only. It must not mark an order paid or grant credits.
8. Retain a demo mode for local testing. Turn it off for live checkout.

## Testing and operations

- Start with a small checkout. Confirm the server creates one pending order and obtains a cashier URL from the initial redirect response; verify buyer reaches the cashier.
- Complete a real low-value payment in the merchant's test/live channel. Confirm a valid callback reaches the deployed HTTPS endpoint, signature and amount match, order transitions to paid once, fulfillment occurs once, and callback returns success. The app owner must verify the real merchant transaction; merely reaching cashier proves checkout creation, not settlement.
- Check the merchant panel and redacted pay_logs together when payment status is unclear. Make callback processing safe to retry.
- SIGN_VALIDATE_FAILED: verify correct merchant key, exact request field names and values, amount formatting, empty-field handling, excluded signature fields, ASCII key sorting, and signature case.
- “WatchPay returned no cashier URL” with text/html;charset=UTF-8 · Pay: check whether the HTTP client followed the redirect. Disable automatic redirects and inspect the original Location header.
- No cashier URL after manual handling: inspect the initial status, Location, content type, and redacted body; confirm API host and enabled pay_type with the merchant panel.
- Callback absent: confirm notify_url is publicly reachable over HTTPS, inspect server/proxy logs and merchant callback configuration, and reconcile with the merchant record before manual fulfillment.

## Hygiene

- Remove install.php and demo/tester files from production after setup; keep live demo mode off.
- Keep DB/config files outside web access (for PHP includes, deny direct HTTP access).
- Rotate merchant keys or other tokens pasted into chat, source control, or logs.
