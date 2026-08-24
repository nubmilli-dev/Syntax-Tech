# DATABASE SCHEMA

## Philosophy
The database is normalized where relationships matter (e.g., Courses to Batches) but uses a Parent-Child strategy for Leads to prevent a massive sparse table. Every inquiry is a `Lead`, which has a 1-to-1 relationship with a specific request details table.

## Tables

### 1. `users`
Administrators of the system.
* `id` (PK, auto-increment)
* `name` (varchar)
* `email` (varchar, unique)
* `password` (varchar, hashed)
* `is_admin` (boolean, default true)
* `remember_token`
* `created_at`, `updated_at`

### 2. `leads`
The core business inquiry table.
* `id` (PK, auto-increment)
* `reference_number` (varchar, unique, e.g., 'SYN-PRN-001')
* `type` (enum: 'printing', 'training', 'software', 'general')
* `status` (enum: 'new', 'contacted', 'qualified', 'proposal', 'won', 'lost', default 'new')
* `contact_name` (varchar)
* `contact_email` (varchar)
* `contact_phone` (varchar, nullable)
* `created_at`, `updated_at`

### 3. `lead_activities`
History of status changes or admin notes on a lead.
* `id` (PK)
* `lead_id` (FK to leads.id)
* `user_id` (FK to users.id) - The admin who made the change
* `from_status` (varchar, nullable)
* `to_status` (varchar, nullable)
* `note` (text, nullable)
* `created_at`, `updated_at`

### 4. `printing_requests`
Specific details for printing leads.
* `id` (PK)
* `lead_id` (FK to leads.id, unique)
* `product_type` (varchar)
* `size` (varchar, nullable)
* `quantity` (integer, nullable)
* `deadline` (date, nullable)
* `description` (text)
* `file_path` (varchar, nullable) - Path in secure storage

### 5. `training_courses`
Available training courses.
* `id` (PK)
* `title` (varchar)
* `slug` (varchar, unique)
* `description` (text)
* `syllabus` (text, nullable)
* `duration` (varchar)
* `is_active` (boolean, default true)
* `created_at`, `updated_at`

### 6. `training_batches`
Specific schedules for courses.
* `id` (PK)
* `course_id` (FK to training_courses.id)
* `start_date` (date)
* `schedule` (varchar) - e.g., 'Mon/Wed/Fri 6PM-8PM'
* `status` (enum: 'open', 'full', 'completed', 'cancelled')
* `created_at`, `updated_at`

### 7. `training_registrations`
Specific details for training leads.
* `id` (PK)
* `lead_id` (FK to leads.id, unique)
* `course_id` (FK to training_courses.id)
* `batch_id` (FK to training_batches.id, nullable)
* `participant_type` (enum: 'individual', 'organization')
* `participant_count` (integer, default 1)

### 8. `software_consultations`
Specific details for software leads.
* `id` (PK)
* `lead_id` (FK to leads.id, unique)
* `organization_type` (varchar)
* `problem_description` (text)
* `desired_outcome` (text, nullable)
* `timeline` (varchar, nullable)
* `budget_range` (varchar, nullable)

### 9. `portfolio_projects`
Past work showcases.
* `id` (PK)
* `title` (varchar)
* `slug` (varchar, unique)
* `description` (text)
* `category` (enum: 'printing', 'software')
* `image_path` (varchar)
* `client_name` (varchar, nullable)
* `is_published` (boolean, default true)
* `sort_order` (integer, default 0)
* `created_at`, `updated_at`

### 10. `testimonials`
* `id` (PK)
* `client_name` (varchar)
* `company` (varchar, nullable)
* `quote` (text)
* `image_path` (varchar, nullable)
* `is_published` (boolean, default false)
* `created_at`, `updated_at`

### 11. `insights`
Blog/News posts.
* `id` (PK)
* `title` (varchar)
* `slug` (varchar, unique)
* `content` (longtext)
* `image_path` (varchar, nullable)
* `published_at` (datetime, nullable)
* `is_published` (boolean, default false)
* `created_at`, `updated_at`

### 12. `website_settings`
Key-value store for global site settings (e.g., contact phone, address).
* `id` (PK)
* `key` (varchar, unique)
* `value` (text)
* `type` (enum: 'string', 'boolean', 'integer', 'json')
* `created_at`, `updated_at`
