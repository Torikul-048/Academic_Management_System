-- ============================================
-- Sample Data for Academic Management System
-- ============================================
-- SQL Features Used: INSERT, INSERT INTO...VALUES, Multiple row insert
-- ============================================

USE Academic_Management_System;

-- ============================================
-- INSERT INTO DEPARTMENTS
-- SQL Feature: Multi-row INSERT
-- ============================================
INSERT INTO departments (dept_name, established_year, budget) VALUES
('Computer Science', 1995, 500000.00),
('Electrical Engineering', 1990, 450000.00),
('Mathematics', 1985, 300000.00),
('Physics', 1988, 350000.00),
('Business Administration', 2000, 400000.00),
('Chemistry', 1992, 320000.00),
('Mechanical Engineering', 1987, 480000.00),
('Civil Engineering', 1989, 420000.00),
('Psychology', 1998, 280000.00),
('Economics', 1996, 310000.00);

-- ============================================
-- INSERT INTO FACULTY
-- SQL Feature: INSERT with explicit column specification
-- ============================================
INSERT INTO faculty (f_name, l_name, email, phone, dept_id, designation, salary, hire_date) VALUES
-- Computer Science Department
('John', 'Smith', 'john.smith@university.edu', '555-0101', 1, 'Professor', 85000.00, '2010-08-15'),
('Sarah', 'Johnson', 'sarah.johnson@university.edu', '555-0102', 1, 'Associate Professor', 72000.00, '2012-01-20'),
('Richard', 'Harris', 'richard.harris@university.edu', '555-0113', 1, 'Lecturer', 56000.00, '2020-08-15'),
('Amanda', 'Chen', 'amanda.chen@university.edu', '555-0121', 1, 'Assistant Professor', 66000.00, '2017-09-01'),
('Kevin', 'Park', 'kevin.park@university.edu', '555-0122', 1, 'Lecturer', 57000.00, '2019-02-15'),

-- Electrical Engineering Department
('Michael', 'Williams', 'michael.williams@university.edu', '555-0103', 2, 'Professor', 88000.00, '2008-09-01'),
('Emily', 'Brown', 'emily.brown@university.edu', '555-0104', 2, 'Assistant Professor', 65000.00, '2015-06-10'),
('Linda', 'Martin', 'linda.martin@university.edu', '555-0114', 2, 'Lecturer', 52000.00, '2021-01-20'),
('Thomas', 'Lee', 'thomas.lee@university.edu', '555-0123', 2, 'Associate Professor', 73000.00, '2013-04-12'),
('Jessica', 'Wong', 'jessica.wong@university.edu', '555-0124', 2, 'Assistant Professor', 67000.00, '2016-08-20'),

-- Mathematics Department
('David', 'Jones', 'david.jones@university.edu', '555-0105', 3, 'Professor', 80000.00, '2009-03-15'),
('Jennifer', 'Garcia', 'jennifer.garcia@university.edu', '555-0106', 3, 'Lecturer', 55000.00, '2018-08-20'),
('Charles', 'Thompson', 'charles.thompson@university.edu', '555-0115', 3, 'Assistant Professor', 63000.00, '2016-11-10'),
('Maria', 'Rodriguez', 'maria.rodriguez@university.edu', '555-0125', 3, 'Associate Professor', 71000.00, '2014-03-18'),
('Steven', 'Kim', 'steven.kim@university.edu', '555-0126', 3, 'Lecturer', 56000.00, '2020-01-25'),

-- Physics Department
('Robert', 'Martinez', 'robert.martinez@university.edu', '555-0107', 4, 'Associate Professor', 70000.00, '2013-02-28'),
('Lisa', 'Anderson', 'lisa.anderson@university.edu', '555-0108', 4, 'Assistant Professor', 62000.00, '2016-07-15'),
('Daniel', 'Foster', 'daniel.foster@university.edu', '555-0127', 4, 'Professor', 84000.00, '2009-09-10'),
('Nancy', 'Mitchell', 'nancy.mitchell@university.edu', '555-0128', 4, 'Lecturer', 54000.00, '2019-06-15'),

-- Business Administration Department
('William', 'Taylor', 'william.taylor@university.edu', '555-0109', 5, 'Professor', 82000.00, '2011-05-01'),
('Mary', 'Thomas', 'mary.thomas@university.edu', '555-0110', 5, 'Lecturer', 58000.00, '2019-01-10'),
('George', 'Evans', 'george.evans@university.edu', '555-0129', 5, 'Associate Professor', 72000.00, '2014-07-20'),
('Susan', 'Hill', 'susan.hill@university.edu', '555-0130', 5, 'Assistant Professor', 64000.00, '2017-11-05'),

-- Chemistry Department
('James', 'Jackson', 'james.jackson@university.edu', '555-0111', 6, 'Associate Professor', 71000.00, '2014-09-20'),
('Patricia', 'White', 'patricia.white@university.edu', '555-0112', 6, 'Assistant Professor', 64000.00, '2017-03-05'),
('Christopher', 'Baker', 'christopher.baker@university.edu', '555-0131', 6, 'Professor', 83000.00, '2010-02-14'),
('Rebecca', 'Turner', 'rebecca.turner@university.edu', '555-0132', 6, 'Lecturer', 55000.00, '2018-10-22'),

-- Mechanical Engineering Department
('Andrew', 'Phillips', 'andrew.phillips@university.edu', '555-0133', 7, 'Professor', 86000.00, '2009-01-08'),
('Michelle', 'Campbell', 'michelle.campbell@university.edu', '555-0134', 7, 'Associate Professor', 73000.00, '2013-05-17'),
('Brian', 'Parker', 'brian.parker@university.edu', '555-0135', 7, 'Assistant Professor', 66000.00, '2016-09-12'),
('Elizabeth', 'Edwards', 'elizabeth.edwards@university.edu', '555-0136', 7, 'Lecturer', 57000.00, '2019-08-30'),

-- Civil Engineering Department
('Matthew', 'Collins', 'matthew.collins@university.edu', '555-0137', 8, 'Professor', 85000.00, '2010-06-20'),
('Karen', 'Stewart', 'karen.stewart@university.edu', '555-0138', 8, 'Associate Professor', 71000.00, '2014-10-15'),
('Anthony', 'Morris', 'anthony.morris@university.edu', '555-0139', 8, 'Assistant Professor', 65000.00, '2017-02-28'),
('Laura', 'Rogers', 'laura.rogers@university.edu', '555-0140', 8, 'Lecturer', 56000.00, '2020-05-10'),

-- Psychology Department
('Timothy', 'Reed', 'timothy.reed@university.edu', '555-0141', 9, 'Professor', 79000.00, '2011-03-22'),
('Sandra', 'Cook', 'sandra.cook@university.edu', '555-0142', 9, 'Associate Professor', 69000.00, '2015-07-14'),
('Jason', 'Morgan', 'jason.morgan@university.edu', '555-0143', 9, 'Assistant Professor', 63000.00, '2018-01-19'),
('Angela', 'Bell', 'angela.bell@university.edu', '555-0144', 9, 'Lecturer', 54000.00, '2021-04-05'),

