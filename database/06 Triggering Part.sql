USE FreelixDB;
GO

-- Trigger 1: Auto-Update Project Status when Freelancer is Assigned
CREATE TRIGGER trg_UpdateProjectStatusOnAssign
ON ProjectAssignments
AFTER INSERT
AS
BEGIN
    DECLARE @ProjectID INT;
    SELECT @ProjectID = ProjectID FROM inserted;
    
    UPDATE Projects
    SET Status = 'In Progress'
    WHERE ProjectID = @ProjectID AND Status = 'Open';
    
    PRINT 'Project status successfully updated to In Progress.';
END;
GO

-- Trigger 2: Auto-Update Project Status when Payment is Completed
CREATE TRIGGER trg_CompleteProjectOnFullPayment
ON Payments
AFTER INSERT, UPDATE
AS
BEGIN
    IF EXISTS (SELECT 1 FROM inserted WHERE PaymentStatus = 'Completed')
    BEGIN
        DECLARE @AssignmentID INT;
        DECLARE @RemainingBalance DECIMAL(10,2);
        DECLARE @ProjectID INT;
        
        SELECT TOP 1 @AssignmentID = AssignmentID FROM inserted WHERE PaymentStatus = 'Completed';
        
        SET @RemainingBalance = dbo.fn_GetRemainingBalance(@AssignmentID);
        
        IF @RemainingBalance = 0
        BEGIN
            SELECT @ProjectID = ProjectID FROM ProjectAssignments WHERE AssignmentID = @AssignmentID;
            
            UPDATE Projects
            SET Status = 'Completed'
            WHERE ProjectID = @ProjectID;
            
            PRINT 'Full payment received. Project marked as Completed.';
        END
    END
END;
GO