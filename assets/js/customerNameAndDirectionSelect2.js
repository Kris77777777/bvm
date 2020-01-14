
$(document).ready(function () {
    $('#selectjs').select2({
        tags: true,
        placeholder: 'Select Direction'
    });

    lat.on('input', function (e) {
        setLatLng();
    });

    lng.on('input', function (e) {
        setLatLng();
    });
    $('#customer_id').select2({
        tags: true
    });
});