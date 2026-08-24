# ACCEPTANCE CRITERIA

## 1. Start a Project (Conversion Flow)
* **AC1.1:** User can access the `/start` route and see the initial "What do you need?" question.
* **AC1.2:** Selecting "Printing and Advertising" reveals fields for: product type, size, quantity, deadline, description, file upload (optional), and contact info.
* **AC1.3:** Selecting "Computer Training" reveals fields for: course selection, schedule preference, individual/organization toggle, participant count, and contact info.
* **AC1.4:** Selecting "Software Solutions" reveals fields for: organization type, problem description, desired outcome, timeline, budget range (if appropriate), and contact info.
* **AC1.5:** Selecting "I am not sure yet" reveals a general inquiry form with contact info.
* **AC1.6:** Client-side validation prevents submission if required fields are empty.
* **AC1.7:** Server-side validation strictly enforces data integrity and returns clear error messages.
* **AC1.8:** Duplicate submissions within a short timeframe are blocked (rate limiting/idempotency).
* **AC1.9:** Successful submission securely stores the lead in the database and generates a unique, human-friendly reference number (e.g., `SYN-PRN-001`).
* **AC1.10:** User is redirected to a success screen displaying their reference number and next steps.
* **AC1.11:** Uploaded files are stored securely (outside the public web root or with strictly restricted execution permissions).

## 2. Administration Authentication
* **AC2.1:** The `/admin` route redirects unauthenticated users to a secure login page.
* **AC2.2:** Only valid administrator credentials grant access.
* **AC2.3:** Sessions timeout securely after a period of inactivity.
* **AC2.4:** Failed login attempts are rate-limited to prevent brute-force attacks.

## 3. Administration Dashboard & Lead Management
* **AC3.1:** Admins can view a list of all submitted leads, sortable by date, type, and status.
* **AC3.2:** Leads can be transitioned through statuses: New -> Contacted -> Qualified -> Proposal -> Won -> Lost.
* **AC3.3:** Admins can view the full details of a lead, including downloading securely uploaded files.
* **AC3.4:** The dashboard provides a high-level summary (e.g., counts of New leads).

## 4. Content Management (Portfolio & Training)
* **AC4.1:** Admins can perform CRUD operations on Portfolio items (Title, Description, Category, Image, Client).
* **AC4.2:** Admins can perform CRUD operations on Training Courses (Title, Description, Syllabus, Duration).
* **AC4.3:** Admins can perform CRUD operations on Training Batches (Course relationship, Start Date, Schedule, Status).

## 5. Public Pages (Home, Services, Portfolio)
* **AC5.1:** Pages load fast (under 2 seconds on standard connections).
* **AC5.2:** Design strictly adheres to the "Premium Ethiopian Digital Industrial" aesthetic (no slop, precise typography).
* **AC5.3:** All pages are responsive down to 320px width.
* **AC5.4:** Navigation clearly links to the three core pillars and the "Start a Project" CTA.

## 6. Security and Hosting Constraints
* **AC6.1:** Project can be deployed to a standard LAMP/LEMP shared hosting environment (Ethio telecom) by uploading files and configuring the document root.
* **AC6.2:** No persistent Node.js processes are required to serve public traffic.
* **AC6.3:** CSRF tokens are validated on all state-mutating requests.
