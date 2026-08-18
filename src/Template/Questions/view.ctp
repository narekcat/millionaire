<?php $answerOptions = $question->answerOptions(); ?>
<div class="questions view large-9 medium-8 columns content">
    <div class="page-heading">
        <div>
            <p class="eyebrow"><?= __('Question #{0}', $question->id) ?></p>
            <h2><?= h($question->question) ?></h2>
        </div>
        <?= $this->Html->link(__('Edit Question'), ['action' => 'edit', $question->id], ['class' => 'button']) ?>
    </div>

    <ol class="question-options">
        <?php foreach ($answerOptions as $index => $answer): ?>
            <li class="<?= $question->right_answer === $index + 1 ? 'correct' : '' ?>">
                <?= h($answer) ?>
                <?php if ($question->right_answer === $index + 1): ?>
                    <strong><?= __('Correct answer') ?></strong>
                <?php endif; ?>
            </li>
        <?php endforeach; ?>
    </ol>
    <p class="form-help"><?= __('Used in {0} game assignment(s).', count($question->game_questions)) ?></p>
</div>
