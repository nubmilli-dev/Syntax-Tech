# Rollback Procedure

This document outlines the steps to revert the application to a previous stable state in the event of a critical failure during or immediately after a new deployment on shared hosting.

## Triggers for Rollback
* Fatal PHP errors on core routes (`500 Internal Server Error`).
* Database migration failures resulting in corrupted state or unhandled exceptions.
* Severe UI/UX breakage on client-facing conversion paths.
* Critical security vulnerabilities discovered post-deploy.

## Immediate Rollback (Code Only)
If the database schema has **not** changed between versions, rolling back the codebase is trivial.

1. **Enable Maintenance Mode:** 
   Place an empty file named `down` in `~/syntax_app/storage/framework/` to trigger Laravel's maintenance mode (if SSH access is unavailable to run `php artisan down`).
2. **Swap Directory:** 
   If a previous release was archived (e.g. `syntax_app_v1`), rename the current `syntax_app` to `syntax_app_failed`, and rename `syntax_app_v1` back to `syntax_app`.
3. **Swap Public Assets:**
   Restore the `public_html/build` folder from the previous release.
4. **Disable Maintenance Mode:**
   Delete the `down` file from `storage/framework/`.

## Full Rollback (Code and Database)
If a database migration was executed and caused data corruption or irreversible schema changes, you must restore from the pre-deployment backup.

1. **Enable Maintenance Mode:** (See above).
2. **Restore Codebase:** Restore `syntax_app` and `public_html` directories from the pre-deployment archive.
3. **Drop Database Tables:** Using phpMyAdmin, drop all tables in the `syntaxic_prod` database.
4. **Import Database Backup:** Import the `.sql` backup file taken immediately prior to the deployment via phpMyAdmin.
5. **Verify:** Check `.env` to ensure credentials match the restored state.
6. **Disable Maintenance Mode:** (See above).
7. **Post-Incident Review:** Document the cause of the failure and prevent its recurrence in the next deployment attempt.
