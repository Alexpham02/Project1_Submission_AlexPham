/* =============================================================
   schema.sql - Library API - Alex Pham
   Uses block comments because other way messed up how it ran, preset with login and books
   ============================================================= */

CREATE TABLE IF NOT EXISTS users (
  id INT AUTO_INCREMENT PRIMARY KEY,                  /* unique id per user */
  email VARCHAR(255) NOT NULL UNIQUE,                 /* login email (unique) */
  pass_hash VARCHAR(255) NOT NULL,                    /* password hash (bcrypt) */
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS books (
  id INT AUTO_INCREMENT PRIMARY KEY,                  /* unique book id */
  title VARCHAR(255) NOT NULL,                        /* book title */
  author VARCHAR(255) NOT NULL,                       /* author name */
  category VARCHAR(100) NOT NULL,                     /* genre/category */
  price DECIMAL(10,2) NOT NULL DEFAULT 0,             /* price if the book */
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS borrows (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,                               /* the ID of the user who borrowed the book */
  book_id INT NOT NULL,                               /* the ID of the book that was borrowed */
  borrowed_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP, /* when the book was borrowed */
  CONSTRAINT fk_borrows_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
  CONSTRAINT fk_borrows_book FOREIGN KEY (book_id) REFERENCES books(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

/* preset login bcrypt hash to Library123!
   Email:    phama2@mymail.nku.edu
   Password: Library123!  */
INSERT INTO users(email, pass_hash)
SELECT * FROM (
  SELECT 'phama2@mymail.nku.edu' AS email,
         '$2b$10$eZ5kgj6IbvWx2OT17uemiO5kNYuTkkuiR.FR0VEi9iP9pIuOk1uDa' AS pass_hash
) AS tmp
WHERE NOT EXISTS (SELECT 1 FROM users WHERE email='phama2@mymail.nku.edu')
LIMIT 1;

/* preset books */
INSERT INTO books(title,author,category,price) VALUES
('Harry Potter and the Sorcerer''s Stone','J.K. Rowling','Fantasy',9.99),
('To Kill a Mockingbird','Harper Lee','Fiction',7.50),
('The Great Gatsby','F. Scott Fitzgerald','Classic',10.00);
