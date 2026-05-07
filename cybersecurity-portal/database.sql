-- Cybersecurity Awareness Portal Database Schema
-- Create database
CREATE DATABASE IF NOT EXISTS cybersecurity_portal;
USE cybersecurity_portal;

-- Threats Table
CREATE TABLE IF NOT EXISTS threats (
    id INT PRIMARY KEY AUTO_INCREMENT,
    title VARCHAR(100) NOT NULL,
    description TEXT NOT NULL,
    severity ENUM('High', 'Medium', 'Low') NOT NULL,
    category VARCHAR(50) NOT NULL,
    icon_emoji VARCHAR(10),
    date_added TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_severity (severity),
    INDEX idx_category (category)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tips Table
CREATE TABLE IF NOT EXISTS tips (
    id INT PRIMARY KEY AUTO_INCREMENT,
    title VARCHAR(150) NOT NULL,
    description TEXT NOT NULL,
    category VARCHAR(50) NOT NULL,
    icon_emoji VARCHAR(10),
    date_added TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_category (category)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Quiz Questions Table
CREATE TABLE IF NOT EXISTS quiz_questions (
    id INT PRIMARY KEY AUTO_INCREMENT,
    question TEXT NOT NULL,
    category VARCHAR(50) NOT NULL,
    difficulty VARCHAR(20),
    date_added TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_category (category)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Quiz Options Table
CREATE TABLE IF NOT EXISTS quiz_options (
    id INT PRIMARY KEY AUTO_INCREMENT,
    question_id INT NOT NULL,
    option_text VARCHAR(255) NOT NULL,
    is_correct BOOLEAN DEFAULT FALSE,
    FOREIGN KEY (question_id) REFERENCES quiz_questions(id) ON DELETE CASCADE,
    INDEX idx_question (question_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Incident Reports Table
CREATE TABLE IF NOT EXISTS incident_reports (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    attack_type VARCHAR(100) NOT NULL,
    description TEXT NOT NULL,
    date_submitted TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    status VARCHAR(20) DEFAULT 'New',
    INDEX idx_email (email),
    INDEX idx_date (date_submitted)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Contact Messages Table
CREATE TABLE IF NOT EXISTS contact_messages (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    subject VARCHAR(200) NOT NULL,
    message TEXT NOT NULL,
    date_submitted TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_email (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Sample Data - Threats
INSERT INTO threats (title, description, severity, category, icon_emoji) VALUES
('Phishing Attacks', 'Fraudulent emails or messages designed to trick users into revealing sensitive information or installing malware.', 'High', 'Email', '🎣'),
('Ransomware', 'Malicious software that encrypts your files and demands payment for decryption. Can cripple entire systems.', 'High', 'Malware', '🔐'),
('DDoS Attacks', 'Distributed Denial of Service attacks overwhelm servers with traffic, making services unavailable to legitimate users.', 'Medium', 'Network', '⚡'),
('SQL Injection', 'Attack method where malicious SQL code is inserted into input fields to manipulate databases and access unauthorized data.', 'High', 'Database', '💉'),
('Man-in-the-Middle Attack', 'Attacker intercepts communication between two parties to eavesdrop or alter messages without their knowledge.', 'Medium', 'Network', '👥'),
('Social Engineering', 'Psychological manipulation tactics used to trick people into divulging confidential information or performing security violations.', 'Medium', 'Human', '🧠'),
('Malware', 'Malicious software including viruses, worms, and trojans designed to damage or exploit computer systems.', 'High', 'Malware', '🦠'),
('Weak Passwords', 'Simple or commonly used passwords that can be easily cracked through brute force or dictionary attacks.', 'Medium', 'Access', '🔓'),
('Unpatched Software', 'Outdated software without security updates is vulnerable to known exploits that attackers can use to breach systems.', 'Medium', 'System', '⚠️'),
('Password Reuse', 'Using the same password across multiple platforms means one breach compromises all accounts.', 'Low', 'Access', '🔄');

-- Sample Data - Tips
INSERT INTO tips (title, description, category, icon_emoji) VALUES
('Use Strong Passwords', 'Create passwords with 12+ characters mixing uppercase, lowercase, numbers, and symbols. Avoid personal information.', 'Password', '🔐'),
('Enable Two-Factor Authentication', '2FA adds an extra security layer requiring a second verification method beyond just your password.', 'Authentication', '📱'),
('Keep Software Updated', 'Regularly update your OS, applications, and browser plugins to patch known security vulnerabilities.', 'Maintenance', '🔄'),
('Be Suspicious of Links', 'Hover over links to see the actual URL before clicking. Never click links from unknown senders in emails.', 'Phishing', '🔗'),
('Use VPN on Public Wi-Fi', 'Virtual Private Networks encrypt your data when connecting to public networks, preventing interception.', 'Network', '🛡️'),
('Backup Your Data Regularly', 'Regular backups ensure you won\'t lose critical data in case of ransomware or system failure.', 'Backup', '💾'),
('Verify Sender Identity', 'Check email addresses carefully. Attackers often use addresses similar to legitimate ones to trick you.', 'Email', '✉️'),
('Never Share Personal Information', 'Don\'t share passwords, social security numbers, or banking details via email, phone, or unsecured channels.', 'Privacy', '🤐'),
('Check Security Certificates', 'Look for the padlock icon and "https" in URLs. Avoid entering sensitive data on unsecured websites.', 'Web', '🔒'),
('Educate Yourself Continuously', 'Stay informed about latest cyber threats and best practices through training and awareness programs.', 'Education', '📚');

-- Sample Data - Quiz Questions
INSERT INTO quiz_questions (question, category, difficulty) VALUES
('What is the most common vector for malware delivery?', 'Malware', 'Easy'),
('Which of the following is a strong password?', 'Password', 'Easy'),
('What should you do if you receive a suspicious email?', 'Phishing', 'Medium'),
('What does HTTPS stand for?', 'Web Security', 'Medium'),
('How often should you backup your critical data?', 'Backup', 'Easy');

-- Sample Data - Quiz Options
INSERT INTO quiz_options (question_id, option_text, is_correct) VALUES
(1, 'Email attachments', TRUE),
(1, 'Social media posts', FALSE),
(1, 'Text messages only', FALSE),
(1, 'Video calls', FALSE),
(2, 'Password123', FALSE),
(2, 'MyDog@2024!Blue#9', TRUE),
(2, '123456', FALSE),
(2, 'qwerty', FALSE),
(3, 'Click the link to verify your account', FALSE),
(3, 'Report it and delete it', TRUE),
(3, 'Reply with your personal information', FALSE),
(3, 'Forward it to all contacts', FALSE),
(4, 'HyperText Transmission Protocol Secure', TRUE),
(4, 'High Transfer Text Secure', FALSE),
(4, 'Home Transfer Technology Standard', FALSE),
(4, 'Hyper Trustworthy Text Sharing', FALSE),
(5, 'Once a year', FALSE),
(5, 'Once a month', FALSE),
(5, 'Weekly or on a schedule', TRUE),
(5, 'Never, it uses space', FALSE);