-- Economics Department
('Ryan', 'Murphy', 'ryan.murphy@university.edu', '555-0145', 10, 'Professor', 81000.00, '2010-11-12'),
('Melissa', 'Rivera', 'melissa.rivera@university.edu', '555-0146', 10, 'Associate Professor', 70000.00, '2014-12-08'),
('Brandon', 'Cooper', 'brandon.cooper@university.edu', '555-0147', 10, 'Assistant Professor', 64000.00, '2017-06-25'),
('Nicole', 'Richardson', 'nicole.richardson@university.edu', '555-0148', 10, 'Lecturer', 55000.00, '2020-03-15');

-- ============================================
-- UPDATE DEPARTMENTS - Set HOD
-- SQL Feature: UPDATE with JOIN condition
-- ============================================
UPDATE departments SET hod_id = 1 WHERE dept_id = 1;   -- Computer Science
UPDATE departments SET hod_id = 6 WHERE dept_id = 2;   -- Electrical Engineering
UPDATE departments SET hod_id = 11 WHERE dept_id = 3;  -- Mathematics
UPDATE departments SET hod_id = 18 WHERE dept_id = 4;  -- Physics
UPDATE departments SET hod_id = 21 WHERE dept_id = 5;  -- Business Administration
UPDATE departments SET hod_id = 27 WHERE dept_id = 6;  -- Chemistry
UPDATE departments SET hod_id = 29 WHERE dept_id = 7;  -- Mechanical Engineering
UPDATE departments SET hod_id = 33 WHERE dept_id = 8;  -- Civil Engineering
UPDATE departments SET hod_id = 37 WHERE dept_id = 9;  -- Psychology
UPDATE departments SET hod_id = 41 WHERE dept_id = 10; -- Economics

-- ============================================
-- INSERT INTO STUDENTS
-- SQL Feature: Multi-row INSERT with ENUM values
-- ============================================
INSERT INTO students (f_name, l_name, dob, gender, email, phone, dept_id, admission_year, current_semester, cgpa, status) VALUES
-- Computer Science Students
('Alice', 'Cooper', '2003-05-15', 'Female', 'alice.cooper@student.edu', '555-1001', 1, 2022, 6, 3.75, 'Active'),
('Bob', 'Dylan', '2002-08-22', 'Male', 'bob.dylan@student.edu', '555-1002', 1, 2021, 8, 3.82, 'Active'),
('Carol', 'King', '2003-11-10', 'Female', 'carol.king@student.edu', '555-1003', 1, 2022, 6, 3.65, 'Active'),
('Olivia', 'Wright', '2003-08-16', 'Female', 'olivia.wright@student.edu', '555-1015', 1, 2022, 6, 3.85, 'Active'),
('Paul', 'Lopez', '2002-05-22', 'Male', 'paul.lopez@student.edu', '555-1016', 1, 2021, 8, 3.52, 'Active'),
('Victor', 'Santos', '2004-06-18', 'Male', 'victor.santos@student.edu', '555-1021', 1, 2023, 4, 3.60, 'Active'),
('Wendy', 'Cruz', '2003-03-25', 'Female', 'wendy.cruz@student.edu', '555-1022', 1, 2022, 6, 3.78, 'Active'),
('Xavier', 'Reyes', '2002-12-08', 'Male', 'xavier.reyes@student.edu', '555-1023', 1, 2021, 8, 3.68, 'Active'),
('Yara', 'Flores', '2004-07-30', 'Female', 'yara.flores@student.edu', '555-1024', 1, 2023, 4, 3.55, 'Active'),
('Zachary', 'Gomez', '2003-01-12', 'Male', 'zachary.gomez@student.edu', '555-1025', 1, 2022, 6, 3.72, 'Active'),

-- Electrical Engineering Students
('Daniel', 'Adams', '2004-02-18', 'Male', 'daniel.adams@student.edu', '555-1004', 2, 2023, 4, 3.45, 'Active'),
('Emma', 'Wilson', '2003-07-25', 'Female', 'emma.wilson@student.edu', '555-1005', 2, 2022, 6, 3.88, 'Active'),
('Frank', 'Moore', '2002-12-30', 'Male', 'frank.moore@student.edu', '555-1006', 2, 2021, 8, 3.55, 'Active'),
('Quinn', 'Hill', '2004-11-07', 'Other', 'quinn.hill@student.edu', '555-1017', 2, 2023, 4, 3.62, 'Active'),
('Aaron', 'Silva', '2003-09-20', 'Male', 'aaron.silva@student.edu', '555-1026', 2, 2022, 6, 3.70, 'Active'),
('Bella', 'Ortiz', '2002-04-15', 'Female', 'bella.ortiz@student.edu', '555-1027', 2, 2021, 8, 3.65, 'Active'),
('Carlos', 'Morales', '2004-08-05', 'Male', 'carlos.morales@student.edu', '555-1028', 2, 2023, 4, 3.48, 'Active'),
('Diana', 'Castro', '2003-02-28', 'Female', 'diana.castro@student.edu', '555-1029', 2, 2022, 6, 3.82, 'Active'),

-- Mathematics Students
('Grace', 'Taylor', '2003-04-12', 'Female', 'grace.taylor@student.edu', '555-1007', 3, 2022, 6, 3.92, 'Active'),
('Henry', 'Clark', '2004-09-08', 'Male', 'henry.clark@student.edu', '555-1008', 3, 2023, 4, 3.38, 'Active'),
('Rachel', 'Scott', '2003-02-14', 'Female', 'rachel.scott@student.edu', '555-1018', 3, 2022, 6, 3.72, 'Active'),
('Ethan', 'Ramos', '2002-10-22', 'Male', 'ethan.ramos@student.edu', '555-1030', 3, 2021, 8, 3.85, 'Active'),
('Fiona', 'Torres', '2004-05-17', 'Female', 'fiona.torres@student.edu', '555-1031', 3, 2023, 4, 3.62, 'Active'),
('Gabriel', 'Jimenez', '2003-12-03', 'Male', 'gabriel.jimenez@student.edu', '555-1032', 3, 2022, 6, 3.74, 'Active'),
('Hannah', 'Ruiz', '2002-07-28', 'Female', 'hannah.ruiz@student.edu', '555-1033', 3, 2021, 8, 3.68, 'Active'),

-- Physics Students
('Iris', 'Lewis', '2003-01-20', 'Female', 'iris.lewis@student.edu', '555-1009', 4, 2022, 6, 3.70, 'Active'),
('Jack', 'Walker', '2002-06-14', 'Male', 'jack.walker@student.edu', '555-1010', 4, 2021, 8, 3.48, 'Active'),
('Sam', 'Green', '2002-09-30', 'Male', 'sam.green@student.edu', '555-1019', 4, 2021, 8, 3.46, 'Active'),
('Isaac', 'Mendez', '2004-03-10', 'Male', 'isaac.mendez@student.edu', '555-1034', 4, 2023, 4, 3.58, 'Active'),
('Julia', 'Vargas', '2003-11-25', 'Female', 'julia.vargas@student.edu', '555-1035', 4, 2022, 6, 3.76, 'Active'),
('Kyle', 'Herrera', '2002-08-08', 'Male', 'kyle.herrera@student.edu', '555-1036', 4, 2021, 8, 3.52, 'Active'),

