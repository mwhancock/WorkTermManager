CREATE DATABASE StudentWorkTerms;

USE StudentWorkTerms;

CREATE TABLE Students (
    studentID INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(32),
    program VARCHAR(32),
    yearOfStudy INT,
    contactInfo VARCHAR(64),
    gpa FLOAT,
    workTermStatus ENUM('Completed', 'In Progress', 'Required') NOT NULL
) AUTO_INCREMENT = 101;

CREATE TABLE Employers (
    employerID INT AUTO_INCREMENT PRIMARY KEY,
    orgName VARCHAR(32),
    industrySector VARCHAR(32),
    contactInfo VARCHAR(64),
    contactPerson VARCHAR(32),
    employerStatus ENUM('Past', 'Current', 'Potential') NOT NULL
);

CREATE TABLE CoopCoordinators (
    coordinatorID INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(32),
    officeLocation VARCHAR(32),
    contactInfo VARCHAR(64)
);

CREATE TABLE Positions (
    positionID INT AUTO_INCREMENT PRIMARY KEY,
    employerID INT,
    jobTitle VARCHAR(32),
    semesterOffered VARCHAR(32),
    location VARCHAR(32),
    salary DOUBLE,
    numOfOpenings INT,
    positionStatus ENUM('Open', 'Filled', 'Cancelled', 'Pending') NOT NULL,
    CONSTRAINT fk_positions_employer FOREIGN KEY (employerID) REFERENCES Employers(employerID) ON DELETE CASCADE
) AUTO_INCREMENT = 1001;

CREATE TABLE Applications (
    applicationID INT AUTO_INCREMENT PRIMARY KEY,
    studentID INT,
    positionID INT,
    applicationDate DATE,
    applicationStatus ENUM('Pending', 'Accepted', 'Rejected') NOT NULL,
    interviewStatus ENUM('Pending', 'Scheduled', 'Completed') NOT NULL,
    CONSTRAINT fk_applications_student FOREIGN KEY (studentID) REFERENCES Students(studentID) ON DELETE CASCADE,
    CONSTRAINT fk_applications_position FOREIGN KEY (positionID) REFERENCES Positions(positionID) ON DELETE CASCADE
);

CREATE TABLE WorkTerms (
    workTermID INT AUTO_INCREMENT PRIMARY KEY,
    studentID INT,
    positionID INT,
    startDate DATE,
    endDate DATE,
    completionStatus ENUM('Incomplete', 'Active', 'Complete') NOT NULL,
    evaluationStatus ENUM('Pending', 'Evaluated') NOT NULL,
    CONSTRAINT fk_workterms_student FOREIGN KEY (studentID) REFERENCES Students(studentID) ON DELETE CASCADE,
    CONSTRAINT fk_workterms_position FOREIGN KEY (positionID) REFERENCES Positions(positionID) ON DELETE CASCADE
);

INSERT INTO Employers (orgName, industrySector, contactInfo, contactPerson, employerStatus) VALUES
('Incom Corporation', 'Aerospace Engineering', 'careers@incom.gal', 'Wedge Antilles', 'Current'),
('Kuat Drive Yards', 'Heavy Manufacturing', 'hr@kdy.gal', 'Admiral Piett', 'Past'),
('Canto Bight Casinos', 'Hospitality & Gaming', 'jobs@cantobight.gal', 'DJ', 'Potential'),
('Sienar Fleet Systems', 'Defense Tech', 'recruiting@sienar.gal', 'Grand Moff Tarkin', 'Current'),
('Corellian Engineering', 'Starship Construction', 'hiring@cec.gal', 'Lando Calrissian', 'Potential'),
('Jawa Trades Inc.', 'Scrap & Recycling', 'parts@sandcrawler.gal', 'Chief Drazem', 'Past'),
('Republic Credit Bank', 'Financial Services', 'internships@rcb.gal', 'Bail Organa', 'Current'),
('Mos Eisley Cantina', 'Food & Beverage', 'manager@cantina.gal', 'Ponda Baba', 'Potential');

INSERT INTO Students (name, program, yearOfStudy, contactInfo, gpa, workTermStatus) VALUES
('Luke Skywalker', 'Piloting & Astrogation', 3, 'luke@jedi-academy.edu', 3.75, 'In Progress'),
('Anakin Skywalker', 'Mechanical Engineering', 1, 'ani@podracing.edu', 4.00, 'Required'),
('Rey Skywalker', 'Scavenging & Repair', 2, 'rey@jakku-salvage.edu', 3.90, 'Completed'),
('Finn FN-2187', 'Security Management', 2, 'finn@resistance.edu', 2.85, 'In Progress'),
('Poe Dameron', 'Aeronautical Science', 4, 'poe@blacksqn.edu', 3.40, 'Completed'),
('Ahsoka Tano', 'Diplomacy & Combat', 3, 'ahsoka@fulcrum.edu', 3.95, 'In Progress'),
('Obi-Wan Kenobi', 'Philosophy & Ethics', 4, 'obiwan@jedi-council.edu', 3.80, 'Completed'),
('Padme Amidala', 'Political Science', 4, 'padme@naboo.edu', 4.00, 'Required'),
('Han Solo', 'Smuggling & Logistics', 3, 'han@falcon.edu', 2.60, 'Required'),
('Chewbacca', 'Mechanical Engineering', 2, 'chewie@kashyyyk.edu', 3.10, 'In Progress');

