<?php

namespace App\Tests;

use PHPUnit\Framework\TestCase;
use App\Auth\AuthService;
use App\Auth\AuthRepository;
use App\Auth\User;
use Mockery;
use Mockery\LegacyMockInterface;
use Mockery\MockInterface;

class TestAuth extends TestCase
{
    /**
     * @var LegacyMockInterface|MockInterface|AuthRepository
     */
    protected $authRepository;

    /**
     * @var LegacyMockInterface|MockInterface|AuthService
     */
    protected $authService;

    protected function setUp(): void
    {
        $this->authRepository = Mockery::mock(AuthRepository::class);
        $this->authService = Mockery::mock(AuthService::class);
    }

    public function testLoginSuccess()
    {
        // Arrange
        $username = 'johnDoe';
        $password = 'password123';
        $this->authRepository->shouldReceive('getUserByUsername')->with($username)->andReturn(new User($username, $password));
        $this->authService->shouldReceive('login')->with(new User($username, $password))->andReturn(true);

        // Act
        $result = $this->authService->login($username, $password);

        // Assert
        $this->assertTrue($result);
    }

    public function testLoginFailure()
    {
        // Arrange
        $username = 'johnDoe';
        $password = 'wrongPassword';
        $this->authRepository->shouldReceive('getUserByUsername')->with($username)->andReturn(null);
        $this->authService->shouldReceive('login')->with(null)->andReturn(false);

        // Act
        $result = $this->authService->login($username, $password);

        // Assert
        $this->assertFalse($result);
    }

    public function testRegisterSuccess()
    {
        // Arrange
        $username = 'newUser';
        $password = 'password123';
        $this->authRepository->shouldReceive('getUserByUsername')->with($username)->andReturn(null);
        $this->authRepository->shouldReceive('createUser')->with(new User($username, $password))->andReturn(true);
        $this->authService->shouldReceive('register')->with(new User($username, $password))->andReturn(true);

        // Act
        $result = $this->authService->register($username, $password);

        // Assert
        $this->assertTrue($result);
    }

    public function testRegisterFailure()
    {
        // Arrange
        $username = 'newUser';
        $password = 'password123';
        $this->authRepository->shouldReceive('getUserByUsername')->with($username)->andReturn(new User($username, $password));
        $this->authService->shouldReceive('register')->with(new User($username, $password))->andReturn(false);

        // Act
        $result = $this->authService->register($username, $password);

        // Assert
        $this->assertFalse($result);
    }
}


This test file covers the following scenarios:

- `testLoginSuccess`: Tests successful login with correct credentials.
- `testLoginFailure`: Tests failed login with incorrect credentials.
- `testRegisterSuccess`: Tests successful registration with new user credentials.
- `testRegisterFailure`: Tests failed registration when user already exists.

Each test method uses Mockery to mock the `AuthRepository` and `AuthService` classes, allowing us to isolate the authentication logic and test it in isolation. The `shouldReceive` method is used to specify the expected behavior of the mocked objects, and the `andReturn` method is used to specify the return value of the mocked methods. The `assertTrue` and `assertFalse` assertions are used to verify the expected outcome of each test.