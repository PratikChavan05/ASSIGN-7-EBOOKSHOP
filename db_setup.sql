CREATE DATABASE IF NOT EXISTS ebookshop;

USE ebookshop;

-- Drop existing table if it exists
DROP TABLE IF EXISTS books;

-- Create books table
CREATE TABLE books (
    book_id INT AUTO_INCREMENT PRIMARY KEY,
    book_title VARCHAR(200) NOT NULL,
    book_author VARCHAR(150) NOT NULL,
    book_price DECIMAL(10, 2) NOT NULL,
    quantity INT NOT NULL DEFAULT 0
);

-- Insert sample seed data
INSERT INTO
    books (
        book_title,
        book_author,
        book_price,
        quantity
    )
VALUES (
        'The Great Gatsby',
        'F. Scott Fitzgerald',
        10.99,
        15
    ),
    (
        'To Kill a Mockingbird',
        'Harper Lee',
        12.50,
        20
    ),
    (
        '1984',
        'George Orwell',
        9.99,
        25
    ),
    (
        'Pride and Prejudice',
        'Jane Austen',
        11.00,
        18
    ),
    (
        'The Catcher in the Rye',
        'J.D. Salinger',
        8.75,
        10
    );