-- =====================================================================
--  library_db — Δημοτική Βιβλιοθήκη «Πολυμάθεια»
--  CN5006 Web & Mobile Applications Development — Coursework Part A
--
--  Full schema for the whole application (Part A + Part B):
--    roles, users, books, reservations, loans
--  Target: MariaDB 10.4+ / MySQL 8.0+ (XAMPP)
--
--  Import: phpMyAdmin → Import → library_db.sql
--      or: mysql -u root < library_db.sql
-- =====================================================================

SET NAMES utf8mb4;
SET time_zone = '+02:00';
SET FOREIGN_KEY_CHECKS = 0;

DROP DATABASE IF EXISTS library_db;
CREATE DATABASE library_db
  DEFAULT CHARACTER SET utf8mb4
  DEFAULT COLLATE utf8mb4_unicode_ci;
USE library_db;

-- ---------------------------------------------------------------------
--  roles — the two application roles (RBAC)
-- ---------------------------------------------------------------------
CREATE TABLE roles (
  role_id   TINYINT UNSIGNED NOT NULL,
  role_name VARCHAR(20)      NOT NULL,
  label     VARCHAR(50)      NOT NULL,
  PRIMARY KEY (role_id),
  UNIQUE KEY uq_roles_name (role_name)
) ENGINE=InnoDB;