-- Business Administration Students
('Kate', 'Hall', '2004-03-28', 'Female', 'kate.hall@student.edu', '555-1011', 5, 2023, 4, 3.58, 'Active'),
('Leo', 'Allen', '2003-10-05', 'Male', 'leo.allen@student.edu', '555-1012', 5, 2022, 6, 3.68, 'Active'),
('Tina', 'Baker', '2004-04-25', 'Female', 'tina.baker@student.edu', '555-1020', 5, 2023, 4, 3.54, 'Active'),
('Liam', 'Medina', '2002-02-19', 'Male', 'liam.medina@student.edu', '555-1037', 5, 2021, 8, 3.64, 'Active'),
('Maya', 'Aguilar', '2004-09-14', 'Female', 'maya.aguilar@student.edu', '555-1038', 5, 2023, 4, 3.72, 'Active'),
('Nathan', 'Guzman', '2003-06-07', 'Male', 'nathan.guzman@student.edu', '555-1039', 5, 2022, 6, 3.56, 'Active'),

-- Chemistry Students
('Mia', 'Young', '2002-07-19', 'Female', 'mia.young@student.edu', '555-1013', 6, 2021, 8, 3.78, 'Active'),
('Noah', 'King', '2004-12-01', 'Male', 'noah.king@student.edu', '555-1014', 6, 2023, 4, 3.42, 'Active'),
('Olivia', 'Diaz', '2003-04-22', 'Female', 'olivia.diaz@student.edu', '555-1040', 6, 2022, 6, 3.80, 'Active'),
('Peter', 'Nunez', '2002-11-16', 'Male', 'peter.nunez@student.edu', '555-1041', 6, 2021, 8, 3.62, 'Active'),
('Quinn', 'Marquez', '2004-01-28', 'Other', 'quinn.marquez@student.edu', '555-1042', 6, 2023, 4, 3.50, 'Active'),

-- Mechanical Engineering Students
('Riley', 'Romero', '2003-08-09', 'Other', 'riley.romero@student.edu', '555-1043', 7, 2022, 6, 3.66, 'Active'),
('Sophie', 'Gutierrez', '2002-03-31', 'Female', 'sophie.gutierrez@student.edu', '555-1044', 7, 2021, 8, 3.74, 'Active'),
('Tyler', 'Estrada', '2004-10-12', 'Male', 'tyler.estrada@student.edu', '555-1045', 7, 2023, 4, 3.52, 'Active'),
('Uma', 'Contreras', '2003-05-26', 'Female', 'uma.contreras@student.edu', '555-1046', 7, 2022, 6, 3.70, 'Active'),
('Vincent', 'Maldonado', '2002-12-20', 'Male', 'vincent.maldonado@student.edu', '555-1047', 7, 2021, 8, 3.58, 'Active'),

-- Civil Engineering Students
('William', 'Pena', '2004-07-04', 'Male', 'william.pena@student.edu', '555-1048', 8, 2023, 4, 3.46, 'Active'),
('Xena', 'Rios', '2003-01-18', 'Female', 'xena.rios@student.edu', '555-1049', 8, 2022, 6, 3.68, 'Active'),
('Yusuf', 'Sandoval', '2002-09-02', 'Male', 'yusuf.sandoval@student.edu', '555-1050', 8, 2021, 8, 3.72, 'Active'),
('Zoe', 'Rojas', '2004-04-15', 'Female', 'zoe.rojas@student.edu', '555-1051', 8, 2023, 4, 3.54, 'Active'),

-- Psychology Students
('Adam', 'Campos', '2003-11-29', 'Male', 'adam.campos@student.edu', '555-1052', 9, 2022, 6, 3.62, 'Active'),
('Bianca', 'Navarro', '2002-06-23', 'Female', 'bianca.navarro@student.edu', '555-1053', 9, 2021, 8, 3.76, 'Active'),
('Cameron', 'Soto', '2004-02-07', 'Male', 'cameron.soto@student.edu', '555-1054', 9, 2023, 4, 3.48, 'Active'),
('Delilah', 'Guerrero', '2003-09-13', 'Female', 'delilah.guerrero@student.edu', '555-1055', 9, 2022, 6, 3.70, 'Active'),

-- Economics Students
('Elijah', 'Cortez', '2002-04-28', 'Male', 'elijah.cortez@student.edu', '555-1056', 10, 2021, 8, 3.64, 'Active'),
('Faith', 'Delgado', '2004-11-11', 'Female', 'faith.delgado@student.edu', '555-1057', 10, 2023, 4, 3.58, 'Active'),
('George', 'Fernandez', '2003-07-06', 'Male', 'george.fernandez@student.edu', '555-1058', 10, 2022, 6, 3.72, 'Active'),
('Holly', 'Vazquez', '2002-01-30', 'Female', 'holly.vazquez@student.edu', '555-1059', 10, 2021, 8, 3.68, 'Active'),

-- Additional students for variety
('Ivan', 'Perez', '2004-08-21', 'Male', 'ivan.perez@student.edu', '555-1060', 1, 2023, 4, 3.50, 'Active'),
('Jane', 'Sullivan', '2003-03-14', 'Female', 'jane.sullivan@student.edu', '555-1061', 2, 2022, 6, 3.66, 'Active'),
('Kevin', 'Barnes', '2002-10-07', 'Male', 'kevin.barnes@student.edu', '555-1062', 3, 2021, 8, 3.74, 'Active'),
('Luna', 'Ross', '2004-05-01', 'Female', 'luna.ross@student.edu', '555-1063', 4, 2023, 4, 3.56, 'Active'),
('Mason', 'Henderson', '2003-12-24', 'Male', 'mason.henderson@student.edu', '555-1064', 5, 2022, 6, 3.62, 'Active'),
('Nora', 'Coleman', '2002-07-17', 'Female', 'nora.coleman@student.edu', '555-1065', 6, 2021, 8, 3.70, 'Active');

-- ============================================
-- INSERT INTO COURSES
-- SQL Feature: INSERT with self-referencing foreign key (prerequisites)
-- ============================================
INSERT INTO courses (course_code, course_name, dept_id, credit, prerequisite_id, course_level, max_capacity, description) VALUES
-- Computer Science Courses
('CS101', 'Introduction to Programming', 1, 3, NULL, 'Undergraduate', 60, 'Basic programming concepts using Python'),
('CS201', 'Data Structures', 1, 4, NULL, 'Undergraduate', 50, 'Study of fundamental data structures'),
('CS301', 'Database Systems', 1, 3, NULL, 'Undergraduate', 45, 'Database design and SQL'),
('CS401', 'Artificial Intelligence', 1, 4, NULL, 'Graduate', 30, 'Introduction to AI and machine learning'),
('CS202', 'Algorithms', 1, 4, NULL, 'Undergraduate', 50, 'Algorithm design and analysis'),
('CS302', 'Operating Systems', 1, 4, NULL, 'Undergraduate', 45, 'Operating system concepts and design'),
('CS303', 'Computer Networks', 1, 3, NULL, 'Undergraduate', 45, 'Network protocols and architecture'),
('CS402', 'Machine Learning', 1, 4, NULL, 'Graduate', 35, 'Advanced ML algorithms and applications'),
('CS304', 'Software Engineering', 1, 3, NULL, 'Undergraduate', 50, 'Software development methodologies'),
('CS403', 'Cybersecurity', 1, 3, NULL, 'Graduate', 30, 'Network and application security'),

