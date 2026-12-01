-- 1. Create Database
CREATE DATABASE FreelixDB;
GO

USE FreelixDB;
GO

-- 2. Create Tables (with Primary & Foreign Keys)

-- Table 1: Users (Handles Admin, Manager, Client, Freelancer)
CREATE TABLE Users (
    UserID INT IDENTITY(1,1) PRIMARY KEY,
    FullName NVARCHAR(100) NOT NULL,
    Email NVARCHAR(100) UNIQUE NOT NULL,
    PasswordHash NVARCHAR(255) NOT NULL,
    UserRole NVARCHAR(20) NOT NULL CHECK (UserRole IN ('Admin', 'Manager', 'Client', 'Freelancer')),
    ContactNo NVARCHAR(15),
    CreatedAt DATETIME DEFAULT GETDATE()
);

-- Table 2: AISkills (Categories of AI)
CREATE TABLE AISkills (
    SkillID INT IDENTITY(1,1) PRIMARY KEY,
    SkillName NVARCHAR(100) NOT NULL UNIQUE, -- e.g., Machine Learning, NLP
    Description NVARCHAR(255)
);

-- Table 3: FreelancerProfiles
CREATE TABLE FreelancerProfiles (
    ProfileID INT IDENTITY(1,1) PRIMARY KEY,
    UserID INT UNIQUE NOT NULL,
    Bio NVARCHAR(MAX),
    HourlyRate DECIMAL(10,2) CHECK (HourlyRate >= 0),
    FOREIGN KEY (UserID) REFERENCES Users(UserID) ON DELETE CASCADE
);

-- Table 4: FreelancerSkills (Many-to-Many)
CREATE TABLE FreelancerSkills (
    ProfileID INT NOT NULL,
    SkillID INT NOT NULL,
    PRIMARY KEY (ProfileID, SkillID),
    FOREIGN KEY (ProfileID) REFERENCES FreelancerProfiles(ProfileID) ON DELETE CASCADE,
    FOREIGN KEY (SkillID) REFERENCES AISkills(SkillID) ON DELETE CASCADE
);

-- Table 5: AIServices (Services offered by Freelancers)
CREATE TABLE AIServices (
    ServiceID INT IDENTITY(1,1) PRIMARY KEY,
    ProfileID INT NOT NULL,
    ServiceTitle NVARCHAR(150) NOT NULL,
    Description NVARCHAR(MAX),
    BasePrice DECIMAL(10,2) CHECK (BasePrice >= 0),
    FOREIGN KEY (ProfileID) REFERENCES FreelancerProfiles(ProfileID) ON DELETE CASCADE
);

-- Table 6: Projects (Posted by Clients)
CREATE TABLE Projects (
    ProjectID INT IDENTITY(1,1) PRIMARY KEY,
    ClientID INT NOT NULL, -- References Users (Role = Client)
    Title NVARCHAR(150) NOT NULL,
    Description NVARCHAR(MAX),
    Budget DECIMAL(10,2) CHECK (Budget > 0),
    Status NVARCHAR(20) DEFAULT 'Open' CHECK (Status IN ('Open', 'In Progress', 'Completed', 'Cancelled')),
    PostedDate DATETIME DEFAULT GETDATE(),
    FOREIGN KEY (ClientID) REFERENCES Users(UserID)
);

-- Table 7: ProjectRequirements (Skills needed for the project)
CREATE TABLE ProjectRequirements (
    ProjectID INT NOT NULL,
    SkillID INT NOT NULL,
    PRIMARY KEY (ProjectID, SkillID),
    FOREIGN KEY (ProjectID) REFERENCES Projects(ProjectID) ON DELETE CASCADE,
    FOREIGN KEY (SkillID) REFERENCES AISkills(SkillID)
);

-- Table 8: Proposals (Submitted by Freelancers)
CREATE TABLE Proposals (
    ProposalID INT IDENTITY(1,1) PRIMARY KEY,
    ProjectID INT NOT NULL,
    FreelancerID INT NOT NULL, -- References Users (Role = Freelancer)
    CoverLetter NVARCHAR(MAX),
    BidAmount DECIMAL(10,2) CHECK (BidAmount > 0),
    Status NVARCHAR(20) DEFAULT 'Pending' CHECK (Status IN ('Pending', 'Accepted', 'Rejected')),
    SubmittedDate DATETIME DEFAULT GETDATE(),
    FOREIGN KEY (ProjectID) REFERENCES Projects(ProjectID),
    FOREIGN KEY (FreelancerID) REFERENCES Users(UserID)
);

-- Table 9: ProjectAssignments (Created when a client accepts a proposal)
CREATE TABLE ProjectAssignments (
    AssignmentID INT IDENTITY(1,1) PRIMARY KEY,
    ProjectID INT UNIQUE NOT NULL,
    FreelancerID INT NOT NULL,
    AssignedDate DATETIME DEFAULT GETDATE(),
    FOREIGN KEY (ProjectID) REFERENCES Projects(ProjectID),
    FOREIGN KEY (FreelancerID) REFERENCES Users(UserID)
);

-- Table 10: Payments
CREATE TABLE Payments (
    PaymentID INT IDENTITY(1,1) PRIMARY KEY,
    AssignmentID INT NOT NULL,
    Amount DECIMAL(10,2) CHECK (Amount > 0),
    PaymentStatus NVARCHAR(20) DEFAULT 'Pending' CHECK (PaymentStatus IN ('Pending', 'Completed', 'Failed')),
    PaymentDate DATETIME DEFAULT GETDATE(),
    FOREIGN KEY (AssignmentID) REFERENCES ProjectAssignments(AssignmentID)
);

-- Table 11: Reviews
CREATE TABLE Reviews (
    ReviewID INT IDENTITY(1,1) PRIMARY KEY,
    AssignmentID INT NOT NULL,
    ReviewerID INT NOT NULL,
    RevieweeID INT NOT NULL,
    Rating INT CHECK (Rating BETWEEN 1 AND 5),
    Comment NVARCHAR(MAX),
    ReviewDate DATETIME DEFAULT GETDATE(),
    FOREIGN KEY (AssignmentID) REFERENCES ProjectAssignments(AssignmentID),
    FOREIGN KEY (ReviewerID) REFERENCES Users(UserID),
    FOREIGN KEY (RevieweeID) REFERENCES Users(UserID)
);
GO