# TASK

Perform the FINAL PRODUCTION READINESS AUDIT.

Do not implement new features unless required to fix a confirmed blocker.

Act as:

- Senior software architect
- Security engineer
- QA lead
- UX director
- SEO specialist
- Performance engineer
- Skeptical customer
- Business operations reviewer

# REVIEW THE COMPLETE SYSTEM

Review:

1. Business requirements
2. Acceptance criteria
3. Public website
4. Printing workflow
5. Training workflow
6. Software consultation workflow
7. Unified lead workflow
8. Administration
9. Security
10. Performance
11. Accessibility
12. SEO
13. Mobile experience
14. Documentation
15. Shared-hosting deployment readiness

# REQUIRED AUDIT FORMAT

For every requirement classify:

PASS

FAIL

NOT VERIFIED

For FAIL:

- Describe the problem
- Identify affected functionality
- Assign severity
- Recommend the smallest safe fix

For NOT VERIFIED:

- Explain exactly what verification is still required

# CRITICAL RULE

Do not say:

"Production ready"

if critical or high-severity issues remain.

Do not claim tests passed unless they actually passed.

Do not hide uncertainty.

# FINAL OUTPUT

Create:

FINAL_PRODUCTION_AUDIT.md

Create:

RELEASE_DECISION.md

Release decision must be one of:

GO

GO WITH ACCEPTED RISKS

NO-GO

Include:

- Critical blockers
- High risks
- Accepted risks
- Unverified items
- Required post-launch monitoring
- Recommended first 30-day maintenance plan

Update:

PHASE_STATUS.md

CHANGELOG.md

KNOWN_ISSUES.md