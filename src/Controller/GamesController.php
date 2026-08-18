<?php
namespace App\Controller;

use App\Controller\AppController;
use Cake\I18n\Time;
use Cake\ORM\TableRegistry;

/**
 * Games Controller
 *
 * @property \App\Model\Table\GamesTable $Games
 */
class GamesController extends AppController
{
    const QUESTION_COUNT = 15;

    public function initialize()
    {
        parent::initialize();
        $this->Questions = TableRegistry::get('Questions');
        $this->GameQuestions = TableRegistry::get('GameQuestions');
    }

    /**
     * List the signed-in user's games and results.
     *
     * @return void
     */
    public function index()
    {
        $this->paginate = [
            'contain' => ['Users'],
            'limit' => 10,
            'order' => [
                'Games.created' => 'desc'
            ]
        ];
        $query = $this->Games->find('all')->where([
            'Games.user_id' => $this->Auth->user('id')
        ]);
        $games = $this->paginate($query);

        $this->set(compact('games'));
    }

    /**
     * Show a completed game's result and answer history.
     *
     * @param string|null $id Game id.
     * @return void
     */
    public function view($id = null)
    {
        $game = $this->Games->get($id, [
            'contain' => ['Users', 'GameQuestions.Questions']
        ]);
        if ($game->status === 'in_progress') {
            return $this->redirect(['action' => 'play', $game->id]);
        }

        $this->set('game', $game);
    }

    /**
     * Create a game and snapshot a randomized question order.
     *
     * @return \Cake\Network\Response|void
     */
    public function add()
    {
        $game = $this->Games->newEntity();
        if ($this->request->is('post')) {
            $game = $this->Games->patchEntity($game, [
                'name' => isset($this->request->data['name']) ? $this->request->data['name'] : '',
                'user_id' => $this->Auth->user('id'),
                'status' => 'in_progress',
                'score' => 0,
            ], [
                'accessibleFields' => [
                    'user_id' => true,
                    'status' => true,
                    'score' => true,
                ]
            ]);

            // This continues the original unfinished question-loading work.
            $questionsQuery = $this->Questions
                ->find()
                ->order('RAND()')
                ->limit(self::QUESTION_COUNT);
            $questions = [];
            foreach ($questionsQuery as $question) {
                $questions[] = $question;
            }

            if (empty($questions)) {
                $this->Flash->error(__('Add at least one question before starting a game.'));
            } else {
                try {
                    $this->Games->connection()->transactional(function () use ($game, $questions) {
                        if (!$this->Games->save($game)) {
                            throw new \RuntimeException('Unable to save game.');
                        }

                        $position = 1;
                        foreach ($questions as $question) {
                            $gameQuestion = $this->GameQuestions->newEntity([
                                'game_id' => $game->id,
                                'question_id' => $question->id,
                                'position' => $position,
                            ], [
                                'accessibleFields' => [
                                    'game_id' => true,
                                    'question_id' => true,
                                    'position' => true,
                                ]
                            ]);
                            if (!$this->GameQuestions->save($gameQuestion)) {
                                throw new \RuntimeException('Unable to assign game question.');
                            }
                            $position++;
                        }
                    });

                    $this->Flash->success(__('Your game is ready. Good luck!'));
                    return $this->redirect(['action' => 'play', $game->id]);
                } catch (\Exception $exception) {
                    $this->Flash->error(__('The game could not be started. Please, try again.'));
                }
            }
        }

        $this->set(compact('game'));
    }

    /**
     * Display the next unanswered question.
     *
     * @param string|null $id Game id.
     * @return \Cake\Network\Response|void
     */
    public function play($id = null)
    {
        $game = $this->Games->get($id);
        if ($game->status !== 'in_progress') {
            return $this->redirect(['action' => 'view', $game->id]);
        }

        $gameQuestion = $this->currentGameQuestion($game->id);
        if (!$gameQuestion) {
            $game->status = 'won';
            $game->completed = Time::now();
            $this->Games->save($game);
            return $this->redirect(['action' => 'view', $game->id]);
        }

        $answers = $gameQuestion->question->answerOptions();
        if (count($answers) < 2) {
            $game->status = 'abandoned';
            $game->completed = Time::now();
            $this->Games->save($game);
            $this->Flash->error(__('This game contains an invalid question and cannot continue.'));
            return $this->redirect(['action' => 'view', $game->id]);
        }

        $totalQuestions = $this->GameQuestions->find()
            ->where(['game_id' => $game->id])
            ->count();

        $this->set(compact('game', 'gameQuestion', 'answers', 'totalQuestions'));
    }

