-- ============================================================================
-- ADS 123 (Advanced Database) - QA & Developer Portfolio Schema
-- Owner: Datu Emir C. Bahjin III (BSCS 3rd Year - WMSU)
-- Compatible with MySQL 8.0+ / MariaDB 10.4+ (XAMPP)
-- ============================================================================

CREATE DATABASE IF NOT EXISTS `portfolio_db`
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE `portfolio_db`;

-- ----------------------------------------------------------------------------
-- 1. Admin Authentication Table
-- ----------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `admin_users` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `username` VARCHAR(50) NOT NULL,
    `password_hash` VARCHAR(255) NOT NULL,
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_admin_username` (`username`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 2. Profile Configuration (Single-row identity table)
-- ----------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `profile` (
    `id` TINYINT UNSIGNED NOT NULL DEFAULT 1,
    `brand_handle` VARCHAR(40) NOT NULL DEFAULT 'EMIR.qa',
    `name` VARCHAR(120) NOT NULL,
    `title` VARCHAR(120) NOT NULL,
    `status` VARCHAR(80) NOT NULL DEFAULT 'System Status: Online',
    `hero_description` TEXT NOT NULL,
    `bio_who` TEXT NOT NULL,
    `bio_vision` TEXT NOT NULL,
    `email` VARCHAR(120) NOT NULL,
    `phone` VARCHAR(40) NOT NULL DEFAULT '',
    `location` VARCHAR(120) NOT NULL DEFAULT '',
    `github_url` VARCHAR(255) NOT NULL DEFAULT '',
    `linkedin_url` VARCHAR(255) NOT NULL DEFAULT '',
    `avatar_url` VARCHAR(255) NOT NULL DEFAULT 'img/profile.jpg',
    `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 3. Normalized Skill Categories & Skills (1:N Foreign Key Relationship)
