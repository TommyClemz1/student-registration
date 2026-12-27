<?php

class Student
{
    public function __construct(
        public string $admissionNumber,
        public string $firstName,
        public string $surname
    ) {
        if (trim($admissionNumber) === '') {
            throw new InvalidArgumentException('Admission number is required.');
        }
        if (trim($firstName) === '') {
            throw new InvalidArgumentException('First name is required.');
        }
        if (trim($surname) === '') {
            throw new InvalidArgumentException('Surname is required.');
        }
    }
}