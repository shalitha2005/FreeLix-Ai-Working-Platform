USE FreelixDB;
GO

-- 1. Insert Users (Admin, Manager, Clients, Freelancers) - Total 20 Records
INSERT INTO Users (FullName, Email, PasswordHash, UserRole, ContactNo) VALUES
('System Admin', 'admin@freelix.com', 'password123', 'Admin', '0711111111'),
('Main Manager', 'manager@freelix.com', 'password123', 'Manager', '0711111112'),
('Kasun Perera', 'kasun@gmail.com', 'password123', 'Client', '0772222221'),
('Nimali Silva', 'nimali@techcorp.lk', 'password123', 'Client', '0772222222'),
('Tech Innovations Ltd', 'contact@techinnovations.lk', 'password123', 'Client', '0112222223'),
('Global Data Systems', 'hr@globaldata.com', 'password123', 'Client', '0112222224'),
('Ravi Fernando', 'ravi@aiworks.com', 'password123', 'Client', '0772222225'),
('Dilini Jayasinghe', 'dilini@startup.lk', 'password123', 'Client', '0772222226'),
('Chathura Bandara', 'chathura@healthnet.lk', 'password123', 'Client', '0772222227'),
('Samantha Weerasinghe', 'sam@finbank.lk', 'password123', 'Client', '0112222228'),
('Amali Perera', 'amali.ml@gmail.com', 'password123', 'Freelancer', '0763333331'),
('Nuwan Silva', 'nuwan.nlp@gmail.com', 'password123', 'Freelancer', '0763333332'),
('Kavindi Fernando', 'kavindi.cv@gmail.com', 'password123', 'Freelancer', '0763333333'),
('Tharindu Herath', 'tharindu.genai@gmail.com', 'password123', 'Freelancer', '0763333334'),
('Sachini Gamage', 'sachini.data@gmail.com', 'password123', 'Freelancer', '0763333335'),
('Ruwan Wickramasinghe', 'ruwan.dl@gmail.com', 'password123', 'Freelancer', '0763333336'),
('Ishara Madushanka', 'ishara.ai@gmail.com', 'password123', 'Freelancer', '0763333337'),
('Malith Rathnayake', 'malith.ml@gmail.com', 'password123', 'Freelancer', '0763333338'),
('Pooja Dissanayake', 'pooja.nlp@gmail.com', 'password123', 'Freelancer', '0763333339'),
('Janith Alwis', 'janith.cv@gmail.com', 'password123', 'Freelancer', '0763333340');
GO

-- 2. Insert AI Skills (10 Records)
INSERT INTO AISkills (SkillName, Description) VALUES
('Machine Learning', 'Supervised and Unsupervised learning models'),
('Deep Learning', 'Neural networks, CNNs, RNNs'),
('Natural Language Processing', 'Text processing, chatbots, sentiment analysis'),
('Computer Vision', 'Image recognition, object detection'),
('Generative AI', 'LLMs, text-to-image generation'),
('Data Analytics', 'Data cleaning, visualization, insights'),
('Reinforcement Learning', 'Agent-based learning systems'),
('AI Ethics & Governance', 'Responsible AI practices'),
('MLOps', 'Deploying and managing ML models in production'),
('Speech Recognition', 'Audio processing and transcription');
GO

-- 3. Insert Freelancer Profiles (10 Freelancers - matching UserID 11 to 20)
INSERT INTO FreelancerProfiles (UserID, Bio, HourlyRate) VALUES
(11, 'Expert in Machine Learning with 5 years experience.', 3500.00),
(12, 'NLP specialist focusing on chatbots and LLMs.', 4000.00),
(13, 'Computer Vision engineer specializing in security cams.', 4500.00),
(14, 'Generative AI enthusiast and prompt engineer.', 5000.00),
(15, 'Data Analyst with a passion for visual story-telling.', 2500.00),
(16, 'Deep Learning researcher and TensorFlow expert.', 4800.00),
(17, 'Full-stack AI developer building smart apps.', 3800.00),
(18, 'Machine Learning engineer focusing on healthcare.', 4200.00),
(19, 'NLP expert with linguistics background.', 3600.00),
(20, 'Computer Vision expert for autonomous vehicles.', 5500.00);
GO

-- 4. Insert Freelancer Skills (Mapping Freelancers to Skills - 20 Records)
INSERT INTO FreelancerSkills (ProfileID, SkillID) VALUES
(1, 1), (1, 2), (2, 3), (2, 5), (3, 4), (4, 5), (5, 6), (6, 2), 
(7, 1), (7, 3), (8, 1), (9, 3), (10, 4), (10, 9), (1, 6), (2, 1), 
(4, 8), (7, 9), (8, 6), (9, 5);
GO

