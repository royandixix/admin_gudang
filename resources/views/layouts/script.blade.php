    {{-- <script data-navigate-once src="{{ asset('adminlte3/plugins/jquery/jquery.min.js') }}"></script>
    <script data-navigate-once src="{{ asset('adminlte3/plugins/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script data-navigate-once src="{{ asset('adminlte3/dist/js/adminlte.min.js') }}"></script> --}}
    <!-- jQuery -->
    <script data-navigate-once src="{{ asset('adminlte3/plugins/jquery/jquery.min.js') }}"></script>

    <!-- Bootstrap -->
    <script data-navigate-once src="{{ asset('adminlte3/plugins/bootstrap/js/bootstrap.bundle.min.js') }}"></script>

    <!-- AdminLTE -->
    <script data-navigate-once src="{{ asset('adminlte3/dist/js/adminlte.min.js') }}"></script>
    <script src="{{ asset('sweetalert2/dist/sweetalert2.all.min.js') }}"></script>


    <!-- 🔥 Re-init AdminLTE setelah Livewire Navigate -->
    <script data-navigate-once>
        document.addEventListener("livewire:navigated", function() {
            // Reinitialize Treeview (Sidebar dropdown)
            if (typeof $.fn.Treeview !== 'undefined') {
                $('[data-widget="treeview"]').Treeview('init');
            }

            // Aktifkan kembali dropdown bootstrap jika perlu
            $('.dropdown-toggle').dropdown();
        });
    </script>
