USE FreelixDB;
GO

-- calculate freelancer rating
CREATE FUNCTION fn_GetFreelancerRating (@FreelancerID INT)
RETURNS DECIMAL(3,2)
AS
BEGIN
    DECLARE @AvgRating DECIMAL(3,2);
    
    SELECT @AvgRating = ISNULL(AVG(CAST(Rating AS DECIMAL(3,2))), 0.00)
    FROM Reviews
    WHERE RevieweeID = @FreelancerID;
    
    RETURN @AvgRating;
END;
GO

-- Function 2: Calculate Remaining Balance for an Assignment
-- This function takes an AssignmentID (Project) and calculates how much is left to pay
-- based on the agreed BidAmount from Proposals minus completed Payments.
CREATE FUNCTION fn_GetRemainingBalance (@AssignmentID INT)
RETURNS DECIMAL(10,2)
AS
BEGIN
    DECLARE @TotalPaid DECIMAL(10,2);
    DECLARE @AgreedAmount DECIMAL(10,2);
    DECLARE @Remaining DECIMAL(10,2);

    -- Get the bid amount from the proposal
    SELECT @AgreedAmount = p.BidAmount
    FROM ProjectAssignments pa
    JOIN Proposals p ON pa.ProjectID = p.ProjectID AND pa.FreelancerID = p.FreelancerID
    WHERE pa.AssignmentID = @AssignmentID;

    -- Get the total completed payments
    SELECT @TotalPaid = ISNULL(SUM(Amount), 0)
    FROM Payments
    WHERE AssignmentID = @AssignmentID AND PaymentStatus = 'Completed';

    -- Calculate remaining
    SET @Remaining = @AgreedAmount - @TotalPaid;
    
    IF @Remaining < 0 SET @Remaining = 0; -- Prevent negative balances
    
    RETURN @Remaining;
END;
GO