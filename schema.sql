CREATE DATABASE student_registration;

USE student_registration;

CREATE TABLE students (
    admission_number VARCHAR(30) PRIMARY KEY,
    first_name VARCHAR(100) NOT NULL,
    surname VARCHAR(100) NOT NULL
);