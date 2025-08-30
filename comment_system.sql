-- Database
CREATE DATABASE IF NOT EXISTS comment_system;
USE comment_system;

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('User','Editor','Admin') DEFAULT 'User',
    api_token VARCHAR(255) DEFAULT NULL
);

CREATE TABLE IF NOT EXISTS posts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    content TEXT NOT NULL,
    createdAt TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS comments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    content TEXT NOT NULL,
    postId INT NOT NULL,
    userId INT NOT NULL,
    createdAt TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updatedAt TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (postId) REFERENCES posts(id) ON DELETE CASCADE,
    FOREIGN KEY (userId) REFERENCES users(id) ON DELETE CASCADE
);

INSERT INTO users (name,email,password,role) VALUES
('Regular User','user@test.com','$2y$10$CkQqz8K6BxZtQFXf3Qgm6uO4K6xP56KplX5VY5DqTdzDCL3k2h3uq','User'),
('Editor User','editor@test.com','$2y$10$CkQqz8K6BxZtQFXf3Qgm6uO4K6xP56KplX5VY5DqTdzDCL3k2h3uq','Editor'),
('Admin User','admin@test.com','$2y$10$CkQqz8K6BxZtQFXf3Qgm6uO4K6xP56KplX5VY5DqTdzDCL3k2h3uq','Admin');

INSERT INTO posts (title, content) VALUES
('Sample Post', 'This is a sample post for testing the comment system.');
