<?php
require '../../config/auth.php';

include '../../includes/header.php';
include '../../includes/sidebar_user.php';
?>

<!-- Leaflet -->
<link rel="stylesheet"
href="https://unpkg.com/leaflet/dist/leaflet.css"/>

<div class="main-content">

<div class="row g-4">

<!-- FORM -->

<div class="col-lg-7">

<div class="card-modern">

<h2 class="mb-1">
Buat Laporan
</h2>

<p class="text-muted mb-4">
Kelola laporan fasilitas umum secara cepat dan transparan
</p>

<form action="store.php"
method="POST"
enctype="multipart/form-data">

<!-- KATEGORI -->

<div class="mb-3">

<label class="form-label">
Kategori
</label>

<select name="kategori"
class="form-select"
required>

<option value="">
Pilih kategori
</option>

<option>Jalan Rusak</option>
<option>Trotoar Rusak</option>
<option>Bangku Taman</option>
<option>Drainase</option>
<option>Halte</option>
<option>Lampu Jalan</option>
<option>Rambu</option>

</select>

</div>

<!-- JUDUL -->

<div class="mb-3">

<label class="form-label">
Judul Laporan
</label>

<input type="text"
name="judul"
class="form-control"
required>

</div>

<!-- DESKRIPSI -->

<div class="mb-3">

<label class="form-label">
Deskripsi
</label>

<textarea
name="deskripsi"
class="form-control"
rows="5"></textarea>

</div>

<!-- FOTO -->

<div class="mb-3">

<label class="form-label">
Foto Kerusakan
</label>

<input type="file"
name="images[]"
multiple
class="form-control"
id="images">

<small class="text-muted">
Format JPG, PNG, WebP.
</small>

</div>

<!-- PREVIEW -->

<div id="preview" class="mb-4"></div>

<!-- KOORDINAT -->

<div class="row">

<div class="col-md-6">

<label class="form-label">
Latitude
</label>

<input type="text"
name="latitude"
id="latitude"
class="form-control"
readonly>

</div>

<div class="col-md-6">

<label class="form-label">
Longitude
</label>

<input type="text"
name="longitude"
id="longitude"
class="form-control"
readonly>

</div>

</div>

<div class="alert alert-info mt-4">

<i class="bi bi-info-circle"></i>

Lokasi laporan akan diambil otomatis dari GPS perangkat Anda.

</div>

<!-- BUTTON -->

<div class="d-flex gap-3">

<button type="button"
class="btn btn-outline-primary"
onclick="getLocation()">

<i class="bi bi-geo-alt"></i>
Ambil Ulang Lokasi

</button>

<button class="btn btn-primary">

<i class="bi bi-send"></i>
Kirim Laporan

</button>

</div>

</form>

</div>

</div>

<!-- MAP -->

<div class="col-lg-5">

<div class="card-modern">

<h5 class="mb-3">
Lokasi GPS
</h5>

<p class="text-muted">
Marker akan muncul setelah GPS berhasil diambil.
</p>

<div id="map"></div>

</div>

</div>

</div>

</div>

<style>

#map{
height:500px;
border-radius:20px;
overflow:hidden;
margin-top:10px;
}

#preview img{
width:120px;
height:120px;
object-fit:cover;
border-radius:16px;
margin:5px;
box-shadow:0 5px 15px rgba(0,0,0,0.1);
}

</style>

<!-- LEAFLET -->
<script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>

<script>

/* MAP */

var map = L.map('map').setView([-6.7,108.5], 13);

L.tileLayer(
'https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png',
{
maxZoom:19
}
).addTo(map);

var marker;

/* GPS */

function getLocation(){

navigator.geolocation.getCurrentPosition((pos)=>{

let lat = pos.coords.latitude;
let lng = pos.coords.longitude;

document.getElementById('latitude').value = lat;
document.getElementById('longitude').value = lng;

map.setView([lat,lng],15);

if(marker){
map.removeLayer(marker);
}

marker = L.marker([lat,lng])
.addTo(map)
.bindPopup("Lokasi laporan otomatis")
.openPopup();

});

}

getLocation();

/* PREVIEW FOTO */

document.getElementById('images')
.addEventListener('change',function(){

let preview =
document.getElementById('preview');

preview.innerHTML = "";

Array.from(this.files).forEach(file => {

let reader = new FileReader();

reader.onload = (e)=>{

preview.innerHTML += `
<img src="${e.target.result}">
`;

}

reader.readAsDataURL(file);

});

});

</script>

<?php include '../../includes/footer.php'; ?>