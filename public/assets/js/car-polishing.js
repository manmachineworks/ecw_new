(function () {
    'use strict';
    var questions = document.querySelectorAll('.cpol-page .cpol-faq details');
    questions.forEach(function (question) {
        question.addEventListener('toggle', function () {
            if (!question.open) return;
            questions.forEach(function (other) {
                if (other !== question) other.open = false;
            });
        });
    });
})();
