CREATE TABLE IF NOT EXISTS students (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(120) UNIQUE,
    age INT,
    major VARCHAR(100),
    gpa DECIMAL(3,2),
    enrollment_date DATE
);

-- 2) Insert data entries
INSERT INTO students (name, email, age, major, gpa, enrollment_date)
VALUES
('Alice Tan', 'alice@example.com', 20, 'Computer Science', 3.80, '2024-09-01'),
('Bob Lim', 'bob@example.com', 22, 'Business', 3.20, '2023-09-01'),
('Cindy Lee', 'cindy@example.com', 21, 'Computer Science', 3.60, '2024-01-15');

-- 3) Edit data entries (Update)
UPDATE students
SET gpa = 3.90,
    major = 'Software Engineering'
WHERE id = 1;

UPDATE students
SET age = age + 1
WHERE enrollment_date < '2024-01-01';

-- 4) Delete data entries (rows)
DELETE FROM students
WHERE id = 2;

DELETE FROM students
WHERE gpa < 2.00;

-- 5) Filter data
SELECT *
FROM students
WHERE major = 'Computer Science'
  AND gpa >= 3.50;

SELECT name, email, gpa
FROM students
WHERE age BETWEEN 20 AND 22;

-- 6) Sort data
SELECT *
FROM students
ORDER BY gpa DESC;

SELECT *
FROM students
WHERE major = 'Computer Science'
ORDER BY age ASC, name ASC;

-- 7) Modify table structure: Add columns
ALTER TABLE students
ADD COLUMN phone VARCHAR(20);

ALTER TABLE students
ADD COLUMN status VARCHAR(20) DEFAULT 'active';

-- 8) Modify table structure: Delete columns
ALTER TABLE students
DROP COLUMN phone;

-- 9) Optional cleanup examples
-- Delete rows by condition
DELETE FROM students
WHERE status = 'inactive';

-- Remove all rows but keep table structure
-- TRUNCATE TABLE students;
