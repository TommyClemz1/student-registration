<?php

require_once __DIR__ . '/Student.php';

/**
 * The only class that runs SQL for students.
 */
class StudentRepository
{
    public function __construct(private PDO $connection)
    {
    }

    public function add(Student $student): void
    {
        // Placeholders (?) stop user input being run as SQL (SQL injection).
        $statement = $this->connection->prepare(
            'INSERT INTO students (admission_number, first_name, surname) VALUES (?, ?, ?)'
        );
        $statement->execute([$student->admissionNumber, $student->firstName, $student->surname]);
    }

    public function findByAdmissionNumber(string $admissionNumber): ?Student
    {
        $statement = $this->connection->prepare(
            'SELECT * FROM students WHERE admission_number = ?'
        );
        $statement->execute([$admissionNumber]);
        $row = $statement->fetch(PDO::FETCH_ASSOC);

        // null means no student has this admission number.
        if ($row === false) {
            return null;
        }

        return new Student($row['admission_number'], $row['first_name'], $row['surname']);
    }

    public function update(Student $student): void
    {
        $statement = $this->connection->prepare(
            'UPDATE students SET first_name = ?, surname = ? WHERE admission_number = ?'
        );
        $statement->execute([$student->firstName, $student->surname, $student->admissionNumber]);
    }
}