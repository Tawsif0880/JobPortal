-- Job Portal Database Schema
-- Run on a fresh database: CREATE DATABASE job_portal CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

SET FOREIGN_KEY_CHECKS = 0;

DROP TABLE IF EXISTS complaints;
DROP TABLE IF EXISTS messages;
DROP TABLE IF EXISTS recruiter_outreach;
DROP TABLE IF EXISTS job_alerts;
DROP TABLE IF EXISTS saved_jobs;
DROP TABLE IF EXISTS applications;
DROP TABLE IF EXISTS jobs;
DROP TABLE IF EXISTS categories;
DROP TABLE IF EXISTS recruiter_clients;
DROP TABLE IF EXISTS recruiter_profiles;
DROP TABLE IF EXISTS employer_profiles;
DROP TABLE IF EXISTS seeker_profiles;
DROP TABLE IF EXISTS users;

SET FOREIGN_KEY_CHECKS = 1;

-- USERS
CREATE TABLE users (
  id            INT AUTO_INCREMENT PRIMARY KEY,
  name          VARCHAR(100)  NOT NULL,
  email         VARCHAR(150)  NOT NULL UNIQUE,
  password_hash VARCHAR(255)  NOT NULL,
  phone         VARCHAR(20),
  role          ENUM('seeker','employer','recruiter','admin') NOT NULL,
  profile_pic   VARCHAR(255),
  is_active     TINYINT(1)    DEFAULT 1,
  is_verified   TINYINT(1)    DEFAULT 0,
  created_at    TIMESTAMP     DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- SEEKER PROFILE
CREATE TABLE seeker_profiles (
  id                 INT AUTO_INCREMENT PRIMARY KEY,
  user_id            INT NOT NULL,
  headline           VARCHAR(200),
  summary            TEXT,
  skills             TEXT,
  years_experience   INT,
  education_level    VARCHAR(100),
  current_salary     DECIMAL(12,2),
  expected_salary    DECIMAL(12,2),
  preferred_location VARCHAR(150),
  resume_path        VARCHAR(255),
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- EMPLOYER PROFILE
CREATE TABLE employer_profiles (
  id           INT AUTO_INCREMENT PRIMARY KEY,
  user_id      INT NOT NULL,
  company_name VARCHAR(150),
  industry     VARCHAR(100),
  company_size VARCHAR(50),
  description  TEXT,
  website      VARCHAR(255),
  address      TEXT,
  logo_path    VARCHAR(255),
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- RECRUITER PROFILE
CREATE TABLE recruiter_profiles (
  id             INT AUTO_INCREMENT PRIMARY KEY,
  user_id        INT NOT NULL,
  agency_name    VARCHAR(150),
  specialization VARCHAR(150),
  description    TEXT,
  website        VARCHAR(255),
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- RECRUITER CLIENT COMPANIES
CREATE TABLE recruiter_clients (
  id                    INT AUTO_INCREMENT PRIMARY KEY,
  recruiter_id          INT NOT NULL,
  employer_id           INT,
  company_name_override VARCHAR(150),
  added_at              TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (recruiter_id) REFERENCES users(id) ON DELETE CASCADE,
  FOREIGN KEY (employer_id)  REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- CATEGORIES
CREATE TABLE categories (
  id          INT AUTO_INCREMENT PRIMARY KEY,
  name        VARCHAR(100) NOT NULL,
  description TEXT
) ENGINE=InnoDB;

-- JOBS
CREATE TABLE jobs (
  id               INT AUTO_INCREMENT PRIMARY KEY,
  employer_id      INT,
  recruiter_id     INT,
  category_id      INT NOT NULL,
  title            VARCHAR(200) NOT NULL,
  description      TEXT,
  requirements     TEXT,
  benefits         TEXT,
  salary_min       DECIMAL(12,2),
  salary_max       DECIMAL(12,2),
  location         VARCHAR(150),
  job_type         ENUM('full-time','part-time','remote','contract'),
  experience_level ENUM('entry','mid','senior'),
  deadline         DATE,
  status           ENUM('active','closed','draft') DEFAULT 'draft',
  is_featured      TINYINT(1) DEFAULT 0,
  created_at       TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (employer_id)  REFERENCES users(id) ON DELETE CASCADE,
  FOREIGN KEY (recruiter_id) REFERENCES users(id) ON DELETE SET NULL,
  FOREIGN KEY (category_id)  REFERENCES categories(id)
) ENGINE=InnoDB;

-- APPLICATIONS
CREATE TABLE applications (
  id           INT AUTO_INCREMENT PRIMARY KEY,
  job_id       INT NOT NULL,
  seeker_id    INT NOT NULL,
  recruiter_id INT,
  cover_letter TEXT,
  resume_path  VARCHAR(255),
  status       ENUM('submitted','reviewed','shortlisted','interview','rejected','withdrawn') DEFAULT 'submitted',
  applied_at   TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (job_id)       REFERENCES jobs(id) ON DELETE CASCADE,
  FOREIGN KEY (seeker_id)    REFERENCES users(id) ON DELETE CASCADE,
  FOREIGN KEY (recruiter_id) REFERENCES users(id) ON DELETE SET NULL,
  UNIQUE KEY uq_application (job_id, seeker_id)
) ENGINE=InnoDB;

-- SAVED JOBS
CREATE TABLE saved_jobs (
  id       INT AUTO_INCREMENT PRIMARY KEY,
  user_id  INT NOT NULL,
  job_id   INT NOT NULL,
  saved_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
  FOREIGN KEY (job_id)  REFERENCES jobs(id)  ON DELETE CASCADE,
  UNIQUE KEY uq_saved (user_id, job_id)
) ENGINE=InnoDB;

-- JOB ALERTS
CREATE TABLE job_alerts (
  id          INT AUTO_INCREMENT PRIMARY KEY,
  seeker_id   INT NOT NULL,
  keyword     VARCHAR(150),
  category_id INT,
  location    VARCHAR(150),
  job_type    ENUM('full-time','part-time','remote','contract'),
  created_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (seeker_id)   REFERENCES users(id) ON DELETE CASCADE,
  FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- RECRUITER OUTREACH
CREATE TABLE recruiter_outreach (
  id           INT AUTO_INCREMENT PRIMARY KEY,
  recruiter_id INT NOT NULL,
  seeker_id    INT NOT NULL,
  job_id       INT,
  message      TEXT,
  status       ENUM('sent','read','responded') DEFAULT 'sent',
  sent_at      TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (recruiter_id) REFERENCES users(id) ON DELETE CASCADE,
  FOREIGN KEY (seeker_id)    REFERENCES users(id) ON DELETE CASCADE,
  FOREIGN KEY (job_id)       REFERENCES jobs(id)  ON DELETE SET NULL
) ENGINE=InnoDB;

-- MESSAGES
CREATE TABLE messages (
  id             INT AUTO_INCREMENT PRIMARY KEY,
  sender_id      INT NOT NULL,
  recipient_id   INT NOT NULL,
  application_id INT,
  body           TEXT,
  sent_at        TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  is_read        TINYINT(1) DEFAULT 0,
  FOREIGN KEY (sender_id)      REFERENCES users(id) ON DELETE CASCADE,
  FOREIGN KEY (recipient_id)   REFERENCES users(id) ON DELETE CASCADE,
  FOREIGN KEY (application_id) REFERENCES applications(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- COMPLAINTS
CREATE TABLE complaints (
  id           INT AUTO_INCREMENT PRIMARY KEY,
  submitter_id INT NOT NULL,
  subject_id   INT NOT NULL,
  description  TEXT,
  status       ENUM('open','resolved') DEFAULT 'open',
  admin_note   TEXT,
  created_at   TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (submitter_id) REFERENCES users(id) ON DELETE CASCADE,
  FOREIGN KEY (subject_id)   REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;
