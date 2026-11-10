-- CP3520 Databases
-- Group 5
-- Mark Hancock, Evan Hayes, Kyle Knee

-- Retrieve a complete list of all currently open job positions, displaying the job title, organization name, location, salary, and number of openings so students can see what is available
CREATE VIEW OpenPositions AS
SELECT e.orgName, e.industrySector, p.jobTitle, p.location, p.salary, p.numOfOpenings
FROM Positions p
JOIN Employers e ON p.employerID = e.employerID
WHERE p.positionStatus = "Open";

SELECT * FROM OpenPositions;


-- Filter available positions based on specific criteria such as industry sector, location preference, or a minimum salary threshold
SELECT * FROM OpenPositions
WHERE industrySector = "Aerospace Engineering" -- filter criteria
AND location = "Yavin 4 Base" -- filter criteria
AND salary > 40000; -- filter criteria


-- View a personal dashboard of all submitted applications, showing the application status (Pending, Accepted, Rejected) and the current interview status (Pending, Scheduled, Completed)
CREATE VIEW MyStatusView AS
SELECT e.orgName, a.applicationDate, a.applicationStatus, a.interviewStatus
FROM Applications a
JOIN Students s  ON a.studentID = s.studentID
JOIN Employers e  ON a.employerID = e.employerID
WHERE s.name = "Luke Skywalker"; -- insert name of user

SELECT * FROM MyStatusView;


-- Display the student's own academic and co-op details, including their program, year of study, GPA, and current overall work term status (In Progress, Completed, or Required)
CREATE VIEW MyDetails AS
SELECT program, yearOfStudy, gpa, workTermStatus
FROM Students
WHERE name = "Luke Skywalker"; -- insert name of user

SELECT * FROM MyDetails;


-- Retrieve the employer's organization details, including organization name, industry sector, contact person, and contact information
CREATE VIEW OrgDetails AS
SELECT e.orgName, e.industrySector, e.contactPerson, e.contactInfo
FROM Employers e;

SELECT * FROM OrgDetails od
WHERE od.orgName = "Canto Bight Casinos";

-- Update an employer's contact person

UPDATE Employers
SET contactPerson = "Davo Sculdun"
WHERE employerID = 7;

-- Retrieve a complete list of all positions posted by the organization, displaying their job titles, offered semesters, and current operational statuses (Open, Filled, or Cancelled) to review their active offerings
CREATE VIEW OrgPositions AS
SELECT p.jobTitle, p.semesterOffered, p.positionStatus, e.orgName
FROM Positions p
JOIN Employers e ON p.employerID = e.employerID;

SELECT * FROM OrgPositions op
WHERE op.orgName = "Sienar Fleet Systems";


-- Retrieve a list of all students who have applied to the employer's specific positions, showing applicant names, academic programs, GPAs, and application dates
CREATE VIEW ReceivedApplications AS
SELECT s.name, s.program, s.gpa, a.applicationDate, e.orgName
FROM Students s
JOIN Applications a ON s.studentID = a.studentID
JOIN Employers e ON a.employerID = e.employerID;

SELECT * FROM ReceivedApplications ra
WHERE ra.orgName = "Canto Bight Casinos";

-- Retrive the hiring history from an organization showing the students name, when they applied, application status, and interview status
CREATE VIEW HiringHistory AS
SELECT e.employerID, e.orgName, s.name, a.applicationDate, a.applicationStatus, a.interviewStatus
FROM Applications a
JOIN Students s ON a.studentID = s.studentID
JOIN Employers e ON a.employerID = e.employerID
WHERE a.applicationStatus = 'Accepted';

SELECT * FROM HiringHistory;

-- Retrieve a summary report of past hiring decisions and application statuses associated with the employer's postings to review historical placement success
CREATE VIEW SummaryReport AS
SELECT e.orgName, p.jobTitle, p.semesterOffered, s.name, s.program, a.applicationDate, a.applicationStatus, a.interviewStatus, w.completionStatus, w.evaluationStatus
FROM Employers e
JOIN Positions p ON e.employerID = p.employerID
JOIN Applications a ON p.employerID = a.employerID
JOIN Students s ON a.studentID = s.studentID
LEFT JOIN WorkTerms w ON s.studentID = w.studentID AND p.positionID = w.positionID;

