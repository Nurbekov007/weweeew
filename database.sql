-- Creative Studio "Paint It Easy" database (MySQL 8 / MariaDB)
CREATE DATABASE IF NOT EXISTS creative_studio CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE creative_studio;

CREATE TABLE categories (
  id TINYINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(60) NOT NULL UNIQUE
) ENGINE=InnoDB;

CREATE TABLE workshops (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  category_id TINYINT UNSIGNED NOT NULL,
  title VARCHAR(120) NOT NULL,
  description TEXT NOT NULL,
  price DECIMAL(8,2) NOT NULL,
  duration_min SMALLINT UNSIGNED NOT NULL,
  level ENUM('Beginner','Intermediate','All levels') NOT NULL DEFAULT 'All levels',
  max_seats TINYINT UNSIGNED NOT NULL DEFAULT 12,
  FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE RESTRICT
) ENGINE=InnoDB;

CREATE TABLE sessions (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  workshop_id INT UNSIGNED NOT NULL,
  starts_at DATETIME NOT NULL,
  seats_left TINYINT UNSIGNED NOT NULL,
  FOREIGN KEY (workshop_id) REFERENCES workshops(id) ON DELETE CASCADE,
  INDEX idx_start (starts_at)
) ENGINE=InnoDB;

CREATE TABLE guests (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  full_name VARCHAR(100) NOT NULL,
  email VARCHAR(120) NOT NULL UNIQUE,
  phone VARCHAR(30) NULL,
  age_group ENUM('Under 12','12-17','18+') NOT NULL DEFAULT '18+',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE registrations (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  guest_id INT UNSIGNED NOT NULL,
  session_id INT UNSIGNED NOT NULL,
  participants TINYINT UNSIGNED NOT NULL DEFAULT 1,
  comment VARCHAR(500) NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (guest_id) REFERENCES guests(id) ON DELETE CASCADE,
  FOREIGN KEY (session_id) REFERENCES sessions(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE feedback_messages (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  email VARCHAR(120) NOT NULL,
  subject VARCHAR(150) NOT NULL,
  message TEXT NOT NULL,
  is_read TINYINT(1) NOT NULL DEFAULT 0,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

INSERT INTO categories(name) VALUES ('Painting'),('Ceramics'),('Crafts'),('Kids');
INSERT INTO workshops(category_id,title,description,price,duration_min,level,max_seats) VALUES
(1,'Paint your pet','Bring a photo of your pet and paint a portrait on canvas with step-by-step guidance.',45.00,150,'All levels',12),
(1,'Neon night painting','Paint a glowing flamingo under UV light with music and snacks.',39.00,120,'Beginner',14),
(2,'Make your own plant pot','Hand-build a speckled plant pot from clay and glaze it in your colours.',55.00,180,'All levels',8),
(2,'Pasta bowls on the wheel','Four weekly sessions on the potter''s wheel. Take home a set of bowls.',120.00,150,'Intermediate',6),
(3,'Tote bag and mug painting','Decorate a canvas bag and a ceramic mug with your own design.',32.00,90,'Beginner',15),
(4,'Little artists Saturday','Colourful creative play for ages 6-11 with all materials included.',25.00,90,'All levels',10);
INSERT INTO sessions(workshop_id,starts_at,seats_left) VALUES
(1,'2027-01-10 15:00:00',12),(2,'2027-01-15 19:00:00',14),(3,'2027-01-17 11:00:00',8),
(4,'2027-01-20 18:00:00',6),(5,'2027-01-24 14:00:00',15),(6,'2027-01-25 11:00:00',10);