    /**
     * Grade the current answer and advance or finish the game.
     *
     * @param string|null $id Game id.
     * @return \Cake\Network\Response
     */
    public function answer($id = null)
    {
        $this->request->allowMethod(['post']);
        $game = $this->Games->get($id);
        if ($game->status !== 'in_progress') {
            return $this->redirect(['action' => 'view', $game->id]);
        }

        $gameQuestion = $this->currentGameQuestion($game->id);
        if (!$gameQuestion) {
            return $this->redirect(['action' => 'play', $game->id]);
        }

        $answers = $gameQuestion->question->answerOptions();
        $submitted = isset($this->request->data['selected_answer']) ?
            (string)$this->request->data['selected_answer'] : '';
        if (!ctype_digit($submitted)) {
            $this->Flash->error(__('Select an answer before continuing.'));
            return $this->redirect(['action' => 'play', $game->id]);
        }

        $selectedAnswer = (int)$submitted;
        if ($selectedAnswer < 1 || $selectedAnswer > count($answers)) {
            $this->Flash->error(__('The selected answer is not valid.'));
            return $this->redirect(['action' => 'play', $game->id]);
        }

        $isCorrect = $selectedAnswer === (int)$gameQuestion->question->right_answer;
        $ended = false;

        try {
            $this->Games->connection()->transactional(function () use (
                $game,
                $gameQuestion,
                $selectedAnswer,
                $isCorrect,
                &$ended
            ) {
                $gameQuestion->selected_answer = $selectedAnswer;
                $gameQuestion->is_correct = $isCorrect;
                $gameQuestion->answered = Time::now();
                if (!$this->GameQuestions->save($gameQuestion)) {
                    throw new \RuntimeException('Unable to save answer.');
                }

                if ($isCorrect) {
                    $game->score = (int)$game->score + 1;
                    $remaining = $this->GameQuestions->find()
                        ->where([
                            'game_id' => $game->id,
                            'selected_answer IS' => null,
                        ])
                        ->count();
                    if ($remaining === 0) {
                        $game->status = 'won';
                        $game->completed = Time::now();
                        $ended = true;
                    }
                } else {
                    $game->status = 'lost';
                    $game->completed = Time::now();
                    $ended = true;
                }

                if (!$this->Games->save($game)) {
                    throw new \RuntimeException('Unable to update game.');
                }
            });
        } catch (\Exception $exception) {
            $this->Flash->error(__('Your answer could not be saved. Please, try again.'));
            return $this->redirect(['action' => 'play', $game->id]);
        }

        if (!$isCorrect) {
            $this->Flash->error(__('That answer was incorrect. The game is over.'));
        } elseif ($ended) {
            $this->Flash->success(__('Correct! You completed the game.'));
        } else {
            $this->Flash->success(__('Correct! Here is your next question.'));
        }

        return $this->redirect([
            'action' => $ended ? 'view' : 'play',
            $game->id
        ]);
    }

    /**
     * Rename a game owned by the signed-in user.
     *
     * @param string|null $id Game id.
     * @return \Cake\Network\Response|void
     */
    public function edit($id = null)
    {
        $game = $this->Games->get($id);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $game = $this->Games->patchEntity($game, [
                'name' => isset($this->request->data['name']) ? $this->request->data['name'] : ''
            ]);
            if ($this->Games->save($game)) {
                $this->Flash->success(__('The game has been saved.'));
                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The game could not be saved. Please, try again.'));
        }

        $this->set(compact('game'));
    }

    /**
     * Delete a game owned by the signed-in user.
     *
     * @param string|null $id Game id.
     * @return \Cake\Network\Response
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $game = $this->Games->get($id);
        if ($this->Games->delete($game)) {
            $this->Flash->success(__('The game has been deleted.'));
        } else {
            $this->Flash->error(__('The game could not be deleted. Please, try again.'));
        }
        return $this->redirect(['action' => 'index']);
    }

    public function isAuthorized($user)
    {
        $action = $this->request->params['action'];
        if (in_array($action, ['index', 'add'])) {
            return true;
        }

        if (!in_array($action, ['view', 'play', 'answer', 'edit', 'delete']) ||
            empty($this->request->params['pass'][0])) {
            return false;
        }

        return $this->Games->exists([
            'id' => $this->request->params['pass'][0],
            'user_id' => $user['id'],
        ]);
    }

    /**
     * Locate the first unanswered question in a game.
     *
     * @param int $gameId Game id.
     * @return \App\Model\Entity\GameQuestion|null
     */
    protected function currentGameQuestion($gameId)
    {
        return $this->GameQuestions
            ->find()
            ->contain(['Questions'])
            ->where([
                'GameQuestions.game_id' => $gameId,
                'GameQuestions.selected_answer IS' => null,
            ])
            ->order(['GameQuestions.position' => 'ASC'])
            ->first();
    }
}
