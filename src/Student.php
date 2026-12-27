<?php

/**
 * A student registered with the school.
 */
class Student
{
    public function __construct(
        public string $admissionNumber,
        public string $firstName,
        public string $surname
    ) {
        // Business rule: all three fields are mandatory.
        // trim() makes sure that spaces alone count as blank.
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