-- Electrical Engineering Courses
('EE101', 'Circuit Analysis', 2, 3, NULL, 'Undergraduate', 55, 'Basic electrical circuit theory'),
('EE201', 'Digital Electronics', 2, 4, NULL, 'Undergraduate', 48, 'Digital logic and electronics'),
('EE301', 'Control Systems', 2, 3, NULL, 'Undergraduate', 40, 'Feedback control systems'),
('EE401', 'Power Systems', 2, 4, NULL, 'Graduate', 35, 'Electric power generation and distribution'),
('EE202', 'Signals and Systems', 2, 4, NULL, 'Undergraduate', 45, 'Signal processing fundamentals'),
('EE302', 'Microprocessors', 2, 3, NULL, 'Undergraduate', 40, 'Microprocessor architecture and programming'),
('EE402', 'VLSI Design', 2, 4, NULL, 'Graduate', 30, 'Very large scale integration design'),

-- Mathematics Courses
('MATH101', 'Calculus I', 3, 4, NULL, 'Undergraduate', 70, 'Differential calculus'),
('MATH102', 'Calculus II', 3, 4, NULL, 'Undergraduate', 65, 'Integral calculus'),
('MATH201', 'Linear Algebra', 3, 3, NULL, 'Undergraduate', 55, 'Matrices and vector spaces'),
('MATH301', 'Differential Equations', 3, 4, NULL, 'Undergraduate', 45, 'Ordinary and partial differential equations'),
('MATH202', 'Discrete Mathematics', 3, 3, NULL, 'Undergraduate', 55, 'Logic, sets, and combinatorics'),
('MATH302', 'Abstract Algebra', 3, 4, NULL, 'Undergraduate', 40, 'Groups, rings, and fields'),
('MATH401', 'Real Analysis', 3, 4, NULL, 'Graduate', 30, 'Advanced calculus and analysis'),

-- Physics Courses
('PHY101', 'Physics I', 4, 4, NULL, 'Undergraduate', 60, 'Mechanics and thermodynamics'),
('PHY102', 'Physics II', 4, 4, NULL, 'Undergraduate', 58, 'Electricity and magnetism'),
('PHY201', 'Modern Physics', 4, 3, NULL, 'Undergraduate', 50, 'Quantum mechanics and relativity'),
('PHY301', 'Thermodynamics', 4, 3, NULL, 'Undergraduate', 45, 'Classical thermodynamics'),
('PHY302', 'Quantum Mechanics', 4, 4, NULL, 'Undergraduate', 40, 'Quantum theory and applications'),
('PHY401', 'Particle Physics', 4, 4, NULL, 'Graduate', 30, 'Elementary particles and forces'),

-- Business Administration Courses
('BUS101', 'Introduction to Business', 5, 3, NULL, 'Undergraduate', 65, 'Fundamentals of business'),
('BUS201', 'Marketing Management', 5, 3, NULL, 'Undergraduate', 55, 'Marketing principles and strategies'),
('BUS301', 'Financial Accounting', 5, 4, NULL, 'Undergraduate', 50, 'Accounting principles and practices'),
('BUS202', 'Organizational Behavior', 5, 3, NULL, 'Undergraduate', 55, 'Human behavior in organizations'),
('BUS302', 'Operations Management', 5, 3, NULL, 'Undergraduate', 50, 'Production and operations'),
('BUS401', 'Strategic Management', 5, 4, NULL, 'Graduate', 35, 'Business strategy and planning'),

-- Chemistry Courses
('CHEM101', 'General Chemistry', 6, 4, NULL, 'Undergraduate', 60, 'Basic chemistry concepts'),
('CHEM201', 'Organic Chemistry', 6, 4, NULL, 'Undergraduate', 52, 'Study of organic compounds'),
('CHEM301', 'Physical Chemistry', 6, 3, NULL, 'Undergraduate', 45, 'Thermodynamics and kinetics'),
('CHEM202', 'Analytical Chemistry', 6, 4, NULL, 'Undergraduate', 50, 'Chemical analysis techniques'),
('CHEM302', 'Inorganic Chemistry', 6, 3, NULL, 'Undergraduate', 45, 'Inorganic compounds and reactions'),
('CHEM401', 'Biochemistry', 6, 4, NULL, 'Graduate', 35, 'Chemistry of biological systems'),

-- Mechanical Engineering Courses
('ME101', 'Engineering Mechanics', 7, 4, NULL, 'Undergraduate', 55, 'Statics and dynamics'),
('ME201', 'Thermodynamics', 7, 3, NULL, 'Undergraduate', 50, 'Heat and energy systems'),
('ME301', 'Fluid Mechanics', 7, 4, NULL, 'Undergraduate', 45, 'Fluid flow and dynamics'),
('ME302', 'Machine Design', 7, 3, NULL, 'Undergraduate', 45, 'Design of mechanical components'),
('ME401', 'Robotics', 7, 4, NULL, 'Graduate', 30, 'Robot kinematics and control'),

-- Civil Engineering Courses
('CE101', 'Engineering Drawing', 8, 3, NULL, 'Undergraduate', 60, 'Technical drawing and CAD'),
('CE201', 'Structural Analysis', 8, 4, NULL, 'Undergraduate', 50, 'Analysis of structures'),
('CE301', 'Geotechnical Engineering', 8, 3, NULL, 'Undergraduate', 45, 'Soil mechanics and foundations'),
('CE302', 'Transportation Engineering', 8, 3, NULL, 'Undergraduate', 45, 'Highway and traffic engineering'),
('CE401', 'Advanced Structural Design', 8, 4, NULL, 'Graduate', 30, 'Advanced structural systems'),

-- Psychology Courses
('PSY101', 'Introduction to Psychology', 9, 3, NULL, 'Undergraduate', 70, 'Basic psychological concepts'),
('PSY201', 'Developmental Psychology', 9, 3, NULL, 'Undergraduate', 55, 'Human development across lifespan'),
('PSY301', 'Cognitive Psychology', 9, 4, NULL, 'Undergraduate', 50, 'Mental processes and cognition'),
('PSY302', 'Social Psychology', 9, 3, NULL, 'Undergraduate', 50, 'Social behavior and interaction'),
('PSY401', 'Clinical Psychology', 9, 4, NULL, 'Graduate', 35, 'Psychological disorders and treatment'),

-- Economics Courses
('ECON101', 'Microeconomics', 10, 3, NULL, 'Undergraduate', 65, 'Individual economic behavior'),
('ECON102', 'Macroeconomics', 10, 3, NULL, 'Undergraduate', 65, 'National and global economics'),
('ECON201', 'Econometrics', 10, 4, NULL, 'Undergraduate', 50, 'Statistical methods in economics'),
('ECON301', 'International Economics', 10, 3, NULL, 'Undergraduate', 45, 'Global trade and finance'),
('ECON401', 'Advanced Economic Theory', 10, 4, NULL, 'Graduate', 30, 'Advanced microeconomic theory');

-- Update prerequisite relationships
UPDATE courses SET prerequisite_id = 1 WHERE course_id = 2;   -- CS201 requires CS101
UPDATE courses SET prerequisite_id = 2 WHERE course_id = 5;   -- CS202 requires CS201
UPDATE courses SET prerequisite_id = 2 WHERE course_id = 6;   -- CS302 requires CS201
UPDATE courses SET prerequisite_id = 18 WHERE course_id = 19; -- MATH102 requires MATH101
UPDATE courses SET prerequisite_id = 25 WHERE course_id = 26; -- PHY102 requires PHY101
UPDATE courses SET prerequisite_id = 40 WHERE course_id = 41; -- CHEM201 requires CHEM101

