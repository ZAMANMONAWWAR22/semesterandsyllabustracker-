-- ============================================================
--  Semester & Syllabus Tracker — Database Schema
--  Engine: MySQL 8+  |  Charset: utf8mb4
-- ============================================================

CREATE DATABASE IF NOT EXISTS syllabus_tracker
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE syllabus_tracker;

-- -----------------------------------------------------------
--  1. USERS TABLE
-- -----------------------------------------------------------
CREATE TABLE IF NOT EXISTS users (
  id          INT UNSIGNED     AUTO_INCREMENT PRIMARY KEY,
  name        VARCHAR(120)     NOT NULL,
  email       VARCHAR(180)     NOT NULL UNIQUE,
  password    VARCHAR(255)     NOT NULL,          -- bcrypt hash
  role        ENUM('student','professor') NOT NULL DEFAULT 'student',
  semester    TINYINT UNSIGNED NULL,              -- NULL for professors
  avatar_url  VARCHAR(500)     NULL,
  created_at  TIMESTAMP        DEFAULT CURRENT_TIMESTAMP,
  updated_at  TIMESTAMP        DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- -----------------------------------------------------------
--  2. SUBJECTS TABLE
-- -----------------------------------------------------------
CREATE TABLE IF NOT EXISTS subjects (
  id            INT UNSIGNED   AUTO_INCREMENT PRIMARY KEY,
  professor_id  INT UNSIGNED   NOT NULL,
  name          VARCHAR(180)   NOT NULL,
  code          VARCHAR(30)    NOT NULL,
  semester      TINYINT UNSIGNED NOT NULL,        -- 1‑8
  description   TEXT           NULL,
  credits       TINYINT        DEFAULT 3,
  created_at    TIMESTAMP      DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (professor_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- -----------------------------------------------------------
--  3. SYLLABUS TOPICS TABLE
-- -----------------------------------------------------------
CREATE TABLE IF NOT EXISTS syllabus_topics (
  id          INT UNSIGNED   AUTO_INCREMENT PRIMARY KEY,
  subject_id  INT UNSIGNED   NOT NULL,
  unit_no     TINYINT        NOT NULL DEFAULT 1,  -- Unit 1, 2 …
  unit_name   VARCHAR(120)   NOT NULL,
  topic       VARCHAR(300)   NOT NULL,
  sort_order  SMALLINT       DEFAULT 0,
  created_at  TIMESTAMP      DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (subject_id) REFERENCES subjects(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- -----------------------------------------------------------
--  4. STUDENT PROGRESS TABLE
-- -----------------------------------------------------------
CREATE TABLE IF NOT EXISTS student_progress (
  id          INT UNSIGNED   AUTO_INCREMENT PRIMARY KEY,
  student_id  INT UNSIGNED   NOT NULL,
  topic_id    INT UNSIGNED   NOT NULL,
  is_done     TINYINT(1)     DEFAULT 0,
  done_at     TIMESTAMP      NULL,
  UNIQUE KEY uq_student_topic (student_id, topic_id),
  FOREIGN KEY (student_id) REFERENCES users(id) ON DELETE CASCADE,
  FOREIGN KEY (topic_id)   REFERENCES syllabus_topics(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- -----------------------------------------------------------
--  5. ANNOUNCEMENTS TABLE
-- -----------------------------------------------------------
CREATE TABLE IF NOT EXISTS announcements (
  id            INT UNSIGNED   AUTO_INCREMENT PRIMARY KEY,
  professor_id  INT UNSIGNED   NOT NULL,
  subject_id    INT UNSIGNED   NULL,              -- NULL = global
  title         VARCHAR(250)   NOT NULL,
  body          TEXT           NOT NULL,
  created_at    TIMESTAMP      DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (professor_id) REFERENCES users(id) ON DELETE CASCADE,
  FOREIGN KEY (subject_id)   REFERENCES subjects(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- -----------------------------------------------------------
--  SEED DATA — Demo professor + student
-- -----------------------------------------------------------
INSERT INTO users (name, email, password, role, semester) VALUES
  ('Dr. Arjun Sharma', 'prof@demo.com',
   '$2y$12$demoHashProfessor111111111111111111111111111111111111111u',
   'professor', NULL),
  ('Priya Gupta', 'student@demo.com',
   '$2y$12$demoHashStudent1111111111111111111111111111111111111111u',
   'student', 3);

-- NOTE: Replace the password hashes with real bcrypt hashes using:
--   password_hash('your_password', PASSWORD_BCRYPT)
