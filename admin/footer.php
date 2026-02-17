<div class="clearfix"></div>
        <footer>
            <div class="container-fluid">
                <p class="copyright">&copy; <?=date('Y');?><a href="https://www.clouddreams.in" target="_blank"> | Clouddreams</a>. All Rights Reserved.</p>
            </div>
        </footer>
    </div>
    <!-- END WRAPPER -->
    <!-- Javascript -->
    <link rel="stylesheet" href="https://cdn.datatables.net/buttons/1.6.1/css/buttons.bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.10.20/css/dataTables.bootstrap.min.css">
    <script src="https:///ajax.googleapis.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>
    <script src="https:///code.jquery.com/jquery-3.3.1.js"></script>
    <!-- <script src="assets/vendor/jquery/jquery.min.js"></script> -->
    <script type="text/javascript" src="assets/tinymce/tinymce.min.js"></script>
    <script type="text/javascript" src="assets/vendor/bootstrap/js/bootstrap.min.js"></script>
    <script type="text/javascript" src="assets/vendor/jquery-slimscroll/jquery.slimscroll.min.js"></script>
    <script type="text/javascript" src="assets/vendor/jquery.easy-pie-chart/jquery.easypiechart.min.js"></script>
    <script type="text/javascript" src="assets/vendor/chartist/js/chartist.min.js"></script>
    <script type="text/javascript" src="assets/scripts/klorofil-common.js"></script>
    <script src="https:///cdn.datatables.net/1.10.20/js/jquery.dataTables.min.js"></script>
    <script src="https:///cdn.datatables.net/1.10.20/js/dataTables.bootstrap.min.js"></script>
    <script src="https:///cdn.datatables.net/buttons/1.6.1/js/dataTables.buttons.min.js"></script>
    <script src="https:///cdn.datatables.net/buttons/1.6.1/js/buttons.bootstrap.min.js"></script>
    <script src="https:///cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
    <script src="https:///cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
    <script src="https:///cdn.datatables.net/buttons/1.6.1/js/buttons.html5.min.js"></script>
    <script src="https:///cdn.datatables.net/buttons/1.6.1/js/buttons.print.min.js"></script>
    <script src="https:///cdn.datatables.net/buttons/1.6.1/js/buttons.colVis.min.js"></script>
    <script src="https:///cdnjs.cloudflare.com/ajax/libs/jspdf/1.5.3/jspdf.debug.js"></script>
    <script>
    // 	 tinyMCE.init({
    //     //mode : "textareas",
    //     mode : "specific_textareas",
    // editor_selector : "mceEditor",
    // });
        tinymce.init({ selector:'.tinymce',
    // plugins: "code image media print autoresize link autolink lists",
    toolbar: 'undo redo | bold italic | alignleft aligncenter alignright alignjustify | numlist | bullist ',
    verify_html: true,
    // content_css: "assets/css/fonts.css",
    verify_html: false,             
    });
</script>

<script>
$(document).ready(function() {
    $('#datatable').DataTable( {
        // dom: 'Bfrtip',
        // buttons: [
        //     'copy', 'csv', 'excel', 'print'
        // ]
    } );
} );
</script>
<script>
            $(document).ready(function() {
                $('#oid').on('change', function() {
                    var category_id = this.value;
                    $.ajax({
                        url: "fetch_subcat.php",
                        type: "POST",
                        data: {
                            category_id: category_id
                        },
                        cache: false,
                        success: function(result) {
                            $("#oids").html(result);
                        }
                    });
                });
            });
        </script>

</body>

</html>
