-- CP3520 Databases
-- Group 5
-- Mark Hancock, Evan Hayes, Kyle Knee

-- Database Creation
CREATE DATABASE StudentWorkTerms;

USE StudentWorkTerms;

-- Table Creation
CREATE TABLE Students (
    studentID INT PRIMARY KEY,
    name VARCHAR(32),
    program VARCHAR(32),
    yearOfStudy INT,
    contactInfo VARCHAR(64),
    gpa FLOAT,
    workTermStatus ENUM('Completed', 'In Progress', 'Required') NOT NULL
);

CREATE TABLE Employers (
    employerID INT PRIMARY KEY,
    orgName VARCHAR(32),
    industrySector VARCHAR(32),
    contactInfo VARCHAR(64),
    contactPerson VARCHAR(32),
    employerStatus ENUM('Past', 'Current', 'Potential') NOT NULL
);

CREATE TABLE CoopCoordinators (
    coordinatorID INT PRIMARY KEY,
    name VARCHAR(32),
    officeLocation VARCHAR(32),
    contactInfo VARCHAR(64)
);

CREATE TABLE Positions (
    positionID INT PRIMARY KEY AUTO_INCREMENT,
    employerID INT,
    jobTitle VARCHAR(32),
    semesterOffered VARCHAR(32),
    location VARCHAR(32),
    salary DOUBLE,
    numOfOpenings INT,
    positionStatus ENUM('Open', 'Filled', 'Cancelled') NOT NULL,
    CONSTRAINT fk_positions_employer FOREIGN KEY (employerID) REFERENCES Employers(employerID) ON DELETE CASCADE
);

CREATE TABLE Applications (
    applicationID INT PRIMARY KEY,
    studentID INT,
    employerID INT,
    applicationDate DATE,
    applicationStatus ENUM('Pending', 'Accepted', 'Rejected') NOT NULL,
    interviewStatus ENUM('Pending', 'Scheduled', 'Completed') NOT NULL,
    CONSTRAINT fk_applications_student FOREIGN KEY (studentID) REFERENCES Students(studentID) ON DELETE CASCADE,
    CONSTRAINT fk_applications_employer FOREIGN KEY (employerID) REFERENCES Employers(employerID) ON DELETE CASCADE
);

CREATE TABLE WorkTerms (
    workTermID INT PRIMARY KEY,
    studentID INT,
    positionID INT,
    startDate DATE,
    endDate DATE,
    completionStatus ENUM('Incomplete', 'Active', 'Complete') NOT NULL,
    evaluationStatus ENUM('Pending', 'Evaluated') NOT NULL,
    CONSTRAINT fk_workterms_student FOREIGN KEY (studentID) REFERENCES Students(studentID) ON DELETE CASCADE,
    CONSTRAINT fk_workterms_position FOREIGN KEY (positionID) REFERENCES Positions(positionID) ON DELETE CASCADE
);

-- Table Population
INSERT INTO Employers (employerID, orgName, industrySector, contactInfo, contactPerson, workTermStatus) VALUES
(1, 'Incom Corporation', 'Aerospace Engineering', 'careers@incom.gal', 'Wedge Antilles', 'Current'),
(2, 'Kuat Drive Yards', 'Heavy Manufacturing', 'hr@kdy.gal', 'Admiral Piett', 'Current'),
(3, 'Canto Bight Casinos', 'Hospitality & Gaming', 'jobs@cantobight.gal', 'DJ', 'Potential'),
(4, 'Sienar Fleet Systems', 'Defense Tech', 'recruiting@sienar.gal', 'Grand Moff Tarkin', 'Current'),
(5, 'Corellian Engineering', 'Starship Construction', 'hiring@cec.gal', 'Lando Calrissian', 'Past'),
(6, 'Jawa Trades Inc.', 'Scrap & Recycling', 'parts@sandcrawler.gal', 'Chief Drazem', 'Past'),
(7, 'Republic Credit Bank', 'Financial Services', 'internships@rcb.gal', 'Bail Organa', 'Current'),
(8, 'Mos Eisley Cantina', 'Food & Beverage', 'manager@cantina.gal', 'Ponda Baba', 'Potential');

INSERT INTO Students (studentID, name, program, yearOfStudy, contactInfo, gpa, workTermStatus) VALUES
(101, 'Luke Skywalker', 'Piloting & Astrogation', 3, 'luke@jedi-academy.edu', 3.75, 'In Progress'),
(102, 'Anakin Skywalker', 'Mechanical Engineering', 1, 'ani@podracing.edu', 4.00, 'Required'),
(103, 'Rey Skywalker', 'Scavenging & Repair', 4, 'rey@jakku-salvage.edu', 3.90, 'Completed'),
(104, 'Finn FN-2187', 'Security Management', 2, 'finn@resistance.edu', 2.85, 'In Progress'),
(105, 'Poe Dameron', 'Aeronautical Science', 4, 'poe@blacksqn.edu', 3.40, 'Completed'),
(106, 'Ahsoka Tano', 'Diplomacy & Combat', 3, 'ahsoka@fulcrum.edu', 3.95, 'In Progress'),
(107, 'Obi-Wan Kenobi', 'Philosophy & Ethics', 4, 'obiwan@jedi-council.edu', 3.80, 'Completed'),
(108, 'Padme Amidala', 'Political Science', 4, 'padme@naboo.edu', 4.00, 'Required'),
(109, 'Han Solo', 'Smuggling & Logistics', 3, 'han@falcon.edu', 2.60, 'Required'),
(110, 'Chewbacca', 'Mechanical Engineering', 2, 'chewie@kashyyyk.edu', 3.10, 'In Progress'),
(111, 'Leia Organa', 'Diplomatic Relations', 4, 'leia@alderaan.edu', 4.00, 'Completed'),
(112, 'Boba Fett', 'Bounty Tracking & Logistics', 3, 'boba@kamino.edu', 3.20, 'Completed');

