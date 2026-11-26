<footer class="container-fluid bg-dark text-white pt-5 pb-4 mt-5" data-bs-theme="dark">
  <div class="container text-center text-md-start">
    <div class="row text-center text-md-start">

      <!-- colonna 1 per brand e descrizione -->
      <div class="col-md-4 col-lg-4 col-xl-4 mx-auto mt-3">
        <h5 class="text-uppercase mb-4 fw-bold text-warning">Altrove</h5>
        <p>
          Altrove è una piccola agenzia che costruisce viaggi su misura: poche mete scelte con cura, consigli onesti e qualcuno da chiamare se qualcosa va storto.
        </p>
      </div>

      <!-- Colonna 2 link -->
      <div class="col-md-3 col-lg-2 col-xl-2 mx-auto mt-3">
        <h5 class="text-uppercase mb-4 fw-bold text-warning">Navigazione</h5>
        <p class="mb-2">
          <a href="/" class="text-white text-decoration-none">Home</a>
        </p>
        <p class="mb-2">
          <a href="{{ route('travels.index') }}" class="text-white text-decoration-none">Viaggi disponibili</a>
        </p>
        <p class="mb-2">
          <a class="nav-link text-white" href="{{ route('info') }}">Richiedi un preventivo</a>
        </p>
      </div>

      <!-- Colonna 3 contatti -->
      <div class="col-md-4 col-lg-3 col-xl-3 mx-auto mt-3">
        <h5 class="text-uppercase mb-4 fw-bold text-warning">Contatti</h5>
        <p class="mb-2">
          <i class="bi bi-envelope-fill me-2"></i> ciao@altrove-viaggi.it
        </p>
        <p class="mb-2">
          <i class="bi bi-geo-alt-fill me-2"></i> Torino, Italia
        </p>
      </div>

    </div>

    <hr class="mb-4 mt-4">

    <!-- Bottom Footer: Copyright -->
    <div class="row align-items-center">
      <div class="col-md-12 text-center">
        <p class="mb-0 text-secondary">
          © 2026 <strong class="text-white">Altrove</strong>. Tutti i diritti riservati.
        </p>
      </div>
    </div>
  </div>
</footer>