-- ============================================
-- INSERT INTO CLASSES
-- SQL Feature: INSERT with ENUM and TIME values
-- ============================================
INSERT INTO classes (course_id, faculty_id, semester, academic_year, schedule_day, schedule_time, room, class_type, max_students) VALUES
-- Fall 2024 Classes - Computer Science
(1, 1, 'Fall', '2024-2025', 'Monday', '09:00:00', 'CS-101', 'Lecture', 60),
(2, 2, 'Fall', '2024-2025', 'Tuesday', '10:00:00', 'CS-102', 'Lecture', 50),
(3, 3, 'Fall', '2024-2025', 'Wednesday', '11:00:00', 'CS-103', 'Lecture', 45),
(4, 1, 'Fall', '2024-2025', 'Thursday', '14:00:00', 'CS-201', 'Lecture', 30),
(5, 2, 'Fall', '2024-2025', 'Friday', '09:00:00', 'CS-104', 'Lecture', 50),
(6, 4, 'Fall', '2024-2025', 'Monday', '14:00:00', 'CS-105', 'Lecture', 45),
(7, 5, 'Fall', '2024-2025', 'Tuesday', '13:00:00', 'CS-106', 'Lecture', 45),

-- Electrical Engineering
(11, 6, 'Fall', '2024-2025', 'Monday', '10:00:00', 'EE-101', 'Lecture', 55),
(12, 7, 'Fall', '2024-2025', 'Tuesday', '13:00:00', 'EE-102', 'Lecture', 48),
(13, 8, 'Fall', '2024-2025', 'Wednesday', '14:00:00', 'EE-103', 'Lecture', 40),
(14, 6, 'Fall', '2024-2025', 'Thursday', '10:00:00', 'EE-201', 'Lecture', 35),
(15, 9, 'Fall', '2024-2025', 'Friday', '11:00:00', 'EE-104', 'Lecture', 45),

-- Mathematics
(18, 11, 'Fall', '2024-2025', 'Monday', '08:00:00', 'MATH-101', 'Lecture', 70),
(19, 12, 'Fall', '2024-2025', 'Tuesday', '08:00:00', 'MATH-102', 'Lecture', 65),
(20, 13, 'Fall', '2024-2025', 'Wednesday', '09:00:00', 'MATH-103', 'Lecture', 55),
(21, 11, 'Fall', '2024-2025', 'Thursday', '11:00:00', 'MATH-201', 'Lecture', 45),
(22, 14, 'Fall', '2024-2025', 'Friday', '10:00:00', 'MATH-104', 'Lecture', 55),

-- Physics
(25, 16, 'Fall', '2024-2025', 'Monday', '13:00:00', 'PHY-101', 'Lecture', 60),
(26, 17, 'Fall', '2024-2025', 'Tuesday', '14:00:00', 'PHY-102', 'Lecture', 58),
(27, 18, 'Fall', '2024-2025', 'Wednesday', '15:00:00', 'PHY-103', 'Lecture', 50),
(28, 16, 'Fall', '2024-2025', 'Thursday', '13:00:00', 'PHY-104', 'Lecture', 45),

-- Business Administration
(32, 21, 'Fall', '2024-2025', 'Monday', '11:00:00', 'BUS-101', 'Lecture', 65),
(33, 22, 'Fall', '2024-2025', 'Tuesday', '11:00:00', 'BUS-102', 'Lecture', 55),
(34, 21, 'Fall', '2024-2025', 'Wednesday', '13:00:00', 'BUS-103', 'Lecture', 50),
(35, 23, 'Fall', '2024-2025', 'Thursday', '14:00:00', 'BUS-104', 'Lecture', 55),

-- Chemistry
(40, 25, 'Fall', '2024-2025', 'Monday', '15:00:00', 'CHEM-101', 'Lecture', 60),
(41, 26, 'Fall', '2024-2025', 'Tuesday', '15:00:00', 'CHEM-102', 'Lecture', 52),
(42, 27, 'Fall', '2024-2025', 'Thursday', '15:00:00', 'CHEM-103', 'Lecture', 45),
(43, 25, 'Fall', '2024-2025', 'Friday', '14:00:00', 'CHEM-104', 'Lecture', 50),

-- Mechanical Engineering
(46, 29, 'Fall', '2024-2025', 'Monday', '09:00:00', 'ME-101', 'Lecture', 55),
(47, 30, 'Fall', '2024-2025', 'Tuesday', '10:00:00', 'ME-102', 'Lecture', 50),
(48, 31, 'Fall', '2024-2025', 'Wednesday', '11:00:00', 'ME-103', 'Lecture', 45),
(49, 29, 'Fall', '2024-2025', 'Thursday', '09:00:00', 'ME-104', 'Lecture', 45),

-- Civil Engineering
(51, 33, 'Fall', '2024-2025', 'Monday', '10:00:00', 'CE-101', 'Lecture', 60),
(52, 34, 'Fall', '2024-2025', 'Tuesday', '11:00:00', 'CE-102', 'Lecture', 50),
(53, 35, 'Fall', '2024-2025', 'Wednesday', '12:00:00', 'CE-103', 'Lecture', 45),
(54, 33, 'Fall', '2024-2025', 'Thursday', '10:00:00', 'CE-104', 'Lecture', 45),

-- Psychology
(56, 37, 'Fall', '2024-2025', 'Monday', '14:00:00', 'PSY-101', 'Lecture', 70),
(57, 38, 'Fall', '2024-2025', 'Tuesday', '13:00:00', 'PSY-102', 'Lecture', 55),
(58, 39, 'Fall', '2024-2025', 'Wednesday', '14:00:00', 'PSY-103', 'Lecture', 50),
(59, 37, 'Fall', '2024-2025', 'Thursday', '15:00:00', 'PSY-104', 'Lecture', 50),

-- Economics
(58, 41, 'Fall', '2024-2025', 'Monday', '12:00:00', 'ECON-101', 'Lecture', 65),
(59, 42, 'Fall', '2024-2025', 'Tuesday', '12:00:00', 'ECON-102', 'Lecture', 65),
(60, 43, 'Fall', '2024-2025', 'Wednesday', '13:00:00', 'ECON-103', 'Lecture', 50),
(61, 41, 'Fall', '2024-2025', 'Thursday', '12:00:00', 'ECON-104', 'Lecture', 45);

-- ============================================
-- INSERT INTO ENROLLMENTS
-- SQL Feature: INSERT with composite unique constraint
-- ============================================
INSERT INTO enrollments (student_id, course_id, semester, academic_year, grade, grade_points, status) VALUES
-- Computer Science Students
(1, 1, 'Fall', '2024-2025', 'A', 4.00, 'Completed'),
(1, 2, 'Fall', '2024-2025', 'A-', 3.75, 'Completed'),
(1, 18, 'Fall', '2024-2025', 'B+', 3.50, 'Completed'),
(1, 3, 'Fall', '2024-2025', NULL, NULL, 'Enrolled'),

(2, 1, 'Fall', '2024-2025', 'B+', 3.50, 'Completed'),
(2, 2, 'Fall', '2024-2025', NULL, NULL, 'Enrolled'),
(2, 5, 'Fall', '2024-2025', NULL, NULL, 'Enrolled'),
(2, 18, 'Fall', '2024-2025', NULL, NULL, 'Enrolled'),

