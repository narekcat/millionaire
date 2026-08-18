<?php
namespace App\Model\Table;

use App\Model\Entity\Question;
use Cake\ORM\Query;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * Questions Model
 *
 * @property \Cake\ORM\Association\HasMany $GameQuestions
 */
class QuestionsTable extends Table
{

    /**
     * Initialize method
     *
     * @param array $config The configuration for the Table.
     * @return void
     */
    public function initialize(array $config)
    {
        parent::initialize($config);

        $this->table('questions');
        $this->displayField('id');
        $this->primaryKey('id');

        $this->addBehavior('Timestamp');

        $this->hasMany('GameQuestions', [
            'foreignKey' => 'question_id'
        ]);
    }

    /**
     * Default validation rules.
     *
     * @param \Cake\Validation\Validator $validator Validator instance.
     * @return \Cake\Validation\Validator
     */
    public function validationDefault(Validator $validator)
    {
        $validator
            ->integer('id')
            ->allowEmpty('id', 'create');

        $validator
            ->requirePresence('question', 'create')
            ->notEmpty('question')
            ->add('question', 'length', [
                'rule' => ['maxLength', 400],
                'message' => 'Questions cannot be longer than 400 characters.'
            ]);

        $validator
            ->requirePresence('answers', 'create')
            ->notEmpty('answers')
            ->add('answers', 'length', [
                'rule' => ['maxLength', 400],
                'message' => 'The combined answers cannot be longer than 400 characters.'
            ]);

        $validator
            ->integer('right_answer')
            ->requirePresence('right_answer', 'create')
            ->notEmpty('right_answer')
            ->range('right_answer', [1, 4]);

        return $validator;
    }
}
