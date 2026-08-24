# TASK

Perform PHASE 00: PROJECT DISCOVERY AND BASELINE AUDIT.

Do not implement application features.

Do not redesign the project yet.

Do not modify production functionality.

# REQUIRED PROCESS

First inspect:

- Project structure
- Existing source code
- Configuration
- Dependencies
- Documentation
- Existing assets
- Existing routes
- Existing database structure if present
- Existing UI system
- Existing authentication
- Existing forms
- Existing deployment configuration

# ANALYSIS

Determine:

1. What already exists?
2. What is incomplete?
3. What is obsolete?
4. What conflicts with the approved master project specification?
5. What can be safely reused?
6. What should not be reused?
7. What technical risks exist?
8. What security risks exist?
9. What hosting compatibility risks exist for Ethio telecom shared hosting?
10. What documentation is missing?

# CRITICAL RULE

Do not guess based on filenames.

Inspect relevant files before reaching conclusions.

Do not modify application code during this phase.

Documentation may be created or updated only to record the audit findings.

# OUTPUT

Produce:

PHASE_00_AUDIT.md

Include:

- Executive summary
- Current architecture map
- Technology inventory
- Existing feature inventory
- Documentation inventory
- Reusable components
- Technical debt
- Security risks
- Performance risks
- Shared-hosting compatibility risks
- Recommended migration or implementation strategy
- Critical blockers
- Open decisions

Then update:

PHASE_STATUS.md

Status must be:

PHASE 00 — COMPLETE / BLOCKED

Do not continue to Phase 01 automatically.

At the end provide:

1. Files inspected
2. Files created or modified
3. Findings
4. Critical blockers
5. Exact recommended next action