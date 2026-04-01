-- Equipment table
CREATE TABLE IF NOT EXISTS equipment (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(150) NOT NULL,
    category VARCHAR(100) NOT NULL,
    description TEXT,
    quantity_total INT NOT NULL DEFAULT 1,
    quantity_available INT NOT NULL DEFAULT 1,
    condition_status ENUM('Good', 'Fair', 'Poor') DEFAULT 'Good',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Borrowing records table
CREATE TABLE IF NOT EXISTS borrow_records (
    id INT AUTO_INCREMENT PRIMARY KEY,
    borrower_name VARCHAR(150) NOT NULL,
    borrower_id VARCHAR(50) NOT NULL,
    equipment_id INT NOT NULL,
    quantity_borrowed INT NOT NULL DEFAULT 1,
    borrow_date DATE NOT NULL,
    return_date DATE NOT NULL,
    actual_return_date DATE NULL,
    status ENUM('Borrowed', 'Returned', 'Overdue') DEFAULT 'Borrowed',
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (equipment_id) REFERENCES equipment(id) ON DELETE CASCADE
);

-- Sample equipment data
INSERT INTO equipment (name, category, description, quantity_total, quantity_available, condition_status) VALUES
('Laptop - Dell Inspiron 15', 'Electronics', 'Intel Core i5, 8GB RAM, 256GB SSD', 5, 5, 'Good'),
('Canon DSLR Camera EOS 90D', 'Photography', 'Digital SLR with 18-55mm kit lens', 3, 3, 'Good'),
('Projector - Epson EB-X41', 'Electronics', 'XGA 3600 lumens LCD projector', 4, 4, 'Good'),
('Extension Cord (5m)', 'Accessories', '5-meter heavy duty extension cord', 10, 10, 'Good'),
('Tripod Stand', 'Photography', 'Adjustable aluminum tripod', 6, 6, 'Good');
