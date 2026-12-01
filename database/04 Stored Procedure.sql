USE FreelixDB;
GO

-- register a new project
-- 
CREATE PROCEDURE sp_CreateProject
    @ClientID INT,
    @Title NVARCHAR(150),
    @Description NVARCHAR(MAX),
    @Budget DECIMAL(10,2)
AS
BEGIN
    INSERT INTO Projects (ClientID, Title, Description, Budget, Status)
    VALUES (@ClientID, @Title, @Description, @Budget, 'Open');
    
    PRINT 'Project created successfully!';
END;
GO

-- get freelancer that unique skill
CREATE PROCEDURE sp_GetFreelancersBySkill
    @SkillName NVARCHAR(100)
AS
BEGIN
    SELECT 
        u.UserID,
        u.FullName,
        u.Email,
        s.SkillName
    FROM Users u
    JOIN FreelancerProfiles fp ON u.UserID = fp.UserID
    JOIN FreelancerSkills fs ON fp.ProfileID = fs.ProfileID
    JOIN AISkills s ON fs.SkillID = s.SkillID
    WHERE s.SkillName LIKE '%' + @SkillName + '%';
END;
GO

-- get report for manager or admin
CREATE PROCEDURE sp_GetPaymentReportByStatus
    @Status NVARCHAR(20)
AS
BEGIN
    SELECT 
        p.PaymentID,
        p.Amount,
        p.PaymentStatus,
        p.PaymentDate,
        u.FullName AS FreelancerName,
        pr.Title AS ProjectTitle
    FROM Payments p
    JOIN ProjectAssignments pa ON p.AssignmentID = pa.AssignmentID
    JOIN Users u ON pa.FreelancerID = u.UserID
    JOIN Projects pr ON pa.ProjectID = pr.ProjectID
    WHERE p.PaymentStatus = @Status;
END;
GO