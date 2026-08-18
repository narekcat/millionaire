<?php
namespace App\Test\TestCase\Controller;

use Cake\ORM\TableRegistry;
use Cake\TestSuite\IntegrationTestCase;

/**
 * App\Controller\GamesController Test Case
 */
class GamesControllerTest extends IntegrationTestCase
{

    /**
     * Fixtures
     *
     * @var array
     */
    public $fixtures = [
        'app.games',
        'app.users',
        'app.game_questions',
        'app.questions'
    ];

    /**
     * Test index method
     *
     * @return void
     */
    public function testIndex()
    {
        $this->loginUser();
        $this->get('/games');

        $this->assertResponseOk();
        $this->assertResponseContains('Fixture Game');
        $this->assertResponseNotContains('Another Player Game');
    }

    /**
     * Test view method
     *
     * @return void
     */
    public function testView()
    {
        $this->loginUser();
        $this->get('/games/view/1');

        $this->assertResponseOk();
        $this->assertResponseContains('Fixture Game');
    }

    /**
     * Test add method
     *
     * @return void
     */
    public function testAdd()
    {
        $this->loginUser();
        $this->get('/games/add');

        $this->assertResponseOk();
        $this->assertResponseContains('Start a New Game');
    }

    /**
     * Starting a game persists its owner and randomized assignments.
     *
     * @return void
     */
    public function testAddCreatesPlayableGame()
    {
        $this->loginUser();
        $this->enableCsrfToken();
        $this->post('/games/add', ['name' => 'New Test Game']);

        $this->assertResponseCode(302);
        $game = TableRegistry::get('Games')
            ->find()
            ->where(['name' => 'New Test Game'])
            ->first();
        $this->assertNotEmpty($game);
        $this->assertSame(1, $game->user_id);
        $this->assertSame('in_progress', $game->status);
        $assignments = TableRegistry::get('GameQuestions')
            ->find()
            ->where(['game_id' => $game->id])
            ->count();
        $this->assertSame(1, $assignments);
    }

    /**
     * Test edit method
     *
     * @return void
     */
    public function testEdit()
    {
        $this->loginUser();
        $this->get('/games/edit/1');

        $this->assertResponseOk();
        $this->assertResponseContains('Fixture Game');
    }

    /**
     * A correct final answer is persisted and completes the game.
     *
     * @return void
     */
    public function testAnswerCompletesGame()
    {
        $this->loginUser();
        $this->get('/games/play/3');

        $this->assertResponseOk();
        $this->assertResponseContains('What is two plus two?');

        $this->enableCsrfToken();
        $this->post('/games/answer/3', ['selected_answer' => '2']);

        $this->assertRedirect('/games/view/3');
        $game = TableRegistry::get('Games')->get(3);
        $assignment = TableRegistry::get('GameQuestions')->get(2);
        $this->assertSame('won', $game->status);
        $this->assertSame(1, $game->score);
        $this->assertSame(2, $assignment->selected_answer);
        $this->assertTrue($assignment->is_correct);
    }

    /**
     * In-progress games cannot expose their answer review page.
     *
     * @return void
     */
    public function testInProgressViewRedirectsToPlay()
    {
        $this->loginUser();
        $this->get('/games/view/3');

        $this->assertRedirect('/games/play/3');
    }

    /**
     * Test delete method
     *
     * @return void
     */
    public function testAuthenticationIsRequired()
    {
        $this->get('/games');

        $this->assertResponseCode(302);
        $this->assertRedirect('/users/login');
    }

    /**
     * Put an authenticated player into the integration-test session.
     *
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