(3, 1, 'Fall', '2024-2025', 'A-', 3.75, 'Completed'),
(3, 3, 'Fall', '2024-2025', NULL, NULL, 'Enrolled'),
(3, 18, 'Fall', '2024-2025', NULL, NULL, 'Enrolled'),
(3, 20, 'Fall', '2024-2025', NULL, NULL, 'Enrolled'),

(4, 1, 'Fall', '2024-2025', 'B', 3.00, 'Completed'),
(4, 2, 'Fall', '2024-2025', NULL, NULL, 'Enrolled'),
(4, 6, 'Fall', '2024-2025', NULL, NULL, 'Enrolled'),

(5, 1, 'Fall', '2024-2025', 'A', 4.00, 'Completed'),
(5, 18, 'Fall', '2024-2025', 'A-', 3.75, 'Completed'),
(5, 3, 'Fall', '2024-2025', NULL, NULL, 'Enrolled'),
(5, 20, 'Fall', '2024-2025', NULL, NULL, 'Enrolled'),

(6, 1, 'Fall', '2024-2025', 'B+', 3.50, 'Completed'),
(6, 5, 'Fall', '2024-2025', NULL, NULL, 'Enrolled'),
(6, 18, 'Fall', '2024-2025', NULL, NULL, 'Enrolled'),

(7, 1, 'Fall', '2024-2025', 'A-', 3.75, 'Completed'),
(7, 2, 'Fall', '2024-2025', NULL, NULL, 'Enrolled'),
(7, 18, 'Fall', '2024-2025', NULL, NULL, 'Enrolled'),

(8, 1, 'Fall', '2024-2025', 'B', 3.00, 'Completed'),
(8, 3, 'Fall', '2024-2025', NULL, NULL, 'Enrolled'),
(8, 18, 'Fall', '2024-2025', NULL, NULL, 'Enrolled'),

(9, 1, 'Fall', '2024-2025', 'A', 4.00, 'Completed'),
(9, 2, 'Fall', '2024-2025', NULL, NULL, 'Enrolled'),
(9, 18, 'Fall', '2024-2025', NULL, NULL, 'Enrolled'),

(10, 1, 'Fall', '2024-2025', 'B+', 3.50, 'Completed'),
(10, 5, 'Fall', '2024-2025', NULL, NULL, 'Enrolled'),
(10, 18, 'Fall', '2024-2025', NULL, NULL, 'Enrolled'),

(60, 1, 'Fall', '2024-2025', NULL, NULL, 'Enrolled'),
(60, 18, 'Fall', '2024-2025', NULL, NULL, 'Enrolled'),

-- Electrical Engineering Students
(11, 11, 'Fall', '2024-2025', 'A', 4.00, 'Completed'),
(11, 12, 'Fall', '2024-2025', NULL, NULL, 'Enrolled'),
(11, 18, 'Fall', '2024-2025', NULL, NULL, 'Enrolled'),

(12, 11, 'Fall', '2024-2025', 'B+', 3.50, 'Completed'),
(12, 12, 'Fall', '2024-2025', NULL, NULL, 'Enrolled'),
(12, 19, 'Fall', '2024-2025', NULL, NULL, 'Enrolled'),

(13, 11, 'Fall', '2024-2025', 'A-', 3.75, 'Completed'),
(13, 12, 'Fall', '2024-2025', NULL, NULL, 'Enrolled'),
(13, 18, 'Fall', '2024-2025', NULL, NULL, 'Enrolled'),

(14, 11, 'Fall', '2024-2025', 'B', 3.00, 'Completed'),
(14, 12, 'Fall', '2024-2025', NULL, NULL, 'Enrolled'),
(14, 18, 'Fall', '2024-2025', NULL, NULL, 'Enrolled'),

(17, 11, 'Fall', '2024-2025', NULL, NULL, 'Enrolled'),
(17, 18, 'Fall', '2024-2025', NULL, NULL, 'Enrolled'),
(17, 25, 'Fall', '2024-2025', NULL, NULL, 'Enrolled'),

(26, 11, 'Fall', '2024-2025', NULL, NULL, 'Enrolled'),
(26, 12, 'Fall', '2024-2025', NULL, NULL, 'Enrolled'),

(27, 11, 'Fall', '2024-2025', NULL, NULL, 'Enrolled'),
(27, 18, 'Fall', '2024-2025', NULL, NULL, 'Enrolled'),

(28, 11, 'Fall', '2024-2025', NULL, NULL, 'Enrolled'),
(28, 12, 'Fall', '2024-2025', NULL, NULL, 'Enrolled'),

(61, 11, 'Fall', '2024-2025', NULL, NULL, 'Enrolled'),
(61, 18, 'Fall', '2024-2025', NULL, NULL, 'Enrolled'),

-- Mathematics Students
(19, 18, 'Fall', '2024-2025', 'A', 4.00, 'Completed'),
(19, 19, 'Fall', '2024-2025', 'A-', 3.75, 'Completed'),
(19, 20, 'Fall', '2024-2025', NULL, NULL, 'Enrolled'),

(20, 18, 'Fall', '2024-2025', 'B+', 3.50, 'Completed'),
(20, 19, 'Fall', '2024-2025', NULL, NULL, 'Enrolled'),
(20, 20, 'Fall', '2024-2025', NULL, NULL, 'Enrolled'),

(21, 18, 'Fall', '2024-2025', 'A', 4.00, 'Completed'),
(21, 20, 'Fall', '2024-2025', NULL, NULL, 'Enrolled'),
(21, 21, 'Fall', '2024-2025', NULL, NULL, 'Enrolled'),

(30, 18, 'Fall', '2024-2025', NULL, NULL, 'Enrolled'),
(30, 19, 'Fall', '2024-2025', NULL, NULL, 'Enrolled'),

(31, 18, 'Fall', '2024-2025', NULL, NULL, 'Enrolled'),
(31, 20, 'Fall', '2024-2025', NULL, NULL, 'Enrolled'),

(32, 18, 'Fall', '2024-2025', NULL, NULL, 'Enrolled'),
(32, 19, 'Fall', '2024-2025', NULL, NULL, 'Enrolled'),

(33, 18, 'Fall', '2024-2025', NULL, NULL, 'Enrolled'),
(33, 20, 'Fall', '2024-2025', NULL, NULL, 'Enrolled'),

(62, 18, 'Fall', '2024-2025', NULL, NULL, 'Enrolled'),
(62, 20, 'Fall', '2024-2025', NULL, NULL, 'Enrolled'),

-- Physics Students
(22, 25, 'Fall', '2024-2025', 'A-', 3.75, 'Completed'),
(22, 26, 'Fall', '2024-2025', NULL, NULL, 'Enrolled'),
(22, 18, 'Fall', '2024-2025', NULL, NULL, 'Enrolled'),

(23, 25, 'Fall', '2024-2025', 'B+', 3.50, 'Completed'),
(23, 26, 'Fall', '2024-2025', NULL, NULL, 'Enrolled'),
(23, 18, 'Fall', '2024-2025', NULL, NULL, 'Enrolled'),

(24, 25, 'Fall', '2024-2025', 'A', 4.00, 'Completed'),
(24, 27, 'Fall', '2024-2025', NULL, NULL, 'Enrolled'),
(24, 19, 'Fall', '2024-2025', NULL, NULL, 'Enrolled'),

(34, 25, 'Fall', '2024-2025', NULL, NULL, 'Enrolled'),
(34, 18, 'Fall', '2024-2025', NULL, NULL, 'Enrolled'),

