    <footer>
        <p>&copy; <?= date('Y') ?> Portal de Notícias. Todos os direitos reservados.</p>
    </footer>

    <script>
        const toggleButton = document.getElementById('toggle-theme');
        const body = document.body;

        // Carrega tema salvo
        const savedTheme = localStorage.getItem('theme');
        if (savedTheme === 'dark') {
            body.classList.add('dark-mode');
            toggleButton.textContent = '☀️ Modo Claro';
        }

        // Alterna o tema
        toggleButton.addEventListener('click', () => {
            body.classList.toggle('dark-mode');

            if (body.classList.contains('dark-mode')) {
                toggleButton.textContent = '☀️ Modo Claro';
                localStorage.setItem('theme', 'dark');
            } else {
                toggleButton.textContent = '🌙 Modo Escuro';
                localStorage.setItem('theme', 'light');
            }
        });
    </script>
</body>
</html>
