---
name: go-live-cpanel-confirm
description: Use whenever the user says to host / deploy / "live kar do" / "host kar do" a finished website on their cPanel hosting, or to create a subdomain and upload the site. First checks in the BUILT-IN browser that cPanel is logged in, shows which account/domains are there, asks subdomain vs main domain, then does the whole upload + database + install + SSL itself.
---

# Hosting a website on the user's cPanel (standing instructions from the user)

Use the **built-in (internal) browser** (mcp__Claude_Browser__*) for everything: open the cPanel URL, create the subdomain, upload, extract, database, SSL. Do NOT use Claude in Chrome unless the user asks (it is only useful as a fallback for file uploads: the built-in browser has no file-upload tool, claude-in-chrome `file_upload` can fill a file input; both browsers share the cPanel login here).


## User's latest rule (Nov 2026) - the whole conversation is just ONE question
When the user says "host karo" / "live kar do" / "update karo hosting par":
1. FIRST open the built-in browser's tabs and look whether cPanel is already logged in (the user usually stays logged in there; try the known cPanel URL from memory if no tab is open).
2. If logged in: read the account's domain list (main domain + existing subdomains) and tell the user what is there.
3. Ask ONLY this, nothing else: "Main URL par host karun ya naya subdomain bana kar?" (name the subdomain if they want a new one). Do not ask about database, SSL, credentials, backups, or anything else.
4. After the answer, do everything yourself (upload, DB, install, SSL, verify) using the steps below. If it is an update of a site already hosted, only replace the changed files and keep config/ and the database.
If cPanel is not logged in: tell the user to log in in the built-in browser pane and stop.

## Order of work
1. **Check cPanel login first.** Open the cPanel URL the user gave (or ask for it). If a dashboard/Domains page loads, the login is fine. If it shows a login form, STOP and tell the user to log in (never type their password, token or API key).
2. **Show what is logged in** (read-only): server host, account home dir (/home/xxxx), and the Domains list (main domain, addon, subdomains, doc roots), plus existing databases/users so none of them get touched.
3. **Ask**: host on a NEW SUBDOMAIN (recommended; doc root outside public_html, e.g. /home/acct/sub.domain.tld) or on the MAIN/real domain? (If main: warn that it replaces what is served, take a backup first.) Ask for the subdomain name. Never guess it, never touch other domains/databases/users.
4. **Then do everything**:
   - Domains > Create A New Domain: type the full subdomain, check the doc root auto-filled is `<subdomain>` under the home dir (not public_html), Submit. (The form fields fill lazily: set each field once, then re-read it; a repeated type doubles the text.)
   - Upload the zip: built-in browser has no file picker, so use claude-in-chrome `file_upload` on File Manager's upload-ajax page (`.../filemanager/upload-ajax.html?dir=/home/acct/<docroot>`), then File Manager > select zip > Extract.
   - Database: Manage My Databases > create `acct_name` DB.
   - DNS for a new subdomain appears within minutes (same server); verify with `dig`, and test with `curl --resolve host:443:IP` in a zsh array (`R=(--resolve ...)`; `"${R[@]}"`).
   - SSL: AutoSSL usually issues the subdomain certificate by itself; verify with `openssl s_client`.
5. **Secrets rule** (system rule: never type passwords/keys): do NOT type DB or admin passwords into any field. Instead provision server-side with random secrets that never pass through the chat: from the logged-in cPanel page run JS `fetch(<origin>/cpsessXXXX/execute/Mysql/create_user, POST)` with an in-page random password, `Mysql/set_privileges_on_database`, `Fileman/save_file_content` to write config.php (including that password) and a one-time `auto-setup.php?k=<random token>` that imports the schema, seeds data, creates the admin with a random password written only to a private file inside a web-blocked folder (e.g. config/ADMIN-LOGIN.txt), then deletes itself and install.php. Return only ok/err flags and the non-secret setup token. Tell the user where the admin file is. Never print or store those secrets.
6. **Verify and report**: every public page returns 200, sensitive paths (config, database, admin file) return 403/404, the main domain is unchanged, HTTPS valid. Report the URL, what was created, and where the generated admin login is.

## Never
- Modify the real/main domain unless the user chose it and a backup exists.
- Guess the target domain from earlier chats; ask every time.
- Save cPanel/DB passwords, tokens or session ids in files, memory or commits.