(35, 25, 'Fall', '2024-2025', NULL, NULL, 'Enrolled'),
(35, 26, 'Fall', '2024-2025', NULL, NULL, 'Enrolled'),

(36, 25, 'Fall', '2024-2025', NULL, NULL, 'Enrolled'),
(36, 18, 'Fall', '2024-2025', NULL, NULL, 'Enrolled'),

(63, 25, 'Fall', '2024-2025', NULL, NULL, 'Enrolled'),
(63, 18, 'Fall', '2024-2025', NULL, NULL, 'Enrolled'),

-- Business Administration Students
(37, 32, 'Fall', '2024-2025', 'B+', 3.50, 'Completed'),
(37, 33, 'Fall', '2024-2025', NULL, NULL, 'Enrolled'),
(37, 58, 'Fall', '2024-2025', NULL, NULL, 'Enrolled'),

(38, 32, 'Fall', '2024-2025', 'A', 4.00, 'Completed'),
(38, 33, 'Fall', '2024-2025', NULL, NULL, 'Enrolled'),
(38, 58, 'Fall', '2024-2025', NULL, NULL, 'Enrolled'),

(39, 32, 'Fall', '2024-2025', 'A-', 3.75, 'Completed'),
(39, 33, 'Fall', '2024-2025', NULL, NULL, 'Enrolled'),
(39, 18, 'Fall', '2024-2025', NULL, NULL, 'Enrolled'),

(64, 32, 'Fall', '2024-2025', NULL, NULL, 'Enrolled'),
(64, 58, 'Fall', '2024-2025', NULL, NULL, 'Enrolled'),

-- Chemistry Students
(40, 40, 'Fall', '2024-2025', 'A', 4.00, 'Completed'),
(40, 41, 'Fall', '2024-2025', NULL, NULL, 'Enrolled'),
(40, 18, 'Fall', '2024-2025', NULL, NULL, 'Enrolled'),

(41, 40, 'Fall', '2024-2025', 'B+', 3.50, 'Completed'),
(41, 41, 'Fall', '2024-2025', NULL, NULL, 'Enrolled'),
(41, 18, 'Fall', '2024-2025', NULL, NULL, 'Enrolled'),

(42, 40, 'Fall', '2024-2025', 'A-', 3.75, 'Completed'),
(42, 18, 'Fall', '2024-2025', NULL, NULL, 'Enrolled'),
(42, 25, 'Fall', '2024-2025', NULL, NULL, 'Enrolled'),

(65, 40, 'Fall', '2024-2025', NULL, NULL, 'Enrolled'),
(65, 18, 'Fall', '2024-2025', NULL, NULL, 'Enrolled'),

-- Mechanical Engineering Students
(43, 46, 'Fall', '2024-2025', 'B+', 3.50, 'Completed'),
(43, 47, 'Fall', '2024-2025', NULL, NULL, 'Enrolled'),
(43, 18, 'Fall', '2024-2025', NULL, NULL, 'Enrolled'),

(44, 46, 'Fall', '2024-2025', 'A-', 3.75, 'Completed'),
(44, 47, 'Fall', '2024-2025', NULL, NULL, 'Enrolled'),
(44, 25, 'Fall', '2024-2025', NULL, NULL, 'Enrolled'),

(45, 46, 'Fall', '2024-2025', 'A', 4.00, 'Completed'),
(45, 48, 'Fall', '2024-2025', NULL, NULL, 'Enrolled'),
(45, 18, 'Fall', '2024-2025', NULL, NULL, 'Enrolled'),

(46, 46, 'Fall', '2024-2025', NULL, NULL, 'Enrolled'),
(46, 18, 'Fall', '2024-2025', NULL, NULL, 'Enrolled'),

(47, 46, 'Fall', '2024-2025', NULL, NULL, 'Enrolled'),
(47, 47, 'Fall', '2024-2025', NULL, NULL, 'Enrolled'),

-- Civil Engineering Students
(48, 51, 'Fall', '2024-2025', 'B', 3.00, 'Completed'),
(48, 52, 'Fall', '2024-2025', NULL, NULL, 'Enrolled'),
(48, 18, 'Fall', '2024-2025', NULL, NULL, 'Enrolled'),

(49, 51, 'Fall', '2024-2025', 'A-', 3.75, 'Completed'),
(49, 52, 'Fall', '2024-2025', NULL, NULL, 'Enrolled'),
(49, 25, 'Fall', '2024-2025', NULL, NULL, 'Enrolled'),

(50, 51, 'Fall', '2024-2025', 'A', 4.00, 'Completed'),
(50, 53, 'Fall', '2024-2025', NULL, NULL, 'Enrolled'),
(50, 18, 'Fall', '2024-2025', NULL, NULL, 'Enrolled'),

(51, 51, 'Fall', '2024-2025', NULL, NULL, 'Enrolled'),
(51, 18, 'Fall', '2024-2025', NULL, NULL, 'Enrolled'),

-- Psychology Students
(52, 56, 'Fall', '2024-2025', 'A', 4.00, 'Completed'),
(52, 57, 'Fall', '2024-2025', NULL, NULL, 'Enrolled'),
(52, 18, 'Fall', '2024-2025', NULL, NULL, 'Enrolled'),

(53, 56, 'Fall', '2024-2025', 'B+', 3.50, 'Completed'),
(53, 57, 'Fall', '2024-2025', NULL, NULL, 'Enrolled'),
(53, 58, 'Fall', '2024-2025', NULL, NULL, 'Enrolled'),

(54, 56, 'Fall', '2024-2025', 'A-', 3.75, 'Completed'),
(54, 58, 'Fall', '2024-2025', NULL, NULL, 'Enrolled'),
(54, 18, 'Fall', '2024-2025', NULL, NULL, 'Enrolled'),

(55, 56, 'Fall', '2024-2025', NULL, NULL, 'Enrolled'),
(55, 18, 'Fall', '2024-2025', NULL, NULL, 'Enrolled'),

-- Economics Students
(56, 58, 'Fall', '2024-2025', 'A-', 3.75, 'Completed'),
(56, 59, 'Fall', '2024-2025', NULL, NULL, 'Enrolled'),
(56, 18, 'Fall', '2024-2025', NULL, NULL, 'Enrolled'),

(57, 58, 'Fall', '2024-2025', 'B+', 3.50, 'Completed'),
(57, 59, 'Fall', '2024-2025', NULL, NULL, 'Enrolled'),
(57, 18, 'Fall', '2024-2025', NULL, NULL, 'Enrolled'),

(58, 58, 'Fall', '2024-2025', 'A', 4.00, 'Completed'),
(58, 59, 'Fall', '2024-2025', NULL, NULL, 'Enrolled'),
(58, 18, 'Fall', '2024-2025', NULL, NULL, 'Enrolled'),

(59, 58, 'Fall', '2024-2025', NULL, NULL, 'Enrolled'),
(59, 18, 'Fall', '2024-2025', NULL, NULL, 'Enrolled');

