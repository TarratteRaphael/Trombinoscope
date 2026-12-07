        function setFilter(btn, level) {
        document.querySelectorAll('.filter-chip').forEach(b => b.classList.remove('active'));
        btn.classList.add('active');

        let count = 0;
        document.querySelectorAll('.perso').forEach(card => {
            const show = level === 'tous' || card.dataset.level === level;
            card.style.display = show ? 'block' : 'none';
            if (show) count++;
        });

        document.getElementById('count').textContent = count + ' élève' + (count > 1 ? 's' : '');
    }