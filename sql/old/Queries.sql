-- Find all students with a GPA above 3.7 that are currently looking for a work term
SELECT * FROM Students s
WHERE gpa > 3.7;

-- List all currently open positions with a salary greater than or equal to $50,000, ordered from highest to lowest
SELECT * FROM Positions p
WHERE salary >= 50000
ORDER BY salary DESC;

-- Filter employers to those in the "Aerospace Engineering" or "Heavy Manufacturing" sectors.
SELECT * FROM Employers e
WHERE industrySector = 'Aerospace Engineering' OR industrySector = 'Heavy Manufacturing';

-- Return all applications where the interview status is 'Scheduled' or 'Pending'
SELECT * FROM Applications a
WHERE interviewStatus = 'Scheduled' OR interviewStatus = 'Pending';

--  View showing the student's name, the employer's organization name, the application date, and the application status
CREATE VIEW StatusView AS
SELECT s.name, e.orgName, a.applicationDate, a.applicationStatus
FROM Applications a 
JOIN Students s  ON a.studentID = s.studentID
JOIN Employers e  ON a.employerID = e.employerID;
SELECT * FROM StatusView;

-- View showing all active work terms, displaying the student's name, job title, employer's organization name, start date, and end date.
-- CREATE VIEW ActiveWorkterm AS
-- SELECT students.name, positions.jobTitle, employers.orgName, workterms.startDate, workterms.endDate
-- FROM students JOIN workterms ON students.studentID = workterms.studentID
-- JOIN positions ON workterms.positionID = positions.positionID
-- JOIN employers ON positions.employerID = employers.employerID;
-- SELECT * FROM ActiveWorkterm;

-- View showing every student and the titles of the positions they have applied for, including students who haven't applied anywhere yet.
-- CREATE VIEW JobApplications AS
-- SELECT students.name, positions.jobTitle
-- FROM students LEFT JOIN applications ON students.studentID = applications.studentID
-- LEFT JOIN positions ON applications.employerID = positions.employerID;
-- SELECT * FROM JobApplications;

-- View showing the average GPA for students grouped by their academic program.
CREATE VIEW AverageGPA AS
SELECT program, ROUND(AVG(GPA), 3) AS avgGPA
FROM students GROUP BY program;
SELECT * FROM AverageGPA;

-- View showing all employer organization names alongside the job titles and locations of the positions they are offering.
CREATE VIEW Listings AS
SELECT employers.orgName, positions.jobTitle, positions.location
FROM positions JOIN employers ON positions.employerID = employers.employerID;
SELECT * FROM Listings;

-- View showing total number of open position slots available for each employer organization.
-- CREATE VIEW OpenPositions AS
-- SELECT employers.orgName, COUNT(positions.numOfOpenings) AS totalOpenings
-- FROM positions JOIN employers ON positions.employerID = employers.employerID
-- GROUP BY employers.employerID, employers.orgName;
-- SELECT * FROM OpenPositions;
