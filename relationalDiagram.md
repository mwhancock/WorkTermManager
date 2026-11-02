```mermaid
---
config:
    layout: elk
    htmlLabels: false
    flowchart:
        wrappingWidth: 600
title: Co-op Tracker
---

erDiagram
direction LR
APPLICATIONS {
    int applicationID PK
    int studentID FK
    int employerID FK
    date applicationDate
    string applicationStatus**
    string interviewStatus**
}
STUDENTS {
    int studentID PK
    string name
    string program
    int yearOfStudy
    string contactInfo**
    float gpa
    string workTermStatus**
}
EMPLOYERS {
    int employerID PK
    string orgName
    string industrySector
    string contactPerson
    string contactInfo
    string employerStatus**
}
POSITIONS {
    int positionID PK
    int employerID FK
    string semesterOffered
    string jobTitle
    string location
    double salary
    int numOfOpenings
    string status**
}
"CO-OP COORDINATORS" {
    int coordinatorID PK
    string name
    string officeLocation
    string contactInfo**
}
"WORK TERMS" {
    int workTermID PK
    int studentID FK
    int positionID FK
    date startDate
    date endDate
    string completionStatus**
    string evaluationStatus**
}
POSITION_NOTES["status: {<br/>open, filled, pending<br/>}"]
APPLICATION_NOTES["appStatus: {<br/>pending, accepted, rejected<br/>}<br/>interviewStatus: {<br/>pending, completed<br/>}"]
STUDENT_NOTES["contactInfo:{<br/>name, address, phoneNumber, studentEmail<br/>}<br/>workTermStatus: {<br/>searching, applied, ending, offered, accepted, rejected<br/>}"]
EMPLOYER_NOTES["employerStatus: {<br/>hiring, notHiring<br/>}"]
COORDINATOR_NOTES["contactInfo: {<br/>name, officeLocation, email, phoneNumber<br/>}"]
WORK_TERM_NOTES["completionStatus: {<br/>incomplete, active, complete<br/>}<br/>evaluationStatus: {<br/>pending, evaluated<br/>}"]
STUDENTS ||--o{ APPLICATIONS : submit
STUDENTS ||--o{ "WORK TERMS" : complete
STUDENTS ||--|| "WORK TERMS" : match
STUDENTS ||--o{ POSITIONS : match
EMPLOYERS ||--|{ POSITIONS : advertise
EMPLOYERS ||--|{ POSITIONS : offer
POSITIONS ||--|{ APPLICATIONS : receive
"CO-OP COORDINATORS" ||--|{ POSITIONS : approve
POSITIONS ||..|| POSITION_NOTES : "accepted values"
APPLICATIONS ||..|| APPLICATION_NOTES : "accepted values"
STUDENTS ||..|| STUDENT_NOTES: "accepted values"
EMPLOYERS ||..|| EMPLOYER_NOTES: "accepted values"
"CO-OP COORDINATORS" ||..|| COORDINATOR_NOTES: "accepted values"
"WORK TERMS" ||..|| WORK_TERM_NOTES: "accepted values"
```
