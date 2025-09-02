-- create a winery database
CREATE DATABASE IF NOT EXISTS winery;
USE winery;

-- example table for users
CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50),
  email VARCHAR(100),
  password VARCHAR(255)
);
