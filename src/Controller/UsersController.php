<?php
namespace App\Controller;

use App\Controller\AppController;

/**
 * Users Controller
 *
 * @property \App\Model\Table\UsersTable $Users
 */
class UsersController extends AppController
{
    /**
     * Index method
     *
     * @return \Cake\Network\Response|null
     */
    public function index()
    {
        $users = $this->paginate($this->Users);

        $this->set(compact('users'));
    }

    /**
     * View method
     *
     * @param string|null $id User id.
     * @return \Cake\Network\Response|null
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $user = $this->Users->get($id, [
            'contain' => ['Games']
        ]);

        $this->set('user', $user);
    }

    /**
     * Add method
     *
     * @return \Cake\Network\Response|void Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        $user = $this->Users->newEntity();
        $isFirstUser = $this->Users->find()->count() === 0;
        if ($this->request->is('post')) {
            $data = $this->request->data;
            if (!empty($data['password']) &&
                isset($data['confirm_password']) &&
                $data['password'] === $data['confirm_password']) {
                unset($data['confirm_password']);
                $data['role'] = $isFirstUser ? 'admin' : 'user';
                $user = $this->Users->patchEntity($user, $data, [
                    'accessibleFields' => ['role' => true]
                ]);
                if ($this->Users->save($user)) {
                    $message = $isFirstUser ?
                        __('Your administrator account has been created.') :
                        __('Your account has been created.');
                    $this->Flash->success($message);
                    return $this->redirect(['action' => 'login']);
                } else {
                    $this->Flash->error(__('The user could not be saved. Please, try again.'));
                }
            } else {
                $this->Flash->error(__('The password confirmation does not match.'));
            }
        }
        $this->set(compact('user', 'isFirstUser'));
    }

    /**
     * Edit method
     *
     * @param string|null $id User id.
     * @return \Cake\Network\Response|void Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Network\Exception\NotFoundException When record not found.
     */
    public function edit($id = null)
    {
        $user = $this->Users->get($id, [
            'contain' => []
        ]);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $data = [
                'username' => isset($this->request->data['username']) ? $this->request->data['username'] : '',
                'email' => isset($this->request->data['email']) ? $this->request->data['email'] : '',
            ];
            if (!empty($this->request->data['password'])) {
                $data['password'] = $this->request->data['password'];
            }
            $user = $this->Users->patchEntity($user, $data);
            if (isset($this->request->data['role']) &&
                in_array($this->request->data['role'], ['user', 'admin'])) {
                if ((int)$user->id === (int)$this->Auth->user('id') &&
                    $this->request->data['role'] !== 'admin') {
                    $this->Flash->error(__('You cannot remove your own administrator role.'));
                } else {
                    $user->role = $this->request->data['role'];
                }
            }
            if ($this->Users->save($user)) {
                $this->Flash->success(__('The user has been saved.'));
                return $this->redirect(['action' => 'index']);
            } else {
                $this->Flash->error(__('The user could not be saved. Please, try again.'));
            }
        }
        $this->set(compact('user'));
    }

    /**
     * Delete method
     *
     * @param string|null $id User id.
     * @return \Cake\Network\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        if ((int)$id === (int)$this->Auth->user('id')) {
            $this->Flash->error(__('You cannot delete the account you are currently using.'));
            return $this->redirect(['action' => 'index']);
        }
        $user = $this->Users->get($id);
        if ($this->Users->delete($user)) {
            $this->Flash->success(__('The user has been deleted.'));
        } else {
            $this->Flash->error(__('The user could not be deleted. Please, try again.'));
        }
        return $this->redirect(['action' => 'index']);
    }

    public function login()
    {
        if ($this->request->is('post')) {
            $user = $this->Auth->identify();
            if ($user) {
                $this->Auth->setUser($user);
                return $this->redirect($this->Auth->redirectUrl());
            }
            $this->Flash->error('Your username or password are incorrect.');
        }
    }

    public function initialize()
    {
        parent::initialize();
        $this->Auth->allow(['login', 'add']);
    }

    public function logout()
    {
        $this->request->allowMethod(['post']);
        $this->Flash->success('You are now logged out.');
        return $this->redirect($this->Auth->logout());
    }

    public function isAuthorized($user)
    {
        if ($user['role'] === 'admin') {
            return true;
        }

        return parent::isAuthorized($user);
    }
}
