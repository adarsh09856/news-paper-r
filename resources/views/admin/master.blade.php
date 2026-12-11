<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    @php
    $settings = settings();
    @endphp
    <meta charset="{{ config('app.charset') }}">
    <meta name="viewport" content="{{ __('width=device-width, initial-scale=1') }}">
    <!-- favicon -->
    <link rel="icon" href="{{ asset($settings->favicon) }}">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ optional($settings)->title ?: 'Gyalchi Sarshog • རྒྱལ་སྤྱི་གསར་ཤོག།' }}</title>
    <!-- Google Font: Source Sans Pro -->
    <link rel="stylesheet" href="{{ asset('public/admin/fonts/google-font-sans-pro.css') }}">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="{{ asset('public/admin/plugins/fontawesome-free/css/all.min.css') }}">
    <!-- Ionicons 2.0.1 -->
    <link rel="stylesheet" href="{{ asset('public/admin/fonts/docs/css/ionicons.min.css') }}">
    <!-- Tempusdominus Bootstrap 4 -->
    <link rel="stylesheet" href="{{ asset('public/admin/plugins/tempusdominus-bootstrap-4/css/tempusdominus-bootstrap-4.min.css') }}">
    <!-- iCheck -->
    <link rel="stylesheet" href="{{ asset('public/admin/plugins/icheck-bootstrap/icheck-bootstrap.min.css') }}">
    {{-- JQVMap CSS removed to eliminate SVG dimension console error --}}
    <!-- Theme style -->
    <link rel="stylesheet" href="{{ asset('public/admin/dist/css/adminlte.min.css') }}">
    <!-- overlayScrollbars -->
    <link rel="stylesheet" href="{{ asset('public/admin/plugins/overlayScrollbars/css/OverlayScrollbars.min.css') }}">
    <!-- Daterange picker -->
    <link rel="stylesheet" href="{{ asset('public/admin/plugins/daterangepicker/daterangepicker.css') }}">
    <!-- summernote -->
    <link rel="stylesheet" href="{{ asset('public/admin/plugins/summernote/summernote-bs4.min.css') }}">
    <!-- maan-custom css 1.0.0 -->
    <link rel="stylesheet" href="{{ asset('public/admin/css/maan-custom.css') }}">
    <!-- toastr -->
    <link rel="stylesheet" href="{{ asset('public/admin/plugins/toastr/toastr.css') }}">
    <!-- toastr -->
    <!-- Google Font: Fraunces, Inter & Noto Serif Tibetan -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:wght@700;900&family=Inter:wght@400;500;600;700;800&family=Noto+Serif+Tibetan:wght@600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('public/admin/css/druk-admin-glass.css') }}?v=20261209b">
</head>
<body class="hold-transition sidebar-mini layout-fixed druk-admin-body">
<div class="wrapper">

    {{-- Instant render without blocking preloader --}}

    <!-- Navbar -->
@include('admin.layouts.header')
<!-- /.navbar -->

    <!-- Main Sidebar Container -->
@include('admin.layouts.sidebar')

<!-- Content Wrapper. Contains page content -->
    <!-- CSS. Contains page content -->

@yield('css_content')

<!-- Main. Contains page content -->
@yield('main_content')

<!-- /.content-wrapper -->
@include('admin.layouts.footer')

<!-- Control Sidebar -->
    <aside class="control-sidebar control-sidebar-dark">
        <!-- Control sidebar content goes here -->
    </aside>
    <!-- /.control-sidebar -->
</div>
<!-- ./wrapper -->

<!-- jQuery -->

<script src="{{ asset('public/admin/plugins/jquery/jquery.min.js') }}"></script>
<!-- jQuery UI 1.11.4 -->
<script src="{{ asset('public/admin/plugins/jquery-ui/jquery-ui.min.js') }}"></script>
<!-- Resolve conflict in jQuery UI tooltip with Bootstrap tooltip -->

<script>
    $.widget.bridge('uibutton', $.ui.button)
</script>
<!-- Bootstrap 4 -->
<script src="{{ asset('public/admin/plugins/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
@if(\Route::current()->getName() == 'admin.subscriber' ||Route::current()->getName() == 'admin.contact')
    <!-- DataTables  & Plugins -->
    <link rel="stylesheet" href="{{ asset('public/admin/plugins/datatables-bs4/css/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" href="{{ asset('public/admin/plugins/datatables-responsive/css/responsive.bootstrap4.min.css') }}">
    <link rel="stylesheet" href="{{ asset('public/admin/plugins/datatables-buttons/css/buttons.bootstrap4.min.css') }}">
    <script src="{{ asset('public/admin/plugins/datatables/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('public/admin/plugins/datatables-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
    <script src="{{ asset('public/admin/plugins/datatables-responsive/js/dataTables.responsive.min.js') }}"></script>
    <script src="{{ asset('public/admin/plugins/datatables-responsive/js/responsive.bootstrap4.min.js') }}"></script>
    <script src="{{ asset('public/admin/plugins/datatables-buttons/js/dataTables.buttons.min.js') }}"></script>
    <script src="{{ asset('public/admin/plugins/datatables-buttons/js/buttons.bootstrap4.min.js') }}"></script>
    <script src="{{ asset('public/admin/plugins/jszip/jszip.min.js') }}"></script>
    <script src="{{ asset('public/admin/plugins/pdfmake/pdfmake.min.js') }}"></script>
    <script src="{{ asset('public/admin/plugins/pdfmake/vfs_fonts.js') }}"></script>
    <script src="{{ asset('public/admin/plugins/datatables-buttons/js/buttons.html5.min.js') }}"></script>
    <script src="{{ asset('public/admin/plugins/datatables-buttons/js/buttons.print.min.js') }}"></script>
    <script src="{{ asset('public/admin/plugins/datatables-buttons/js/buttons.colVis.min.js') }}"></script>
    <script>
        $(function () {
            $("#example1").DataTable({
                "responsive": true, "lengthChange": false, "autoWidth": false,
                /*"buttons": ["copy", "csv", "excel", "pdf", "print", "colvis"]*/
                "buttons": ["csv"]
            }).buttons().container().appendTo('#example1_wrapper .col-md-6:eq(0)');
            $('#example2').DataTable({
                "paging": true,
                "lengthChange": false,
                "searching": false,
                "ordering": true,
                "info": true,
                "autoWidth": false,
                "responsive": true,
            });
        });
    </script>
    @endif
