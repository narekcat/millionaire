<?php
use Migrations\AbstractMigration;

/**
 * Add the minimum persisted state required for playable quiz sessions.
 */
class AddGameplayFields extends AbstractMigration
{
    /**
     * @return void
     */
    public function up()
    {
        $games = $this->table('games');
        // The 2016 commit added this field to the live database, but the
        // checked-in schema dump was not updated at the time.
        if (!$games->hasColumn('name')) {
            $games->addColumn('name', 'string', [
                'default' => 'Legacy Game',
                'limit' => 100,
                'null' => false,
            ]);
        }
        $games
            ->addColumn('status', 'string', [
                'default' => 'in_progress',
                'limit' => 20,
                'null' => false,
            ])
            ->addColumn('score', 'integer', [
                'default' => 0,
                'limit' => 11,
                'null' => false,
            ])
            ->addColumn('completed', 'datetime', [
                'default' => null,
                'null' => true,
            ])
            ->update();

        // Historical records were names only and cannot be resumed as games.
        $this->execute("UPDATE games SET status = 'abandoned'");

        $gameQuestions = $this->table('game_questions');
        $gameQuestions
            ->addColumn('position', 'integer', [
                'default' => 0,
                'limit' => 11,
                'null' => false,
            ])
            ->addColumn('selected_answer', 'integer', [
                'default' => null,
                'limit' => 11,
                'null' => true,
            ])
            ->addColumn('is_correct', 'boolean', [
                'default' => null,
                'null' => true,
            ])
            ->addColumn('answered', 'datetime', [
                'default' => null,
                'null' => true,
            ])
            ->update();
    }

    /**
     * @return void
     */
    public function down()
    {
        $this->table('game_questions')
            ->removeColumn('position')
            ->removeColumn('selected_answer')
            ->removeColumn('is_correct')
            ->removeColumn('answered')
            ->update();

        $this->table('games')
            ->removeColumn('status')
            ->removeColumn('score')
            ->removeColumn('completed')
            ->update();
    }
}
