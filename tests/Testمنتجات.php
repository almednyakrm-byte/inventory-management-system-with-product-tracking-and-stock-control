<?php

declare(strict_types=1);

use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\MockObject\MockObject;
use PDO;
use PDOStatement;

class Testمنتجات extends TestCase
{
    private MockObject $pdo;

    protected function setUp(): void
    {
        $this->pdo = $this->createMock(PDO::class);
    }

    public function testGetAllمنتجات(): void
    {
        $stmt = $this->createMock(PDOStatement::class);
        $stmt->expects($this->once())
            ->method('execute')
            ->with([]);

        $stmt->expects($this->once())
            ->method('fetchAll')
            ->willReturn([
                ['id' => 1, 'name' => 'Product 1'],
                ['id' => 2, 'name' => 'Product 2'],
            ]);

        $this->pdo->expects($this->once())
            ->method('prepare')
            ->with('SELECT * FROM منتجات')
            ->willReturn($stmt);

        $result = $this->getAllمنتجات();
        $this->assertCount(2, $result);
    }

    public function testGetمنتجاتById(): void
    {
        $stmt = $this->createMock(PDOStatement::class);
        $stmt->expects($this->once())
            ->method('execute')
            ->with([1]);

        $stmt->expects($this->once())
            ->method('fetch')
            ->willReturn(['id' => 1, 'name' => 'Product 1']);

        $this->pdo->expects($this->once())
            ->method('prepare')
            ->with('SELECT * FROM منتجات WHERE id = ?')
            ->willReturn($stmt);

        $result = $this->getمنتجاتById(1);
        $this->assertEquals(1, $result['id']);
    }

    public function testCreateمنتجات(): void
    {
        $stmt = $this->createMock(PDOStatement::class);
        $stmt->expects($this->once())
            ->method('execute')
            ->with(['Product 1']);

        $this->pdo->expects($this->once())
            ->method('prepare')
            ->with('INSERT INTO منتجات (name) VALUES (?)')
            ->willReturn($stmt);

        $result = $this->createمنتجات('Product 1');
        $this->assertTrue($result);
    }

    public function testUpdateمنتجات(): void
    {
        $stmt = $this->createMock(PDOStatement::class);
        $stmt->expects($this->once())
            ->method('execute')
            ->with([1, 'Product 1']);

        $this->pdo->expects($this->once())
            ->method('prepare')
            ->with('UPDATE منتجات SET name = ? WHERE id = ?')
            ->willReturn($stmt);

        $result = $this->updateمنتجات(1, 'Product 1');
        $this->assertTrue($result);
    }

    public function testDeleteمنتجات(): void
    {
        $stmt = $this->createMock(PDOStatement::class);
        $stmt->expects($this->once())
            ->method('execute')
            ->with([1]);

        $this->pdo->expects($this->once())
            ->method('prepare')
            ->with('DELETE FROM منتجات WHERE id = ?')
            ->willReturn($stmt);

        $result = $this->deleteمنتجات(1);
        $this->assertTrue($result);
    }

    private function getAllمنتجات(): array
    {
        $stmt = $this->pdo->prepare('SELECT * FROM منتجات');
        $stmt->execute();
        return $stmt->fetchAll();
    }

    private function getمنتجاتById(int $id): array
    {
        $stmt = $this->pdo->prepare('SELECT * FROM منتجات WHERE id = ?');
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    private function createمنتجات(string $name): bool
    {
        $stmt = $this->pdo->prepare('INSERT INTO منتجات (name) VALUES (?)');
        return $stmt->execute([$name]);
    }

    private function updateمنتجات(int $id, string $name): bool
    {
        $stmt = $this->pdo->prepare('UPDATE منتجات SET name = ? WHERE id = ?');
        return $stmt->execute([$name, $id]);
    }

    private function deleteمنتجات(int $id): bool
    {
        $stmt = $this->pdo->prepare('DELETE FROM منتجات WHERE id = ?');
        return $stmt->execute([$id]);
    }
}