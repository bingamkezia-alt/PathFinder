-- ============================================================
-- PathFinder – AI Career Guidance & Skill Intelligence Platform
-- Full Database Schema + Seed Data
-- Import via: phpMyAdmin → Import → Select this file
-- ============================================================

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

CREATE DATABASE IF NOT EXISTS `pathfinder`
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `pathfinder`;

-- ──────────────────────────────────────────────────────────────
-- TABLE: users
-- ──────────────────────────────────────────────────────────────
DROP TABLE IF EXISTS `users`;
CREATE TABLE `users` (
  `id`           INT UNSIGNED     NOT NULL AUTO_INCREMENT,
  `name`         VARCHAR(100)     NOT NULL,
  `email`        VARCHAR(150)     NOT NULL,
  `phone`        VARCHAR(20)      NOT NULL,
  `password`     VARCHAR(255)     NOT NULL,
  `role`         ENUM('user','admin') NOT NULL DEFAULT 'user',
  `is_verified`  TINYINT(1)       NOT NULL DEFAULT 0,
  `is_onboarded` TINYINT(1)       NOT NULL DEFAULT 0,
  `created_at`   DATETIME         NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at`   DATETIME         NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ──────────────────────────────────────────────────────────────
-- TABLE: otp_verification
-- ──────────────────────────────────────────────────────────────
DROP TABLE IF EXISTS `otp_verification`;
CREATE TABLE `otp_verification` (
  `id`         INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id`    INT UNSIGNED NOT NULL,
  `otp`        VARCHAR(10)  NOT NULL,
  `purpose`    ENUM('register','reset') NOT NULL DEFAULT 'register',
  `expires_at` DATETIME     NOT NULL,
  `used`       TINYINT(1)   NOT NULL DEFAULT 0,
  `created_at` DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_user_purpose` (`user_id`,`purpose`),
  CONSTRAINT `fk_otp_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ──────────────────────────────────────────────────────────────
-- TABLE: user_profile
-- ──────────────────────────────────────────────────────────────
DROP TABLE IF EXISTS `user_profile`;
CREATE TABLE `user_profile` (
  `id`              INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id`         INT UNSIGNED NOT NULL,
  `dob`             DATE,
  `gender`          ENUM('Male','Female','Non-binary','Prefer not to say'),
  `college`         VARCHAR(200),
  `degree`          VARCHAR(100),
  `graduation_year` YEAR,
  `city`            VARCHAR(100),
  `state`           VARCHAR(100),
  `country`         VARCHAR(100) DEFAULT 'India',
  `linkedin`        VARCHAR(255),
  `github`          VARCHAR(255),
  `portfolio`       VARCHAR(255),
  `bio`             TEXT,
  `experience`      ENUM('Fresher','0-1 years','1-3 years','3-5 years','5+ years') DEFAULT 'Fresher',
  `interests`       TEXT,
  `created_at`      DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at`      DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_profile_user` (`user_id`),
  CONSTRAINT `fk_profile_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ──────────────────────────────────────────────────────────────
-- TABLE: user_skills
-- ──────────────────────────────────────────────────────────────
DROP TABLE IF EXISTS `user_skills`;
CREATE TABLE `user_skills` (
  `id`         INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id`    INT UNSIGNED NOT NULL,
  `skill_name` VARCHAR(100) NOT NULL,
  `category`   VARCHAR(100),
  `level`      ENUM('Beginner','Intermediate','Advanced','Expert') DEFAULT 'Beginner',
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_skills_user` (`user_id`),
  CONSTRAINT `fk_skills_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ──────────────────────────────────────────────────────────────
-- TABLE: categories
-- ──────────────────────────────────────────────────────────────
DROP TABLE IF EXISTS `categories`;
CREATE TABLE `categories` (
  `id`          INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name`        VARCHAR(100) NOT NULL,
  `slug`        VARCHAR(100) NOT NULL,
  `icon`        VARCHAR(10)  NOT NULL DEFAULT '📚',
  `description` TEXT,
  `created_at`  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_slug` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ──────────────────────────────────────────────────────────────
-- TABLE: questions
-- ──────────────────────────────────────────────────────────────
DROP TABLE IF EXISTS `questions`;
CREATE TABLE `questions` (
  `id`          INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `category_id` INT UNSIGNED NOT NULL,
  `question`    TEXT         NOT NULL,
  `option_a`    VARCHAR(300) NOT NULL,
  `option_b`    VARCHAR(300) NOT NULL,
  `option_c`    VARCHAR(300) NOT NULL,
  `option_d`    VARCHAR(300) NOT NULL,
  `correct`     ENUM('a','b','c','d') NOT NULL,
  `difficulty`  ENUM('Easy','Medium','Hard') DEFAULT 'Medium',
  `created_at`  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_q_category` (`category_id`),
  CONSTRAINT `fk_q_category` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ──────────────────────────────────────────────────────────────
-- TABLE: results
-- ──────────────────────────────────────────────────────────────
DROP TABLE IF EXISTS `results`;
CREATE TABLE `results` (
  `id`              INT UNSIGNED   NOT NULL AUTO_INCREMENT,
  `user_id`         INT UNSIGNED   NOT NULL,
  `category_id`     INT UNSIGNED   NOT NULL,
  `total_questions` INT            NOT NULL DEFAULT 0,
  `correct_answers` INT            NOT NULL DEFAULT 0,
  `score`           DECIMAL(5,2)   NOT NULL DEFAULT 0.00,
  `time_taken`      INT            NOT NULL DEFAULT 0 COMMENT 'seconds',
  `career_match`    VARCHAR(200),
  `created_at`      DATETIME       NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_results_user` (`user_id`),
  KEY `idx_results_cat`  (`category_id`),
  CONSTRAINT `fk_results_user` FOREIGN KEY (`user_id`)     REFERENCES `users`      (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_results_cat`  FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ──────────────────────────────────────────────────────────────
-- TABLE: result_answers
-- ──────────────────────────────────────────────────────────────
DROP TABLE IF EXISTS `result_answers`;
CREATE TABLE `result_answers` (
  `id`          INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `result_id`   INT UNSIGNED NOT NULL,
  `question_id` INT UNSIGNED NOT NULL,
  `user_answer` ENUM('a','b','c','d','') DEFAULT '',
  `is_correct`  TINYINT(1)   NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  KEY `idx_ra_result` (`result_id`),
  CONSTRAINT `fk_ra_result`   FOREIGN KEY (`result_id`)   REFERENCES `results`   (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_ra_question` FOREIGN KEY (`question_id`) REFERENCES `questions` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ──────────────────────────────────────────────────────────────
-- TABLE: notifications
-- ──────────────────────────────────────────────────────────────
DROP TABLE IF EXISTS `notifications`;
CREATE TABLE `notifications` (
  `id`         INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id`    INT UNSIGNED NOT NULL,
  `message`    VARCHAR(255) NOT NULL,
  `icon`       VARCHAR(10)  DEFAULT '🔔',
  `is_read`    TINYINT(1)   NOT NULL DEFAULT 0,
  `created_at` DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_notif_user` (`user_id`),
  CONSTRAINT `fk_notif_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

SET FOREIGN_KEY_CHECKS = 1;

-- ============================================================
-- SEED DATA
-- ============================================================

-- Categories
INSERT INTO `categories` (`name`, `slug`, `icon`, `description`) VALUES
('Web Development',  'development', '💻', 'Frontend & backend programming skills'),
('Data Science',     'data-science','📊', 'ML, AI, statistics and data analysis'),
('UI/UX Design',     'design',      '🎨', 'User experience and interface design'),
('Aptitude & Logic', 'aptitude',    '🧠', 'Logical reasoning and problem solving');

-- Web Development Questions (10)
INSERT INTO `questions` (`category_id`,`question`,`option_a`,`option_b`,`option_c`,`option_d`,`correct`,`difficulty`) VALUES
(1,'What does HTML stand for?','HyperText Markup Language','HighText Machine Language','HyperText Machine Language','Hyper Tool Mark Language','a','Easy'),
(1,'Which CSS property controls the font size?','font-weight','text-size','font-size','letter-size','c','Easy'),
(1,'What is the correct PHP syntax to output text?','echo "Hello";','print("Hello")','cout << "Hello";','printf "Hello"','a','Easy'),
(1,'Which SQL statement is used to retrieve data?','INSERT','UPDATE','SELECT','DELETE','c','Easy'),
(1,'What does CSS stand for?','Colorful Style Sheets','Computer Style Sheets','Cascading Style Sheets','Creative Style Sheets','c','Easy'),
(1,'Which HTML tag is used to create a hyperlink?','<link>','<a>','<href>','<url>','b','Easy'),
(1,'In JavaScript, which method adds an element to end of an array?','push()','pop()','shift()','unshift()','a','Easy'),
(1,'Which HTTP method is used to send data securely in the request body?','GET','POST','PUT','DELETE','b','Easy'),
(1,'What does OOP stand for in programming?','Object Oriented Programming','Open Object Protocol','Ordered Object Processing','Object Output Program','a','Easy'),
(1,'Which keyword is used to declare a variable in modern JavaScript?','var','let','const','All of these','d','Medium');

-- Data Science Questions (10)
INSERT INTO `questions` (`category_id`,`question`,`option_a`,`option_b`,`option_c`,`option_d`,`correct`,`difficulty`) VALUES
(2,'Which Python library is primarily used for data manipulation?','NumPy','Pandas','Matplotlib','Seaborn','b','Easy'),
(2,'What does overfitting mean in Machine Learning?','Model performs well on all data','Model is too complex and memorizes training data','Model has too few parameters','Model generalises well','b','Medium'),
(2,'Which algorithm is commonly used for classification?','K-Means Clustering','Linear Regression','Decision Tree','PCA','c','Medium'),
(2,'What does NLP stand for?','Natural Language Processing','Neural Language Protocol','Network Learning Protocol','None of these','a','Easy'),
(2,'Which metric is used to evaluate classification model performance?','RMSE','F1-Score','MSE','R-squared','b','Medium'),
(2,'A neural network is inspired by?','Computer transistors','The human brain','Mathematical equations','Quantum physics','b','Easy'),
(2,'Which plot is best for visualising the distribution of a dataset?','Bar Chart','Pie Chart','Histogram','Scatter Plot','c','Medium'),
(2,'What is supervised learning?','Learning with labelled data','Learning without labels','Learning through rewards','Unsupervised pattern discovery','a','Easy'),
(2,'Which library is used for deep learning in Python?','Pandas','Scikit-learn','TensorFlow','Matplotlib','c','Easy'),
(2,'What does PCA stand for?','Primary Component Algorithm','Principal Component Analysis','Processed Component Array','None of these','b','Medium');

-- UI/UX Design Questions (10)
INSERT INTO `questions` (`category_id`,`question`,`option_a`,`option_b`,`option_c`,`option_d`,`correct`,`difficulty`) VALUES
(3,'What does UX stand for?','User Experience','User Expertise','Unique Experience','User Extension','a','Easy'),
(3,'Which design principle means "less is more"?','Balance','Contrast','Minimalism','Hierarchy','c','Easy'),
(3,'What is a wireframe in design?','A finished pixel-perfect design','A low-fidelity blueprint of a screen','A prototype with animations','A final colour scheme','b','Easy'),
(3,'Which tool is the most popular for UI design in 2024?','Photoshop','GIMP','Figma','Sketch','c','Easy'),
(3,'What is a style guide?','A document defining design rules and standards','A set of wireframes','A prototype collection','A colour picker tool','a','Medium'),
(3,'What is A/B testing?','Comparing two versions to see which performs better','Alpha and beta software testing','Accessibility testing methodology','None of the above','a','Medium'),
(3,'What does CTA stand for in UX?','Call To Action','Color To Apply','Click Target Area','Creative Text Area','a','Easy'),
(3,'Which colour model is used for screens and digital displays?','CMYK','Pantone','RGB','Hex codes only','c','Easy'),
(3,'What is kerning in typography?','Line spacing between lines','Spacing between individual letters','Paragraph indentation','None of these','b','Medium'),
(3,'What is a prototype in the design process?','A live production product','An interactive model used for testing','A rough wireframe sketch','The final design file','b','Easy');

-- Aptitude Questions (10)
INSERT INTO `questions` (`category_id`,`question`,`option_a`,`option_b`,`option_c`,`option_d`,`correct`,`difficulty`) VALUES
(4,'If 5x = 25, what is the value of x?','4','5','6','3','b','Easy'),
(4,'What comes next in the series: 2, 4, 8, 16, ___?','24','28','32','36','c','Easy'),
(4,'A is 5 years older than B. If B is 10 years old, how old is A?','14','15','16','13','b','Easy'),
(4,'What is 15% of 200?','25','30','35','20','b','Easy'),
(4,'If a train travels at 60 km/h for 2 hours, how far does it travel?','100 km','120 km','110 km','130 km','b','Easy'),
(4,'Which is the odd one out: Apple, Mango, Carrot, Banana?','Apple','Mango','Carrot','Banana','c','Easy'),
(4,'3, 6, 9, 12, ___ — What is the next number?','13','14','15','16','c','Easy'),
(4,'What is 12 × 12?','124','144','134','154','b','Easy'),
(4,'A father is 30 years older than his son. Their combined age is 50. How old is the son?','5','8','10','12','c','Medium'),
(4,'Which is the largest prime number below 20?','17','19','13','11','b','Easy');

-- Admin user | password: Admin@123 (bcrypt hash)
INSERT INTO `users` (`name`,`email`,`phone`,`password`,`role`,`is_verified`,`is_onboarded`) VALUES
('Admin User','admin@pathfinder.com','9999999999',
 '$2y$12$LUBn0bU7b2QbP/Nd.jXA5.YKLuXj6g2/.sN2Zy1pLcH3G.nxQyAyy','admin',1,1);

-- Demo student | password: Demo@123 (bcrypt hash)
INSERT INTO `users` (`name`,`email`,`phone`,`password`,`role`,`is_verified`,`is_onboarded`) VALUES
('Rahul Sharma','demo@pathfinder.com','8888888888',
 '$2y$12$LUBn0bU7b2QbP/Nd.jXA5.YKLuXj6g2/.sN2Zy1pLcH3G.nxQyAyy','user',1,1);

-- Demo profile
INSERT INTO `user_profile`
  (`user_id`,`college`,`degree`,`graduation_year`,`city`,`state`,`bio`,`experience`,`linkedin`,`github`,`interests`)
VALUES
  (2,'MIT College of Engineering, Pune','MCA',2025,'Pune','Maharashtra',
   'Passionate MCA final-year student with a keen interest in AI, web development, and data science. Looking for opportunities to apply my technical skills in real-world projects.',
   'Fresher','https://linkedin.com/in/rahulsharma','https://github.com/rahulsharma',
   'Artificial Intelligence, Open Source, Problem Solving, Music');

-- Demo skills
INSERT INTO `user_skills` (`user_id`,`skill_name`,`category`,`level`) VALUES
(2,'PHP','Web Development','Intermediate'),
(2,'MySQL','Database','Intermediate'),
(2,'JavaScript','Web Development','Beginner'),
(2,'HTML/CSS','Web Development','Advanced'),
(2,'Python','Data Science','Beginner'),
(2,'Git','Tools','Beginner'),
(2,'Problem Solving','Soft Skills','Intermediate');

-- Demo notifications
INSERT INTO `notifications` (`user_id`,`message`,`icon`,`is_read`) VALUES
(2,'🎉 Welcome to PathFinder! Complete your profile to get started.','🎉',0),
(2,'📝 Take your first assessment to unlock career recommendations.','📝',0),
(2,'💡 Tip: Add at least 5 skills to improve your career match accuracy.','💡',1);
