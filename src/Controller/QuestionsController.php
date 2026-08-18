<?php
namespace App\Controller;

use App\Controller\AppController;

/**
 * Questions Controller
 *
 * @property \App\Model\Table\QuestionsTable $Questions
 */
class QuestionsController extends AppController
{
    /**
     * Index method
     *
     * @return \Cake\Network\Response|null
     */
    public function index()
    {
        $questions = $this->paginate($this->Questions);
        $questions->each(function ($question, $key) {
            $question->answersToString();
        });
        $this->set(compact('questions'));
    }

    /**
     * View method
     *
     * @param string|null $id Question id.
     * @return \Cake\Network\Response|null
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $question = $this->Questions->get($id, [
            'contain' => ['GameQuestions']
        ]);

        $this->set('question', $question);
    }

    /**
     * Add method
     *
     * @return \Cake\Network\Response|void Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        $question = $this->Questions->newEntity();
        if ($this->request->is('post')) {
            $prepared = $this->prepareQuestionData($this->request->data);
            $question = $this->Questions->patchEntity($question, $prepared['data']);
            if ($prepared['valid']) {
                if ($this->Questions->save($question)) {
                    $this->Flash->success(__('The question has been saved.'));
                    return $this->redirect(['action' => 'index']);
                }
                $question->answers = $prepared['answers'];
                $this->Flash->error(__('The question could not be saved. Please, try again.'));
            } else {
                $question->answers = $prepared['answers'];
                $this->Flash->error($prepared['message']);
            }
        }
        $this->set(compact('question'));
    }

    /**
     * Edit method
     *
     * @param string|null $id Question id.
     * @return \Cake\Network\Response|void Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Network\Exception\NotFoundException When record not found.
     */
    public function edit($id = null)
    {
        $question = $this->Questions->get($id, [
            'contain' => []
        ]);
        $question->answersToArray();
        // debug($question);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $prepared = $this->prepareQuestionData($this->request->data);
            $question = $this->Questions->patchEntity($question, $prepared['data']);
            if ($prepared['valid']) {
                if ($this->Questions->save($question)) {
                    $this->Flash->success(__('The question has been saved.'));
                    return $this->redirect(['action' => 'index']);
                }
                $question->answers = $prepared['answers'];
                $this->Flash->error(__('The question could not be saved. Please, try again.'));
            } else {
                $question->answers = $prepared['answers'];
                $this->Flash->error($prepared['message']);
            }
        }
        $this->set(compact('question'));
    }

    /**
     * Delete method
     *
     * @param string|null $id Question id.
     * @return \Cake\Network\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $question = $this->Questions->get($id);
        if ($this->Questions->delete($question)) {
            $this->Flash->success(__('The question has been deleted.'));
        } else {
            $this->Flash->error(__('The question could not be deleted. Please, try again.'));
        }
        return $this->redirect(['action' => 'index']);
    }

    public function isAuthorized($user)
    {
        if ($user['role'] === 'admin') {
            return true;
        }

        return parent::isAuthorized($user);
    }

    /**
     * Normalize and validate the answer fields submitted by the dynamic form.
     * Correct answers are stored as a one-based answer number.
     *
     * @param array $data Request data.
     * @return array
     */
    protected function prepareQuestionData(array $data)
    {
        $answers = [];
        if (!empty($data['answers']) && is_array($data['answers'])) {
            foreach ($data['answers'] as $answer) {
                $answer = trim($answer);
                if ($answer !== '') {
                    $answers[] = $answer;
                }
            }
        }

        $rightAnswer = isset($data['right_answer']) ? (int)$data['right_answer'] : 0;
        $encodedAnswers = json_encode($answers);
        $valid = count($answers) >= 2 &&
            count($answers) <= 4 &&
            $rightAnswer >= 1 &&
            $rightAnswer <= count($answers) &&
            strlen($encodedAnswers) <= 400;

        $data['answers'] = $encodedAnswers;
        $data['right_answer'] = $rightAnswer;

        return [
            'data' => $data,
            'answers' => $answers,
            'valid' => $valid,
            'message' => __('Enter two to four short answers and select a valid correct answer number.'),
        ];
    }
}
