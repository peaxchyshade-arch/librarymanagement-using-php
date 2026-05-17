-- Create Database
CREATE DATABASE IF NOT EXISTS libra_vault;
USE libra_vault;

-- Users Table
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('user', 'admin') DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Books Table
CREATE TABLE IF NOT EXISTS books (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    author VARCHAR(255) NOT NULL,
    publisher VARCHAR(255),
    isbn VARCHAR(50),
    language VARCHAR(50),
    cover_image TEXT,
    summary TEXT,
    total_copies INT DEFAULT 1,
    available_copies INT DEFAULT 1,
    rating_avg DECIMAL(3,2) DEFAULT 0.00,
    borrow_count INT DEFAULT 0,
    is_featured BOOLEAN DEFAULT FALSE,
    is_new BOOLEAN DEFAULT FALSE,
    is_bestseller BOOLEAN DEFAULT FALSE,
    is_free BOOLEAN DEFAULT FALSE,
    price DECIMAL(10,2) DEFAULT 0.00,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Categories Table
CREATE TABLE IF NOT EXISTS categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) UNIQUE NOT NULL,
    icon VARCHAR(50),
    color_gradient VARCHAR(255)
);

-- Book Genres (Many-to-Many)
CREATE TABLE IF NOT EXISTS book_category_map (
    book_id INT,
    category_id INT,
    PRIMARY KEY (book_id, category_id),
    FOREIGN KEY (book_id) REFERENCES books(id) ON DELETE CASCADE,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE CASCADE
);

-- Reviews Table
CREATE TABLE IF NOT EXISTS reviews (
    id INT AUTO_INCREMENT PRIMARY KEY,
    book_id INT,
    user_name VARCHAR(255),
    rating INT,
    comment TEXT,
    date DATE,
    FOREIGN KEY (book_id) REFERENCES books(id) ON DELETE CASCADE
);

-- Events Table
CREATE TABLE IF NOT EXISTS events (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    description TEXT,
    date DATE,
    time VARCHAR(50),
    location VARCHAR(255),
    type ENUM('workshop', 'talk', 'session')
);

-- Newspapers Table
CREATE TABLE IF NOT EXISTS newspapers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    language VARCHAR(50),
    date DATE,
    logo TEXT
);

-- Truncate tables before seeding to avoid duplicates
SET FOREIGN_KEY_CHECKS = 0;
TRUNCATE TABLE book_category_map;
TRUNCATE TABLE books;
TRUNCATE TABLE categories;
SET FOREIGN_KEY_CHECKS = 1;

