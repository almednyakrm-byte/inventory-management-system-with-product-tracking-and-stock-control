<?php

declare(strict_types=1);

use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\MockObject\MockObject;
use PDO;
use PDOStatement;

class Testمخازن extends TestCase
{
    private MockObject $pdo;
    private MockObject $statement;

    protected function setUp(): void
    {
        $this->pdo = $this->createMock(PDO::class);
        $this->statement = $this->createMock(PDOStatement::class);
    }

    public function testGetRequest(): void
    {
        $this->pdo->expects($this->once())
            ->method('query')
            ->with('SELECT * FROM مخازن')
            ->willReturn($this->statement);

        $this->statement->expects($this->once())
            ->method('fetchAll')
            ->willReturn([
                ['id' => 1, 'name' => 'مخزن 1'],
                ['id' => 2, 'name' => 'مخزن 2'],
            ]);

        $result = $this->pdo->query('SELECT * FROM مخازن')->fetchAll();
        $this->assertCount(2, $result);
    }

    public function testPostRequest(): void
    {
        $this->pdo->expects($this->once())
            ->method('prepare')
            ->with('INSERT INTO مخازن (name) VALUES (:name)')
            ->willReturn($this->statement);

        $this->statement->expects($this->once())
            ->method('bindParam')
            ->with(':name', 'مخزن 3');

        $this->statement->expects($this->once())
            ->method('execute')
            ->willReturn(true);

        $this->pdo->prepare('INSERT INTO مخازن (name) VALUES (:name)');
        $this->statement->bindParam(':name', 'مخزن 3');
        $this->assertTrue($this->statement->execute());
    }

    public function testPutRequest(): void
    {
        $this->pdo->expects($this->once())
            ->method('prepare')
            ->with('UPDATE مخازن SET name = :name WHERE id = :id')
            ->willReturn($this->statement);

        $this->statement->expects($this->once())
            ->method('bindParam')
            ->with(':name', 'مخزن 1 updated');

        $this->statement->expects($this->once())
            ->method('bindParam')
            ->with(':id', 1);

        $this->statement->expects($this->once())
            ->method('execute')
            ->willReturn(true);

        $this->pdo->prepare('UPDATE مخازن SET name = :name WHERE id = :id');
        $this->statement->bindParam(':name', 'مخزن 1 updated');
        $this->statement->bindParam(':id', 1);
        $this->assertTrue($this->statement->execute());
    }

    public function testDeleteRequest(): void
    {
        $this->pdo->expects($this->once())
            ->method('prepare')
            ->with('DELETE FROM مخازن WHERE id = :id')
            ->willReturn($this->statement);

        $this->statement->expects($this->once())
            ->method('bindParam')
            ->with(':id', 1);

        $this->statement->expects($this->once())
            ->method('execute')
            ->willReturn(true);

        $this->pdo->prepare('DELETE FROM مخازن WHERE id = :id');
        $this->statement->bindParam(':id', 1);
        $this->assertTrue($this->statement->execute());
    }
}