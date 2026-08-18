<div class="questions index large-9 medium-8 columns content">
    <div class="page-heading">
        <div>
            <p class="eyebrow"><?= __('Administration') ?></p>
            <h2><?= __('Question Bank') ?></h2>
        </div>
        <?= $this->Html->link(__('Add Question'), ['action' => 'add'], ['class' => 'button']) ?>
    </div>

    <table cellpadding="0" cellspacing="0">
        <thead>
            <tr>
                <th><?= $this->Paginator->sort('question') ?></th>
                <th><?= __('Answers') ?></th>
                <th><?= $this->Paginator->sort('right_answer', __('Correct #')) ?></th>
                <th class="actions"><?= __('Actions') ?></th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($questions as $question): ?>
            <tr>
                <td><?= h($question->question) ?></td>
                <td><?= h($question->answers) ?></td>
                <td><?= $this->Number->format($question->right_answer) ?></td>
                <td class="actions">
                    <?= $this->Html->link(__('View'), ['action' => 'view', $question->id]) ?>
                    <?= $this->Html->link(__('Edit'), ['action' => 'edit', $question->id]) ?>
                    <?= $this->Form->postLink(__('Delete'), ['action' => 'delete', $question->id], ['confirm' => __('Delete this question? Existing game history may depend on it.')]) ?>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <div class="paginator">
        <ul class="pagination">
            <?= $this->Paginator->prev('< ' . __('previous')) ?>
            <?= $this->Paginator->numbers() ?>
            <?= $this->Paginator->next(__('next') . ' >') ?>
        </ul>
        <p><?= $this->Paginator->counter() ?></p>
    </div>
</div>
