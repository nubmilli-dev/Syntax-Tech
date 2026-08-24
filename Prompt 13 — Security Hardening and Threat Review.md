# TASK

Perform PHASE 13.

Act as a hostile application security reviewer.

Do not add unnecessary security theater.

Inspect the real implementation.

# REVIEW

Check:

Authentication

Authorization

CSRF

Input validation

Output escaping

Mass assignment

File uploads

Rate limiting

Error exposure

Secrets

Environment configuration

Session security

Administrative access

# REQUIRED OUTPUT

Create:

SECURITY_AUDIT.md

Classify findings:

Critical
High
Medium
Low
Informational

# FIX RULE

Fix:

- Critical findings
- High findings

Review medium findings based on risk and complexity.

Do not hide findings.

Document accepted risks explicitly.

# FINAL CHECK

Retest all corrected vulnerabilities where possible.

Update SECURITY.md and TESTING.md.