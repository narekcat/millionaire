<div class="users form auth-card large-6 medium-8 columns content">
    <p class="eyebrow"><?= __('Welcome back') ?></p>
    <h2><?= __('Log in to Millionaire') ?></h2>
    <p><?= __('Continue a game or start a new climb to $1,000,000.') ?></p>

    <?= $this->Form->create() ?>
    <?= $this->Form->input('email', ['type' => 'email', 'maxlength' => 60]) ?>
    <?= $this->Form->input('password') ?>
    <?= $this->Form->button(__('Log In'), ['class' => 'button expanded']) ?>
    <?= $this->Form->end() ?>

    <p class="auth-switch">
        <?= __('New player?') ?>
        <?= $this->Html->link(__('Create an account'), ['action' => 'add']) ?>
    </p>
</div>
