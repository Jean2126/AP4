<script>
    (function () {
        try {
            var theme = localStorage.getItem('theme');
            if (!theme) {
                theme = window.matchMedia('(prefers-color-scheme: dark)').matches ? 'sombre' : 'clair';
            }
            document.documentElement.dataset.theme = theme;
        } catch (e) {}
    })();
</script>