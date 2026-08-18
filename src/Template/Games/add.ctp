<div class="games form large-9 medium-8 columns content">
    <?= $this->Form->create($game) ?>
    <fieldset>
        <legend><?= __('Start a New Game') ?></legend>
        <?php
            echo $this->Form->input('name', [
                'label' => __('Game name'),
                'placeholder' => __('Example: Friday Night Challenge'),
                'maxlength' => 100,
            ]);
        ?>
    </fieldset>
    <p class="form-help"><?= __('Up to 15 questions will be selected randomly from the question bank.') ?></p>
    <?= $this->Form->button(__('Start Game'), ['class' => 'button']) ?>
    <?= $this->Form->end() ?>
</div>
