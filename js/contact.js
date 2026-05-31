const form = document.querySelector('.contact form');

if (form) {
    form.addEventListener('submit', function(e) {
        e.preventDefault();
        const data = new FormData(form);
        fetch(form.action, {
            method: 'POST',
            body: data
        }).then(function(res) {
            return res.text();
        }).then(function(html) {
            const parser = new DOMParser();
            const doc = parser.parseFromString(html, 'text/html');
            const newCard = doc.querySelector('.contact .card');
            document.querySelector('.contact .card').replaceWith(newCard);
        });
    });
}
