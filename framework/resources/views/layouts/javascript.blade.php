@yield('script2')

<!-- jQuery -->
<script src="{{asset('assets/plugins/jquery/jquery.min.js')}}"></script>
<!-- jQuery UI 1.11.4 -->
<script src="{{asset('assets/js/jquery-ui.min.js')}}"></script>
<!-- Resolve conflict in jQuery UI tooltip with Bootstrap tooltip -->
<script>
    $.widget.bridge('uibutton', $.ui.button)
</script>

<!-- Bootstrap 4 -->
<script src="{{asset('assets/plugins/bootstrap/js/bootstrap.bundle.min.js')}}"></script>
<!-- Select2 -->
<script src="{{asset('assets/plugins/select2/select2.full.min.js')}}"></script>
<!-- iCheck 1.0.1 -->
<script src="{{asset('assets/plugins/iCheck/icheck.min.js')}}"></script>
<!-- FastClick -->
<script src="{{asset('assets/plugins/fastclick/fastclick.js')}}"></script>
<!-- DataTables -->
<script src="{{asset('assets/js/cdn/jquery.dataTables.min.js')}}"></script>
<script src="{{asset('assets/plugins/datatables/dataTables.bootstrap4.min.js')}}"></script>
<script type="text/javascript" src="{{ asset('assets/js/cdn/dataTables.buttons.min.js')}}"></script>
<script type="text/javascript" src="{{ asset('assets/js/cdn/buttons.print.min.js')}}"></script>
<!-- confirm alert-->
<script src="{{asset('assets/js/cdn/jquery-confirm.min.js')}}"></script>
<!-- AdminLTE App -->
<script src="{{asset('assets/js/adminlte.js')}}"></script>

<script type="text/javascript">
    $(document).ready(function () {

        $('#data_table1').DataTable({
            dom: 'Bfrtip',
            buttons: [
                {
                    extend: 'print',
                    text: '<i class="fa fa-print"></i> {{__("fleet.print")}}',

                    exportOptions: {
                        columns: ([0, 1, 2, 3, 4, 5, 6, 7, 8]),
                    },
                    customize: function (win) {
                        $(win.document.body)
                            .css('font-size', '10pt')
                            .prepend(
                                '<h3>{{__("fleet.bookings")}}</h3>'
                            );
                        $(win.document.body).find('table')
                            .addClass('table-bordered');

                    }
                }
            ],

            "language": {
                "url": '{{ __("fleet.datatable_lang") }}',
            }
        });

        $('#data_table').DataTable({

            "language": {
                "url": '{{ __("fleet.datatable_lang") }}',
            }
        });
        $('[data-toggle="tooltip"]').tooltip();
    });
</script>

<script type="text/javascript" src="{{ asset('assets/js/pnotify.custom.min.js')}}"></script>
<script src="{{ asset('assets/js/javascript_table.js') }}"></script>
@yield('script')