SELECT * FROM SummaryReport sr
WHERE sr.orgName = "Incom Corporation";


-- Returns a comprehensive list of all job positions combined with their parent employer's information, showing position attributes alongside organizational contacts
CREATE VIEW PositionsDetailed AS
SELECT p.positionID, p.employerID, p.jobTitle, e.orgName, e.industrySector, e.contactInfo, e.contactPerson, p.semesterOffered, p.location, p.salary, p.numOfOpenings
FROM Positions p
JOIN Employers e ON p.employerID = e.employerID;

SELECT * FROM PositionsDetailed;

DELETE FROM Positions WHERE positionID = 1; -- rejected Position ID


-- View showing all active work terms, displaying the student's name, job title, employer's organization name, start date, and end date.
CREATE VIEW ActiveWorkterm AS
SELECT s.name, p.jobTitle, e.orgName, w.startDate, w.endDate
FROM Students s
JOIN WorkTerms w ON s.studentID = w.studentID
JOIN Positions p ON w.positionID = p.positionID
JOIN Employers e ON p.employerID = e.employerID;

SELECT * FROM ActiveWorkterm;

-- Update a students GPA

UPDATE Students
SET gpa = 4.0
WHERE studentID = 101;

-- View showing every student and the titles of the positions they have applied for, including students who haven't applied anywhere yet.
CREATE VIEW JobApplications AS
SELECT s.name, p.jobTitle
FROM Students s
LEFT JOIN Applications a ON s.studentID = a.studentID
LEFT JOIN Positions p ON a.employerID = p.employerID;

SELECT * FROM JobApplications;


-- View showing total number of open position slots available for each employer organization.
CREATE VIEW EmployerOpenPositions AS
SELECT e.orgName, COUNT(p.numOfOpenings) AS totalOpenings
FROM Positions p
JOIN Employers e ON p.employerID = e.employerID
GROUP BY e.employerID, e.orgName;

SELECT * FROM EmployerOpenPositions;


-- Retrieve the complete directory of coordinator records, including office locations and contact information for administrative advising
CREATE VIEW CoorRecords AS
SELECT name, officeLocation, contactInfo
FROM CoopCoordinators;

SELECT * FROM CoorRecords;

-- Retrieve an aggregated report grouping employers by their work term status and industry sector to analyze active industry partnerships
CREATE VIEW EmployerPartnershipSummary AS
SELECT workTermStatus, industrySector, COUNT(*) AS employerCount
FROM Employers
GROUP BY workTermStatus, industrySector;

SELECT industrySector, employerCount
FROM EmployerPartnershipSummary
WHERE workTermStatus = 'Current';

-- Retrieve calculated metrics showing the proportion of students successfully placed in work terms versus those still looking
CREATE VIEW PlacementMetrics AS
SELECT workTermStatus, COUNT(*) AS studentCount
FROM Students
GROUP BY workTermStatus;

SELECT * FROM PlacementMetrics;

-- Retrieve an aggregated count of positions offered broken down by each academic semester
CREATE VIEW PositionsBySemester AS
SELECT semesterOffered, COUNT(*) AS positionCount
FROM Positions
GROUP BY semesterOffered;

SELECT * FROM PositionsBySemester;

-- Retrieve comparative metrics contrasting currently open/unfilled positions against positions marked as filled to measure marketplace demand
CREATE VIEW PositionDemandSummary AS
SELECT positionStatus,
       COUNT(*) AS postingCount,
       SUM(numOfOpenings) AS advertisedOpenings
FROM Positions
WHERE positionStatus IN ('Open', 'Filled')
GROUP BY positionStatus;

SELECT * FROM PositionDemandSummary;
