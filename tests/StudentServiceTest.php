<?php

require_once __DIR__ . '/../src/Database.php';
require_once __DIR__ . '/../src/StudentService.php';

use PHPUnit\Framework\TestCase;

/**
 * Integration tests: StudentService, StudentRepository and MySQL together.
 */
class StudentServiceTest extends TestCase
{
    private PDO $connection;
    private StudentService $service;

    protected function setUp(): void
    {
        $this->connection = Database::connect();
        $this->service = new StudentService(new StudentRepository($this->connection));

        // Each test runs inside a transaction so it leaves no data behind.
        $this->connection->beginTransaction();
    }

    protected function tearDown(): void
    {
        $this->connection->rollBack();
    }

    public function testRejectsDuplicateAdmissionNumber(): void
    {
        $this->service->register('TEST001', 'Ada', 'Obi');

        $this->expectException(DomainException::class);

        $this->service->register('TEST001', 'Bola', 'Ade');
    }

    public function testUpdatesStudentDetails(): void
    {
        $this->service->register('TEST002', 'Ada', 'Obi');

        $this->service->update('TEST002', 'Ada', 'Okafor');

        $this->assertSame('Okafor', $this->service->find('TEST002')->surname);
    }

    public function testCannotUpdateUnknownStudent(): void
    {
        $this->expectException(DomainException::class);

        $this->service->update('UNKNOWN', 'Ada', 'Obi');
    }
}