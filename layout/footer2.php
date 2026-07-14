    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.5.1.js"></script>

    <!-- Bootstrap -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <!-- DataTables -->
    <script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.4/js/dataTables.bootstrap5.min.js"></script>

    <!-- Font Awesome -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/js/all.min.js"></script>

    <!-- CKEditor 5 -->
  <!-- load cdn ckeditor -->
<script src="https://cdn.ckeditor.com/4.22.1/full/ckeditor.js"></script>

<script>
    CKEDITOR.replace('alamat', {
        filebrowserBrowseUrl : 'assets/ckfinder/ckfinder.html',
        filebrowserUploadUrl : 'assets/ckfinder/core/connector/php/connector.php?command=QuickUpload&type=Files',
        height: 400
    });
</script>

    <script>
        $(document).ready(function () {

            if ($('#tabel-barang').length) {
                $('#tabel-barang').DataTable();
            }

            if ($('#tabel-mahasiswa').length) {
                $('#tabel-mahasiswa').DataTable();
            }

            if ($('#tabel-akun').length) {
                $('#tabel-akun').DataTable();
            }

        });
    </script>

</body>
</html>