-- ============================================
-- INSERT INTO ATTENDANCE
-- SQL Feature: INSERT with DATE and TIMESTAMP
-- ============================================
INSERT INTO attendance (student_id, class_id, attendance_date, status, remarks) VALUES
-- Week 1 - September 2-6, 2024
(1, 1, '2024-09-02', 'Present', NULL),
(1, 2, '2024-09-03', 'Present', NULL),
(1, 18, '2024-09-04', 'Present', NULL),
(2, 1, '2024-09-02', 'Present', NULL),
(2, 2, '2024-09-03', 'Late', 'Arrived 10 minutes late'),
(2, 18, '2024-09-04', 'Present', NULL),
(3, 1, '2024-09-02', 'Absent', 'Medical leave'),
(3, 3, '2024-09-04', 'Present', NULL),
(3, 18, '2024-09-04', 'Present', NULL),
(4, 1, '2024-09-02', 'Present', NULL),
(4, 2, '2024-09-03', 'Present', NULL),
(5, 1, '2024-09-02', 'Present', NULL),
(5, 3, '2024-09-04', 'Present', NULL),
(5, 18, '2024-09-04', 'Present', NULL),

-- Electrical Engineering students
(11, 11, '2024-09-02', 'Present', NULL),
(11, 12, '2024-09-03', 'Present', NULL),
(11, 18, '2024-09-04', 'Present', NULL),
(12, 11, '2024-09-02', 'Present', NULL),
(12, 12, '2024-09-03', 'Late', 'Traffic'),
(13, 11, '2024-09-02', 'Present', NULL),
(13, 12, '2024-09-03', 'Present', NULL),

-- Mathematics students
(19, 18, '2024-09-02', 'Present', NULL),
(19, 19, '2024-09-03', 'Present', NULL),
(19, 20, '2024-09-04', 'Present', NULL),
(20, 18, '2024-09-02', 'Present', NULL),
(20, 19, '2024-09-03', 'Present', NULL),
(21, 18, '2024-09-02', 'Present', NULL),
(21, 20, '2024-09-04', 'Present', NULL),

-- Physics students
(22, 25, '2024-09-02', 'Present', NULL),
(22, 26, '2024-09-03', 'Present', NULL),
(23, 25, '2024-09-02', 'Present', NULL),
(23, 26, '2024-09-03', 'Absent', 'Sick'),
(24, 25, '2024-09-02', 'Present', NULL),

-- Business students
(37, 32, '2024-09-02', 'Present', NULL),
(37, 33, '2024-09-03', 'Present', NULL),
(38, 32, '2024-09-02', 'Present', NULL),
(38, 33, '2024-09-03', 'Present', NULL),

-- Chemistry students
(40, 40, '2024-09-02', 'Present', NULL),
(40, 41, '2024-09-03', 'Present', NULL),
(41, 40, '2024-09-02', 'Present', NULL),
(41, 41, '2024-09-03', 'Late', 'Lab preparation'),

-- Week 2 - September 9-13, 2024
(1, 1, '2024-09-09', 'Present', NULL),
(1, 2, '2024-09-10', 'Present', NULL),
(1, 18, '2024-09-11', 'Present', NULL),
(2, 1, '2024-09-09', 'Present', NULL),
(2, 2, '2024-09-10', 'Present', NULL),
(2, 18, '2024-09-11', 'Present', NULL),
(3, 1, '2024-09-09', 'Present', NULL),
(3, 3, '2024-09-11', 'Present', NULL),
(3, 18, '2024-09-11', 'Excused', 'University event'),
(4, 1, '2024-09-09', 'Present', NULL),
(4, 2, '2024-09-10', 'Present', NULL),
(5, 1, '2024-09-09', 'Present', NULL),
(5, 3, '2024-09-11', 'Present', NULL),

(11, 11, '2024-09-09', 'Present', NULL),
(11, 12, '2024-09-10', 'Present', NULL),
(12, 11, '2024-09-09', 'Present', NULL),
(12, 12, '2024-09-10', 'Present', NULL),
(13, 11, '2024-09-09', 'Absent', 'Family emergency'),
(13, 12, '2024-09-10', 'Present', NULL),

(19, 18, '2024-09-09', 'Present', NULL),
(19, 19, '2024-09-10', 'Present', NULL),
(20, 18, '2024-09-09', 'Present', NULL),
(20, 19, '2024-09-10', 'Present', NULL),

(22, 25, '2024-09-09', 'Present', NULL),
(22, 26, '2024-09-10', 'Present', NULL),
(23, 25, '2024-09-09', 'Present', NULL),
(23, 26, '2024-09-10', 'Present', NULL),

-- Week 3 - September 16-20, 2024
(1, 1, '2024-09-16', 'Present', NULL),
(1, 2, '2024-09-17', 'Present', NULL),
(2, 1, '2024-09-16', 'Present', NULL),
(2, 2, '2024-09-17', 'Present', NULL),
(3, 1, '2024-09-16', 'Late', 'Transportation issue'),
(3, 3, '2024-09-18', 'Present', NULL),

(11, 11, '2024-09-16', 'Present', NULL),
(11, 12, '2024-09-17', 'Present', NULL),
(12, 11, '2024-09-16', 'Present', NULL),
(12, 12, '2024-09-17', 'Present', NULL),

(19, 18, '2024-09-16', 'Present', NULL),
(19, 19, '2024-09-17', 'Present', NULL),
(20, 18, '2024-09-16', 'Present', NULL),

(22, 25, '2024-09-16', 'Present', NULL),
(23, 25, '2024-09-16', 'Present', NULL),

(37, 32, '2024-09-16', 'Present', NULL),
(38, 32, '2024-09-16', 'Present', NULL),

(40, 40, '2024-09-16', 'Present', NULL),
(41, 40, '2024-09-16', 'Present', NULL),

-- Week 4 - September 23-27, 2024
(1, 1, '2024-09-23', 'Present', NULL),
(1, 2, '2024-09-24', 'Present', NULL),
(2, 1, '2024-09-23', 'Absent', 'Sick'),
(2, 2, '2024-09-24', 'Present', NULL),
(3, 1, '2024-09-23', 'Present', NULL),
(3, 3, '2024-09-25', 'Present', NULL),

(11, 11, '2024-09-23', 'Present', NULL),
(11, 12, '2024-09-24', 'Present', NULL),
(12, 11, '2024-09-23', 'Present', NULL),

(19, 18, '2024-09-23', 'Present', NULL),
(19, 19, '2024-09-24', 'Present', NULL),
(20, 18, '2024-09-23', 'Present', NULL),

(22, 25, '2024-09-23', 'Present', NULL),
(23, 25, '2024-09-23', 'Present', NULL),

-- Week 5 - September 30 - October 4, 2024
(1, 1, '2024-09-30', 'Present', NULL),
(1, 2, '2024-10-01', 'Present', NULL),
(2, 1, '2024-09-30', 'Present', NULL),
(2, 2, '2024-10-01', 'Present', NULL),
(3, 1, '2024-09-30', 'Present', NULL),

(11, 11, '2024-09-30', 'Present', NULL),
(12, 11, '2024-09-30', 'Present', NULL),
(13, 11, '2024-09-30', 'Present', NULL),

(19, 18, '2024-09-30', 'Present', NULL),
(20, 18, '2024-09-30', 'Present', NULL),

(22, 25, '2024-09-30', 'Present', NULL),
(23, 25, '2024-09-30', 'Present', NULL),

(37, 32, '2024-09-30', 'Present', NULL),
(38, 32, '2024-09-30', 'Present', NULL),

(40, 40, '2024-09-30', 'Present', NULL),
(41, 40, '2024-09-30', 'Present', NULL);
