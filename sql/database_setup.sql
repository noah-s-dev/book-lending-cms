-- Book Lending Log CMS Database Setup
-- This file creates the necessary database structure for the Book Lending Log application

-- Create database
CREATE DATABASE IF NOT EXISTS book_lending_cms;
USE book_lending_cms;

-- Create users table
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    first_name VARCHAR(50) NOT NULL,
    last_name VARCHAR(50) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Create lending_records table
CREATE TABLE IF NOT EXISTS lending_records (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    book_title VARCHAR(255) NOT NULL,
    book_author VARCHAR(255),
    book_isbn VARCHAR(20),
    borrower_name VARCHAR(100) NOT NULL,
    borrower_email VARCHAR(100),
    borrower_phone VARCHAR(20),
    lend_date DATE NOT NULL,
    due_date DATE NOT NULL,
    return_date DATE NULL,
    status ENUM('pending', 'returned', 'overdue') DEFAULT 'pending',
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Create indexes for better performance
CREATE INDEX idx_user_id ON lending_records(user_id);
CREATE INDEX idx_status ON lending_records(status);
CREATE INDEX idx_due_date ON lending_records(due_date);
CREATE INDEX idx_book_title ON lending_records(book_title);
CREATE INDEX idx_borrower_name ON lending_records(borrower_name);

-- Create a view for overdue books (automatically updates status)
CREATE VIEW overdue_books AS
SELECT 
    lr.*,
    DATEDIFF(CURDATE(), lr.due_date) as days_overdue
FROM lending_records lr
WHERE lr.status = 'pending' AND lr.due_date < CURDATE();

-- Insert sample users with proper password hashes
-- Admin User (password: admin123)
INSERT INTO users (username, email, password_hash, first_name, last_name) VALUES
('admin', 'admin@example.com', '$2y$10$rQGWUbjBTvIx51TClupS6.7HDCshVcjEwbUaGnrY5jc0J1CBggGma', 'Admin', 'User');

-- Regular User (password: user123)
INSERT INTO users (username, email, password_hash, first_name, last_name) VALUES
('regular', 'regular@example.com', '$2y$10$KervaePJkskgV.PHdI.B/OWTJHS3qOVdO08M8tFGKPznPIOk5vU9e', 'Regular', 'User');

-- Test User (password: test123)
INSERT INTO users (username, email, password_hash, first_name, last_name) VALUES
('test', 'test@example.com', '$2y$10$7joWS5svD4xdN1VY6qr1JOuShH.4RV4loFyK1X5d1jwFJh2Kuz7dO', 'Test', 'User');

-- Insert sample lending records
INSERT INTO lending_records (user_id, book_title, book_author, book_isbn, borrower_name, borrower_email, borrower_phone, lend_date, due_date, status, notes) VALUES
(1, 'The Great Gatsby', 'F. Scott Fitzgerald', '9780743273565', 'John Smith', 'john.smith@email.com', '555-0123', '2024-01-15', '2024-02-15', 'returned', 'Returned in good condition'),
(1, 'To Kill a Mockingbird', 'Harper Lee', '9780061120084', 'Jane Doe', 'jane.doe@email.com', '555-0456', '2024-02-01', '2024-03-01', 'pending', 'First time borrower'),
(1, '1984', 'George Orwell', '9780451524935', 'Bob Johnson', 'bob.johnson@email.com', '555-0789', '2024-01-20', '2024-02-05', 'overdue', 'Book is 3 days overdue'),
(1, 'Pride and Prejudice', 'Jane Austen', '9780141439518', 'Alice Brown', 'alice.brown@email.com', '555-0321', '2024-02-10', '2024-03-10', 'pending', 'Requested extension');

-- Update return date for returned book
UPDATE lending_records SET return_date = '2024-02-14' WHERE id = 1;

