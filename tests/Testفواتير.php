<?php

use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\MockObject\MockObject;
use Psr\Http\Message\ServerRequestInterface;
use Psr\Http\Message\ResponseInterface;
use GuzzleHttp\Psr7\Response;

class Testفواتير extends TestCase
{
    private $pdo;
    private $request;
    private $response;

    protected function setUp(): void
    {
        $this->pdo = $this->createMock(\PDO::class);
        $this->request = $this->createMock(ServerRequestInterface::class);
        $this->response = $this->createMock(ResponseInterface::class);
    }

    public function testGetفواتير()
    {
        $this->pdo->expects($this->once())
            ->method('query')
            ->with('SELECT * FROM فواتير')
            ->willReturn($this->createMock(\PDOStatement::class));

        $فواتيرController = new فواتيرController($this->pdo);
        $response = $فواتيرController->getفواتير($this->request, $this->response);

        $this->assertInstanceOf(ResponseInterface::class, $response);
        $this->assertEquals(200, $response->getStatusCode());
    }

    public function testPostفواتير()
    {
        $data = ['name' => 'Test فاتورة', 'amount' => 100];
        $this->request->expects($this->once())
            ->method('getParsedBody')
            ->willReturn($data);

        $this->pdo->expects($this->once())
            ->method('prepare')
            ->with('INSERT INTO فواتير (name, amount) VALUES (:name, :amount)')
            ->willReturn($this->createMock(\PDOStatement::class));

        $فواتيرController = new فواتيرController($this->pdo);
        $response = $فواتيرController->postفواتير($this->request, $this->response);

        $this->assertInstanceOf(ResponseInterface::class, $response);
        $this->assertEquals(201, $response->getStatusCode());
    }

    public function testPutفواتير()
    {
        $id = 1;
        $data = ['name' => 'Updated Test فاتورة', 'amount' => 200];
        $this->request->expects($this->once())
            ->method('getParsedBody')
            ->willReturn($data);
        $this->request->expects($this->once())
            ->method('getAttribute')
            ->with('id')
            ->willReturn($id);

        $this->pdo->expects($this->once())
            ->method('prepare')
            ->with('UPDATE فواتير SET name = :name, amount = :amount WHERE id = :id')
            ->willReturn($this->createMock(\PDOStatement::class));

        $فواتيرController = new فواتيرController($this->pdo);
        $response = $فواتيرController->putفواتير($this->request, $this->response);

        $this->assertInstanceOf(ResponseInterface::class, $response);
        $this->assertEquals(200, $response->getStatusCode());
    }

    public function testDeleteفواتير()
    {
        $id = 1;
        $this->request->expects($this->once())
            ->method('getAttribute')
            ->with('id')
            ->willReturn($id);

        $this->pdo->expects($this->once())
            ->method('prepare')
            ->with('DELETE FROM فواتير WHERE id = :id')
            ->willReturn($this->createMock(\PDOStatement::class));

        $فواتيرController = new فواتيرController($this->pdo);
        $response = $فواتيرController->deleteفواتير($this->request, $this->response);

        $this->assertInstanceOf(ResponseInterface::class, $response);
        $this->assertEquals(204, $response->getStatusCode());
    }
}