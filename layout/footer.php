<!-- /.content-wrapper -->
<footer class="main-footer">
</footer>

<!-- Control Sidebar -->
<aside class="control-sidebar control-sidebar-dark">
</aside>
<!-- /.control-sidebar -->

</div>
<!-- ./wrapper -->

<!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<!-- jQuery UI -->
<script src="assets-template/plugins/jquery-ui/jquery-ui.min.js"></script>

<script>
    $.widget.bridge('uibutton', $.ui.button);
</script>

<!-- Bootstrap 4 -->
<script src="assets-template/plugins/bootstrap/js/bootstrap.bundle.min.js"></script>

<!-- ChartJS -->
<script src="assets-template/plugins/chart.js/Chart.min.js"></script>

<!-- Sparkline -->
<script src="assets-template/plugins/sparklines/sparkline.js"></script>

<!-- JQVMap -->
<script src="assets-template/plugins/jqvmap/jquery.vmap.min.js"></script>
<script src="assets-template/plugins/jqvmap/maps/jquery.vmap.usa.js"></script>

<!-- jQuery Knob -->
<script src="assets-template/plugins/jquery-knob/jquery.knob.min.js"></script>

<!-- Daterangepicker -->
<script src="assets-template/plugins/moment/moment.min.js"></script>
<script src="assets-template/plugins/daterangepicker/daterangepicker.js"></script>

<!-- Tempusdominus Bootstrap 4 -->
<script src="assets-template/plugins/tempusdominus-bootstrap-4/js/tempusdominus-bootstrap-4.min.js"></script>

<!-- Summernote -->
<script src="assets-template/plugins/summernote/summernote-bs4.min.js"></script>

<!-- OverlayScrollbars -->
<script src="assets-template/plugins/overlayScrollbars/js/jquery.overlayScrollbars.min.js"></script>

<!-- AdminLTE -->
<script src="assets-template/dist/js/adminlte.js"></script>

<!-- DataTables -->
<script src="assets-template/plugins/datatables/jquery.dataTables.min.js"></script>
<script src="assets-template/plugins/datatables-bs4/js/dataTables.bootstrap4.min.js"></script>

<script src="assets-template/plugins/datatables-responsive/js/dataTables.responsive.min.js"></script>
<script src="assets-template/plugins/datatables-responsive/js/responsive.bootstrap4.min.js"></script>

<script src="assets-template/plugins/datatables-buttons/js/dataTables.buttons.min.js"></script>
<script src="assets-template/plugins/datatables-buttons/js/buttons.bootstrap4.min.js"></script>

<script src="assets-template/plugins/jszip/jszip.min.js"></script>

<script src="assets-template/plugins/pdfmake/pdfmake.min.js"></script>
<script src="assets-template/plugins/pdfmake/vfs_fonts.js"></script>

<script src="assets-template/plugins/datatables-buttons/js/buttons.html5.min.js"></script>
<script src="assets-template/plugins/datatables-buttons/js/buttons.print.min.js"></script>
<script src="assets-template/plugins/datatables-buttons/js/buttons.colVis.min.js"></script>

<!-- Font Awesome -->
<script defer src="https://use.fontawesome.com/releases/v5.15.4/js/all.js"></script>

<!-- CKEditor -->
<script src="https://cdn.ckeditor.com/4.25.0-lts/standard/ckeditor.js"></script>

<script>
    // Aktifkan CKEditor jika textarea ada
    if (document.getElementById('alamat')) {
        CKEDITOR.replace('alamat');
    }
</script>

<!-- DataTables -->
<script>
    $(function () {

        $("#example2").DataTable();

        // Server Side DataTable Mahasiswa
        if ($("#example").length) {
            $("#example").DataTable({
                processing: true,
                serverSide: true,
                ajax: "mahasiswa-serverside.php?action=table_data"
            });
        }

    });
</script>

</body>
</html>