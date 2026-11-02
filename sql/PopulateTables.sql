INSERT INTO Employers (employerID, orgName, industrySector, contactInfo, contactPerson, workTermStatus) VALUES
(1, 'Incom Corporation', 'Aerospace Engineering', 'careers@incom.gal', 'Wedge Antilles', 'Current'),
(2, 'Kuat Drive Yards', 'Heavy Manufacturing', 'hr@kdy.gal', 'Admiral Piett', 'Past'),
(3, 'Canto Bight Casinos', 'Hospitality & Gaming', 'jobs@cantobight.gal', 'DJ', 'Potential');

INSERT INTO Student (studentID, name, program, yearOfStudy, contactInfo, gpa, workTermStatus) VALUES
(101, 'Luke Skywalker', 'Piloting & Astrogation', 3, 'luke@jedi-academy.edu', 3.75, 'In Progress'),
(102, 'Anakin Skywalker', 'Mechanical Engineering', 1, 'ani@podracing.edu', 4.00, 'Required'),
(103, 'Rey Skywalker', 'Scavenging & Repair', 2, 'rey@jakku-salvage.edu', 3.90, 'Completed');

INSERT INTO CoopCoordinators (coordinatorID, name, officeLocation, contactInfo) VALUES
(1, 'Grand Master Yoda', 'Dagobah Swamp 1', 'yoda@jedi-council.gal'),
(2, 'Mace Windu', 'High Council Chamber', 'windu@jedi-council.gal');

INSERT INTO Positions (positionID, employerID, jobTitle, semesterOffered, location, salary, numOfOpenings, positionStatus) VALUES
(1001, 1, 'T-65 X-Wing Apprentice Mechanic', 'Fall 2026', 'Yavin 4 Base', 55000.0, 2, 'Open'),
(1002, 1, 'Astromech Interface Intern', 'Summer 2026', 'Remote (R2 Unit)', 52000.0, 1, 'Filled'),
(1003, 2, 'Super Star Destroyer Technician', 'Fall 2026', 'Kuat Shipyards', 65000.0, 1, 'Open');

INSERT INTO Applications (applicationID, studentID, employerID, applicationDate, applicationStatus, interviewStatus) VALUES
(1, 101, 1, '2026-06-01', 'Accepted', 'Completed'),
(2, 102, 2, '2026-06-05', 'Pending', 'Scheduled'),
(3, 103, 1, '2025-01-10', 'Accepted', 'Completed');

INSERT INTO WorkTerms (workTermID, studentID, positionID, startDate, endDate, completionStatus, evaluationStatus) VALUES
(1, 101, 1002, '2026-05-01', '2026-08-31', 'Active', 'Pending'),
(2, 103, 1001, '2025-09-01', '2025-12-31', 'Complete', 'Evaluated');