<nav class="large-3 medium-4 columns" id="actions-sidebar">
    <ul class="side-nav">
        <li class="heading"><?= __('Actions') ?></li>
        <li><?= $this->Html->link(__('New Game'), ['controller' => 'Games', 'action' => 'add']) ?></li>
        <li><?= $this->Html->link(__('List Games'), ['controller' => 'Games', 'action' => 'index']) ?></li>
        <?php if ($isAdmin): ?>
            <li><?= $this->Html->link(__('New Question'), ['controller' => 'Questions', 'action' => 'add']) ?></li>
            <li><?= $this->Html->link(__('Question Bank'), ['controller' => 'Questions', 'action' => 'index']) ?></li>
            <li><?= $this->Html->link(__('Users'), ['controller' => 'Users', 'action' => 'index']) ?></li>
        <?php endif; ?>
        <li><?= $this->Form->postLink(__('Log Out'), ['controller' => 'Users', 'action' => 'logout']) ?></li>
    </ul>
</nav>
