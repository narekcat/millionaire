<?= $this->Html->css('questions.css') ?>
<?= $this->Html->script('question_answers.js') ?>
<div class="questions form large-9 medium-8 columns content">
    <?= $this->Form->create($question) ?>
    <fieldset>
        <legend><?= __('Add Question') ?></legend>
        <?php
            echo $this->Form->input('question');
            $answerValues = is_array($question->answers) && count($question->answers) >= 2 ?
                $question->answers : ['', ''];
            foreach ($answerValues as $answerIndex => $answerValue) {
                $answerNumber = $answerIndex + 1;
                echo $this->Form->input('answer', [
                    'templates' => [
                        'inputContainer' => '<div class="answer_box input {{type}}{{required}}">{{content}}</div>',
                        'inputContainerError' => '<div class="answer_box input {{type}}{{required}} error">{{content}}{{error}}</div>'
                    ],
                    'name' => 'answers[]',
                    'label' => __('Answer {0}', $answerNumber),
                    'id' => 'answer-' . $answerNumber,
                    'value' => $answerValue,
                    'required' => true,
                    'maxlength' => 90,
                ]);
            }
            echo $this->Html->link('+', '#', [
                'class' => 'add_answer'
            ]);
            echo $this->Html->link('-', '#', [
                'class' => 'delete_answer'
            ]);
            echo $this->Form->input('right_answer', [
                'type' => 'number',
                'label' => __('Correct answer number'),
                'min' => 1,
                'max' => count($answerValues),
                'required' => true,
            ]);
        ?>
    </fieldset>
    <?= $this->Form->button(__('Submit')) ?>
    <?= $this->Form->end() ?>
</div>
