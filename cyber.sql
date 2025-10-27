-- -----------------------------------------------------
-- 1. DATABASE CREATION
-- -----------------------------------------------------
CREATE DATABASE IF NOT EXISTS cybercrimedb;
USE cybercrimedb;

-- -----------------------------------------------------
-- 2. USERS TABLE
-- -----------------------------------------------------
CREATE TABLE users (
    user_id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(100) NOT NULL,
    role ENUM('Reporter','Analyst','Admin') DEFAULT 'Reporter',
    email VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Sample Users
INSERT INTO users (username, password, role, email) VALUES
('admin', 'admin123', 'Admin', 'admin@cybercrime.gov'),
('analyst1', 'analyst123', 'Analyst', 'analyst@cybercrime.gov'),
('reporter1', 'reporter123', 'Reporter', 'reporter@cybercrime.gov');

-- -----------------------------------------------------
-- 3. CRIME REPORTS TABLE
-- -----------------------------------------------------
CREATE TABLE crimereports (
    report_id INT AUTO_INCREMENT PRIMARY KEY,
    reporter_id INT,
    title VARCHAR(100) NOT NULL,
    description TEXT NOT NULL,
    category ENUM('Phishing','Hacking','Identity Theft','Cyber Bullying','Malware','Other') DEFAULT 'Other',
    location VARCHAR(100),
    status ENUM('Pending','Under Investigation','Resolved') DEFAULT 'Pending',
    date_reported TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (reporter_id) REFERENCES users(user_id) ON DELETE CASCADE
);

-- Sample Reports
INSERT INTO crimereports (reporter_id, title, description, category, location, status) VALUES
(3, 'Phishing Email Scam', 'Received a suspicious email asking for bank details.', 'Phishing', 'Bangalore', 'Pending'),
(3, 'Fake Social Media Profile', 'Someone created a fake profile using my name.', 'Identity Theft', 'Mysore', 'Under Investigation');

-- -----------------------------------------------------
-- 4. INVESTIGATION LOGS TABLE
-- -----------------------------------------------------
CREATE TABLE investigationlogs (
    log_id INT AUTO_INCREMENT PRIMARY KEY,
    report_id INT,
    analyst_id INT,
    action_taken TEXT,
    log_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (report_id) REFERENCES crimereports(report_id) ON DELETE CASCADE,
    FOREIGN KEY (analyst_id) REFERENCES users(user_id) ON DELETE SET NULL
);

-- -----------------------------------------------------
-- 5. EVIDENCE TABLE
-- -----------------------------------------------------
CREATE TABLE evidence (
    evidence_id INT AUTO_INCREMENT PRIMARY KEY,
    report_id INT,
    evidence_type ENUM('Image','Video','Document','Link') DEFAULT 'Document',
    evidence_link VARCHAR(255),
    uploaded_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (report_id) REFERENCES crimereports(report_id) ON DELETE CASCADE
);

-- -----------------------------------------------------
-- 6. FEEDBACK TABLE
-- -----------------------------------------------------
CREATE TABLE feedback (
    feedback_id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    report_id INT,
    comments TEXT,
    rating INT CHECK (rating BETWEEN 1 AND 10),
    submitted_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE,
    FOREIGN KEY (report_id) REFERENCES crimereports(report_id) ON DELETE CASCADE
);

-- -----------------------------------------------------
-- 7. VIEW - REPORT SUMMARY
-- -----------------------------------------------------
CREATE OR REPLACE VIEW reportsummary AS
SELECT 
    cr.report_id, 
    u.username AS reporter, 
    cr.title, 
    cr.category, 
    cr.status, 
    cr.location, 
    cr.date_reported
FROM crimereports cr
JOIN users u ON cr.reporter_id = u.user_id;

-- -----------------------------------------------------
-- 8. TRIGGER - LOG REPORT CREATION
-- -----------------------------------------------------
DELIMITER //
CREATE TRIGGER after_report_insert
AFTER INSERT ON crimereports
FOR EACH ROW
BEGIN
    INSERT INTO investigationlogs (report_id, analyst_id, action_taken)
    VALUES (NEW.report_id, NULL, 'New report created and pending assignment.');
END //
DELIMITER ;

-- -----------------------------------------------------
-- 9. STORED PROCEDURE - ASSIGN ANALYST
-- -----------------------------------------------------
DELIMITER //
CREATE PROCEDURE AssignAnalyst(IN p_report_id INT, IN p_analyst_id INT)
BEGIN
    UPDATE crimereports 
    SET status = 'Under Investigation'
    WHERE report_id = p_report_id;

    INSERT INTO investigationlogs (report_id, analyst_id, action_taken)
    VALUES (p_report_id, p_analyst_id, 'Analyst assigned to case.');
END //
DELIMITER ;

-- -----------------------------------------------------
-- 10. SAMPLE ANALYTICS QUERIES
-- -----------------------------------------------------
-- Crimes by category
SELECT category, COUNT(*) AS total FROM crimereports GROUP BY category;

-- Crimes by location
SELECT location, COUNT(*) AS total FROM crimereports GROUP BY location;

-- Crimes over time
SELECT DATE(date_reported) AS report_date, COUNT(*) AS total FROM crimereports GROUP BY report_date;

-- Feedback ratings
SELECT rating, COUNT(*) AS total FROM feedback GROUP BY rating;

-- -----------------------------------------------------
-- END OF FILE
-- -----------------------------------------------------

