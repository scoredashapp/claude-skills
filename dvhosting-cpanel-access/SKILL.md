---
name: dvhosting-cpanel-access
description: Use whenever the user mentions their domains/hosting on DV Hosting (dvhosting.in) or Hostingial (hostingial.com), asks which domains/hosting they own, which project uses which domain, or needs to open/login to a cPanel for any of their domains. Explains the one-click cPanel SSO login (no ID/password) and the domain/hosting inventory.
---

# DV Hosting / Hostingial — domains, hosting & cPanel login

User keeps ALL domains + hosting on two providers. Mostly **dvhosting.in** (main), also **hostingial.com**.
Use the BUILT-IN browser (mcp__Claude_Browser__*). It is already logged in to dvhosting.in (client area account "UGAMTRADER").

## dvhosting.in — how to open any cPanel (no ID/password needed)
1. Open `https://dvhosting.in/client.php` (Client Area dashboard; `login.php` redirects there when logged in). Set "Show" to 100 to see all services. Rows: Product / IP-Domain / Buy / Exp / Status, View icon -> `service_detail.php?id=<ID>`.
2. Find the HOSTING row for the wanted domain (Product = "Website Hosting"; "Domain Registration" rows are only the domain). Get its id from the View link (find the row via JS: `a[title=View]` href).
3. **Login = `https://dvhosting.in/cpanel_sso.php?id=<ID>`** — navigate to it with the built-in browser's `navigate` (same tab). It lands directly inside cPanel (`https://s1.cpanelhost.co.in:2083/cpsessXXXX/frontend/jupiter/...`). Equivalent to the user's manual path: service_detail page -> bottom "Hosting Panel Login -> Login to Panel" button (a GET form to cpanel_sso.php; it opens a new tab, which the built-in browser blocks on click — so navigate to the URL instead).
4. service_detail also shows Access Details (cPanel URL, username, password, nameservers ns111/ns112.xhost.co.in, IP 135.181.58.182) and quick actions (Renew, Install SSL, Reset Hosting, Change PHP Version, Change Domain, Auto-Pay). Only read the password if truly needed; never write it into files/chat unless the user asks.
5. Hosting status Expired => cPanel won't work; tell user to Renew (renew.php?id=<ID>) — don't pay without confirmation.
Hosting server for all: s1.cpanelhost.co.in (port 2083). Plans: Basic (500MB, 1 website, ~₹39/mo), Standard, Premium.

## Inventory snapshot (as of 2026-11-15, 35 services) — re-read client.php for current truth
Active hosting (service id only known for scoredash.in=31283; get others from client.php):
- scoredash.in (exp 13/Dec/2026) — ScoreDash cricket SaaS site [id 31283]
- raxiwingame16.fun (exp 13/Nov/2026 — expired/expiring), indertrader.shop (24/Nov/2026), rspayment.shop (1/Dec/2026), ugtrader.shop (27/Dec/2026)
- instapilot.shop, ultraviolette.space, hypertrade.best, hemnthqfx.shop, richkidaviator.shop, richkiddragonai.shop (all exp 2027)
Expired hosting: devtrixy.site, bossmoney.asia, alfawin.top, bgdwin.online, insidetrading.shop, jalwa26.site (needs restoration fee)
Domains registered (exp 2027): ugtrader.shop, bossmoney.asia, rspayment.shop, yaarwin90.fun, insidetrading.shop, jalwa26.site, alfawin.top, instapilot.shop, bgdwin.online, ultraviolette.space, hypertrade.best, zerodha.shop, raxiwingame16.fun, hemnthqfx.shop, indertrader.shop, richkidaviator.shop, richkiddragonai.shop.
Tags the user set on rows (e.g. gaming-hosting, trading-hosting, payment-hosting, ugtrader-hosting/-domain) hint at the project category. Many are trading / gaming / payment-type projects.

## hostingial.com (WHMCS client area) — captured 2026-11-15
Login page `https://dash.hostingial.com/login` has a Cloudflare human check: user must pass it/sign in once in the built-in browser; afterwards it stays logged in.
- Services: `https://dash.hostingial.com/clientarea.php?action=services&itemlimit=all`; domains: `...?action=domains&itemlimit=all`.
- **cPanel one-click login:** navigate to `https://dash.hostingial.com/clientarea.php?action=productdetails&id=<ID>&dosinglesignon=1` -> lands in cPanel (server s4-coaz.crazzydns.com:2083). Tested OK on id 7422.
Hosting (service id): apnaclub.site 7407 (Shared Starter, active), hemnthapp.shop 3025 (Cloud Starter, renews 18/Nov/2026), jaiclubs.site 7422 (Shared Plus, active), yaarwin90.fun 8120 (Shared Plus, active); jalwagame.com 8989 Cancelled; jalwagamepkr.online 5890 Terminated.
Active domains: apnaclub.site, apnaclub.xyz, devtrixy.site, diuwin01.xyz, jaiclubs.site, jiwaninvestment.xyz, top1club.org (all exp 2027).
Expired/cancelled domains: diuwin99.com, hemnthshah.com, jalwagamepkr.online, jalwagameslogin.com, jalwanow.in, jalwavip.us, purzinow.in, rahimfall.com, rahimfall.us, rajudiu.com, realbountygame.com, realdiuwin.com, realokwingame.com, swarnnidhi.com, themaintest.com (full list: domains page with itemlimit=all).
Note: yaarwin90.fun domain registered at DV Hosting but hosting is here; devtrixy.site domain here but its DV hosting expired.

## Related
Hosting a site on cPanel: skill `go-live-cpanel-confirm` (confirm main domain vs subdomain first).
