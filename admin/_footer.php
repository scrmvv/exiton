</main>
<script>
document.querySelectorAll('[data-confirm]').forEach(function(link) {
    link.addEventListener('click', function(event) {
        if (!confirm(link.dataset.confirm || 'Удалить запись?')) event.preventDefault();
    });
});
</script>
</body>
</html>
