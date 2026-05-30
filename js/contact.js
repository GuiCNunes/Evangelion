document.addEventListener('DOMContentLoaded', function() {
    var form = document.querySelector('.contact form');
    if (!form) return;

    form.addEventListener('submit', function(e) {
        e.preventDefault();
        var data = new FormData(form);
        fetch(form.action, {
            method: 'POST',
            body: data
        }).then(function(res) {
            return res.text();
        }).then(function(html) {
            var parser = new DOMParser();
            var doc = parser.parseFromString(html, 'text/html');
            var newCard = doc.querySelector('.contact .card');
            document.querySelector('.contact .card').replaceWith(newCard);
        });
    });
});
