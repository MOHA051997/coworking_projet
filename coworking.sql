create database coworking;
use coworking;
CREATE TABLE utilisateur (
    id INT AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(255) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL
);
CREATE TABLE contact (
    user_id INT,
    name VARCHAR(50),
    email VARCHAR(100),
    message TEXT,
    FOREIGN KEY (user_id) REFERENCES utilisateur(id)
);

CREATE TABLE paiment (
    id INT AUTO_INCREMENT PRIMARY KEY,
    numbre VARCHAR(20),
    name VARCHAR(100),
    date VARCHAR(7),
    cvv VARCHAR(4),
    montant DECIMAL(10,2),
    date_created TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
