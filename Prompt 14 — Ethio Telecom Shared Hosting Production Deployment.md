# TASK

Perform PHASE 14.

Prepare the application for production deployment on Ethio telecom Linux shared hosting.

Do not assume VPS, Docker, Redis, or root access.

# INSPECT

Determine actual hosting requirements and constraints relevant to the application.

Verify compatibility before changing deployment configuration.

# PREPARE

Production environment configuration.

Database configuration.

Document root configuration.

Laravel public directory handling.

Environment variables.

Application key.

Database migration process.

File storage strategy.

Writable directories.

Cron requirements.

Queue strategy compatible with shared hosting.

Caching strategy compatible with shared hosting.

SSL assumptions.

Backup procedure.

Rollback procedure.

# CRITICAL RULE

Do not include secrets in documentation.

Use placeholders.

# REQUIRED DOCUMENTATION

Update:

DEPLOYMENT.md

Create:

PRODUCTION_CHECKLIST.md

Create:

ROLLBACK_PLAN.md

Create:

BACKUP_AND_RECOVERY.md

# OUTPUT

Provide:

- Deployment prerequisites
- Exact deployment sequence
- Required hosting-panel configuration
- Required environment variables by name only
- Verification procedure
- Rollback procedure

Do not claim successful deployment unless deployment is actually verified.