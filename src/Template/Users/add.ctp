<div class="users form auth-card large-6 medium-8 columns content">
    <p class="eyebrow"><?= __('Join the game') ?></p>
    <h2><?= __('Create your account') ?></h2>
    <?= $this->Form->create($user) ?>
    <fieldset>
        <legend class="show-for-sr"><?= __('Registration details') ?></legend>
        <?php
            echo $this->Form->input('username', ['maxlength' => 60]);
            echo $this->Form->input('email', ['type' => 'email', 'maxlength' => 60]);
            echo $this->Form->input('password', ['minlength' => 8, 'maxlength' => 72]);
            echo $this->Form->input('confirm_password', [
                'type' => 'password',
                'minlength' => 8,
                'maxlength' => 72,
                'required' => true
            ]);
        ?>
    </fieldset>
    <?php if ($isFirstUser): ?>
        <p class="form-help"><?= __('The first account becomes the question-bank administrator.') ?></p>
    <?php endif; ?>
    <?= $this->Form->button(__('Register'), ['class' => 'button expanded']) ?>
    <?= $this->Form->end() ?>
    <p class="auth-switch">
        <?= __('Already registered?') ?>
        <?= $this->Html->link(__('Log in'), ['action' => 'login']) ?>
    </p>
</div>