-- ---------------------------------------------------------------------
--  users — every account; passwords are stored only as hashes
-- ---------------------------------------------------------------------
CREATE TABLE users (
  user_id       INT UNSIGNED     NOT NULL AUTO_INCREMENT,
  username      VARCHAR(30)      NOT NULL,
  email         VARCHAR(255)     NOT NULL,
  password_hash VARCHAR(255)     NOT NULL,
  role_id       TINYINT UNSIGNED NOT NULL,
  created_at    DATETIME         NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (user_id),
  UNIQUE KEY uq_users_username (username),
  UNIQUE KEY uq_users_email (email),
  KEY idx_users_role (role_id),
  CONSTRAINT fk_users_role FOREIGN KEY (role_id)
    REFERENCES roles (role_id) ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB;

-- ---------------------------------------------------------------------
--  books — one row = one physical copy (ISBN may repeat across copies)
-- ---------------------------------------------------------------------
CREATE TABLE books (
  book_id      INT UNSIGNED      NOT NULL AUTO_INCREMENT,
  isbn         VARCHAR(17)       NOT NULL,
  title        VARCHAR(255)      NOT NULL,
  author       VARCHAR(255)      NOT NULL,
  publisher    VARCHAR(255)      NULL,
  publish_year SMALLINT UNSIGNED NULL,
  category     VARCHAR(100)      NULL,
  shelf_code   VARCHAR(20)       NULL,
  added_at     DATETIME          NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (book_id),
  KEY idx_books_isbn (isbn),
  KEY idx_books_title (title),
  KEY idx_books_author (author)
) ENGINE=InnoDB;

-- ---------------------------------------------------------------------
--  reservations — a member reserves a specific copy
--  active_flag = 1 only while status = 'active', NULL otherwise, so the
--  UNIQUE key allows at most ONE active reservation per copy while
--  keeping the full history of finished ones.
-- ---------------------------------------------------------------------
CREATE TABLE reservations (
  reservation_id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  book_id        INT UNSIGNED NOT NULL,
  user_id        INT UNSIGNED NOT NULL,
  reserved_at    DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  expires_at     DATETIME     NOT NULL,
  status         ENUM('active','fulfilled','cancelled','expired') NOT NULL DEFAULT 'active',
  active_flag    TINYINT AS (IF(status = 'active', 1, NULL)) STORED,
  PRIMARY KEY (reservation_id),
  UNIQUE KEY uq_reservations_one_active (book_id, active_flag),
  KEY idx_reservations_user (user_id),
  CONSTRAINT fk_reservations_book FOREIGN KEY (book_id)
    REFERENCES books (book_id) ON UPDATE CASCADE ON DELETE RESTRICT,
  CONSTRAINT fk_reservations_user FOREIGN KEY (user_id)
    REFERENCES users (user_id) ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB;

-- ---------------------------------------------------------------------
--  loans — a copy lent to a member (optionally from a reservation)
--  Same active_flag technique: max ONE active loan per copy.
-- ---------------------------------------------------------------------
CREATE TABLE loans (
  loan_id        INT UNSIGNED NOT NULL AUTO_INCREMENT,
  book_id        INT UNSIGNED NOT NULL,
  user_id        INT UNSIGNED NOT NULL,
  reservation_id INT UNSIGNED NULL,
  loan_date      DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  due_date       DATE         NOT NULL,
  return_date    DATETIME     NULL,
  status         ENUM('active','returned') NOT NULL DEFAULT 'active',
  active_flag    TINYINT AS (IF(status = 'active', 1, NULL)) STORED,
  PRIMARY KEY (loan_id),
  UNIQUE KEY uq_loans_one_active (book_id, active_flag),
  UNIQUE KEY uq_loans_reservation (reservation_id),
  KEY idx_loans_user (user_id),
  CONSTRAINT fk_loans_book FOREIGN KEY (book_id)
    REFERENCES books (book_id) ON UPDATE CASCADE ON DELETE RESTRICT,
  CONSTRAINT fk_loans_user FOREIGN KEY (user_id)
    REFERENCES users (user_id) ON UPDATE CASCADE ON DELETE RESTRICT,
  CONSTRAINT fk_loans_reservation FOREIGN KEY (reservation_id)
    REFERENCES reservations (reservation_id) ON UPDATE CASCADE ON DELETE SET NULL
) ENGINE=InnoDB;

-- ---------------------------------------------------------------------
--  v_book_availability — a copy is available only when it has
--  neither an active reservation nor an active loan.
-- ---------------------------------------------------------------------
CREATE VIEW v_book_availability AS
SELECT b.book_id,
       b.isbn,
       b.title,
       b.author,
       b.category,
       b.shelf_code,
       CASE
         WHEN EXISTS (SELECT 1 FROM loans l
                       WHERE l.book_id = b.book_id AND l.status = 'active') THEN 'on_loan'
         WHEN EXISTS (SELECT 1 FROM reservations r
                       WHERE r.book_id = b.book_id AND r.status = 'active') THEN 'reserved'
         ELSE 'available'
       END AS availability
FROM books b;

-- =====================================================================
--  Seed data
-- =====================================================================
INSERT INTO roles (role_id, role_name, label) VALUES
  (1, 'member',    'Μέλος'),
  (2, 'librarian', 'Βιβλιοθηκονόμος');

-- Demo accounts — password for both: Demo2026!
INSERT INTO users (user_id, username, email, password_hash, role_id) VALUES
  (1, 'demo_member',    'member@polymatheia.gr',    '$2y$10$M3nDAksiysfPNpJJ/bSsIu3hb/xrrCnXFSxVv2l7M/0Q3uFf.jLQu', 1),
  (2, 'demo_librarian', 'librarian@polymatheia.gr', '$2y$10$c9eziACbmGCeVRzaFbgjT.CZeSslvPv6FqzVrUxxzJJI/osRGX2Nq', 2);

INSERT INTO books (book_id, isbn, title, author, publisher, publish_year, category, shelf_code) VALUES
  (1,  '978-960-03-4280-5', 'Ο Μικρός Πρίγκιπας',          'Antoine de Saint-Exupéry', 'Πατάκης',   2015, 'Παιδικά',     'PA-01'),
  (2,  '978-960-03-4280-5', 'Ο Μικρός Πρίγκιπας',          'Antoine de Saint-Exupéry', 'Πατάκης',   2015, 'Παιδικά',     'PA-01'),
  (3,  '978-960-16-0812-4', 'Βίος και Πολιτεία του Αλέξη Ζορμπά', 'Νίκος Καζαντζάκης', 'Καζαντζάκη', 2018, 'Λογοτεχνία', 'LO-12'),
  (4,  '978-960-04-3876-8', 'Η Φόνισσα',                    'Αλέξανδρος Παπαδιαμάντης', 'Εστία',     2010, 'Λογοτεχνία',  'LO-07'),
  (5,  '978-0-262-03384-8', 'Introduction to Algorithms',   'Cormen, Leiserson, Rivest, Stein', 'MIT Press', 2009, 'Πληροφορική', 'PL-03'),
  (6,  '978-0-13-235088-4', 'Clean Code',                   'Robert C. Martin',         'Prentice Hall', 2008, 'Πληροφορική', 'PL-05'),
  (7,  '978-1-4919-1866-1', 'Learning PHP, MySQL & JavaScript', 'Robin Nixon',          'O''Reilly', 2021, 'Πληροφορική', 'PL-08'),
  (8,  '978-960-7948-12-8', 'Ιστορία του Νέου Ελληνισμού',  'Απόστολος Βακαλόπουλος',   'Βάνιας',    2001, 'Ιστορία',     'IS-02'),
  (9,  '978-0-14-143951-8', 'Pride and Prejudice',          'Jane Austen',              'Penguin',   2003, 'Λογοτεχνία',  'LO-21'),
  (10, '978-0-452-28423-4', '1984',                         'George Orwell',            'Plume',     2003, 'Λογοτεχνία',  'LO-15'),
  (11, '978-0-452-28423-4', '1984',                         'George Orwell',            'Plume',     2003, 'Λογοτεχνία',  'LO-15'),
  (12, '978-960-453-551-1', 'Οδύσσεια',                     'Όμηρος',                   'Κάκτος',    1994, 'Κλασικά',     'KL-01');

-- Sample history so the Part B screens have something to show
INSERT INTO reservations (reservation_id, book_id, user_id, reserved_at, expires_at, status) VALUES
  (1, 3, 1, '2026-11-20 10:00:00', '2026-11-23 10:00:00', 'fulfilled'),
  (2, 9, 1, '2026-12-01 12:30:00', '2026-12-04 12:30:00', 'expired');

INSERT INTO loans (loan_id, book_id, user_id, reservation_id, loan_date, due_date, return_date, status) VALUES
  (1, 3, 1, 1, '2026-11-21 11:00:00', '2026-12-05', '2026-12-03 17:20:00', 'returned');

SET FOREIGN_KEY_CHECKS = 1;