-- ----------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `skill_categories` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `name` VARCHAR(100) NOT NULL,
    `sort_order` INT NOT NULL DEFAULT 0,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_skill_category_name` (`name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `skills` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `category_id` INT UNSIGNED NOT NULL,
    `name` VARCHAR(80) NOT NULL,
    `icon` VARCHAR(255) NOT NULL DEFAULT '',
    `sort_order` INT NOT NULL DEFAULT 0,
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_skill_per_category` (`category_id`, `name`),
    KEY `idx_skills_category_sort` (`category_id`, `sort_order`),
    CONSTRAINT `fk_skills_category`
        FOREIGN KEY (`category_id`) REFERENCES `skill_categories` (`id`)
        ON UPDATE CASCADE
        ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 4. Portfolio Projects
-- ----------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `projects` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `title` VARCHAR(150) NOT NULL,
    `description` TEXT NOT NULL,
    `image_url` VARCHAR(255) NOT NULL DEFAULT '',
    `tags` VARCHAR(255) NOT NULL DEFAULT '',
    `github_url` VARCHAR(255) NOT NULL DEFAULT '',
    `demo_url` VARCHAR(255) NOT NULL DEFAULT '',
    `status` ENUM('published', 'draft') NOT NULL DEFAULT 'published',
    `sort_order` INT NOT NULL DEFAULT 0,
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `idx_projects_status_sort` (`status`, `sort_order`, `id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 5. Education & Experience Timeline
-- ----------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `experiences` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `role_title` VARCHAR(150) NOT NULL,
    `organization` VARCHAR(150) NOT NULL,
    `period` VARCHAR(80) NOT NULL,
    `description` TEXT,
    `type` ENUM('education', 'experience', 'certification') NOT NULL DEFAULT 'experience',
    `sort_order` INT NOT NULL DEFAULT 0,
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `idx_experiences_type_sort` (`type`, `sort_order`, `id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 6. Inbound Contact Form Messages
-- ----------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `messages` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `name` VARCHAR(120) NOT NULL,
    `email` VARCHAR(120) NOT NULL,
    `message` TEXT NOT NULL,
    `is_read` TINYINT(1) NOT NULL DEFAULT 0,
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `idx_messages_read_created` (`is_read`, `created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 7. Database Views (ADS 123 Relational Queries & Aggregation)
-- ----------------------------------------------------------------------------
CREATE OR REPLACE VIEW `v_skills_with_categories` AS
SELECT
    s.id,
    s.category_id,
    c.name AS category,
    c.sort_order AS category_sort_order,
    s.name,
    s.icon,
    s.sort_order
FROM `skills` s
INNER JOIN `skill_categories` c ON c.id = s.category_id
ORDER BY c.sort_order ASC, s.sort_order ASC, s.id ASC;

CREATE OR REPLACE VIEW `v_portfolio_stats` AS
SELECT
    (SELECT COUNT(*) FROM `skills`) AS total_skills,
    (SELECT COUNT(*) FROM `projects` WHERE `status` = 'published') AS published_projects,
    (SELECT COUNT(*) FROM `projects`) AS total_projects,
    (SELECT COUNT(*) FROM `experiences`) AS total_experiences,
    (SELECT COUNT(*) FROM `messages`) AS total_messages,
    (SELECT COUNT(*) FROM `messages` WHERE `is_read` = 0) AS unread_messages;

-- ============================================================================
-- Seed Data for Datu Emir C. Bahjin III
-- ============================================================================

INSERT INTO `profile` (
    `id`, `brand_handle`, `name`, `title`, `status`,
    `hero_description`, `bio_who`, `bio_vision`,
    `email`, `phone`, `location`, `github_url`, `linkedin_url`, `avatar_url`
) VALUES (
    1,
    'EMIR.qa',
    'Datu Emir C. Bahjin III',
    'BSCS Student & QA Analyst',
    'System Status: Open to QA & Tech Roles',
    'Ensuring software reliability, database integrity, and bug-free user experiences through structured testing and quality assurance.',
    'I am a 3rd-year Bachelor of Science in Computer Science (BSCS) student at Western Mindanao State University (WMSU). Rather than focusing purely on coding, my strength lies in Software Quality Assurance—analyzing requirements, designing test cases, validating database behavior, and catching edge-case bugs before systems ship.',
    'My goal is to bridge the gap between users and engineering teams by championing thorough testing, clean relational database verification, and reliable software engineering practices across every stage of the SDLC.',
    'jnniemy@gmail.com',
    '09474727644',
    'Zamboanga City, Philippines',
    '',
    '',
    'img/profile.jpg'
) ON DUPLICATE KEY UPDATE
    `avatar_url` = IF(`avatar_url` = 'img/profile-placeholder.svg' OR `avatar_url` = '', VALUES(`avatar_url`), `avatar_url`);

INSERT IGNORE INTO `skill_categories` (`id`, `name`, `sort_order`) VALUES
(1, 'QA & SOFTWARE TESTING', 1),
(2, 'DATABASE & TECHNICAL', 2),
(3, 'TOOLS & WORKFLOW', 3);

INSERT IGNORE INTO `skills` (`category_id`, `name`, `icon`, `sort_order`) VALUES
-- QA & Software Testing
(1, 'Manual Testing', '', 1),
(1, 'Test Case Design', '', 2),
(1, 'Bug Reporting', '', 3),
(1, 'Regression Testing', '', 4),
(1, 'API Testing', '', 5),
(1, 'UAT', '', 6),
-- Database & Technical
(2, 'MySQL', 'mysql', 1),
(2, 'SQL Validation', 'mysql', 2),
(2, 'ERD Design', '', 3),
(2, 'PHP', 'php', 4),
(2, 'HTML', 'html', 5),
(2, 'CSS', 'css', 6),
-- Tools & Workflow
(3, 'Postman', 'postman', 1),
(3, 'Jira', '', 2),
(3, 'Git', 'git', 3),
(3, 'GitHub', 'github', 4),
(3, 'VS Code', 'vscode', 5),
(3, 'Figma', 'figma', 6);

INSERT INTO `experiences` (`role_title`, `organization`, `period`, `description`, `type`, `sort_order`)
SELECT * FROM (
    SELECT
        'Software Engineering (SE) — QA & System Validation' AS role_title,
        'Western Mindanao State University (WMSU)' AS organization,
        '2026 - Present' AS period,
        'Undergoing Software Engineering coursework; collaborating in a team environment to draft test plans, validate functional requirements, verify MySQL database records, and log defects across iterative builds.' AS description,
        'experience' AS type,
        1 AS sort_order
    UNION ALL
    SELECT
        'Bachelor of Science in Computer Science (3rd Year)',
        'Western Mindanao State University (WMSU)',
        '2023 - Present',
        'Focused on Advanced Database Systems (ADS 123), Software Engineering, relational data modeling, SQL query optimization, and quality-focused software development lifecycles.',
        'education',
        2
    UNION ALL
    SELECT
        'Senior High School Graduate',
        'Immaculate Conception Archdiocesan School (ICAS de Calarian)',
        'Graduated 2022',
        'Completed secondary education with foundational computer literacy and analytical problem-solving skills.',
        'education',
        3
) AS tmp
WHERE NOT EXISTS (SELECT 1 FROM `experiences` LIMIT 1);

INSERT INTO `projects` (`title`, `description`, `image_url`, `tags`, `github_url`, `demo_url`, `status`, `sort_order`)
SELECT * FROM (
    SELECT
        '[Sample] ADS 123 Relational Portfolio & CMS' AS title,
        'Normalized MySQL database schema and authenticated PHP REST API built for Advanced Database (ADS 123). Demonstrates 3NF tables, foreign key constraints, SQL views, and input validation. (Edit or replace this project anytime in Admin CMS.)' AS description,
        '' AS image_url,
        'MySQL, PHP, REST API, QA Testing' AS tags,
        '' AS github_url,
        '' AS demo_url,
        'published' AS status,
        1 AS sort_order
    UNION ALL
    SELECT
        '[Sample] SE Team Project — QA Test Suite & Bug Log' AS title,
        'Structured test plan, boundary test cases, API endpoint checks via Postman, and regression checklist prepared during Software Engineering coursework. (Replace with your actual SE/school projects later.)' AS description,
        '' AS image_url,
        'Test Cases, Postman, Bug Tracking, UAT' AS tags,
        '' AS github_url,
        '' AS demo_url,
        'published' AS status,
        2 AS sort_order
) AS tmp
WHERE NOT EXISTS (SELECT 1 FROM `projects` LIMIT 1);
