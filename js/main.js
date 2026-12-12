// 1. Mobile menu
const toggle = document.querySelector('.menu-toggle');
const menu = document.querySelector('.menu');

toggle.addEventListener('click', () => {
    const isOpen = menu.classList.toggle('open');
    toggle.setAttribute('aria-expanded', isOpen);
});

// 2. Live search: hide the cards that do not contain the typed text
const search = document.getElementById('search');

if (search) {
    search.addEventListener('input', () => {
        const word = search.value.trim().toLowerCase();
        let shown = 0;
        document.querySelectorAll('.searchable').forEach((card) => {
            const match = card.textContent.toLowerCase().includes(word);
            card.hidden = !match;
            if (match) shown++;
        });
        document.getElementById('no-results').hidden = shown > 0;
    });
}

// 3. Form validation before sending
document.querySelectorAll('form.validate').forEach((form) => {
    form.addEventListener('submit', (event) => {
        form.querySelectorAll('.field-error').forEach((el) => el.remove());
        let valid = true;

        form.querySelectorAll('[required]').forEach((field) => {
            let message = '';
            if (field.value.trim() === '') {
                message = 'This field is required.';
            } else if (field.type === 'email' && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(field.value.trim())) {
                message = 'Enter a valid email.';
            }

            field.classList.toggle('invalid', message !== '');
            if (message) {
                const note = document.createElement('span');
                note.className = 'field-error';
                note.textContent = message;
                field.after(note);
                valid = false;
            }
        });

        if (!valid) event.preventDefault();
    });
});

// 4. Ask before deleting in the admin panel
document.querySelectorAll('.confirm-delete').forEach((form) => {
    form.addEventListener('submit', (event) => {
        if (!confirm('Delete this item?')) event.preventDefault();
    });
});
