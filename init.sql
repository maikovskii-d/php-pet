CREATE SEQUENCE users_id_seq START WITH 1 INCREMENT BY 1;

CREATE TABLE Users (
  id VARCHAR(20) PRIMARY KEY DEFAULT (nextval('users_id_seq')::VARCHAR),
  name VARCHAR(50) NOT NULL UNIQUE,
  password VARCHAR(100) NOT NULL,
  role VARCHAR(100),
  created TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO Users (name, password, role) VALUES
  ('admin', 'admin', 'admin'),
  ('Some_user', '1234', 'customer');

CREATE SEQUENCE posts_id_seq START WITH 1 INCREMENT BY 1;

CREATE TABLE Posts (
  id VARCHAR(20) PRIMARY KEY DEFAULT (nextval('posts_id_seq')::VARCHAR),
  user_id VARCHAR(20) REFERENCES Users(id) ON DELETE CASCADE,
  title VARCHAR(100) NOT NULL,
  content TEXT NOT NULL,
  created TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated TIMESTAMP DEFAULT NULL
);

INSERT INTO Posts (user_id, title, content, created, updated) VALUES
  ('1', 'Some title', 'lorem ipsum dolor', '2026-01-01 12:26:37', NULL),
  ('2', 'Some title updated', 'lorem ipsum dolor lorem ipsum dolor lorem ipsum dolor lorem ipsum dolor', '2026-02-01 15:36:37', '2026-03-04 15:47:37'),
  ('2', 'Some title updated', 'lorem ipsum dolor lorem ipsum dolor lorem ipsum dolor lorem ipsum dolor', '2026-03-01 15:36:37', NULL);
