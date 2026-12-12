<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
function deleteConfirm(url) {
    document.getElementById('btn-delete').setAttribute('href', url);
    new bootstrap.Modal(document.getElementById('deleteModal')).show();
}
</script>
</body>
</html>
