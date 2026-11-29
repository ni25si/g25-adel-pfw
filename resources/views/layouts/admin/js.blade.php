<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.9.4/Chart.min.js"></script>
<script src="{{ asset('assets-admin/js/main.js') }}"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const spinner = document.getElementById('spinner');
        if (spinner) { spinner.classList.remove('show'); spinner.style.display = 'none'; }
    });
</script>
