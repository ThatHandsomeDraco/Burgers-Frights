<?php
$scripts = ['app']; // JS global
require  'include/funciones.php';
incluirTemplates('header');

// include 'include/templates/header.php'

?>

  <!-- HERO -->
  <section class="hero">
    <div class="overlay"></div>
    <div class="hero-content">
      <h1>Sabores que espantan</h1>
      <p>Descubre la mejor comida india con ingredientes chinos</p>
      <a href="#menu" class="button">Ver menú</a>
    </div>
  </section>

  <!-- SECCIÓN PLATOS -->
  <section class="menu container" id="menu">
    <h2>Nuestros Platos</h2>

    <div class="cards">

      <div class="card">
        <img src="assets/imagenes/img/image3.png" alt="plato3">
        <div class="card-body">
          <h3>Pastel de mi cumpleaños</h3>
          <p>El año pasado me sobro un poquito, hasta a las cucarachas les encanta.</p>
          <span>$18.000</span>
        </div>
      </div>

      <div class="card">
        <img src="assets/imagenes/img/image4.png" alt="plato4">
        <div class="card-body">
          <h3>Sushi normal</h3>
          <p>Diseñado para el pajarito que le cuenta todo a tu mamá.</p>
          <span>$15.000</span>
        </div>
      </div>

      <div class="card">
        <img src="assets/imagenes/img/image5.png" alt="plato5">
        <div class="card-body">
          <h3>No se lo coman</h3>
          <p>Sigue vivo, solo esta durmiendo.</p>
          <span>$14.000</span>
        </div>
      </div>

    </div>
  </section>
  <!-- GALERÍA -->
  <section class="galeria container" id="galeria">
    <h2>Galería para que te atojes</h2>

    <div class="grid-galeria">
      <img src="assets/imagenes/img/image6.png" alt="plato1">
      <img src="assets/imagenes/img/image7.png" alt="plato1">
      <img src="assets/imagenes/img/image8.png" alt="plato1">
      <img src="assets/imagenes/img/image9.png" alt="plato1">
      <img src="assets/imagenes/img/image10.png" alt="plato1">
      <img src="assets/imagenes/img/image11.png" alt="plato1">
      <img src="assets/imagenes/img/image12.png" alt="plato1">
      <img src="assets/imagenes/img/image13.png" alt="plato1">
      <img src="assets/imagenes/img/image14.png" alt="plato1">
      <img src="assets/imagenes/img/image15.png" alt="plato1">
      <img src="assets/imagenes/img/image16.png" alt="plato1">
      <img src="assets/imagenes/img/image17.png" alt="plato1">

    </div>
  </section>

<?php
include 'include/templates/footer.php'
?>

  
  