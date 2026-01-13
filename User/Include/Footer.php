<script charset="utf-8" src="assets/js/common.js"></script>
<script charset="utf-8" src="assets/js/rolldate.js"></script>
<script charset="utf-8" src="assets/js/dialog.min.js"></script>
<script charset="utf-8" src="assets/js/jquery-2.1.1.min.js"></script>
<script charset="utf-8" src="assets/js/jquery.cookie.min.js"></script>
<script charset="utf-8" src="assets/js/jquery.qrcode.min.js"></script>
<script src="custom.js"></script>
<script src="assets/js/layui.js"></script>

<script src="assets\js\jquery-3.5.1.js"></script>
<script src="assets/js/jquery.dataTables.min.js"></script>
<script src="assets\js\dataTables.bootstrap4.min.js"></script>
<script type="text/javascript">
    let table = new DataTable('#basicTable', {
        // options
    });
    let table1 = new DataTable('#basicTable1', {
        // options
    });
</script>
<script>
    // Hide preloader when page loads with a delay
    window.addEventListener('load', function () {
        const preloader = document.getElementById('preloader');

        // Delay in milliseconds (3000ms = 3 seconds)
        setTimeout(() => {
            preloader.classList.add('hide');

            // Show main content after preloader hides
            document.getElementById('content').style.display = 'block';
        }, 1000);
    });
</script>