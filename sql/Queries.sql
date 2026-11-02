-- Find all students with a GPA above 3.7 that are currently looking for a work term.
SELECT * FROM Students
WHERE gpa > 3.7;

-- List all currently open positions with a salary greater than or equal to $50,000, ordered from highest to lowest
SELECT * FROM Positions
WHERE salary >= 50000
ORDER BY salary DESC