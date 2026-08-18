<?php
namespace App\Test\TestCase\Model\Table;

use App\Model\Table\GameQuestionsTable;
use Cake\ORM\TableRegistry;
use Cake\TestSuite\TestCase;

/**
 * App\Model\Table\GameQuestionsTable Test Case
 */
class GameQuestionsTableTest extends TestCase
{

    /**
     * Test subject
     *
     * @var \App\Model\Table\GameQuestionsTable
     */
    public $GameQuestions;

    /**
     * Fixtures
     *
     * @var array
     */
    public $fixtures = [
        'app.game_questions',
        'app.games',
        'app.users',
        'app.questions'
    ];

    /**
     * setUp method
     *
     * @return void
     */
    public function setUp()
    {
        parent::setUp();
        $config = TableRegistry::exists('GameQuestions') ? [] : ['className' => 'App\Model\Table\GameQuestionsTable'];
        $this->GameQuestions = TableRegistry::get('GameQuestions', $config);
    }

    /**
     * tearDown method
     *
     * @return void
     */
    public function tearDown()
    {
        unset($this->GameQuestions);

        parent::tearDown();
    }

    /**
     * Test initialize method
     *
     * @return void
     */
    public function testInitialize()
    {
        $this->assertSame('game_questions', $this->GameQuestions->table());
        $this->assertSame('id', $this->GameQuestions->primaryKey());
        $this->assertTrue($this->GameQuestions->associations()->has('Games'));
        $this->assertTrue($this->GameQuestions->associations()->has('Questions'));
    }

    /**
     * Test validationDefault method
     *
     * @return void
     */
    public function testValidationDefault()
    {
        $invalid = $this->GameQuestions->newEntity([
            'game_id' => 'game',
            'question_id' => 'question',
            'position' => 'first',
            'selected_answer' => 0,
        ], [
            'accessibleFields' => [
                'game_id' => true,
                'question_id' => true,
                'position' => true,
                'selected_answer' => true,
            ]
        ]);

        $this->assertArrayHasKey('game_id', $invalid->errors());
        $this->assertArrayHasKey('question_id', $invalid->errors());
        $this->assertArrayHasKey('position', $invalid->errors());
        $this->assertArrayHasKey('selected_answer', $invalid->errors());
    }

    /**
     * Test buildRules method
     *
     * @return void
     */
    public function testBuildRules()
    {
        $assignment = $this->GameQuestions->newEntity([
            'game_id' => 999,
            'question_id' => 1,
            'position' => 1,
        ], [
            'accessibleFields' => [
                'game_id' => true,
                'question_id' => true,
                'position' => true,
            ]
        ]);

        $this->assertFalse($this->GameQuestions->save($assignment));
        $this->assertArrayHasKey('game_id', $assignment->errors());
    }
}
