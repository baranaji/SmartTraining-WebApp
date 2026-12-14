function filterCourses(category, btn) {
    var buttons = document.querySelectorAll('.filter-btn');
    buttons.forEach(function(b) {
        b.classList.remove('active', 'btn-primary');
        b.classList.add('btn-outline-primary');
    });
    btn.classList.add('active', 'btn-primary');
    btn.classList.remove('btn-outline-primary');
    var cards = document.querySelectorAll('.course-card');
    cards.forEach(function(card) {
        if (category === 'all' || card.getAttribute('data-category') === category) {
            card.style.display = 'block';
        } else {
            card.style.display = 'none';
        }
    });
}

function highlightToday() {
    var days = ['Sunday','Monday','Tuesday','Wednesday','Thursday','Friday','Saturday'];
    var today = days[new Date().getDay()];

    var headers = document.querySelectorAll('.schedule-header');
    headers.forEach(function(header) {
        if (header.textContent.trim() === today) {
            var col = header.getAttribute('data-col');
            header.classList.add('today-col');
            document.querySelectorAll('.schedule-col-' + col).forEach(function(cell) {
                cell.classList.add('today-col');
            });
        }
    });
}

document.addEventListener('DOMContentLoaded', function() {
    highlightToday();
});