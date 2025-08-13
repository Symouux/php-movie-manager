-- Create Database
CREATE DATABASE movie_review CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE movie_review;

-- Table: users
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('user', 'admin') DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Table: movies
CREATE TABLE movies (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(150) NOT NULL,
    description TEXT,
    release_year INT NOT NULL,
    genre VARCHAR(50),
    poster VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Table: reviews
CREATE TABLE reviews (
    id INT AUTO_INCREMENT PRIMARY KEY,
    movie_id INT NOT NULL,
    user_id INT NOT NULL,
    rating INT CHECK (rating >= 1 AND rating <= 5),
    comment TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (movie_id) REFERENCES movies(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Insert default admin user (password = admin123)
INSERT INTO users (name, email, password, role) 
VALUES ('Admin', 'admin@example.com', 
        '$2y$10$7aKkMZy1JXxAsoEjYwC5beHZnFZ7uDLZCbPjFl1V5CnXjS9S.MH5K', 
        'admin');

ALTER TABLE movies ADD COLUMN rating DECIMAL(3,1) DEFAULT 0;