INSERT INTO CoopCoordinators (name, officeLocation, contactInfo) VALUES
('Grand Master Yoda', 'Dagobah Swamp 1', 'yoda@jedi-council.gal'),
('Mace Windu', 'High Council Chamber', 'windu@jedi-council.gal'),
('Qui-Gon Jinn', 'Coruscant Hall 4', 'quigon@jedi-council.gal'),
('Jocasta Nu', 'Jedi Archives Room B', 'jocasta@jedi-council.gal');

INSERT INTO Positions (employerID, jobTitle, semesterOffered, location, salary, numOfOpenings, positionStatus) VALUES
(1, 'T-65 X-Wing Apprentice Mechanic', 'Fall 2026', 'Yavin 4 Base', 55000.0, 2, 'Open'),
(1, 'Astromech Interface Intern', 'Summer 2026', 'Remote (R2 Unit)', 52000.0, 1, 'Filled'),
(2, 'Super Star Destroyer Technician', 'Fall 2026', 'Kuat Shipyards', 65000.0, 1, 'Pending'),
(3, 'High-Roller Security Analyst', 'Winter 2026', 'Canto Bight', 48000.0, 3, 'Open'),
(4, 'TIE Fighter Wing Designer', 'Fall 2026', 'Death Star II', 70000.0, 1, 'Cancelled'),
(5, 'YT-1300 Core Fitter', 'Summer 2026', 'Corellia', 58000.0, 2, 'Filled'),
(6, 'Droid Scavenger Lead', 'Spring 2026', 'Tatooine Dunes', 40000.0, 4, 'Filled'),
(7, 'Galactic Credit Risk Analyst', 'Fall 2026', 'Coruscant Central', 62000.0, 2, 'Pending'),
(8, 'Cantina Band Booking Agent', 'Summer 2026', 'Mos Eisley', 45000.0, 1, 'Open');

INSERT INTO Applications(studentID, positionID, applicationDate, applicationStatus, interviewStatus) VALUES
(101, 1001, '2026-06-01', 'Accepted', 'Completed'),
(102, 1001, '2026-08-20', 'Pending', 'Scheduled'),
(103, 1002, '2026-02-10', 'Accepted', 'Completed'),
(103, 1004, '2025-11-12', 'Accepted', 'Completed'),
(107, 1005, '2026-03-12', 'Rejected', 'Completed'),
(105, 1006, '2026-04-01', 'Rejected', 'Completed'),
(101, 1006, '2026-04-13', 'Accepted', 'Completed'),
(110, 1006, '2026-04-16', 'Accepted', 'Completed'),
(105, 1007, '2026-02-09', 'Accepted', 'Completed'),
(106, 1007, '2026-02-10', 'Accepted', 'Completed'),
(107, 1007, '2026-02-11', 'Accepted', 'Completed'),
(110, 1007, '2026-02-12', 'Accepted', 'Completed'),
(109, 1007, '2026-02-13', 'Rejected', 'Completed'),
(108, 1009, '2026-04-20', 'Pending', 'Scheduled');

INSERT INTO WorkTerms(studentID, positionID, startDate, endDate, completionStatus, evaluationStatus) VALUES
(101, 1001, '2026-09-08', '2026-12-18', 'Active',   'Pending'),
(103, 1002, '2026-05-04', '2026-08-28', 'Complete', 'Evaluated'),
(103, 1004, '2026-01-05', '2026-04-24', 'Complete', 'Evaluated'),
(101, 1006, '2026-05-04', '2026-08-28', 'Complete', 'Evaluated'),
(110, 1006, '2026-05-04', '2026-08-28', 'Complete', 'Pending'),
(105, 1007, '2026-03-02', '2026-04-24', 'Complete', 'Evaluated'),
(106, 1007, '2026-03-02', '2026-04-24', 'Complete', 'Evaluated'),
(107, 1007, '2026-03-02', '2026-04-24', 'Complete', 'Evaluated'),
(110, 1007, '2026-03-02', '2026-04-24', 'Complete', 'Evaluated');
