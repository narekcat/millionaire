$(document).ready(function () {
    var MAX_ANSWERS = 4;
    var MIN_ANSWERS = 2;

    function refreshAnswerFields() {
        $('div.answer_box').each(function (index) {
            var answerNumber = index + 1;
            $(this).find('input').first().attr('id', 'answer-' + answerNumber);
            $(this).find('label').first()
                .attr('for', 'answer-' + answerNumber)
                .text('Answer ' + answerNumber);
        });

        $('#right-answer').attr('max', $('div.answer_box').length);
    }

    $('a.add_answer').click(function (event) {
        event.preventDefault();
        var answerBoxes = $('div.answer_box');
        if (answerBoxes.length < MAX_ANSWERS) {
            var newAnswerBox = answerBoxes.last().clone();
            newAnswerBox.removeClass('error');
            newAnswerBox.find('.error-message').remove();
            newAnswerBox.find('input').first().val('');
            answerBoxes.last().after(newAnswerBox);
            refreshAnswerFields();
        }
    });

    $('a.delete_answer').click(function (event) {
        event.preventDefault();
        var answerBoxes = $('div.answer_box');
        if (answerBoxes.length > MIN_ANSWERS) {
            answerBoxes.last().remove();
            refreshAnswerFields();
        }
    });

    refreshAnswerFields();
});
