# Subscription Module — Refactor & Trial feature

## Overview
Short summary of changes (moved SQL into models/services, trial support, console conversion, RBAC checks, idempotent migration, N+1 fix).

## File map
- models/Subscription.php
- services/SubscriptionService.php
- controllers/SubscriptionController.php
- console/controllers/TrialController.php
- jobs/SendSubscriptionEmailJob.php
- migrations/m20251211_000001_fix_subscription_table.php

## Setup
1. Merge `config/web.php` and `config/console.php` as shown.
2. Run migrations:
   - php yii migrate --migrationPath=@app/migrations
   - php yii migrate/up --migrationPath=@yii/rbac/migrations
   - php yii migrate --migrationPath=@yii/queue/migrations
3. Configure queue worker (supervisor).
4. Cron: add `php yii subscription/trial/convert` daily.

## RBAC
- Roles: admin (full view), user (default)
- Only owners can view/cancel their own subs. Implementation uses AccessControl matchCallback.

## Trial behavior
- Creating a trial sets `start_at` = now and `end_at` = now + 7 days.
- Daily cron converts expired trials to `paid` (unless cancelled) and enqueues an email.

## Performance
- Before: N+1 queries due to lazy-loading `user` / `plan` in view.
- After: eager-loading using `with(['user','plan'])` in controller index.
- Proof: Debug Toolbar screenshots `debug_before.png` and `debug_after.png`.

## Tests
- Unit test for trial conversion
- Functional test for owner attribute-based access
- N+1 test using profiler

## Notes
- Ensure `mailer` configured for production (not fileTransport).
- Adjust the `Plan` and `User` class namespace if your app places them elsewhere.

