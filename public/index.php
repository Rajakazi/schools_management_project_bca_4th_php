<h2>📍 Our School Location</h2>
<div id="map" style="height:400px; width:100%;"></div>
<script src="https://maps.googleapis.com/maps/api/js?key=YOUR_API_KEY"></script>
<script>
function initMap() {
  var school = {lat: 27.7172, lng: 85.3240}; // Example: Kathmandu
  var map = new google.maps.Map(document.getElementById('map'), {
    zoom: 15,
    center: school
  });
  var marker = new google.maps.Marker({position: school, map: map});
}
window.onload = initMap;
</script>
