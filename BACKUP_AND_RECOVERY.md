# Backup and Recovery Strategy

## Shared Hosting Constraints
Because this application is hosted on Ethio telecom shared hosting, we do not have root access to configure block-level snapshots or install custom daemonized backup agents. All backups must utilize standard cPanel tools or scheduled cron jobs executing PHP scripts.

## Backup Components
A complete backup consists of:
1. **The Database:** Contains all Leads, Users, and Content.
2. **User Uploads:** Files stored in `storage/app/printing_attachments` or `storage/app/public`.
3. **The Codebase:** The `syntax_app` and `public_html` directories.

## Automated Backup Schedule (Recommended)
1. **Database:** Daily.
2. **User Uploads:** Weekly (or Daily if high volume).
3. **Codebase:** Only upon new deployments.

## Execution via cPanel
Most cPanel environments offer an automated "Backup Wizard". 

1. **Configuration:** Set the cPanel Backup Wizard to generate a full account backup weekly, stored in the home directory or transferred via FTP to an external server.
2. **Database Export:** Setup a cron job (via cPanel Cron Jobs) to run `mysqldump` if permitted, dumping the SQL file into a secure directory outside `public_html`.
   ```bash
   mysqldump -u [DB_USER] -p[DB_PASSWORD] [DB_NAME] > /home/username/backups/db_$(date +\%F).sql
   ```

## Manual Pre-Deployment Backup
Before executing any update to the production environment, the deploying engineer MUST:
1. Login to phpMyAdmin and export the database to a `.sql` file on their local machine.
2. Compress the existing `~/syntax_app/` folder into a `.zip` archive via the cPanel File Manager.
3. Compress the existing `~/public_html/` folder into a `.zip` archive.

## Recovery Procedure
To recover the system from a total failure:
1. Delete the corrupted `syntax_app` and `public_html` contents.
2. Extract the codebase `.zip` backups to their respective locations.
3. Drop all corrupted database tables in phpMyAdmin.
4. Import the most recent healthy `.sql` backup.
5. Verify `.env` configuration.
6. Verify file permissions on the `storage` and `bootstrap/cache` directories.
