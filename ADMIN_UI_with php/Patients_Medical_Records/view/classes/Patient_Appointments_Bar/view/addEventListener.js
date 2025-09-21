window.addEventListener('click', function(e) {
                if (!e.target.closest('.dropdown')) {
                document.querySelectorAll('.dropdown-content').forEach(menu => {
                    menu.classList.remove('show');
                });
                }
            });