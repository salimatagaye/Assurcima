document.addEventListener('DOMContentLoaded', () => {
    const rows = document.querySelectorAll('tbody tr');

    rows.forEach((row, index) => {
        row.style.animation = `rise 0.25s ease ${index * 0.02}s both`;
    });
});
