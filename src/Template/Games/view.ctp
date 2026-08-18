<div class="games view large-9 medium-8 columns content">
    <div class="result-card result-<?= h($game->status) ?>">
        <p class="eyebrow"><?= __('Game result') ?></p>
        <h2><?= h($game->name) ?></h2>
        <?php if ($game->status === 'won'): ?>
            <h3><?= __('You won ${0}!', $this->Number->format($game->prizeAmount())) ?></h3>
        <?php elseif ($game->status === 'lost'): ?>
            <h3><?= __('Game over') ?></h3>
        <?php elseif ($game->status === 'abandoned'): ?>
            <h3><?= __('Game could not be completed') ?></h3>
        <?php else: ?>
            <h3><?= __('Game in progress') ?></h3>
        <?php endif; ?>
        <div class="result-stats">
            <div><strong><?= $this->Number->format($game->score) ?></strong><span><?= __('correct answers') ?></span></div>
            <div><strong>$<?= $this->Number->format($game->prizeAmount()) ?></strong><span><?= __('prize') ?></span></div>
        </div>
        <?php if ($game->status === 'in_progress'): ?>
            <?= $this->Html->link(__('Continue Game'), ['action' => 'play', $game->id], ['class' => 'button']) ?>
        <?php else: ?>
            <?= $this->Html->link(__('Play Again'), ['action' => 'add'], ['class' => 'button']) ?>
        <?php endif; ?>
    </div>

    <?php if (!empty($game->game_questions)): ?>
        <h3><?= __('Answer history') ?></h3>
        <ol class="answer-history">
            <?php foreach ($game->game_questions as $gameQuestion): ?>
                <?php
                    $options = $gameQuestion->question->answerOptions();
                    $selectedIndex = (int)$gameQuestion->selected_answer - 1;
                    $correctIndex = (int)$gameQuestion->question->right_answer - 1;
                ?>
                <li class="<?= $gameQuestion->is_correct ? 'correct' : ($gameQuestion->selected_answer ? 'incorrect' : 'unanswered') ?>">
                    <strong><?= h($gameQuestion->question->question) ?></strong>
                    <?php if ($gameQuestion->selected_answer): ?>
                        <span><?= __('Your answer: {0}', isset($options[$selectedIndex]) ? h($options[$selectedIndex]) : __('Unknown')) ?></span>
                    <?php else: ?>
                        <span><?= __('Not answered') ?></span>
                    <?php endif; ?>
                    <?php if (!$gameQuestion->is_correct && isset($options[$correctIndex])): ?>
                        <span><?= __('Correct answer: {0}', h($options[$correctIndex])) ?></span>
                    <?php endif; ?>
                </li>
            <?php endforeach; ?>
        </ol>
    <?php endif; ?>
</div>
