<!-- JavaScript Libraries -->
<script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="assetss/lib/wow/wow.min.js"></script>
<script src="assetss/lib/easing/easing.min.js"></script>
<script src="assetss/lib/waypoints/waypoints.min.js"></script>
<script src="assetss/lib/counterup/counterup.min.js"></script>
<script src="assetss/lib/owlcarousel/owl.carousel.min.js"></script>
<script src="assetss/lib/isotope/isotope.pkgd.min.js"></script>
<script src="assetss/lib/lightbox/js/lightbox.min.js"></script>

<!-- Template Javascript -->
<script src="assetss/js/main.js"></script>
<script>
    var reservedYear;

    function formatAMPM() {
        var date = new Date();
        var days = ['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'];
        var getDay = date.getDay();
        var getDate = date.getDate();
        var getYear = date.getFullYear();
        reservedYear = getYear;
        var monthname = date.toLocaleString('default', {
            month: 'long'
        });
        var getDays = days[getDay];
        var hours = date.getHours();
        var minutes = date.getMinutes();
        var seconds = date.getSeconds();
        var ampm = hours >= 12 ? 'PM' : 'AM';
        hours = hours % 12;
        hours = hours ? hours : 12; // the hour '0' should be '12'
        minutes = minutes < 10 ? '0' + minutes : minutes;
        seconds = seconds < 10 ? '0' + seconds : seconds; // ensure seconds are always two digits
        var strTime = hours + ':' + minutes + ':' + seconds + ' ' + ampm;
        var timeToday = `${getDays} - ${monthname} ${getDate}, ${getYear}  ${strTime}`;

        return timeToday;
    }

    function updateClock() {
        $('#realtime-hours').html(formatAMPM());
        $('#realtime-year').html(reservedYear);
    }
    updateClock();
    setInterval(updateClock, 1000);
</script>