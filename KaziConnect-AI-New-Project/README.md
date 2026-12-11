# KaziConnect AI
Universal employment marketplace for Kenya, designed for international expansion.

## Requirements
PHP 8.2+, MySQL 8+, XAMPP, extensions `pdo_mysql`, `curl`, `mbstring`, `fileinfo`.
Set Apache document root to `public/`, or use the included `.htaccess` with a suitable virtual host.
Never expose `.env`, `app/`, `database/`, `storage/` or `scripts/` publicly.

## Install on XAMPP
1. Extract this folder to `C:\xampp\htdocs\kaziconnect-ai`.
2. Start Apache and MySQL.
3. Open phpMyAdmin, create database `kaziconnect_ai`, select it, then import `database/schema.sql`.
4. Copy `.env.example` to `.env`; default XAMPP database settings are prefilled.
5. Create administrator from Command Prompt:
   `cd C:\xampp\htdocs\kaziconnect-ai`
   `C:\xampp\php\php.exe scripts\create_admin.php admin@example.com`
   The script prompts for a password without echoing it.
6. Visit `http://localhost/kaziconnect-ai/public/`.
7. Test registration as a job seeker and employer.

## AI search
Add your OpenAI API key to `.env`. Without a key, search falls back to keyword matching. AI interpretation is optional and results must always be checked against the original advert.

## Vacancy collection
Configure `RSS_FEEDS` with comma-separated RSS/Atom feed URLs you are authorized to access. Collection defaults to pending review. Only set `AUTO_PUBLISH=true` for sources you trust. The collector does not bypass logins, CAPTCHAs, paywalls or website restrictions.

## Scheduling
Linux cron, timezone-aware:
```cron
CRON_TZ=Africa/Nairobi
15 2 * * * /usr/bin/php /path/to/kaziconnect-ai/scripts/collect_vacancies.php
0 8 * * 1 /usr/bin/php /path/to/kaziconnect-ai/scripts/send_weekly_digest.php
```
Windows Task Scheduler: create one daily task at 02:15 running `C:\xampp\php\php.exe` with argument `C:\xampp\htdocs\kaziconnect-ai\scripts\collect_vacancies.php`; create another weekly Monday task at 08:00 running the same PHP executable with argument `C:\xampp\htdocs\kaziconnect-ai\scripts\send_weekly_digest.php`. Set the task's Start in directory to the project folder and ensure Windows timezone is East Africa Time (Nairobi).

## Included
- Public homepage and vacancy search
- Universal job-seeker registration (education optional)
- Employer registration and vacancy submission
- Admin account creation, vacancy review and user overview
- Job seeker profiles, saved jobs and application tracker
- AI-assisted natural language search with keyword fallback
- RSS/Atom collection, duplicate prevention and expiry handling
- Monday personalized email digest and in-app notification records

This is a runnable development foundation, not a security-audited production service. Before public launch add SMTP integration, email verification, password reset, rate limiting, audit logs, robust employer verification, consent/privacy workflows, backups and security review.
