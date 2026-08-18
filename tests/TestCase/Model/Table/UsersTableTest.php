<?php
namespace App\Test\TestCase\Model\Table;

use App\Model\Table\UsersTable;
use Cake\ORM\TableRegistry;
use Cake\TestSuite\TestCase;

/**
 * App\Model\Table\UsersTable Test Case
 */
class UsersTableTest extends TestCase
{

    /**
     * Test subject
     *
     * @var \App\Model\Table\UsersTable
     */
    public $Users;

    /**
     * Fixtures
     *
     * @var array
     */
    public $fixtures = [
        'app.users',
        'app.games'
    ];

    /**
     * setUp method
     *
     * @return void
     */
    public function setUp()
    {
        parent::setUp();
        $config = TableRegistry::exists('Users') ? [] : ['className' => 'App\Model\Table\UsersTable'];
        $this->Users = TableRegistry::get('Users', $config);
    }

    /**
     * tearDown method
     *
     * @return void
     */
    public function tearDown()
    {
        unset($this->Users);

        parent::tearDown();
    }

    /**
     * Test initialize method
     *
     * @return void
     */
    public function testInitialize()
    {
        $this->assertSame('users', $this->Users->table());
        $this->assertSame('id', $this->Users->primaryKey());
        $this->assertTrue($this->Users->associations()->has('Games'));
    }

    /**
     * Test validationDefault method
     *
     * @return void
     */
    public function testValidationDefault()
    {
        $invalid = $this->Users->newEntity([
            'username' => '',
            'email' => 'not-an-email',
            'password' => 'short',
            'role' => 'owner',
        ], [
            'accessibleFields' => ['role' => true]
        ]);

        $this->assertArrayHasKey('username', $invalid->errors());
        $this->assertArrayHasKey('email', $invalid->errors());
        $this->assertArrayHasKey('password', $invalid->errors());
        $this->assertArrayHasKey('role', $invalid->errors());
    }

    /**
     * Test buildRules method
     *
     * @return void
     */
    public function testBuildRules()
    {
        $duplicate = $this->Users->newEntity([
            'username' => 'test_player',
            'email' => 'unique@example.com',
            'password' => 'valid fixture password',
            'role' => 'user',
        ], [
            'accessibleFields' => ['role' => true]
        ]);

        $this->assertFalse($this->Users->save($duplicate));
        $this->assertArrayHasKey('username', $duplicate->errors());
    }
}
