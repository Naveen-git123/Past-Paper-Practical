CREATE DATABASE IF NOT EXISTS dbcart;

USE dbcart;

CREATE TABLE tblproduct (
    productId INT(11) PRIMARY KEY,
    productName VARCHAR(1000) NOT NULL UNIQUE,
    color VARCHAR(50) NOT NULL ,
    ram VARCHAR(30) NOT NULL,
    warrenty VARCHAR(30) NOT NULL,
    price DECIMAL(10, 2) NOT NULL,
    image BLOB NOT NULL
);

CREATE TABLE IF NOT EXISTS tbltempcart (
    transactionId INT AUTO_INCREMENT PRIMARY KEY,
    sessionId INT NOT NULL,
    productId INT NOT NULL,
    FOREIGN KEY (productId) REFERENCES tblproduct(productId) ON DELETE CASCADE
);
