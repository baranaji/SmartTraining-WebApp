CREATE DATABASE IF NOT EXISTS smart_training;
USE smart_training;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('student', 'admin') DEFAULT 'student',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE courses (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    category VARCHAR(50) NOT NULL,
    description TEXT,
    duration VARCHAR(50),
    price DECIMAL(10,2) NOT NULL
);
5
CREATE TABLE instructors (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    role VARCHAR(100) NOT NULL,
    bio TEXT,
    details VARCHAR(255)
);

CREATE TABLE schedule (
    id INT AUTO_INCREMENT PRIMARY KEY,
    time_slot VARCHAR(20) NOT NULL,
    day VARCHAR(15) NOT NULL,
    course_name VARCHAR(100) NOT NULL
);

CREATE TABLE enrollments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    course_id INT NOT NULL,
    enrolled_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id),
    FOREIGN KEY (course_id) REFERENCES courses(id)
);

INSERT INTO courses (name, category, description, duration, price) VALUES
('Web Development Bootcamp', 'Web Development', 'Learn HTML, CSS, JavaScript, and PHP from scratch.', '6 weeks', 300.00),
('Data Analysis Fundamentals', 'Data Science', 'Master Python and data visualization tools.', '8 weeks', 350.00),
('Cybersecurity Essentials', 'Cybersecurity', 'Network security, ethical hacking, and threat analysis.', '6 weeks', 320.00),
('Cloud Computing Workshop', 'Cloud Computing', 'AWS and cloud architecture fundamentals.', '4 weeks', 280.00),
('Python Programming', 'Programming', 'Python from basics to advanced topics.', '6 weeks', 250.00),
('Kids Coding', 'Programming', 'Fun introduction to coding for children.', '8 weeks', 180.00);

INSERT INTO instructors (full_name, role, bio, details) VALUES
('Dr. Ahmad Khalil', 'Head Training Instructor', 'Leading instructor with extensive experience in software engineering.', 'PhD in Computer Science, 10 years experience'),
('Lina Haddad', 'Web Development Instructor', 'Full-stack developer specializing in modern web technologies.', 'Full-Stack Developer, MSc Software Engineering'),
('Omar Nasser', 'Data Science Instructor', 'Data scientist with expertise in machine learning and AI.', 'Data Scientist, MSc Artificial Intelligence'),
('Rana Majed', 'Cybersecurity Instructor', 'Certified security expert with hands-on industry experience.', 'Certified Ethical Hacker (CEH), CISSP'),
('Sami Qattan', 'Cloud Computing Instructor', 'Cloud architect certified across major platforms.', 'AWS Certified Solutions Architect'),
('Noor Salim', 'Career Coach', 'IT career development specialist.', 'MSc Information Systems');

INSERT INTO schedule (time_slot, day, course_name) VALUES
('09:00-11:00', 'Monday', 'Web Development'),
('09:00-11:00', 'Tuesday', 'Data Science'),
('09:00-11:00', 'Wednesday', 'Cybersecurity'),
('09:00-11:00', 'Thursday', 'Web Development'),
('09:00-11:00', 'Friday', 'Cloud Computing'),
('11:30-13:30', 'Monday', 'Python Programming'),
('11:30-13:30', 'Tuesday', 'Private Training'),
('11:30-13:30', 'Wednesday', 'Private Training'),
('11:30-13:30', 'Thursday', 'Private Training'),
('11:30-13:30', 'Friday', 'Data Science'),
('11:30-13:30', 'Saturday', 'Private Training'),
('11:30-13:30', 'Sunday', 'Private Training'),
('14:00-16:00', 'Monday', 'Open Lab Practice'),
('14:00-16:00', 'Tuesday', 'Open Lab Practice'),
('14:00-16:00', 'Wednesday', 'Open Lab Practice'),
('14:00-16:00', 'Thursday', 'Open Lab Practice'),
('14:00-16:00', 'Friday', 'Open Lab Practice'),
('14:00-16:00', 'Saturday', 'Data Science'),
('14:00-16:00', 'Sunday', 'Web Development'),
('16:30-18:30', 'Monday', 'Kids Coding'),
('16:30-18:30', 'Tuesday', 'Kids Coding'),
('16:30-18:30', 'Wednesday', 'Kids Coding'),
('16:30-18:30', 'Thursday', 'Kids Coding'),
('16:30-18:30', 'Friday', 'Kids Coding'),
('16:30-18:30', 'Saturday', 'Cloud Workshop'),
('16:30-18:30', 'Sunday', 'Web Workshop'),
('19:00-21:00', 'Monday', 'Cybersecurity'),
('19:00-21:00', 'Tuesday', 'Cloud Computing'),
('19:00-21:00', 'Wednesday', 'Web Development'),
('19:00-21:00', 'Thursday', 'Data Science'),
('19:00-21:00', 'Friday', 'Private Training');

