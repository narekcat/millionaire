<?php
namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * Question Entity.
 *
 * @property int $id
 * @property string $question
 * @property string $answers
 * @property int $right_answer
 * @property \Cake\I18n\Time $created
 * @property \Cake\I18n\Time $modified
 * @property \App\Model\Entity\GameQuestion[] $game_questions
 */
class Question extends Entity
{

    /**
     * Fields that can be mass assigned using newEntity() or patchEntity().
     *
     * Note that when '*' is set to true, this allows all unspecified fields to
     * be mass assigned. For security purposes, it is advised to set '*' to false
     * (or remove it), and explicitly make individual fields accessible as needed.
     *
     * @var array
     */
    protected $_accessible = [
        '*' => false,
        'question' => true,
        'answers' => true,
        'right_answer' => true,
    ];

    public function answersToString()
    {
        $this->answers = implode('; ', $this->answerOptions());
    }

    public function answersToArray()
    {
        $this->answers = $this->answerOptions();
    }

    /**
     * Return a safe, normalized list of answer choices.
     *
     * @return array
     */
    public function answerOptions()
    {
        if (is_array($this->answers)) {
            return array_values($this->answers);
        }

        $answers = json_decode($this->answers, true);
        return is_array($answers) ? array_values($answers) : [];
    }
}
