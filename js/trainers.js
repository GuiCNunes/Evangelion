document.addEventListener('DOMContentLoaded', function() {
    attachTrainers();
});

function attachTrainers() {
    document.querySelectorAll('.trainers .filters a').forEach(function(link) {
        link.addEventListener('click', function(e) {
            e.preventDefault();
            fetch(link.href).then(function(res) {
                return res.text();
            }).then(function(html) {
                var parser = new DOMParser();
                var doc = parser.parseFromString(html, 'text/html');
                var newMain = doc.querySelector('main.trainers');
                document.querySelector('main.trainers').replaceWith(newMain);
                window.history.pushState({}, '', link.href);
                attachTrainers();
            });
        });
    });
}
