document.addEventListener('DOMContentLoaded', function () {
    var dark = document.getElementById('dark');
    function enable() {
        document.body.classList.add('dark_mode');
        localStorage.setItem('dark_mode', 'active');
    }
    function disable() {
        document.body.classList.remove('dark_mode');
        localStorage.removeItem('dark_mode');
    }
    var darkmode = localStorage.getItem('dark_mode');
    if (darkmode === 'active') {
        document.body.classList.add('dark_mode');
    }
    if (dark) {
        dark.addEventListener('click', function () {
            var current = localStorage.getItem('dark_mode');
            if (current === 'active') {
                disable();
            } else {
                enable();
            }
        });
    }
});

