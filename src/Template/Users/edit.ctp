<div class="users form large-9 medium-8 columns content">
    <?= $this->Form->create($user) ?>
    <fieldset>
        <legend><?= __('Edit User') ?></legend>
        <?php
            echo $this->Form->input('username', ['maxlength' => 60]);
            echo $this->Form->input('email', ['type' => 'email', 'maxlength' => 60]);
            echo $this->Form->input('password', [
                'value' => '',
                'required' => false,
                'minlength' => 8,
                'maxlength' => 72,
                'label' => __('New password (leave blank to keep the current password)'),
            ]);
            echo $this->Form->input('role', [
                'options' => ['user' => __('User'), 'admin' => __('Administrator')],
            ]);
        ?>
    </fieldset>
    <?= $this->Form->button(__('Submit')) ?>
    <?= $this->Form->end() ?>
</div>
