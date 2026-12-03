USE FreelixDB;
GO

-- View 1: Freelancer Project Summary
CREATE VIEW vw_FreelancerProjectSummary AS
SELECT 
    f.UserID AS FreelancerID,
    u.FullName AS FreelancerName,
    p.ProjectID,
    p.Title AS ProjectTitle,
    p.Status AS ProjectStatus,
    pa.AssignedDate
FROM ProjectAssignments pa
JOIN Users u ON pa.FreelancerID = u.UserID
JOIN FreelancerProfiles f ON u.UserID = f.UserID
JOIN Projects p ON pa.ProjectID = p.ProjectID;
GO

-- View 2: Project Payment Summary
CREATE VIEW vw_ProjectPaymentSummary AS
SELECT 
    pa.AssignmentID,
    p.Title AS ProjectTitle,
    c.FullName AS ClientName,
    f.FullName AS FreelancerName,
    ISNULL((SELECT SUM(Amount) FROM Payments WHERE AssignmentID = pa.AssignmentID AND PaymentStatus = 'Completed'), 0) AS TotalPaid,
    dbo.fn_GetRemainingBalance(pa.AssignmentID) AS RemainingBalance
FROM ProjectAssignments pa
JOIN Projects p ON pa.ProjectID = p.ProjectID
JOIN Users c ON p.ClientID = c.UserID
JOIN Users f ON pa.FreelancerID = f.UserID;
GO