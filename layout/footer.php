</div>
    <!-- /.content-wrapper -->


    <!-- FOOTER -->
    <footer class="main-footer">

        <strong>
            Copyright &copy; 2026
            <a href="#">
                CRUD PHP
            </a>.
        </strong>

        All rights reserved.

        <div class="float-right d-none d-sm-inline-block">

            <b>CRUD PHP</b>

        </div>

    </footer>


</div>
<!-- ./wrapper -->


<!-- jQuery UI -->
<script src="assets-template/plugins/jquery-ui/jquery-ui.min.js"></script>

<script>
    $.widget.bridge('uibutton', $.ui.button);
</script>


<!-- Bootstrap 4 -->
<script src="assets-template/plugins/bootstrap/js/bootstrap.bundle.min.js"></script>


<!-- AdminLTE -->
<script src="assets-template/dist/js/adminlte.js"></script>


<!-- DataTables -->
<script src="assets-template/plugins/datatables/jquery.dataTables.min.js"></script>

<script src="assets-template/plugins/datatables-bs4/js/dataTables.bootstrap4.min.js"></script>

<script src="assets-template/plugins/datatables-responsive/js/dataTables.responsive.min.js"></script>

<script src="assets-template/plugins/datatables-responsive/js/responsive.bootstrap4.min.js"></script>

<script src="assets-template/plugins/datatables-buttons/js/dataTables.buttons.min.js"></script>

<script src="assets-template/plugins/datatables-buttons/js/buttons.bootstrap4.min.js"></script>

<script src="assets-template/plugins/datatables-buttons/js/buttons.html5.min.js"></script>

<script src="assets-template/plugins/datatables-buttons/js/buttons.print.min.js"></script>

<script src="assets-template/plugins/datatables-buttons/js/buttons.colVis.min.js"></script>


<!-- CKEditor 4 -->
<script src="https://cdn.ckeditor.com/4.22.1/full/ckeditor.js"></script>


<script>
    $(function () {
      $('#example').DataTable();
    });
</script>

<!-- datatable servers -->


<!-- DataTables Initialization -->
<script>

    $(document).ready(function () {

        // 1. LOGIKA UTUH TABEL BARANG (Pagination dipaksa muncul terus)
        if ($('#tabel-barang').length) {

            $('#tabel-barang').DataTable({

                responsive: true,

                autoWidth: false,
                
                paging: true,
                
                "fnDrawCallback": function(oSettings) {
                    $(oSettings.nTableWrapper).find('.dataTables_paginate').show();
                }

            });

        }

        // 2. LOGIKA UTUH TABEL AKUN (Pagination dipaksa muncul terus)
        if ($('#tabel-akun').length) {

            $('#tabel-akun').DataTable({

                responsive: true,

                autoWidth: false,
                
                paging: true,
                
                "fnDrawCallback": function(oSettings) {
                    $(oSettings.nTableWrapper).find('.dataTables_paginate').show();
                }

            });

        }

        // 3. LOGIKA UTUH TABEL PEGAWAI (Tetap sesuai config asli lu)
        if ($('#tabel-pegawai').length) {

            $('#tabel-pegawai').DataTable({

                responsive: true,
                autoWidth: false,

                searching: false,
                paging: false,
                info: false,
                lengthChange: false

            });

        }

    });
</script>

<style>

    .dataTables_wrapper .dataTables_filter {
        float: right !important;
        text-align: right !important;
    }

    .dataTables_wrapper .dataTables_filter label {
        text-align: right;
    }
    
    /* CSS Tambahan: Memaksa container pagination DataTables Bootstrap 4 agar tidak di-hide sistem */
    .dataTables_paginate {
        display: block !important;
    }

</style>

</body>

</html>