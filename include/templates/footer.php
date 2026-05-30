<!-- FOOTER -->
  <footer class="footer">
    <div class="container footer-content">

      <div>
        <h3>Burgers & Frights</h3>
        <p>Comida casera con sabor auténtico en el mal sentido.</p>
      </div>

      <div>
        <h4>Enlaces</h4>
        <a href="index.php">Inicio</a>
        <a href="index.php#menu">Menú delicioso</a>
        <a href="index.php#galeria">Galeria sabrosona</a>
        <a href="contacto.php">Contacto</a>
      </div>

      <div>
        <h4>Contacto</h4>
        <p>📍 Medellín, Colombia</p>
        <p>📞 +57 300 000 0000</p>
      </div>

    </div>

    <div class="footer-bottom">
      <p>© <?php echo date('Y')?> Burgers & Frights - Todos los derechos reservados</p>
    </div>
  </footer>

  <?php if(isset($scripts) && is_array($scripts)): ?>
    <?php foreach($scripts as $script): ?>
        <script src="<?php echo BASE_URL . "assets/js/$script.js"; ?>"></script>
    <?php endforeach; ?>
<?php endif; ?>

</body>
</html>

