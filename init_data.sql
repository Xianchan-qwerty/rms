CREATE TABLE IF NOT EXISTS departments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    code VARCHAR(10) NOT NULL UNIQUE,
    name VARCHAR(100) NOT NULL
);

CREATE TABLE IF NOT EXISTS submissions_master (
    id INT AUTO_INCREMENT PRIMARY KEY,
    category VARCHAR(50) NOT NULL,
    item_name VARCHAR(255) NOT NULL,
    sort_order INT NOT NULL,
    UNIQUE(category, item_name)
);

CREATE TABLE IF NOT EXISTS submission_records (
    id INT AUTO_INCREMENT PRIMARY KEY,
    department_id INT NOT NULL,
    submission_id INT NOT NULL,
    file_path VARCHAR(255),
    date_submitted DATETIME,
    status ENUM('PENDING','COMPLIED') DEFAULT 'PENDING',
    FOREIGN KEY (department_id) REFERENCES departments(id) ON DELETE CASCADE,
    FOREIGN KEY (submission_id) REFERENCES submissions_master(id) ON DELETE CASCADE
);


INSERT IGNORE INTO departments (code, name) VALUES
('CAE', 'College of Arts & Education'),
('COB', 'College of Business'),
('COA', 'College of Accountancy'),
('CITE', 'College of IT & Engineering'),
('CIHM', 'College of Hospitality Management'),
('CON', 'College of Nursing'),
('SOM', 'School of Medicine'),
('CMT', 'College of Medical Technology'),
('COP', 'College of Pharmacy');

INSERT IGNORE INTO submissions_master (category, item_name, sort_order) VALUES
('COMPLIANCE','Action Plan',1),
('COMPLIANCE','Enrollment Forecast:',2),
('COMPLIANCE','Consultation Hour Schedule',3),
('COMPLIANCE','Classroom Hour Schedule',4),
('COMPLIANCE','Admin/Office Hour Schedule',5),
('COMPLIANCE','Faculty Profile',6),
('COMPLIANCE','Class Program',7),
('COMPLIANCE','List of Textbooks for Recommendation',8),
('COMPLIANCE','Teaching Load',9),
('COMPLIANCE','Dean''s Daily Monitoring Report (Google Meet Links)',10),
('COMPLIANCE','First Day of Classes Report',11),
('COMPLIANCE','Faculty Letter of Intent',12);

INSERT IGNORE INTO submissions_master (category, item_name, sort_order) VALUES
('MOM','August',13),
('MOM','September',14),
('MOM','October',15),
('MOM','November',16),
('MOM','December',17);

INSERT IGNORE INTO submissions_master (category, item_name, sort_order) VALUES
('MONTHLY','Monthly Class Observation',18),
('MONTHLY','August',19),
('MONTHLY','September',20),
('MONTHLY','October',21),
('MONTHLY','November',22),
('MONTHLY','December',23);

INSERT IGNORE INTO submissions_master (category, item_name, sort_order) VALUES
('ANNUAL','Faculty Development Plan',24),
('ANNUAL','Calendar of Activities',25),
('ANNUAL','Operational Plan',26);


DELETE FROM submissions_master 
WHERE category = 'MONTHLY' 
AND item_name = 'Monthly Class Observation';

UPDATE submissions_master SET sort_order = 18 WHERE category='MONTHLY' AND item_name='August';
UPDATE submissions_master SET sort_order = 19 WHERE category='MONTHLY' AND item_name='September';
UPDATE submissions_master SET sort_order = 20 WHERE category='MONTHLY' AND item_name='October';
UPDATE submissions_master SET sort_order = 21 WHERE category='MONTHLY' AND item_name='November';
UPDATE submissions_master SET sort_order = 22 WHERE category='MONTHLY' AND item_name='December';

UPDATE submissions_master SET sort_order = 23 WHERE category='ANNUAL' AND item_name='Faculty Development Plan';
UPDATE submissions_master SET sort_order = 24 WHERE category='ANNUAL' AND item_name='Calendar of Activities';
UPDATE submissions_master SET sort_order = 25 WHERE category='ANNUAL' AND item_name='Operational Plan';
