CREATE TABLE books (
  id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(200) NOT NULL,
  author VARCHAR(200) NOT NULL
);

INSERT INTO books (title, author) VALUES
('Clean Code', 'Robert C. Martin'),
('Laskar Pelangi', 'Andrea Hirata');
