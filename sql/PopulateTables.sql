INSERT INTO Employers (employerID, orgName, industrySector, contactInfo, contactPerson, employerStatus) VALUES
(1, 'Incom Corporation', 'Aerospace Engineering', 'careers@incom.gal', 'Wedge Antilles', 'Current'),
(2, 'Kuat Drive Yards', 'Heavy Manufacturing', 'hr@kdy.gal', 'Admiral Piett', 'Past'),
(3, 'Canto Bight Casinos', 'Hospitality & Gaming', 'jobs@cantobight.gal', 'DJ', 'Potential'),
(4, 'Sienar Fleet Systems', 'Defense Tech', 'recruiting@sienar.gal', 'Grand Moff Tarkin', 'Current'),
(5, 'Corellian Engineering', 'Starship Construction', 'hiring@cec.gal', 'Lando Calrissian', 'Potential'),
(6, 'Jawa Trades Inc.', 'Scrap & Recycling', 'parts@sandcrawler.gal', 'Chief Drazem', 'Past'),
(7, 'Republic Credit Bank', 'Financial Services', 'internships@rcb.gal', 'Bail Organa', 'Current'),
(8, 'Mos Eisley Cantina', 'Food & Beverage', 'manager@cantina.gal', 'Ponda Baba', 'Potential');

INSERT INTO Students (studentID, name, program, yearOfStudy, contactInfo, gpa, workTermStatus) VALUES
(101, 'Luke Skywalker', 'Piloting & Astrogation', 3, 'luke@jedi-academy.edu', 3.75, 'In Progress'),
(102, 'Anakin Skywalker', 'Mechanical Engineering', 1, 'ani@podracing.edu', 4.00, 'Required'),
(103, 'Rey Skywalker', 'Scavenging & Repair', 2, 'rey@jakku-salvage.edu', 3.90, 'Completed'),
(104, 'Finn FN-2187', 'Security Management', 2, 'finn@resistance.edu', 2.85, 'In Progress'),
(105, 'Poe Dameron', 'Aeronautical Science', 4, 'poe@blacksqn.edu', 3.40, 'Completed'),
(106, 'Ahsoka Tano', 'Diplomacy & Combat', 3, 'ahsoka@fulcrum.edu', 3.95, 'In Progress'),
(107, 'Obi-Wan Kenobi', 'Philosophy & Ethics', 4, 'obiwan@jedi-council.edu', 3.80, 'Completed'),
(108, 'Padme Amidala', 'Political Science', 4, 'padme@naboo.edu', 4.00, 'Required'),
(109, 'Han Solo', 'Smuggling & Logistics', 3, 'han@falcon.edu', 2.60, 'Required'),
(110, 'Chewbacca', 'Mechanical Engineering', 2, 'chewie@kashyyyk.edu', 3.10, 'In Progress');

INSERT INTO CoopCoordinators (coordinatorID, name, officeLocation, contactInfo) VALUES
(1, 'Grand Master Yoda', 'Dagobah Swamp 1', 'yoda@jedi-council.gal'),
(2, 'Mace Windu', 'High Council Chamber', 'windu@jedi-council.gal'),
(3, 'Qui-Gon Jinn', 'Coruscant Hall 4', 'quigon@jedi-council.gal'),
(4, 'Jocasta Nu', 'Jedi Archives Room B', 'jocasta@jedi-council.gal');

INSERT INTO Positions (positionID, employerID, jobTitle, semesterOffered, location, salary, numOfOpenings, positionStatus) VALUES
(1001, 1, 'T-65 X-Wing Apprentice Mechanic', 'Fall 2026', 'Yavin 4 Base', 55000.0, 2, 'Open'),
(1002, 1, 'Astromech Interface Intern', 'Summer 2026', 'Remote (R2 Unit)', 52000.0, 1, 'Filled'),
(1003, 2, 'Super Star Destroyer Technician', 'Fall 2026', 'Kuat Shipyards', 65000.0, 1, 'Pending'),
(1004, 3, 'High-Roller Security Analyst', 'Winter 2026', 'Canto Bight', 48000.0, 3, 'Open'),
(1005, 4, 'TIE Fighter Wing Designer', 'Fall 2026', 'Death Star II', 70000.0, 1, 'Cancelled'),
(1006, 5, 'YT-1300 Core Fitter', 'Summer 2026', 'Corellia', 58000.0, 2, 'Filled'),
(1007, 6, 'Droid Scavenger Lead', 'Spring 2026', 'Tatooine Dunes', 40000.0, 4, 'Filled'),
(1008, 7, 'Galactic Credit Risk Analyst', 'Fall 2026', 'Coruscant Central', 62000.0, 2, 'Pending'),
(1009, 8, 'Cantina Band Booking Agent', 'Summer 2026', 'Mos Eisley', 45000.0, 1, 'Open');

INSERT INTO Applications (applicationID, studentID, positionID, applicationDate, applicationStatus, interviewStatus) VALUES
(1, 101, 1001, '2026-06-01', 'Accepted', 'Completed'),
(2, 102, 1003, '2026-06-05', 'Pending', 'Scheduled'),
(3, 103, 1002, '2025-01-10', 'Accepted', 'Completed'),
(4, 104, 1004, '2026-06-12', 'Pending', 'Pending'),
(5, 105, 1006, '2025-05-01', 'Rejected', 'Completed'),
(6, 106, 1008, '2026-05-20', 'Accepted', 'Completed'),
(7, 107, 1005, '2025-02-14', 'Accepted', 'Completed'),
(8, 108, 1008, '2026-06-02', 'Pending', 'Scheduled'),
(9, 109, 1007, '2026-06-08', 'Rejected', 'Completed'),
(10, 110, 1006, '2026-06-10', 'Accepted', 'Scheduled'),
(11, 101, 1006, '2026-06-11', 'Pending', 'Pending'),
(12, 103, 1004, '2025-06-01', 'Accepted', 'Completed');

INSERT INTO WorkTerms (workTermID, studentID, positionID, startDate, endDate, completionStatus, evaluationStatus) VALUES
(1, 101, 1002, '2026-05-01', '2026-08-31', 'Active', 'Pending'),
(2, 103, 1001, '2025-09-01', '2025-12-31', 'Complete', 'Evaluated'),
(3, 105, 1006, '2025-05-01', '2025-08-31', 'Complete', 'Evaluated'),
(4, 106, 1008, '2026-05-15', '2026-09-15', 'Active', 'Pending'),
(5, 107, 1003, '2025-01-01', '2025-04-30', 'Complete', 'Evaluated'),
(6, 110, 1006, '2026-05-01', '2026-08-31', 'Active', 'Pending');