INSERT INTO CoopCoordinators (coordinatorID, name, officeLocation, contactInfo) VALUES
(1, 'Grand Master Yoda', 'Dagobah Swamp 1', 'yoda@jedi-council.gal'),
(2, 'Mace Windu', 'High Council Chamber', 'windu@jedi-council.gal'),
(3, 'Qui-Gon Jinn', 'Coruscant Hall 4', 'quigon@jedi-council.gal'),
(4, 'Jocasta Nu', 'Jedi Archives Room B', 'jocasta@jedi-council.gal');

INSERT INTO Positions (positionID, employerID, jobTitle, semesterOffered, location, salary, numOfOpenings, positionStatus) VALUES
(1001, 1, 'T-65 X-Wing Apprentice Mechanic', 'Fall 2026', 'Yavin 4 Base', 55000.0, 2, 'Open'),
(1002, 1, 'Astromech Interface Intern', 'Summer 2026', 'Remote (R2 Unit)', 52000.0, 1, 'Filled'),
(1013, 1, 'Shield Generator Junior Tech', 'Fall 2024', 'Yavin 4 Base', 50000.0, 2, 'Filled'),
(1014, 1, 'Sub-Light Engine Tester', 'Summer 2025', 'Yavin 4 Base', 53000.0, 1, 'Filled'),
(1003, 2, 'Super Star Destroyer Technician', 'Fall 2026', 'Kuat Shipyards', 65000.0, 1, 'Open'),
(1015, 2, 'Hull Plating Quality Analyst', 'Winter 2025', 'Kuat Shipyards', 60000.0, 2, 'Filled'),
(1004, 3, 'High-Roller Security Analyst', 'Winter 2026', 'Canto Bight', 48000.0, 3, 'Open'),
(1005, 4, 'TIE Fighter Wing Designer', 'Fall 2026', 'Death Star II', 70000.0, 1, 'Cancelled'),
(1016, 4, 'Ion Cannon Calibration Intern', 'Spring 2025', 'Core Worlds', 66000.0, 2, 'Filled'),
(1006, 5, 'YT-1300 Core Fitter', 'Summer 2026', 'Corellia', 58000.0, 2, 'Filled'),
(1007, 6, 'Droid Scavenger Lead', 'Spring 2026', 'Tatooine Dunes', 40000.0, 4, 'Filled'),
(1008, 7, 'Galactic Credit Risk Analyst', 'Fall 2026', 'Coruscant Central', 62000.0, 2, 'Open'),
(1018, 7, 'Banking Clan Data Assistant', 'Summer 2025', 'Coruscant Central', 59000.0, 3, 'Filled'),
(1009, 8, 'Cantina Band Booking Agent', 'Summer 2026', 'Mos Eisley', 45000.0, 1, 'Open');

INSERT INTO Applications (applicationID, studentID, employerID, applicationDate, applicationStatus, interviewStatus) VALUES
(1, 101, 1, '2026-06-01', 'Accepted', 'Completed'),
(2, 102, 2, '2026-06-05', 'Pending', 'Scheduled'),
(3, 103, 1, '2025-01-10', 'Accepted', 'Completed'),
(4, 104, 3, '2026-06-12', 'Pending', 'Pending'),
(5, 105, 5, '2025-05-01', 'Rejected', 'Completed'),
(6, 106, 7, '2026-05-20', 'Accepted', 'Completed'),
(7, 107, 4, '2025-02-14', 'Accepted', 'Completed'),
(8, 108, 7, '2026-06-02', 'Pending', 'Scheduled'),
(9, 109, 6, '2026-06-08', 'Rejected', 'Completed'),
(10, 110, 5, '2026-06-10', 'Accepted', 'Scheduled'),
(11, 101, 5, '2026-06-11', 'Pending', 'Pending'),
(12, 103, 3, '2025-06-01', 'Accepted', 'Completed'),
(13, 111, 1, '2024-05-10', 'Accepted', 'Completed'),
(14, 112, 2, '2024-09-01', 'Accepted', 'Completed'),
(15, 107, 7, '2024-01-15', 'Accepted', 'Completed');

INSERT INTO WorkTerms (workTermID, studentID, positionID, startDate, endDate, completionStatus, evaluationStatus) VALUES
(1, 101, 1002, '2026-05-01', '2026-08-31', 'Active', 'Pending'),
(4, 106, 1008, '2026-05-15', '2026-09-15', 'Active', 'Pending'),
(6, 110, 1006, '2026-05-01', '2026-08-31', 'Active', 'Pending'),
(2, 103, 1001, '2025-09-01', '2025-12-31', 'Complete', 'Evaluated'),
(3, 105, 1006, '2025-05-01', '2025-08-31', 'Complete', 'Evaluated'),
(5, 107, 1003, '2025-01-01', '2025-04-30', 'Complete', 'Evaluated'),
(7, 111, 1013, '2024-09-01', '2024-12-31', 'Complete', 'Evaluated'),
(8, 112, 1015, '2024-05-01', '2024-08-31', 'Complete', 'Evaluated');
