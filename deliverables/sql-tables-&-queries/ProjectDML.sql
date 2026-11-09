-- Four should be related to student-facing functional requirements
-- (viewing positions, searching/filtering positions, tracking application and interview status, etc.)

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

-- Four should be related to employer-facing functional requirements
-- (creating/updating organization profile, submitting new position advertisements, reviewing applicants,
-- identifying successful hires, etc.)

-- Retrieve the employer's organization details, including organization name, industry sector, contact person, and contact information
CREATE VIEW OrgDetails AS
SELECT e.orgName, e.industrySector, e.contactPerson, e.contactInfo
FROM Employers e;

SELECT * FROM OrgDetails;

-- Retrieve a complete list of all positions posted by the organization, displaying their job titles, offered semesters, and current operational statuses (Open, Filled, or Cancelled) to review their active offerings
CREATE VIEW OrgPositions AS
SELECT p.jobTitle, p.semesterOffered, p.positionStatus
FROM Positions p JOIN Employers e ON p.employerID = e.employerID;

SELECT * FROM OrgPositions;

-- Retrieve a list of all students who have applied to the employer's specific positions, showing applicant names, academic programs, GPAs, and application dates
CREATE VIEW ReceivedApplications AS
SELECT s.name, s.program, s.gpa, a.applicationDate, e.orgName
FROM Students s JOIN Applications a ON s.studentID = a.studentID
JOIN Employers e ON a.employerID = e.employerID
WHERE e.orgName = "Canto Bight Casinos";

SELECT * FROM ReceivedApplications;

-- Retrieve a summary report of past hiring decisions and application statuses associated with the employer's postings to review historical placement success
CREATE VIEW HiringHistory AS
SELECT e.employerID, e.orgName, s.name AS studentName,
       a.applicationDate, a.applicationStatus, a.interviewStatus
FROM Applications a
JOIN Students s ON a.studentID = s.studentID
JOIN Employers e ON a.employerID = e.employerID
WHERE a.applicationStatus = 'Accepted';

SELECT * FROM HiringHistory;

-- Four should be related to coordinator-facing functional requirements
-- (approving/rejecting position postings, maintaining records, tracking student work-term requirements and completion, etc.)
CREATE VIEW PosisitionsDetailed AS
SELECT p.positionID, p.employerID, p.jobTitle, e.orgName, e.industrySector, e.contactInfo, e.contactPerson,
       p.semesterOffered, p.location, p.salary, p.numOfOpenings
FROM Positions p JOIN Employers e ON p.employerID = e.employerID;

SELECT * FROM PositionsDetailed;

DELETE FROM Positions WHERE positionID = 1; -- rejected Position ID
-- View showing all active work terms, displaying the student's name, job title, employer's organization name, start date, and end date.
CREATE VIEW ActiveWorkterm AS
SELECT Students.name, Positions.jobTitle, Employers.orgName, WorkTerms.startDate, WorkTerms.endDate
FROM Students JOIN WorkTerms ON Students.studentID = WorkTerms.studentID
JOIN Positions ON WorkTerms.positionID = Positions.positionID
JOIN Employers ON Positions.employerID = Employers.employerID;
SELECT * FROM ActiveWorkterm;

-- View showing every student and the titles of the positions they have applied for, including students who haven't applied anywhere yet.
CREATE VIEW JobApplications AS
SELECT Students.name, Positions.jobTitle
FROM Students LEFT JOIN Applications ON Students.studentID = Applications.studentID
LEFT JOIN Positions ON Applications.employerID = Positions.employerID;
SELECT * FROM JobApplications;

-- View showing total number of open position slots available for each employer organization.
CREATE VIEW EmployerOpenPositions AS
SELECT employers.orgName, COUNT(positions.numOfOpenings) AS totalOpenings
FROM positions JOIN employers ON positions.employerID = employers.employerID
GROUP BY employers.employerID, employers.orgName;
SELECT * FROM EmployerOpenPositions;
-- Retrieve the complete directory of coordinator records, including office locations and contact information for administrative advising


-- Four should be related to report generation on
-- Employer participation
-- Student placement rates
-- Number of positions posted per semester
-- Filled versus unfilled positions
-- Work-term completion rates

-- Retrieve an aggregated report grouping employers by their work term status and industry sector to analyze active industry partnerships
CREATE VIEW EmployerPartnershipSummary AS
SELECT workTermStatus, industrySector, COUNT(*) AS employerCount
FROM Employers
GROUP BY workTermStatus, industrySector;

SELECT industrySector, employerCount
FROM EmployerPartnershipSummary
WHERE workTermStatus = 'Current';
-- Retrieve calculated metrics showing the proportion of students successfully placed in work terms versus those still looking

-- Retrieve an aggregated count of positions offered broken down by each academic semester

-- Retrieve comparative metrics contrasting currently open/unfilled positions against positions marked as filled to measure marketplace demand