-- 5. Insert AI Services (10 Services offered by Freelancers)
INSERT INTO AIServices (ProfileID, ServiceTitle, Description, BasePrice) VALUES
(1, 'Custom ML Model Training', 'Train a model on your specific dataset.', 150000.00),
(2, 'AI Chatbot Development', 'Build a customer service chatbot.', 80000.00),
(3, 'Facial Recognition System', 'Employee attendance via face recognition.', 120000.00),
(4, 'AI Content Generation', 'Generate blogs and marketing content using LLMs.', 50000.00),
(5, 'Data Dashboard Creation', 'PowerBI/Tableau dashboards for your business.', 35000.00),
(6, 'Image Classification API', 'Deploy a DL model via REST API.', 200000.00),
(7, 'AI SaaS Prototype', 'Build a quick MVP using AI tools.', 250000.00),
(8, 'Medical Image Analysis', 'Detect anomalies in X-rays.', 300000.00),
(9, 'Sentiment Analysis Tool', 'Analyze customer reviews automatically.', 60000.00),
(10, 'Object Detection System', 'Count vehicles in CCTV footage.', 180000.00);
GO

-- 6. Insert Projects (10 Projects posted by Clients)
INSERT INTO Projects (ClientID, Title, Description, Budget, Status) VALUES
(3, 'E-commerce Product Recommender', 'Build an ML model to recommend products.', 200000.00, 'Open'),
(4, 'Customer Support Chatbot', 'NLP based chatbot for website.', 100000.00, 'In Progress'),
(5, 'Employee Face Recognition', 'Security system integration.', 150000.00, 'Completed'),
(6, 'Financial Data Dashboard', 'Visualize monthly revenue.', 75000.00, 'Open'),
(7, 'AI Blog Writer Integration', 'Integrate OpenAI API for blogs.', 50000.00, 'In Progress'),
(8, 'Social Media Sentiment Analysis', 'Analyze Twitter data for brand.', 80000.00, 'Open'),
(9, 'X-Ray Anomaly Detection', 'Deep learning for hospital data.', 350000.00, 'Completed'),
(10, 'Sales Forecasting Model', 'Predict next quarter sales.', 180000.00, 'Open'),
(3, 'Fraud Detection System', 'Detect fake credit card transactions.', 250000.00, 'In Progress'),
(4, 'Speech-to-Text Engine', 'Transcribe customer calls.', 120000.00, 'Open');
GO

-- 7. Insert Project Requirements (10 Records)
INSERT INTO ProjectRequirements (ProjectID, SkillID) VALUES
(1, 1), (2, 3), (3, 4), (4, 6), (5, 5), (6, 3), (7, 2), (8, 1), (9, 1), (10, 10);
GO

-- 8. Insert Proposals (10 Proposals submitted by Freelancers)
INSERT INTO Proposals (ProjectID, FreelancerID, CoverLetter, BidAmount, Status) VALUES
(1, 11, 'I have built 10+ recommender systems.', 190000.00, 'Accepted'),
(2, 12, 'I can build this NLP bot in 2 weeks.', 95000.00, 'Accepted'),
(3, 13, 'Facial recognition is my specialty.', 140000.00, 'Accepted'),
(4, 15, 'I can create stunning dashboards.', 70000.00, 'Pending'),
(5, 14, 'Prompt engineering is my passion.', 45000.00, 'Accepted'),
(6, 19, 'I have deep experience in NLP sentiment.', 78000.00, 'Pending'),
(7, 18, 'Medical AI requires precision, I can do it.', 340000.00, 'Accepted'),
(8, 11, 'I have done sales forecasting before.', 170000.00, 'Pending'),
(9, 17, 'I can build a robust fraud detection model.', 240000.00, 'Accepted'),
(10, 12, 'Speech recognition is my secondary skill.', 110000.00, 'Pending');
GO

-- 9. Insert Project Assignments (Based on Accepted Proposals - 5 Records)
INSERT INTO ProjectAssignments (ProjectID, FreelancerID) VALUES
(1, 11), 
(2, 12), 
(3, 13), 
(5, 14), 
(7, 18); 
GO

-- 10. Insert Payments (10 Records) -- 0.00 අයින් කළා
INSERT INTO Payments (AssignmentID, Amount, PaymentStatus) VALUES
(1, 50000.00, 'Completed'), (1, 140000.00, 'Completed'), 
(2, 95000.00, 'Completed'), 
(3, 50000.00, 'Completed'), 
(4, 45000.00, 'Completed'), 
(5, 100000.00, 'Completed'), (5, 100000.00, 'Pending'), (5, 140000.00, 'Pending');
GO

-- 11. Insert Reviews (10 Records)
INSERT INTO Reviews (AssignmentID, ReviewerID, RevieweeID, Rating, Comment) VALUES
(1, 3, 11, 5, 'Excellent work! Very professional.'),
(1, 11, 3, 4, 'Clear requirements, good client.'),
(2, 4, 12, 5, 'The chatbot works perfectly.'),
(3, 5, 13, 4, 'Good facial recognition system.'),
(3, 13, 5, 5, 'Paid on time.'),
(4, 7, 14, 5, 'Amazing AI generated content.'),
(5, 8, 18, 4, 'Good medical analysis, slight delay.'),
(2, 12, 4, 5, 'Great communication.'),
(1, 11, 3, 5, 'Would love to work again.'),
(5, 18, 8, 4, 'Understood the requirements well.');
GO