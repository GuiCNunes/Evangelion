document.addEventListener('DOMContentLoaded', function() {
    attachReviews();
});

function attachReviews() {
    document.querySelectorAll('.reviews .filters a').forEach(function(link) {
        link.addEventListener('click', function(e) {
            e.preventDefault();
            fetch(link.href).then(function(res) {
                return res.text();
            }).then(function(html) {
                var parser = new DOMParser();
                var doc = parser.parseFromString(html, 'text/html');
                var newMain = doc.querySelector('main.reviews');
                document.querySelector('main.reviews').replaceWith(newMain);
                window.history.pushState({}, '', link.href);
                attachReviews();
            });
        });
    });

    var form = document.querySelector('.reviews form');
    if (!form) return;

    form.addEventListener('submit', function(e) {
        e.preventDefault();
        var data = new FormData(form);
        fetch(form.action, {
            method: 'POST',
            body: data
        }).then(function() {
            return fetch(window.location.href);
        }).then(function(res) {
            return res.text();
        }).then(function(html) {
            var parser = new DOMParser();
            var doc = parser.parseFromString(html, 'text/html');
            var newMain = doc.querySelector('main.reviews');
            document.querySelector('main.reviews').replaceWith(newMain);
            attachReviews();
        });
    });
}
