<?php

require_once __DIR__ . '/../src/Student.php';

use PHPUnit\Framework\TestCase;

/**
 * Unit tests for the mandatory field rules in Student.
 * No database is needed, because Student is tested on its own.
 */
class StudentTest extends TestCase
{
    public function testCreatesStudentWhenAllFieldsAreGiven(): void
    {
        $student = new Student('STU001', 'Ada', 'Obi');

        $this->assertSame('Ada', $student->firstName);
    }

    public function testRejectsBlankAdmissionNumber(): void
    {
        // expectException must come before the code that should fail.
        $this->expectException(InvalidArgumentException::class);

        new Student('', 'Ada', 'Obi');
    }

    public function testRejectsFirstNameMadeOfSpaces(): void
    {
        // Spaces alone must not get past the mandatory field rule.
        $this->expectException(InvalidArgumentException::class);

        new Student('STU001', '   ', 'Obi');
    }

    public function testRejectsBlankSurname(): void
    {
        $this->expectException(InvalidArgumentException::class);

        new Student('STU001', 'Ada', '');
    }
}