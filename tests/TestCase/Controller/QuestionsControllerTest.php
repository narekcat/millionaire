<?php
namespace App\Test\TestCase\Controller;

use Cake\ORM\TableRegistry;
use Cake\TestSuite\IntegrationTestCase;

/**
 * App\Controller\QuestionsController Test Case
 */
class QuestionsControllerTest extends IntegrationTestCase
{

    /**
     * Fixtures
     *
     * @var array
     */
    public $fixtures = [
        'app.questions',
        'app.game_questions',
        'app.games',
        'app.users'
    ];

    /**
     * Test index method
     *
     * @return void
     */
    public function testIndex()
    {
        $this->loginAdmin();
        $this->get('/questions');

        $this->assertResponseOk();
        $this->assertResponseContains('What is two plus two?');
    }

    /**
     * Test view method
     *
     * @return void
     */
    public function testView()
    {
        $this->loginAdmin();
        $this->get('/questions/view/1');

        $this->assertResponseOk();
        $this->assertResponseContains('What is two plus two?');
    }

    /**
     * Test add method
     *
     * @return void
     */
    public function testAdd()
    {
        $this->loginAdmin();
        $this->get('/questions/add');

        $this->assertResponseOk();
        $this->assertResponseContains('Add Question');
    }

    /**
     * Dynamic answer fields are normalized and persisted as JSON.
     *
     * @return void
     */
    public function testAddPersistsValidatedAnswers()
    {
        $this->loginAdmin();
        $this->enableCsrfToken();
        $this->post('/questions/add', [
            'question' => 'Which planet is known as the Red Planet?',
            'answers' => ['Earth', 'Mars', 'Jupiter', 'Venus'],
            'right_answer' => '2',
        ]);

        $this->assertRedirect('/questions');
        $question = TableRegistry::get('Questions')
            ->find()
            ->where(['question' => 'Which planet is known as the Red Planet?'])
            ->first();
        $this->assertNotEmpty($question);
        $this->assertSame(['Earth', 'Mars', 'Jupiter', 'Venus'], $question->answerOptions());
        $this->assertSame(2, $question->right_answer);
    }

    /**
     * Test edit method
     *
     * @return void
     */
    public function testEdit()
    {
        $this->loginAdmin();
        $this->get('/questions/edit/1');

        $this->assertResponseOk();
        $this->assertResponseContains('What is two plus two?');
    }

    /**
     * Test delete method
     *
     * @return void
     */
    public function testRegularPlayerCannotOpenQuestionBank()
    {
        $this->loginUser();
        $this->get('/questions');

        $this->assertRedirect('/');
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

    /**
     * @return void
     */
    protected function loginUser()
    {
        $this->session([
            'Auth' => [
                'User' => [
                    'id' => 1,
                    'username' => 'test_player',
                    'email' => 'player@example.com',
                    'role' => 'user',
                ]
            ]
        ]);
    }
}