<!-- ChartJS -->
<script src="{{ asset('public/admin/plugins/chart.js/Chart.min.js') }}"></script>


<!-- jQuery Knob Chart -->
<script src="{{ asset('public/admin/plugins/jquery-knob/jquery.knob.min.js') }}"></script>
<!-- daterangepicker -->
<script src="{{ asset('public/admin/plugins/moment/moment.min.js') }}"></script>
<script src="{{ asset('public/admin/plugins/daterangepicker/daterangepicker.js') }}"></script>
<!-- Tempusdominus Bootstrap 4 -->
<script src="{{ asset('public/admin/plugins/tempusdominus-bootstrap-4/js/tempusdominus-bootstrap-4.min.js') }}"></script>
<!-- Summernote -->
<script src="{{ asset('public/admin/plugins/summernote/summernote-bs4.min.js') }}"></script>
<!-- overlayScrollbars -->
<script src="{{ asset('public/admin/plugins/overlayScrollbars/js/jquery.overlayScrollbars.min.js') }}"></script>
<!-- AdminLTE App -->
<script src="{{ asset('public/admin/dist/js/adminlte.js') }}"></script>
<script>
    $(function () {
        var $sb = $('.main-sidebar .sidebar');
        if ($sb.length && typeof $sb.overlayScrollbars === 'function') {
            var inst = $sb.overlayScrollbars();
            if (inst && typeof inst.destroy === 'function') {
                inst.destroy();
            }
        }
    });
</script>
<!-- Druk Gi Khabar Executive Console Charts use bundled Chart.min.js -->
@if(\Route::current()->getName() != 'admin.dashboard')
    <audio id="myAudio">

        <source src="{{ asset('public/audio/notification_up.mp3') }}" type="audio/mp3">
    </audio>
    <link rel="stylesheet" href="{{ asset('public/admin/plugins/sweetalert2/animate.min.css') }}"/>
    <script src="{{ asset('public/admin/plugins/sweetalert2/sweetalert2.all.min.js') }}" type="text/javascript"></script>
    <link rel="stylesheet" href="{{ asset('public/admin/plugins/sweetalert2/sweetalert2.min.css') }}">
    <script src="{{ asset('public/admin/js/custom-sweetalert2.js') }}" type="text/javascript"></script>

@endif

    <script src="{{ asset('public/admin/js/custom-ajax.js') }}" type="text/javascript"></script>
{{-- Custom Js--}}
<script src="{{ asset('public/admin/js/maan-custom.js') }}"></script>

<!-- Select2 -->
<link rel="stylesheet" href="{{ asset('public/admin/plugins/select2/css/select2.min.css') }}">
<link rel="stylesheet" href="{{ asset('public/admin/plugins/select2-bootstrap4-theme/select2-bootstrap4.min.css') }}">
<script src="{{ asset('public/admin/plugins/select2/js/select2.full.min.js') }}"></script>
<!-- toastr -->
<script src="{{ asset('public/admin/plugins/toastr/toastr.min.js') }} "></script>


<script>
    $(function () {
        // Summernote
        $('#summernote').summernote();
    })
</script>
<script>

    $(function () {
        //Initialize Select2 Elements
        $('.select2').select2();

        //Initialize Select2 Elements
        $('.select2bs4').select2({
            theme: 'bootstrap4'
        });
        //Date picker
        $('#reservationdate').datetimepicker({
            format: 'L'
        });

        $("input[data-bootstrap-switch]").each(function(){
            $(this).bootstrapSwitch('state', $(this).prop('checked'));
        })

    })
</script>
<script type="text/javascript">

    var message = "{{session('message')}}";
    if (message!='') {

        if (message=='Inserted'){
            onSubmitInsert()
        }else if( message=='Updated'){
            onSubmitUpdate()
        }else if( message=='Generated'){
            onSubmitGenerate()

        }
    }
    function onSubmitGenerate(){
        Swal.fire({
            position: 'top-center',
            icon: 'success',
            title: 'Data Generated successfully!',
            showConfirmButton: false,
            timer: 1500,
            onOpen: function() {
                var maanlms = document.getElementById("myAudio");
                maanlms.play();
            }
        })
    }

</script>

@yield('js_content')

</body>
</html>