-- Seed Data (Books)
INSERT INTO books (id, title, author, publisher, isbn, language, cover_image, summary, total_copies, available_copies, rating_avg, borrow_count, is_featured, is_new, is_bestseller, is_free, price) VALUES
(1, 'The Great Gatsby', 'F. Scott Fitzgerald', 'Scribner', '978-0743273565', 'English', 'https://images.unsplash.com/photo-1544947950-fa07a98d237f?w=400&h=600&fit=crop', 'Set in the glittering world of Long Island\'s North Shore in 1922...', 5, 3, 4.5, 142, TRUE, FALSE, TRUE, TRUE, 0.00),
(2, 'To Kill a Mockingbird', 'Harper Lee', 'J.B. Lippincott', '978-0061120084', 'English', 'https://images.unsplash.com/photo-1512820790803-83ca734da794?w=400&h=600&fit=crop', 'Harper Lee\'s Pulitzer Prize-winning novel...', 4, 0, 4.8, 198, FALSE, FALSE, TRUE, TRUE, 0.00),
(3, '1984', 'George Orwell', 'Secker & Warburg', '978-0451524935', 'English', 'https://images.unsplash.com/photo-1543002588-bfa74002ed7e?w=400&h=600&fit=crop', 'Published in 1949, George Orwell\'s 1984 remains the most chilling...', 6, 2, 4.7, 175, TRUE, FALSE, TRUE, FALSE, 199.00),
(4, 'Dune', 'Frank Herbert', 'Chilton Books', '978-0441172719', 'English', 'https://images.unsplash.com/photo-1495446815901-a7297e633e8d?w=400&h=600&fit=crop', 'Frank Herbert\'s Dune is the best-selling science fiction novel...', 3, 1, 4.6, 156, FALSE, FALSE, TRUE, FALSE, 349.00),
(5, 'The Midnight Library', 'Matt Haig', 'Canongate', '978-0525559474', 'English', 'https://images.unsplash.com/photo-1497633762265-9d179a990aa6?w=400&h=600&fit=crop', 'Matt Haig\'s The Midnight Library is a warm, wise...', 4, 4, 4.3, 89, TRUE, TRUE, FALSE, FALSE, 399.00),
(6, 'Atomic Habits', 'James Clear', 'Avery', '978-0735211292', 'English', 'https://images.unsplash.com/photo-1524578271613-d550eacf6090?w=400&h=600&fit=crop', 'James Clear\'s Atomic Habits is the definitive guide to building good habits...', 5, 2, 4.4, 210, FALSE, FALSE, TRUE, FALSE, 399.00),
(7, 'Project Hail Mary', 'Andy Weir', 'Ballantine', '978-0593135204', 'English', 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=400&h=600&fit=crop', 'Andy Weir\'s Project Hail Mary is a triumphant work of science fiction...', 3, 3, 4.7, 134, TRUE, TRUE, FALSE, FALSE, 449.00),
(8, 'The Song of Achilles', 'Madeline Miller', 'Ecco', '978-0062060624', 'English', 'https://images.unsplash.com/photo-1519682577862-22b62b24e493?w=400&h=600&fit=crop', 'Madeline Miller\'s Orange Prize-winning debut is a devastating...', 4, 1, 4.6, 167, FALSE, FALSE, TRUE, FALSE, 299.00),
(9, 'Sapiens', 'Yuval Noah Harari', 'Harper', '978-0062316097', 'English', 'https://images.unsplash.com/photo-1516979187457-637abb4f9353?w=400&h=600&fit=crop', 'Yuval Noah Harari\'s Sapiens: A Brief History of Humankind...', 5, 0, 4.5, 188, TRUE, FALSE, TRUE, FALSE, 449.00),
(10, 'The Alchemist', 'Paulo Coelho', 'HarperOne', '978-0062315007', 'English', 'https://images.unsplash.com/photo-1535905557558-afc4877a26fc?w=400&h=600&fit=crop', 'Paulo Coelho\'s The Alchemist is one of the best-selling novels...', 6, 4, 4.2, 220, FALSE, FALSE, TRUE, TRUE, 0.00),
(11, 'Tomorrow, and Tomorrow, and Tomorrow', 'Gabrielle Zevin', 'Knopf', '978-0593321201', 'English', 'https://images.unsplash.com/photo-1544947950-fa07a98d237f?w=400&h=600&fit=crop', 'A dazzling novel about creativity, collaboration, identity, and love...', 3, 3, 4.4, 76, FALSE, TRUE, FALSE, FALSE, 299.00),
(12, 'Eloquent JavaScript', 'Marijn Haverbeke', 'No Starch Press', '978-1593279509', 'English', 'https://images.unsplash.com/photo-1543002588-bfa74002ed7e?w=400&h=600&fit=crop', 'Eloquent JavaScript is a book about JavaScript, programming, and the digital world.', 10, 7, 4.9, 320, TRUE, FALSE, TRUE, TRUE, 0.00),
(13, 'React Design Patterns', 'Addy Osmani', 'O\'Reilly', '978-1492044239', 'English', 'https://images.unsplash.com/photo-1512820790803-83ca734da794?w=400&h=600&fit=crop', 'A comprehensive guide to modern React design patterns.', 8, 4, 4.7, 150, FALSE, TRUE, FALSE, TRUE, 0.00),
(14, 'Principles of Economics', 'N. Gregory Mankiw', 'Cengage', '978-0357038314', 'English', 'https://images.unsplash.com/photo-1524578271613-d550eacf6090?w=400&h=600&fit=crop', 'The most popular economics textbook used globally.', 15, 12, 4.8, 450, FALSE, FALSE, TRUE, FALSE, 599.00),
(15, 'Harry Potter and the Sorcerer\'s Stone', 'J.K. Rowling', 'Scholastic', '978-0590353428', 'English', 'https://images.unsplash.com/photo-1544947950-fa07a98d237f?w=400&h=600&fit=crop', 'The first installment in the legendary Harry Potter series.', 20, 2, 4.9, 1200, TRUE, FALSE, TRUE, TRUE, 0.00),
(16, 'Learning Web Design', 'Jennifer Robbins', 'O\'Reilly', '978-1491960202', 'English', 'https://images.unsplash.com/photo-1495446815901-a7297e633e8d?w=400&h=600&fit=crop', 'Everything you need to know about building for the web.', 5, 3, 4.6, 110, FALSE, FALSE, FALSE, TRUE, 0.00),
(17, 'Calculus: Early Transcendentals', 'James Stewart', 'Cengage', '978-1285741550', 'English', 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=400&h=600&fit=crop', 'A rigorous and clear exploration of calculus.', 12, 8, 4.7, 380, FALSE, FALSE, TRUE, FALSE, 699.00),
(18, 'Meditations', 'Marcus Aurelius', 'Penguin Classics', '978-0140449334', 'English', 'https://images.unsplash.com/photo-1519682577862-22b62b24e493?w=400&h=600&fit=crop', 'Personal writings by Marcus Aurelius on Stoic philosophy.', 10, 10, 4.8, 850, TRUE, FALSE, TRUE, TRUE, 0.00),
(19, 'The Republic', 'Plato', 'Oxford University Press', '978-0199535767', 'English', 'https://images.unsplash.com/photo-1516979187457-637abb4f9353?w=400&h=600&fit=crop', 'Socratic dialogue concerning justice and the just city-state.', 8, 8, 4.7, 620, FALSE, FALSE, TRUE, TRUE, 0.00),
(20, 'The Hobbit', 'J.R.R. Tolkien', 'George Allen & Unwin', '978-0547928227', 'English', 'https://images.unsplash.com/photo-1535905557558-afc4877a26fc?w=400&h=600&fit=crop', 'Bilbo Baggins\' adventure to reclaim a treasure.', 15, 5, 4.9, 1500, TRUE, FALSE, TRUE, TRUE, 0.00),
(21, 'Charlotte\'s Web', 'E.B. White', 'Harper', '978-0061124952', 'English', 'https://images.unsplash.com/photo-1544947950-fa07a98d237f?w=400&h=600&fit=crop', 'Friendship between a pig named Wilbur and a spider named Charlotte.', 12, 10, 4.8, 450, FALSE, FALSE, TRUE, TRUE, 0.00),
(22, 'Maus', 'Art Spiegelman', 'Pantheon', '978-0679406419', 'English', 'https://images.unsplash.com/photo-1512820790803-83ca734da794?w=400&h=600&fit=crop', 'Graphic novel depicting the experiences of a Holocaust survivor.', 5, 2, 4.9, 380, TRUE, FALSE, TRUE, TRUE, 0.00),
(23, 'Watchmen', 'Alan Moore', 'DC Comics', '978-1401245054', 'English', 'https://images.unsplash.com/photo-1543002588-bfa74002ed7e?w=400&h=600&fit=crop', 'A deconstruction of the superhero genre.', 6, 3, 4.8, 560, TRUE, FALSE, TRUE, FALSE, 249.00);

-- Seed Data (Categories)
INSERT INTO categories (id, name, icon, color_gradient) VALUES
(1, 'Fiction', 'BookOpen', 'from-blue-500/20 to-indigo-500/20'),
(2, 'Non-Fiction', 'GraduationCap', 'from-emerald-500/20 to-teal-500/20'),
(3, 'Comics', 'Palette', 'from-orange-500/20 to-red-500/20'),
(4, 'Poetry', 'Feather', 'from-pink-500/20 to-rose-500/20'),
(5, 'Technical', 'Code', 'from-cyan-500/20 to-blue-500/20'),
(6, 'Academic', 'School', 'from-violet-500/20 to-purple-500/20'),
(7, 'Newspapers', 'Newspaper', 'from-amber-500/20 to-yellow-500/20'),
(8, 'Kids & YA', 'Baby', 'from-lime-500/20 to-green-500/20');

-- Link Books and Categories
INSERT INTO book_category_map (book_id, category_id) VALUES
(1, 1), (2, 1), (3, 1), (4, 1), (5, 1), (8, 1), (10, 1), (11, 1), (20, 1),
(6, 2), (9, 2), (18, 2), (19, 2),
(22, 3), (23, 3),
(12, 5), (13, 5), (16, 5),
(14, 6), (17, 6),
(15, 8), (21, 8);

-- Seed Data (Events)
INSERT INTO events (title, description, date, time, location, type) VALUES
('Poetry Reading Night', 'Join us for an evening of contemporary poetry readings by local authors.', '2026-03-20', '6:00 PM', 'Main Hall', 'session'),
('Author Talk: Matt Haig', 'Best-selling author Matt Haig discusses his creative process and latest works.', '2026-03-25', '4:00 PM', 'Auditorium', 'talk'),
('Creative Writing Workshop', 'Learn the fundamentals of storytelling from published authors.', '2026-04-02', '10:00 AM', 'Workshop Room B', 'workshop');

-- Seed Data (Newspapers)
INSERT INTO newspapers (name, language, date, logo) VALUES
('The Times of India', 'English', '2026-03-14', '📰'),
('The Hindu', 'English', '2026-03-14', '🗞️'),
('Hindustan Times', 'English', '2026-03-14', '📰'),
('Dainik Jagran', 'Hindi', '2026-03-14', '🗞️'),
('Amar Ujala', 'Hindi', '2026-03-14', '📰');
