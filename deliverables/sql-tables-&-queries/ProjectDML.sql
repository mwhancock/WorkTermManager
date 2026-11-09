-- Four should be related to student-facing functional requirements
-- (viewing positions, searching/filtering positions, tracking application and interview status, etc.)

-- Retrieve a complete list of all currently open job positions, displaying the job title, organization name, location, salary, and number of openings so students can see what is available


-- Filter available positions based on specific criteria such as industry sector, location preference, or a minimum salary threshold


-- View a personal dashboard of all submitted applications, showing the application status (Pending, Accepted, Rejected) and the current interview status (Pending, Scheduled, Completed)
SELECT s.name, e.orgName, a.applicationDate, a.applicationStatus
FROM Applications a
JOIN Students s  ON a.studentID = s.studentID
JOIN Employers e  ON a.employerID = e.employerID
WHERE name = "Luke Skywalker"; -- insert name of user

-- Display the student's own academic and co-op details, including their program, year of study, GPA, and current overall work term status (In Progress, Completed, or Required)


-- Four should be related to employer-facing functional requirements
-- (creating/updating organization profile, submitting new position advertisements, reviewing applicants,
-- identifying successful hires, etc.)

-- Retrieve and update the employer's organization details, including organization name, industry sector, contact person, and contact information


-- Insert a new position advertisement into the system with details like job title, semester offered, location, salary, number of openings, and set its status to 'Open'


-- View a list of all students who have applied to the employer's specific positions, showing applicant names, academic programs, GPAs, and application dates


-- Update an application's status from 'Pending' to 'Accepted' or 'Rejected', and update the corresponding position's status to 'Filled' once a hire is made


-- Four should be related to coordinator-facing functional requirements
-- (approving/rejecting position postings, maintaining records, tracking student work-term requirements and completion, etc.)

-- Review newly submitted or active positions and update their statuses (e.g., approving them or marking them as 'Cancelled')


-- View and update student records, ensuring student work-term requirements and academic statuses are up to date across different programs


-- Track all active and completed work terms, displaying start dates, end dates, completion statuses (Inactive, Active, Complete), and evaluation statuses (Pending, Evaluated)


-- Manage coordinator records, including office locations and contact information for advising and administrative tracking

-- Four should be related to report generation on
    -- Employer participation
    -- Student placement rates
    -- Number of positions posted per semester
    -- Filled versus unfilled positions
    -- Work-term completion rates

-- Generate a summary report grouping employers by their work term status (Past, Current, Potential) and industry sector to see active partnerships


-- Calculate the ratio or percentage of students who have successfully completed or are active in work terms versus those who are still looking


-- Aggregate and count the total number of positions posted or offered broken down by each academic semester (e.g., Fall 2026, Summer 2026)


-- Compare the total count of currently open/unfilled positions against positions marked as filled to measure placement demand


-- Summarize work-term completion statistics to track how many work terms successfully reached a 'Complete' status and received final evaluations
