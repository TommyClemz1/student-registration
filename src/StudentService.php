<?php

require_once __DIR__ . '/StudentRepository.php';

/**
 * Applies the business rules for registering and managing students.
 */
class StudentService
{
    public function __construct(private StudentRepository $repository)
    {
    }

    public function register(string $admissionNumber, string $firstName, string $surname): void
    {
        $student = new Student(trim($admissionNumber), trim($firstName), trim($surname));

        // Business rule: admission numbers must be unique.
        if ($this->repository->findByAdmissionNumber($student->admissionNumber) !== null) {
            throw new DomainException('This admission number is already registered.');
        }

        $this->repository->add($student);
    }

    public function find(string $admissionNumber): Student
    {
        $student = $this->repository->findByAdmissionNumber(trim($admissionNumber));

        if ($student === null) {
            throw new DomainException('Student record was not found.');
        }

        return $student;
    }

    public function update(string $admissionNumber, string $firstName, string $surname): void
    {
        // find() stops us "updating" a student who does not exist.
        $existing = $this->find($admissionNumber);

        $this->repository->update(
            new Student($existing->admissionNumber, trim($firstName), trim($surname))
        );
    }
}