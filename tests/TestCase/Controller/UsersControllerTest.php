<?php
namespace App\Test\TestCase\Controller;

use Cake\ORM\TableRegistry;
use Cake\TestSuite\IntegrationTestCase;

/**
 * App\Controller\UsersController Test Case
 */
class UsersControllerTest extends IntegrationTestCase
{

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
     * Test index method
     *
     * @return void
     */
    public function testIndex()
    {
        $this->loginAdmin();
        $this->get('/users');

        $this->assertResponseOk();
        $this->assertResponseContains('test_player');
        $this->assertResponseNotContains('Lorem ipsum dolor sit amet');
    }

    /**
     * Test view method
     *
     * @return void
     */
    public function testView()
    {
        $this->loginAdmin();
        $this->get('/users/view/1');

        $this->assertResponseOk();
        $this->assertResponseContains('player@example.com');
        $this->assertResponseNotContains('Lorem ipsum dolor sit amet');
    }

    /**
     * Test add method
     *
     * @return void
     */
    public function testAdd()
    {
        $this->get('/users/add');

        $this->assertResponseOk();
        $this->assertResponseContains('Register');
    }

    /**
     * Registration ignores submitted roles and hashes the password.
     *
     * @return void
     */
    public function testAddCreatesRegularUser()
    {
        $this->enableCsrfToken();
        $this->post('/users/add', [
            'username' => 'new_player',
            'email' => 'new@example.com',
            'password' => 'strong-password',
            'confirm_password' => 'strong-password',
            'role' => 'admin',
        ]);

        $this->assertRedirect('/users/login');
        $user = TableRegistry::get('Users')
            ->find()
            ->where(['email' => 'new@example.com'])
            ->first();
        $this->assertNotEmpty($user);
        $this->assertSame('user', $user->role);
        $this->assertNotSame('strong-password', $user->password);
    }

    /**
     * Test edit method
     *
     * @return void
     */
    public function testEdit()
    {
        $this->loginAdmin();
        $this->get('/users/edit/1');

        $this->assertResponseOk();
        $this->assertResponseContains('player@example.com');
    }

    /**
     * Test delete method
     *
     * @return void
     */
    public function testLoginPageIsPublic()
    {
        $this->get('/users/login');

        $this->assertResponseOk();
    }

    /**
     * @return void
     */
    protected function loginAdmin()
    {
        $this->session([
            'Auth' => [
                'User' => [
                    'id' => 1,
                    'username' => 'test_player',
                    'email' => 'player@example.com',
                    'role' => 'admin',
                ]
            ]
        ]);
    }
}
