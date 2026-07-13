-- QuizMaster Database
-- PHP 5.2.6 / MySQL 5.x Compatible
-- Import in phpMyAdmin

SET SQL_MODE="NO_AUTO_VALUE_ON_ZERO";
SET NAMES utf8;

CREATE DATABASE IF NOT EXISTS `quiz_app` DEFAULT CHARACTER SET utf8 COLLATE utf8_general_ci;
USE `quiz_app`;

-- Users table
CREATE TABLE IF NOT EXISTS `users` (
  `id`         INT(11)      NOT NULL AUTO_INCREMENT,
  `username`   VARCHAR(50)  NOT NULL UNIQUE,
  `password`   VARCHAR(255) NOT NULL,
  `name`       VARCHAR(100) NOT NULL,
  `email`      VARCHAR(100) NOT NULL UNIQUE,
  `role`       ENUM('user','admin') NOT NULL DEFAULT 'user',
  `created_at` DATETIME     NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8;

-- Categories table
CREATE TABLE IF NOT EXISTS `categories` (
  `id`   INT(11)      NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(100) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8;

-- Questions table
CREATE TABLE IF NOT EXISTS `questions` (
  `id`          INT(11)      NOT NULL AUTO_INCREMENT,
  `category_id` INT(11)      NOT NULL,
  `question`    TEXT         NOT NULL,
  `option_a`    VARCHAR(255) NOT NULL,
  `option_b`    VARCHAR(255) NOT NULL,
  `option_c`    VARCHAR(255) NOT NULL,
  `option_d`    VARCHAR(255) NOT NULL,
  `correct`     ENUM('a','b','c','d') NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8;

-- Scores table
CREATE TABLE IF NOT EXISTS `scores` (
  `id`              INT(11) NOT NULL AUTO_INCREMENT,
  `user_id`         INT(11) NOT NULL,
  `category_id`     INT(11) NOT NULL,
  `score`           INT(11) NOT NULL DEFAULT 0,
  `total_questions` INT(11) NOT NULL DEFAULT 10,
  `time_taken`      INT(11) NOT NULL DEFAULT 0,
  `created_at`      DATETIME NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8;

-- ===================== SAMPLE DATA =====================

-- Admin user (password: Admin@123)
INSERT INTO `users` (`username`, `password`, `name`, `email`, `role`, `created_at`) VALUES
('admin', 'c2d8a3bd1c9fc8e7b14f7c65f98e1a2b', 'Administrator', 'admin@quizmaster.com', 'admin', NOW());

-- Categories
INSERT INTO `categories` (`name`) VALUES
('General Knowledge'),
('Science'),
('History'),
('Mathematics'),
('Sports'),
('Indian Constitution');

-- ===== General Knowledge (10 questions) =====
INSERT INTO `questions` (`category_id`, `question`, `option_a`, `option_b`, `option_c`, `option_d`, `correct`) VALUES
(1, 'What is the capital of India?', 'Mumbai', 'New Delhi', 'Kolkata', 'Chennai', 'b'),
(1, 'Which is the largest planet in our solar system?', 'Saturn', 'Mars', 'Jupiter', 'Neptune', 'c'),
(1, 'How many days are there in a leap year?', '365', '366', '367', '364', 'b'),
(1, 'Who wrote the national anthem of India?', 'Bankim Chandra', 'Rabindranath Tagore', 'Mahatma Gandhi', 'Sarojini Naidu', 'b'),
(1, 'Which is the smallest continent?', 'Europe', 'Antarctica', 'Australia', 'South America', 'c'),
(1, 'What is the currency of Japan?', 'Yuan', 'Won', 'Yen', 'Ringgit', 'c'),
(1, 'Which gas is most abundant in Earths atmosphere?', 'Oxygen', 'Carbon Dioxide', 'Hydrogen', 'Nitrogen', 'd'),
(1, 'How many bones are in the adult human body?', '196', '206', '216', '226', 'b'),
(1, 'What is the largest ocean on Earth?', 'Atlantic Ocean', 'Indian Ocean', 'Arctic Ocean', 'Pacific Ocean', 'd'),
(1, 'Which country is known as the Land of Rising Sun?', 'China', 'Japan', 'South Korea', 'Vietnam', 'b'),

-- ===== Science (10 questions) =====
(2, 'What is the chemical symbol for Gold?', 'Go', 'Gd', 'Au', 'Ag', 'c'),
(2, 'What is the speed of light in vacuum?', '2 x 10^8 m/s', '3 x 10^8 m/s', '4 x 10^8 m/s', '1.5 x 10^8 m/s', 'b'),
(2, 'Which organ pumps blood in the human body?', 'Liver', 'Kidney', 'Brain', 'Heart', 'd'),
(2, 'What is the atomic number of Carbon?', '4', '6', '8', '12', 'b'),
(2, 'Which planet is known as the Red Planet?', 'Venus', 'Mercury', 'Mars', 'Jupiter', 'c'),
(2, 'What is the powerhouse of the cell?', 'Nucleus', 'Ribosome', 'Mitochondria', 'Chloroplast', 'c'),
(2, 'What is the chemical formula of water?', 'HO', 'H2O', 'H2O2', 'HO2', 'b'),
(2, 'Which vitamin is produced when skin is exposed to sunlight?', 'Vitamin A', 'Vitamin B', 'Vitamin C', 'Vitamin D', 'd'),
(2, 'What is the unit of electric current?', 'Volt', 'Watt', 'Ampere', 'Ohm', 'c'),
(2, 'What is the hardest natural substance?', 'Iron', 'Diamond', 'Quartz', 'Granite', 'b'),

-- ===== History (10 questions) =====
(3, 'In which year did India gain independence?', '1945', '1946', '1947', '1948', 'c'),
(3, 'Who was the first Prime Minister of India?', 'Sardar Patel', 'Jawaharlal Nehru', 'Rajendra Prasad', 'Mahatma Gandhi', 'b'),
(3, 'Where did the first battle of Panipat take place?', 'Delhi', 'Haryana', 'Punjab', 'Rajasthan', 'b'),
(3, 'Who built the Taj Mahal?', 'Akbar', 'Humayun', 'Shah Jahan', 'Aurangzeb', 'c'),
(3, 'In which year did World War II end?', '1943', '1944', '1945', '1946', 'c'),
(3, 'Which revolt is known as the First War of Indian Independence?', '1857 Revolt', 'Quit India Movement', 'Non-cooperation', 'Civil Disobedience', 'a'),
(3, 'Who gave the slogan Do or Die?', 'Nehru', 'Gandhi', 'Bose', 'Tilak', 'b'),
(3, 'When was the Indian Constitution adopted?', 'Jan 26 1950', 'Aug 15 1947', 'Nov 26 1949', 'Jan 26 1949', 'c'),
(3, 'Who was the last Mughal Emperor of India?', 'Shah Jahan', 'Aurangzeb', 'Bahadur Shah Zafar', 'Akbar', 'c'),
(3, 'Which city was the capital of India before New Delhi?', 'Mumbai', 'Kolkata', 'Madras', 'Allahabad', 'b'),

-- ===== Mathematics (10 questions) =====
(4, 'What is the value of Pi (approx)?', '3.14', '3.41', '3.12', '3.16', 'a'),
(4, 'What is the square root of 144?', '11', '12', '13', '14', 'b'),
(4, 'If 2x = 16, what is x?', '6', '7', '8', '9', 'c'),
(4, 'What is 15% of 200?', '25', '30', '35', '40', 'b'),
(4, 'What is the sum of angles in a triangle?', '90 degrees', '180 degrees', '270 degrees', '360 degrees', 'b'),
(4, 'What is 12 x 12?', '124', '134', '144', '154', 'c'),
(4, 'What is the LCM of 4 and 6?', '8', '10', '12', '24', 'c'),
(4, 'What is the area of a circle with radius 7? (pi=22/7)', '144', '154', '164', '174', 'b'),
(4, 'What is the HCF of 36 and 48?', '6', '9', '12', '18', 'c'),
(4, 'What is 2 to the power of 10?', '512', '1024', '2048', '256', 'b'),

-- ===== Sports (10 questions) =====
(5, 'How many players are there in a cricket team?', '9', '10', '11', '12', 'c'),
(5, 'Which country has won the most FIFA World Cups?', 'Germany', 'Italy', 'Brazil', 'Argentina', 'c'),
(5, 'What is the national sport of India?', 'Cricket', 'Hockey', 'Football', 'Kabaddi', 'b'),
(5, 'How many rings are on the Olympic flag?', '4', '5', '6', '7', 'b'),
(5, 'In which sport is the term Love used?', 'Badminton', 'Cricket', 'Tennis', 'Table Tennis', 'c'),
(5, 'What is the diameter of a basketball hoop in inches?', '16', '18', '20', '22', 'b'),
(5, 'Which Indian cricketer is known as the Little Master?', 'Virat Kohli', 'Rahul Dravid', 'Sachin Tendulkar', 'MS Dhoni', 'c'),
(5, 'How many players are in a football team on the field?', '9', '10', '11', '12', 'c'),
(5, 'What is the highest score in 10-pin bowling?', '200', '250', '300', '350', 'c'),
(5, 'Which country hosted the 2022 FIFA World Cup?', 'Russia', 'Brazil', 'UAE', 'Qatar', 'd'),

-- ===== Indian Constitution (10 questions) =====
(6, 'When did the Indian Constitution come into effect?', 'August 15 1947', 'January 26 1950', 'November 26 1949', 'October 2 1950', 'b'),
(6, 'Who is called the Father of Indian Constitution?', 'Nehru', 'Gandhi', 'B.R. Ambedkar', 'Sardar Patel', 'c'),
(6, 'How many Fundamental Rights are given in the Indian Constitution?', '5', '6', '7', '8', 'b'),
(6, 'Which article abolishes untouchability?', 'Article 14', 'Article 17', 'Article 19', 'Article 21', 'b'),
(6, 'How many schedules does the Indian Constitution have?', '10', '11', '12', '13', 'c'),
(6, 'What is the minimum age to vote in India?', '16', '17', '18', '21', 'c'),
(6, 'Which article deals with Right to Education?', 'Article 19', 'Article 21', 'Article 21A', 'Article 23', 'c'),
(6, 'Who appoints the Chief Justice of India?', 'Prime Minister', 'President', 'Parliament', 'Vice President', 'b'),
(6, 'Which part of the Constitution deals with Directive Principles?', 'Part III', 'Part IV', 'Part V', 'Part VI', 'b'),
(6, 'What is the term of a Rajya Sabha member?', '4 years', '5 years', '6 years', '7 years', 'c');
