<div class="games index large-9 medium-8 columns content">
    <div class="page-heading">
        <div>
            <p class="eyebrow"><?= __('Your game history') ?></p>
            <h2><?= __('Millionaire Games') ?></h2>
        </div>
        <?= $this->Html->link(__('Start a New Game'), ['action' => 'add'], ['class' => 'button']) ?>
    </div>

    <?php if (count($games) === 0): ?>
        <div class="empty-state">
            <h3><?= __('No games yet') ?></h3>
            <p><?= __('Create your first game and test how far you can climb.') ?></p>
        </div>
    <?php else: ?>
        <table cellpadding="0" cellspacing="0" class="game-history">
            <thead>
                <tr>
                    <th><?= $this->Paginator->sort('name') ?></th>
                    <th><?= $this->Paginator->sort('status') ?></th>
                    <th><?= $this->Paginator->sort('score') ?></th>
                    <th><?= __('Prize') ?></th>
                    <th><?= $this->Paginator->sort('created') ?></th>
                    <th class="actions"><?= __('Actions') ?></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($games as $game): ?>
                <tr>
                    <td><?= h($game->name) ?></td>
                    <td><span class="status status-<?= h($game->status) ?>"><?= h(ucwords(str_replace('_', ' ', $game->status))) ?></span></td>
                    <td><?= $this->Number->format($game->score) ?></td>
                    <td>$<?= $this->Number->format($game->prizeAmount()) ?></td>
                    <td><?= h($game->created) ?></td>
                    <td class="actions">
                        <?php if ($game->status === 'in_progress'): ?>
                            <?= $this->Html->link(__('Continue'), ['action' => 'play', $game->id]) ?>
                        <?php else: ?>
                            <?= $this->Html->link(__('Result'), ['action' => 'view', $game->id]) ?>
                        <?php endif; ?>
                        <?= $this->Html->link(__('Rename'), ['action' => 'edit', $game->id]) ?>
                        <?= $this->Form->postLink(__('Delete'), ['action' => 'delete', $game->id], ['confirm' => __('Delete "{0}"?', $game->name)]) ?>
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
    <?php endif; ?>
</div>
