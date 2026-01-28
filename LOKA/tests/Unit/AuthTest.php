<?php

// tests/Unit/AuthTest.php

namespace Tests\Unit;

use PHPUnit\Framework\TestCase;
use Auth;
use Database; // We need to mock this

// Because the classes are not namespaced, we need to import them into the global space
// This is a side effect of the legacy codebase.
class_alias('Auth', 'GlobalAuth');
class_alias('Database', 'GlobalDatabase');


class AuthTest extends TestCase
{
    private $dbMock;
    private $auth;

    protected function setUp(): void
    {
        // Create a mock for the Database class.
        // We use getMockBuilder to mock a class that has a private constructor (Singleton)
        $this->dbMock = $this->getMockBuilder(Database::class)
            ->disableOriginalConstructor()
            ->onlyMethods(['fetch', 'query', 'update', 'insert']) // list methods we need to mock
            ->getMock();

        // Replace the static instance of the Database singleton with our mock
        // This is a more advanced technique required for testing singletons.
        $reflection = new \ReflectionClass(Database::class);
        $instanceProperty = $reflection->getProperty('instance');
        $instanceProperty->setAccessible(true);
        $instanceProperty->setValue(null, $this->dbMock);
        $instanceProperty->setAccessible(false);
        
        // Now, when 'new Auth()' is called, it will get our mock DB
        $this->auth = new Auth();
    }

    /**
     * @test
     * It should successfully log in a user with correct credentials.
     */
    public function it_successfully_logs_in_a_user_with_correct_credentials(): void
    {
        // Arrange: Prepare the test data and mock behavior
        $email = 'test@example.com';
        $password = 'password123';
        
        $user = (object) [
            'id' => 1,
            'email' => $email,
            'password' => password_hash($password, PASSWORD_BCRYPT), // Hashed password
            'status' => 'active',
            'locked_until' => null,
            'name' => 'Test User',
            'department_id' => 1,
            'role' => 'user',
        ];

        // Tell the mock database to return our user when 'fetch' is called with the correct SQL
        $this->dbMock->expects($this->once())
            ->method('fetch')
            ->with($this->stringContains('SELECT * FROM users WHERE email = ?'))
            ->willReturn($user);
            
        // Tell the mock to expect an 'update' call for the last_login_at
        $this->dbMock->expects($this->any())
            ->method('update')
            ->willReturn(1);

        // Act: Call the method we are testing
        $result = $this->auth->attempt($email, $password);

        // Assert: Check if the result is what we expect
        $this->assertTrue($result['success']);
        $this->assertArrayHasKey('user', $result);
        $this->assertEquals($email, $result['user']->email);
    }
}

