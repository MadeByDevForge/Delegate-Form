-- Demo usernames: alex, sam. Password for both: Momentum2026!

CREATE DATABASE IF NOT EXISTS momentum
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE momentum;

-- 1. Users: the pre-populated delegate accounts.
CREATE TABLE users (
  user_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL
) ENGINE=InnoDB;

-- 2. Events: names, descriptions and maximum attendance.
CREATE TABLE events (
  event_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  event_name VARCHAR(100) NOT NULL,
  description VARCHAR(255) NOT NULL,
  capacity INT UNSIGNED NOT NULL,
  CONSTRAINT positive_capacity CHECK (capacity > 0)
) ENGINE=InnoDB;

-- 3. Bookings: links a user to an event.
CREATE TABLE bookings (
  booking_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  user_id INT UNSIGNED NOT NULL,
  event_id INT UNSIGNED NOT NULL,
  CONSTRAINT one_booking_per_event UNIQUE (user_id, event_id),
  CONSTRAINT booking_user FOREIGN KEY (user_id) REFERENCES users(user_id),
  CONSTRAINT booking_event FOREIGN KEY (event_id) REFERENCES events(event_id)
) ENGINE=InnoDB;

-- 4. Add two fictional demo accounts.
INSERT INTO users (username, password_hash) VALUES
  ('alex', '$2y$12$L61mC9j9NvXqtAEEremKx.snRidRxnKjycSHUoGoIkDRkx2s/JEbG'),
  ('sam', '$2y$12$L61mC9j9NvXqtAEEremKx.snRidRxnKjycSHUoGoIkDRkx2s/JEbG');

-- 5. Add exactly five events.
INSERT INTO events (event_name, description, capacity) VALUES
  ('The Future of Connectivity',
   'A talk about next-generation telecommunications networks.', 30),
  ('Customer Connections',
   'A discussion about improving customer experiences and building trust.', 20),
  ('Innovation in Action',
   'A workshop exploring AI and connected technologies.', 15),
  ('Building Resilient Networks',
   'A panel discussion about network reliability and security.', 25),
  ('Networking Reception',
   'An opportunity to meet other delegates and share ideas.', 40);

