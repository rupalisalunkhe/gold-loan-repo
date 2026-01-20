<script src="{{ asset('assets/libs/@popperjs/core/umd/popper.min.js') }}"></script>
<!-- Bootstrap JS -->
<script src="{{ asset('assets/libs/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
<!-- Defaultmenu JS -->
<script src="{{ asset('assets/js/defaultmenu.min.js') }}"></script>
<!-- Node Waves JS-->
<script src="{{ asset('assets/libs/node-waves/waves.min.js') }}"></script>
<!-- Sticky JS -->
<script src="{{ asset('assets/js/sticky.js') }}"></script>
<!-- Simplebar JS -->
<script src="{{ asset('assets/libs/simplebar/simplebar.min.js') }}"></script>
<script src="{{ asset('assets/js/simplebar.js') }}"></script>
<!-- Color Picker JS -->
<script src="{{ asset('assets/libs/@simonwep/pickr/pickr.es5.min.js') }}"></script>
<!-- JSVector Maps JS -->
<script src="{{ asset('assets/libs/jsvectormap/js/jsvectormap.min.js') }}"></script>
<!-- JSVector Maps MapsJS -->
<script src="{{ asset('assets/libs/jsvectormap/maps/world-merc.js') }}"></script>
<!-- Date & Time Picker JS -->
<script src="{{ asset('assets/libs/flatpickr/flatpickr.min.js') }}"></script>
<!-- Chartjs Chart JS -->
<script src="{{ asset('assets/libs/chart.js/chart.min.js') }}"></script>
<!-- Jquery Cdn -->
<script src="https://code.jquery.com/jquery-3.6.1.min.js" integrity="sha256-o88AwQnZB+VDvE9tvIXrMQaPlFFSUTR+nldQm1LuPXQ=" crossorigin="anonymous"></script>
<!-- Select2 Cdn -->
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
	$(document).ready(function() {
		$('.select2').select2({
			placeholder: "Search customer by name, mobile or Aadhaar",
			allowClear: true
		});
	});
</script>
<!-- CRM-Dashboard -->
<!-- <script src="{{ asset('assets/js/dashboard.js') }}"></script> -->
<!-- Custom JS -->
<!-- <script src="{{ asset('assets/js/custom.js') }}"></script> -->
<script src="{{ asset('assets/js/internal-main.js') }}"></script>
<!-- Custom-Switcher JS -->
<!-- <script src="{{ asset('assets/js/custom-switcher.min.js') }}"></script> -->
<script type="text/javascript" src="https://cdn.jsdelivr.net/momentjs/latest/moment.min.js"></script>
<script src="https://cdn.jsdelivr.net/bootstrap.daterangepicker/2/daterangepicker.js"></script>
<script src="{{ asset('assets/js/validation.js') }}"></script>
<!-- Toast JS -->
<script src="{{ asset('assets/js/Toasts.js') }}"></script>
<script>
	var baseUrl = "{{ url('/') }}/";
	$(document).ready(function() {
		dateRangeFunction = function() {
			$('.date_filter_form').submit();
		}
	});
</script>


<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>

<!-- DataTables JS -->
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap4.min.js"></script>