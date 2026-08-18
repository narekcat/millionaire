<?php
namespace App\Test\TestCase\Model\Table;

use App\Model\Table\GamesTable;
use Cake\ORM\TableRegistry;
use Cake\TestSuite\TestCase;

/**
 * App\Model\Table\GamesTable Test Case
 */
class GamesTableTest extends TestCase
{

    /**
     * Test subject
     *
     * @var \App\Model\Table\GamesTable
     */
    public $Games;

    /**
     * Fixtures
     *
     * @var array
     */
    public $fixtures = [
        'app.games',
        'app.users',
        'app.game_questions'
    ];

    /**
     * setUp method
     *
     * @return void
     */
    public function setUp()
    {
        parent::setUp();
        $config = TableRegistry::exists('Games') ? [] : ['className' => 'App\Model\Table\GamesTable'];
        $this->Games = TableRegistry::get('Games', $config);
    }

    /**
     * tearDown method
     *
     * @return void
     */
    public function tearDown()
    {
        unset($this->Games);

        parent::tearDown();
    }

    /**
     * Test initialize method
     *
     * @return void
     */
    public function testInitialize()
    {
        $this->assertSame('games', $this->Games->table());
        $this->assertSame('id', $this->Games->primaryKey());
        $this->assertTrue($this->Games->associations()->has('Users'));
        $this->assertTrue($this->Games->associations()->has('GameQuestions'));
    }

    /**
     * Test validationDefault method
     *
     * @return void
     */
    public function testValidationDefault()
    {
        $invalid = $this->Games->newEntity([
            'name' => '',
            'status' => 'unknown',
            'score' => 20,
        ], [
            'accessibleFields' => [
                'status' => true,
                'score' => true,
            ]
        ]);

        $this->assertArrayHasKey('name', $invalid->errors());
        $this->assertArrayHasKey('status', $invalid->errors());
        $this->assertArrayHasKey('score', $invalid->errors());
    }

    /**
     * Test buildRules method
     *
     * @return void
     */
    public function testBuildRules()
    {
        $game = $this->Games->newEntity([
            'user_id' => 999,
            'name' => 'Invalid owner',
            'status' => 'in_progress',
            'score' => 0,
        ], [
            'accessibleFields' => [
                'user_id' => true,
                'status' => true,
                'score' => true,
            ]
        ]);

        $this->assertFalse($this->Games->save($game));
        $this->assertArrayHasKey('user_id', $game->errors());
    }
}
