<script>
    (() => {
        try {
            const savedTheme = localStorage.getItem('coinfused-theme');
            document.documentElement.dataset.theme = savedTheme === 'dark' ? 'dark' : 'light';
        } catch (_) {
            document.documentElement.dataset.theme = 'light';
        }
    })();
</script>
