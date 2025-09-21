 function toggleDropdown(button) {
                // Close all dropdowns
                document.querySelectorAll('.dropdown-content').forEach(menu => {
                if (menu !== button.nextElementSibling) {
                    menu.classList.remove('show');
                }
                });

                // Toggle the one related to the clicked button
                const dropdown = button.nextElementSibling;
                dropdown.classList.toggle('show');
            }