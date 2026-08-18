<div class="games play large-9 medium-8 columns content">
    <div class="game-progress" aria-label="<?= __('Game progress') ?>">
        <span><?= __('Question {0} of {1}', $gameQuestion->position, $totalQuestions) ?></span>
        <span><?= __('Current prize: ${0}', $this->Number->format($game->prizeAmount())) ?></span>
    </div>

    <div class="question-card">
        <p class="eyebrow"><?= h($game->name) ?></p>
        <h2><?= h($gameQuestion->question->question) ?></h2>

        <?= $this->Form->create(null, ['url' => ['action' => 'answer', $game->id]]) ?>
        <fieldset class="answer-grid">
            <legend class="show-for-sr"><?= __('Choose one answer') ?></legend>
            <?php foreach ($answers as $index => $answer): ?>
                <?php $answerNumber = $index + 1; ?>
                <label class="answer-choice" for="answer-<?= $answerNumber ?>">
                    <input type="radio" name="selected_answer" id="answer-<?= $answerNumber ?>" value="<?= $answerNumber ?>" required>
                    <span class="answer-letter"><?= chr(64 + $answerNumber) ?></span>
                    <span><?= h($answer) ?></span>
                </label>
            <?php endforeach; ?>
        </fieldset>
        <?= $this->Form->button(__('Final Answer'), ['class' => 'button final-answer']) ?>
        <?= $this->Form->end() ?>
    </div>
</div>
