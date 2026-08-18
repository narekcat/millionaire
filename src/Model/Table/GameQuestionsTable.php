<?php
namespace App\Model\Table;

use App\Model\Entity\GameQuestion;
use Cake\ORM\Query;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * GameQuestions Model
 *
 * @property \Cake\ORM\Association\BelongsTo $Games
 * @property \Cake\ORM\Association\BelongsTo $Questions
 */
class GameQuestionsTable extends Table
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

        $this->table('game_questions');
        $this->displayField('id');
        $this->primaryKey('id');

        $this->addBehavior('Timestamp');

        $this->belongsTo('Games', [
            'foreignKey' => 'game_id',
            'joinType' => 'INNER'
        ]);
        $this->belongsTo('Questions', [
            'foreignKey' => 'question_id',
            'joinType' => 'INNER'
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
            ->integer('game_id')
            ->requirePresence('game_id', 'create')
            ->notEmpty('game_id');

        $validator
            ->integer('question_id')
            ->requirePresence('question_id', 'create')
            ->notEmpty('question_id');

        $validator
            ->integer('position')
            ->requirePresence('position', 'create')
            ->notEmpty('position')
            ->range('position', [1, 15]);

        $validator
            ->integer('selected_answer')
            ->allowEmpty('selected_answer')
            ->range('selected_answer', [1, 4]);

        $validator
            ->boolean('is_correct')
            ->allowEmpty('is_correct');

        return $validator;
    }

    /**
     * Returns a rules checker object that will be used for validating
     * application integrity.
     *
     * @param \Cake\ORM\RulesChecker $rules The rules object to be modified.
     * @return \Cake\ORM\RulesChecker
     */
    public function buildRules(RulesChecker $rules)
    {
        $rules->add($rules->existsIn(['game_id'], 'Games'));
        $rules->add($rules->existsIn(['question_id'], 'Questions'));
        return $rules;
    }
}
