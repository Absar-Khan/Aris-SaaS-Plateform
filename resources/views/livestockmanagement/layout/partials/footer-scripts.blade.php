 <!-- ########## END: MAIN PANEL ########## -->
 <script src="{{ asset('livestockdashboard/lib/jquery/jquery.min.js') }}"></script>
 <script src="{{ asset('livestockdashboard/lib/jquery-ui/ui/widgets/datepicker.js') }}"></script>
 <script src="{{ asset('livestockdashboard/lib/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
 <script src="livestockdashboard/lib/perfect-scrollbar/perfect-scrollbar.min.js"></script>
 <script src="livestockdashboard/lib/moment/min/moment.min.js"></script>
 <script src="livestockdashboard/lib/peity/jquery.peity.min.js"></script>
 <script src="livestockdashboard/lib/rickshaw/vendor/d3.min.js"></script>
 <script src="livestockdashboard/lib/rickshaw/vendor/d3.layout.min.js"></script>
 <script src="livestockdashboard/lib/rickshaw/rickshaw.min.js"></script>
 <script src="livestockdashboard/lib/jquery.flot/jquery.flot.js"></script>
 <script src="livestockdashboard/lib/jquery.flot/jquery.flot.resize.js"></script>
 <script src="livestockdashboard/lib/flot-spline/js/jquery.flot.spline.min.js"></script>
 <script src="livestockdashboard/lib/jquery-sparkline/jquery.sparkline.min.js"></script>
 <script src="livestockdashboard/lib/echarts/echarts.min.js"></script>
 <script src="livestockdashboard/lib/select2/js/select2.full.min.js"></script>
 <script src="http://maps.google.com/maps/api/js?key=AIzaSyAq8o5-8Y5pudbJMJtDFzb8aHiWJufa5fg"></script>
 <script src="livestockdashboard/lib/gmaps/gmaps.min.js"></script>
 <script src="livestockdashboard/js/bracket.js"></script>
 <script src="livestockdashboard/js/map.shiftworker.js"></script>
 <script src="livestockdashboard/js/ResizeSensor.js"></script>
 <script src="livestockdashboard/js/dashboard.js"></script>
 {{-- Script of Data Table --}}
 <script src="https://code.jquery.com/jquery-3.7.1.slim.min.js"
     integrity="sha256-kmHvs0B+OpCW5GVHUNjv9rOmY0IvSIRcf7zGUDTDQM8=" crossorigin="anonymous"></script>
 <script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.js"></script>
 <script>
     $(function() {
         'use strict'
         $(window).resize(function() {
             minimizeMenu();
         });

         minimizeMenu();

         function minimizeMenu() {
             if (window.matchMedia('(min-width: 992px)').matches && window.matchMedia('(max-width: 1299px)')
                 .matches) {
                 // show only the icons and hide left menu label by default
                 $('.menu-item-label,.menu-item-arrow').addClass('op-lg-0-force d-lg-none');
                 $('body').addClass('collapsed-menu');
                 $('.show-sub + .br-menu-sub').slideUp();
             } else if (window.matchMedia('(min-width: 1300px)').matches && !$('body').hasClass(
                 'collapsed-menu')) {
                 $('.menu-item-label,.menu-item-arrow').removeClass('op-lg-0-force d-lg-none');
                 $('body').removeClass('collapsed-menu');
                 $('.show-sub + .br-menu-sub').slideDown();
             }
         }
     });

 </script>
 <script>
     let table = new DataTable('#myTable');
 </script>
