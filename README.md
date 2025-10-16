# Task Management System (TMS)

This is a simple PHP + MySQL task management system originally built with AdminLTE and jQuery.

What I changed for GitHub:
- Added this README with run and setup instructions.
- Added `.gitignore` to avoid committing uploads and local configs.
- Added `config.sample.php` — copy to `config.php` and set database credentials.
- Made `db_connect.php` read `config.php` and show a helpful error if missing.

Requirements
- PHP 7.4+ (or PHP 8)
- MySQL / MariaDB
- Composer not required

Quick start (development on Windows PowerShell)

1. Copy sample config and edit it:

```powershell
cp .\config.sample.php .\config.php
notepad .\config.php
```

2. Create the database and import `database/tms_db.sql` using MySQL Workbench or CLI.

3. Start PHP built-in server (for development):

```powershell
# from project root
php -S 127.0.0.1:8000
```

4. Open http://127.0.0.1:8000/login.php in your browser.

Preparing for GitHub
- Remove or replace any sensitive data in `config.php` before pushing. Keep `config.php` out of the repo.

Uploading to GitHub
1. Initialize repo and push (example):

```powershell
cd PATH\TO\project
git init
git add .
git commit -m "Initial: prepare project for GitHub"
# create repo on GitHub then
git remote add origin https://github.com/youruser/yourrepo.git
git branch -M main
git push -u origin main
```

If you want, I can create these files for you and run a quick smoke test locally (I will not push to your GitHub - you'll need to push using your credentials).
