<?php
namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * Game Entity.
 *
 * @property int $id
 * @property int $user_id
 * @property \App\Model\Entity\User $user
 * @property \Cake\I18n\Time $created
 * @property \Cake\I18n\Time $modified
 * @property string $name
 * @property string $status
 * @property int $score
 * @property \Cake\I18n\Time $completed
 * @property \App\Model\Entity\GameQuestion[] $game_questions
 */
class Game extends Entity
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
        'name' => true,
    ];

    /**
     * Return the prize represented by the current score.
     *
     * @return int
     */
    public function prizeAmount()
    {
        $prizes = [
            0,
            100,
            200,
            300,
            500,
            1000,
            2000,
            4000,
            8000,
            16000,
            32000,
            64000,
            125000,
            250000,
            500000,
            1000000,
        ];

        $score = (int)$this->score;
        return isset($prizes[$score]) ? $prizes[$score] : 0;
    }
}
