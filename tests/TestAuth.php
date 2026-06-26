<?php

namespace App\Tests;

use App\Auth;
use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\MockObject\MockObject;
use Psr\Log\LoggerInterface;
use Symfony\Component\HttpFoundation\Session\Session;

class TestAuth extends TestCase
{
    private $auth;
    private $session;
    private $logger;

    protected function setUp(): void
    {
        $this->session = $this->createMock(Session::class);
        $this->logger = $this->createMock(LoggerInterface::class);
        $this->auth = new Auth($this->session, $this->logger);
    }

    public function testLoginSuccess()
    {
        // Arrange
        $username = 'testUser';
        $password = 'testPassword';
        $this->session->method('get')->with('username')->willReturn($username);
        $this->session->method('get')->with('password')->willReturn($password);

        // Act
        $result = $this->auth->login($username, $password);

        // Assert
        $this->assertTrue($result);
        $this->assertEquals($username, $this->session->get('username'));
    }

    public function testLoginFailure()
    {
        // Arrange
        $username = 'testUser';
        $password = 'wrongPassword';
        $this->session->method('get')->with('username')->willReturn($username);
        $this->session->method('get')->with('password')->willReturn('testPassword');

        // Act
        $result = $this->auth->login($username, $password);

        // Assert
        $this->assertFalse($result);
    }

    public function testRegisterSuccess()
    {
        // Arrange
        $username = 'newUser';
        $password = 'newPassword';
        $this->session->method('get')->with('username')->willReturn(null);
        $this->session->method('get')->with('password')->willReturn(null);

        // Act
        $result = $this->auth->register($username, $password);

        // Assert
        $this->assertTrue($result);
        $this->assertEquals($username, $this->session->get('username'));
    }

    public function testRegisterFailure()
    {
        // Arrange
        $username = 'existingUser';
        $password = 'newPassword';
        $this->session->method('get')->with('username')->willReturn($username);
        $this->session->method('get')->with('password')->willReturn('existingPassword');

        // Act
        $result = $this->auth->register($username, $password);

        // Assert
        $this->assertFalse($result);
    }
}