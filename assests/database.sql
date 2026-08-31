CREATE TABLE users(
id INT PRIMARY KEY AUTO_INCREMENT,
firstname VARCHAR(50),
lastname VARCHAR(50),
username VARCHAR(50),
email VARCHAR(100),
password VARCHAR(100)
);

CREATE TABLE categories(
id INT PRIMARY KEY AUTO_INCREMENT,
title VARCHAR(100),
description TEXT
);

CREATE TABLE blogs(
id INT PRIMARY KEY AUTO_INCREMENT,
title VARCHAR(255),
content TEXT,
image VARCHAR(255),
created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
category_id INT,
author VARCHAR(100),
is_featured TINYINT(1),

FOREIGN KEY(category_id) REFERENCES categories(id)
);

CREATE TABLE tags(
id INT PRIMARY KEY AUTO_INCREMENT,
tag_name VARCHAR(100)
);

CREATE TABLE comments(
id INT PRIMARY KEY AUTO_INCREMENT,
blog_id INT,
username VARCHAR(100),
comment TEXT,
created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

FOREIGN KEY(blog_id) REFERENCES blogs(id)
ON DELETE CASCADE
);

CREATE TABLE likes(
id INT PRIMARY KEY AUTO_INCREMENT,
blog_id INT,
username VARCHAR(100),
liked_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

FOREIGN KEY(blog_id) REFERENCES blogs(id)
ON DELETE CASCADE
);

INSERT INTO categories(title,description) VALUES
('Technology','Technology Blogs'),
('Travel','Travel Blogs'),
('Food','Food Blogs');

INSERT INTO blogs(title,content,image,category_id,author,is_featured) VALUES
('Future of AI','Artificial Intelligence is transforming the world with automation and innovation.','blog1.png',1,'Geetha',1),
('Beautiful Travel Destinations','Explore the most attractive travel places around the globe.','blog2.png',2,'Geetha',0),
('Delicious Food Ideas','Discover colorful and tasty dishes from different countries.','blog3.png',3,'Geetha',1);

INSERT INTO users(firstname,lastname,username,email,password) VALUES
('Admin','User','admin','admin@gmail.com','admin123');
