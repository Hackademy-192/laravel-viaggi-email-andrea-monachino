<nav class="navbar navbar-expand-lg bg-transparent navbar-dark fixed-top py-3">
  <div class="container-fluid">
    <a class="navbar-brand text-warning fs-1 fw-bold" href="/">Al<span class="logo">tro</span>ve</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavAltMarkup" aria-controls="navbarNavAltMarkup" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse justify-content-center" id="navbarNavAltMarkup">
      <div class="navbar-nav gap-3 fs-5">
        <a class="nav-link px-3" aria-current="page" href="/">Home</a>
        <a class="nav-link px-3" href="{{ route('travels.index') }}">Viaggi disponibili</a>
        <a class="nav-link px-3" href="{{ route('info') }}">Richiedi un preventivo</a>
      </div>
    </div>
  </div>
</nav>