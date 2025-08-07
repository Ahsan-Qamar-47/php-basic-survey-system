-- Create the database
CREATE DATABASE IF NOT EXISTS survey_system;
USE survey_system;

-- Create the table
CREATE TABLE IF NOT EXISTS responses (
  id INT(11) NOT NULL AUTO_INCREMENT,
  name VARCHAR(100) DEFAULT NULL,
  age_group VARCHAR(20) DEFAULT NULL,
  gender VARCHAR(20) DEFAULT NULL,
  satisfaction VARCHAR(20) DEFAULT NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id)
);
