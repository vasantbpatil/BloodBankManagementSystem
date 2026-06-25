
CREATE TABLE donors(id INT AUTO_INCREMENT PRIMARY KEY,name VARCHAR(100),blood_group VARCHAR(10),phone VARCHAR(20));
CREATE TABLE inventory(id INT AUTO_INCREMENT PRIMARY KEY,blood_group VARCHAR(10),units INT);
CREATE TABLE requests(id INT AUTO_INCREMENT PRIMARY KEY,recipient_name VARCHAR(100),blood_group VARCHAR(10),units_required INT);
INSERT INTO inventory(blood_group,units) VALUES ('A+',10),('B+',8),('O+',12),('AB+',5);
