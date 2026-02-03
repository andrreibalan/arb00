<!-- jQuery local -->
<script src="<?= BASE_URL ?>assets/js/jquery-3.7.1.min.js"></script>

<!-- Bootstrap JS local -->
<script src="<?= BASE_URL ?>assets/js/bootstrap.bundle.min.js"></script>

<!-- DataTables JS local -->
<script src="<?= BASE_URL ?>assets/js/jquery.dataTables.min.js"></script>
<script src="<?= BASE_URL ?>assets/js/dataTables.bootstrap5.min.js"></script>
<script src="<?= BASE_URL ?>assets/js/dataTables.responsive.min.js"></script>

<!-- Inițializare DataTables (exemplu în footer sau per pagină) -->
<script>
$(document).ready(function() {
    $('.data-table').DataTable({
        responsive: true,
        language: { url: '<?= BASE_URL ?>assets/js/datatables/ro.json' }
    });
});
</script>