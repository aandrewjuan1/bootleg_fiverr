-- Fiverr Clone Database Schema
CREATE DATABASE IF NOT EXISTS fiverr_clone;
USE fiverr_clone;

-- Users table
CREATE TABLE users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(50) UNIQUE NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('client', 'freelancer', 'fiverr_administrator') NOT NULL,
    first_name VARCHAR(50) NOT NULL,
    last_name VARCHAR(50) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Categories table
CREATE TABLE categories (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Subcategories table
CREATE TABLE subcategories (
    id INT PRIMARY KEY AUTO_INCREMENT,
    category_id INT NOT NULL,
    name VARCHAR(100) NOT NULL,
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE CASCADE
);

-- Proposals table (freelancer services)
CREATE TABLE proposals (
    id INT PRIMARY KEY AUTO_INCREMENT,
    freelancer_id INT NOT NULL,
    category_id INT NOT NULL,
    subcategory_id INT NOT NULL,
    title VARCHAR(200) NOT NULL,
    description TEXT NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    delivery_time INT NOT NULL COMMENT 'Days',
    status ENUM('active', 'inactive') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (freelancer_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE CASCADE,
    FOREIGN KEY (subcategory_id) REFERENCES subcategories(id) ON DELETE CASCADE
);

-- Offers table (client submissions to proposals)
CREATE TABLE offers (
    id INT PRIMARY KEY AUTO_INCREMENT,
    client_id INT NOT NULL,
    proposal_id INT NOT NULL,
    message TEXT,
    budget DECIMAL(10,2),
    delivery_time INT COMMENT 'Days',
    status ENUM('pending', 'accepted', 'rejected') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (client_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (proposal_id) REFERENCES proposals(id) ON DELETE CASCADE,
    UNIQUE KEY unique_client_proposal (client_id, proposal_id)
);

-- Insert sample data
INSERT INTO users (username, email, password, role, first_name, last_name) VALUES
('john_client', 'john@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'client', 'John', 'Doe'),
('jane_freelancer', 'jane@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'freelancer', 'Jane', 'Smith'),
('bob_client', 'bob@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'client', 'Bob', 'Johnson'),
('admin_user', 'admin@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'fiverr_administrator', 'Admin', 'User');

-- Insert sample categories and subcategories
INSERT INTO categories (name, description) VALUES
('Technology', 'Software development, programming, and technical services'),
('Design', 'Graphic design, web design, and creative services'),
('Writing', 'Content writing, copywriting, and translation services'),
('Marketing', 'Digital marketing, SEO, and advertising services');

INSERT INTO subcategories (category_id, name, description) VALUES
-- Technology subcategories
(1, 'Web Development', 'Front-end, back-end, and full-stack web development'),
(1, 'Mobile App Development', 'iOS and Android mobile application development'),
(1, 'Game Development', 'Video game design and development'),
(1, 'DevOps', 'Infrastructure, deployment, and automation services'),
-- Design subcategories
(2, 'Logo Design', 'Brand identity and logo creation'),
(2, 'Web Design', 'Website layout and user interface design'),
(2, 'Graphic Design', 'Print and digital graphic design'),
(2, 'UI/UX Design', 'User interface and user experience design'),
-- Writing subcategories
(3, 'Content Writing', 'Blog posts, articles, and web content'),
(3, 'Copywriting', 'Sales copy and marketing materials'),
(3, 'Technical Writing', 'Documentation and technical content'),
(3, 'Translation', 'Language translation services'),
-- Marketing subcategories
(4, 'Social Media Marketing', 'Social media management and advertising'),
(4, 'SEO Services', 'Search engine optimization'),
(4, 'Email Marketing', 'Email campaigns and automation'),
(4, 'PPC Advertising', 'Pay-per-click advertising management');

INSERT INTO proposals (freelancer_id, category_id, subcategory_id, title, description, price, delivery_time) VALUES
(2, 2, 5, 'Professional Logo Design', 'I will create a stunning logo for your business with unlimited revisions', 50.00, 3),
(2, 1, 1, 'Website Development', 'Full-stack website development with modern design and responsive layout', 200.00, 7),
(2, 3, 9, 'Content Writing', 'High-quality blog posts and articles for your website', 25.00, 2);

-- Insert a sample offer (so we can test the duplicate prevention)
INSERT INTO offers (client_id, proposal_id, message, budget, delivery_time) VALUES
(1, 1, 'I need a logo for my startup company', 50.00, 3);
