-- Hall of Books: database schema
-- Running this file wipes and recreates every table, so use it for development only.

CREATE DATABASE IF NOT EXISTS hallofbooks
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE hallofbooks;

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

DROP TABLE IF EXISTS activity_log;
DROP TABLE IF EXISTS loans;
DROP TABLE IF EXISTS students;
DROP TABLE IF EXISTS books;
DROP TABLE IF EXISTS halls;
DROP TABLE IF EXISTS users;

SET FOREIGN_KEY_CHECKS = 1;

-- People who log in to the system (librarians and read-only viewers)
CREATE TABLE users (
  id            INT UNSIGNED NOT NULL AUTO_INCREMENT,
  name          VARCHAR(100) NOT NULL,
  email         VARCHAR(150) NOT NULL,
  password_hash VARCHAR(255) NOT NULL,
  role          ENUM('admin', 'viewer') NOT NULL DEFAULT 'viewer',
  created_at    TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_users_email (email)
) ENGINE=InnoDB;

-- A hall is a themed section of the library, like Fiction or Science
CREATE TABLE halls (
  id          INT UNSIGNED NOT NULL AUTO_INCREMENT,
  code        VARCHAR(4) NOT NULL,
  name        VARCHAR(80) NOT NULL,
  description VARCHAR(255) DEFAULT NULL,
  shelf_count TINYINT UNSIGNED NOT NULL DEFAULT 8,
  PRIMARY KEY (id),
  UNIQUE KEY uq_halls_code (code)
) ENGINE=InnoDB;

CREATE TABLE books (
  id               INT UNSIGNED NOT NULL AUTO_INCREMENT,
  isbn             VARCHAR(13) DEFAULT NULL,
  title            VARCHAR(200) NOT NULL,
  author           VARCHAR(150) NOT NULL,
  publisher        VARCHAR(120) DEFAULT NULL,
  published_year   SMALLINT UNSIGNED DEFAULT NULL,
  hall_id          INT UNSIGNED NOT NULL,
  shelf_code       VARCHAR(10) NOT NULL,
  copies_total     TINYINT UNSIGNED NOT NULL DEFAULT 1,
  copies_available TINYINT UNSIGNED NOT NULL DEFAULT 1,
  cover_url        VARCHAR(255) DEFAULT NULL,
  description      TEXT DEFAULT NULL,
  created_at       TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_books_isbn (isbn),
  KEY idx_books_title (title),
  KEY idx_books_author (author),
  KEY idx_books_hall (hall_id),
  CONSTRAINT fk_books_hall FOREIGN KEY (hall_id) REFERENCES halls (id),
  CONSTRAINT chk_books_copies CHECK (copies_available <= copies_total)
) ENGINE=InnoDB;

-- Library members. card_no is what gets printed on the reader card and its QR code
CREATE TABLE students (
  id         INT UNSIGNED NOT NULL AUTO_INCREMENT,
  card_no    VARCHAR(12) NOT NULL,
  name       VARCHAR(100) NOT NULL,
  email      VARCHAR(150) NOT NULL,
  phone      VARCHAR(15) DEFAULT NULL,
  department VARCHAR(60) DEFAULT NULL,
  joined_on  DATE NOT NULL,
  status     ENUM('active', 'suspended') NOT NULL DEFAULT 'active',
  PRIMARY KEY (id),
  UNIQUE KEY uq_students_card (card_no),
  UNIQUE KEY uq_students_email (email)
) ENGINE=InnoDB;

-- One row per borrowing. returned_on stays NULL while the book is still out
CREATE TABLE loans (
  id          INT UNSIGNED NOT NULL AUTO_INCREMENT,
  book_id     INT UNSIGNED NOT NULL,
  student_id  INT UNSIGNED NOT NULL,
  issued_by   INT UNSIGNED NOT NULL,
  issued_on   DATE NOT NULL,
  due_on      DATE NOT NULL,
  returned_on DATE DEFAULT NULL,
  fine_amount DECIMAL(8,2) NOT NULL DEFAULT 0.00,
  PRIMARY KEY (id),
  KEY idx_loans_student (student_id),
  KEY idx_loans_book (book_id),
  KEY idx_loans_due (due_on, returned_on),
  CONSTRAINT fk_loans_book    FOREIGN KEY (book_id)    REFERENCES books (id),
  CONSTRAINT fk_loans_student FOREIGN KEY (student_id) REFERENCES students (id),
  CONSTRAINT fk_loans_user    FOREIGN KEY (issued_by)  REFERENCES users (id)
) ENGINE=InnoDB;

-- The ledger: a record of who did what, shown on the activity page
CREATE TABLE activity_log (
  id         INT UNSIGNED NOT NULL AUTO_INCREMENT,
  user_id    INT UNSIGNED DEFAULT NULL,
  action     VARCHAR(40) NOT NULL,
  entity     VARCHAR(30) NOT NULL,
  entity_id  INT UNSIGNED DEFAULT NULL,
  details    VARCHAR(255) DEFAULT NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY idx_log_created (created_at),
  CONSTRAINT fk_log_user FOREIGN KEY (user_id) REFERENCES users (id) ON DELETE SET NULL
) ENGINE=InnoDB;