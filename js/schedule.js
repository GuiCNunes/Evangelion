function attachSchedule() {
    document.querySelectorAll('.filterrows a').forEach(function(link) {
        link.addEventListener('click', function(e) {
            e.preventDefault();
            fetchSchedule(link.href);
        });
    });

    document.querySelectorAll('.action form').forEach(function(form) {
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            const data = new FormData(form);
            fetch(form.action, {
                method: 'POST',
                body: data
            }).then(function() {
                return fetch(window.location.href);
            }).then(function(res) {
                return res.text();
            }).then(function(html) {
                const parser = new DOMParser();
                const doc = parser.parseFromString(html, 'text/html');
                const newMain = doc.querySelector('main.schedule');
                document.querySelector('main.schedule').replaceWith(newMain);
                attachSchedule();
            });
        });
    });
}

function fetchSchedule(url) {
    fetch(url).then(function(res) {
        return res.text();
    }).then(function(html) {
        const parser = new DOMParser();
        const doc = parser.parseFromString(html, 'text/html');
        const newMain = doc.querySelector('main.schedule');
        document.querySelector('main.schedule').replaceWith(newMain);
        window.history.pushState({}, '', url);
        attachSchedule();
    });
}

attachSchedule();
