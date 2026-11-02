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
    workTermStatus ENUM('Past', 'Current', 'Potential') NOT NULL
);

CREATE TABLE CoopCoordinators (
    coordinatorID INT PRIMARY KEY,
    name VARCHAR(32),
    officeLocation VARCHAR(32),
    contactInfo VARCHAR(64)
);

CREATE TABLE Positions (
    positionID INT PRIMARY KEY,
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
