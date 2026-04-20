-- CREATE DATABASE IF NOT EXISTS campus_nexus CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
-- USE campus_nexus;

SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS issues;
DROP TABLE IF EXISTS assignments;
DROP TABLE IF EXISTS users;
SET FOREIGN_KEY_CHECKS = 1;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(120) NOT NULL,
    username VARCHAR(60) NOT NULL UNIQUE,
    email VARCHAR(120) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('student', 'faculty', 'admin') NOT NULL,
    department VARCHAR(120) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE assignments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(150) NOT NULL,
    course_code VARCHAR(30) NOT NULL,
    description TEXT NOT NULL,
    file_path VARCHAR(255) DEFAULT NULL,
    due_date DATE NOT NULL,
    faculty_id INT DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_assignments_faculty
        FOREIGN KEY (faculty_id) REFERENCES users(id)
        ON DELETE SET NULL
        ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE issues (
    id INT AUTO_INCREMENT PRIMARY KEY,
    subject VARCHAR(150) NOT NULL,
    category VARCHAR(80) NOT NULL,
    description TEXT NOT NULL,
    attachment VARCHAR(255) DEFAULT NULL,
    status ENUM('Open', 'In Progress', 'Resolved') NOT NULL DEFAULT 'Open',
    student_id INT DEFAULT NULL,
    handled_by INT DEFAULT NULL,
    resolution_note TEXT DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_issues_student
        FOREIGN KEY (student_id) REFERENCES users(id)
        ON DELETE SET NULL
        ON UPDATE CASCADE,
    CONSTRAINT fk_issues_handler
        FOREIGN KEY (handled_by) REFERENCES users(id)
        ON DELETE SET NULL
        ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO users (full_name, username, email, password, role, department) VALUES
('Admin User', 'admin', 'admin@campusnexus.test', '$2y$12$TtVqft4Ujufd7xSwLOb.vuIvOYuOqFJjwzIHJWEaUh9gKGY2O4rfG', 'admin', 'Administration'),
('Faculty User', 'faculty', 'faculty@campusnexus.test', '$2y$12$AGQnA4bukmSJbfQYcvu4ieY4E6UPlx8XMs3c2NPn6OjS0WC66Q0.q', 'faculty', 'Computer Science'),
('Student User', 'student', 'student@campusnexus.test', '$2y$12$Cc1h5dLO3NGCVf/5Rc4DQem83hvgrBtZCVMR0LkuITcOBz4YP58Lm', 'student', 'Computer Science');

INSERT INTO assignments (title, course_code, description, file_path, due_date, faculty_id) VALUES
('HTML Responsive Layout Task', 'WT404', 'Create a responsive campus homepage using box model, floats, and positioning.', NULL, '2026-05-01', 2),
('JavaScript Validation Mini Project', 'WT404', 'Build a client-side form validation demo with DOM updates and live feedback.', NULL, '2026-05-08', 2),
('PHP MySQL Portal Submission', 'WT404', 'Submit the capstone portal screenshots and code explanation as a final deliverable.', NULL, '2026-05-15', 2);

INSERT INTO issues (subject, category, description, attachment, status, student_id, handled_by, resolution_note) VALUES
('Library printer not working', 'Infrastructure', 'The library printer is showing an error and will not print pages.', NULL, 'Open', 3, NULL, NULL),
('Wi-Fi speed is slow in block B', 'Network', 'The campus Wi-Fi is unstable in the second-floor lab area.', NULL, 'In Progress', 3, 2, 'IT team has been notified and is checking the access point logs.');
