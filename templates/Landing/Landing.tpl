{* One-Page Landing for EasyFramework *}
<section class="py-5 text-center">
  <div class="container">
    <h1 class="display-5 fw-bold mb-3"><i class="fa-solid fa-bolt"></i> EasyFramework</h1>
    <p class="lead text-muted mx-auto" style="max-width: 760px;">
      A lightweight, modular PHP 8.4 framework with Smarty 5.6 templating and MySQL 8.0 (PDO).
      Clean routing, simple controllers, Bootstrap 5 UI, and batteries included.
    </p>
    <div class="mt-4">
      <a class="btn btn-primary btn-lg me-2" href="https://github.com/hunnomad/EasyFramework" target="_blank">
        <i class="fa-brands fa-github me-1"></i> View on GitHub
      </a>
      <a class="btn btn-outline-light btn-lg" href="/map/">
        <i class="fa-solid fa-map me-1"></i> Live Demo (Map)
      </a>
    </div>
  </div>
</section>

<section class="py-5 border-top">
  <div class="container">
    <div class="row g-4 text-center">
      <div class="col-md-4">
        <i class="fa-solid fa-layer-group fa-3x mb-3 text-info"></i>
        <h3 class="h5">Modular Architecture</h3>
        <p class="text-muted">Clean separation of <em>app/controllers</em>, <em>templates</em>, and <em>public</em> assets. Easy to navigate and extend.</p>
      </div>
      <div class="col-md-4">
        <i class="fa-solid fa-gears fa-3x mb-3 text-info"></i>
        <h3 class="h5">Modern Stack</h3>
        <p class="text-muted">PHP 8.4, Smarty 5.6, PDO, .env config, Composer autoload, Bootstrap 5, Font Awesome.</p>
      </div>
      <div class="col-md-4">
        <i class="fa-solid fa-rocket fa-3x mb-3 text-info"></i>
        <h3 class="h5">Dev-Ready</h3>
        <p class="text-muted">Starter router, example controllers, Leaflet+OSM demo, and readable templates to kick off quickly.</p>
      </div>
    </div>
  </div>
</section>

<section class="py-5 border-top">
  <div class="container">
    <div class="row align-items-center g-4">
      <div class="col-lg-6 order-lg-2">
        <img src="/assets/images/easyframework-hero.png" alt="EasyFramework Hero" class="img-fluid rounded-4 shadow">
      </div>
      <div class="col-lg-6">
        <h2 class="h3 mb-3">What you get out of the box</h2>
        <ul class="list-group list-group-flush text-start">
          <li class="list-group-item"><i class="fa-solid fa-check text-success me-2"></i> Front controller + clean URL routing</li>
          <li class="list-group-item"><i class="fa-solid fa-check text-success me-2"></i> Controller → Template flow (layout + content)</li>
          <li class="list-group-item"><i class="fa-solid fa-check text-success me-2"></i> PDO MySQL connection via <code>.env</code></li>
          <li class="list-group-item"><i class="fa-solid fa-check text-success me-2"></i> Bootstrap 5 + Font Awesome skeleton</li>
          <li class="list-group-item"><i class="fa-solid fa-check text-success me-2"></i> Leaflet + OpenStreetMap sample page</li>
        </ul>
        <div class="mt-3">
          <a href="https://github.com/hunnomad/easyFramework#readme" target="_blank" class="btn btn-outline-primary">
            <i class="fa-solid fa-book me-1"></i> Read the Docs
          </a>
        </div>
      </div>
    </div>
  </div>
</section>

<section class="py-5 border-top">
  <div class="container">
    <h2 class="h4 mb-3 text-center">Quick start</h2>
    <ol class="text-start mx-auto" style="max-width: 780px;">
      <li>Clone the repository and run <code>composer install</code>.</li>
      <li>Copy <code>.env.example</code> to <code>.env</code> and set your DB credentials.</li>
      <li>Point your web server’s document root to <code>/public</code>.</li>
      <li>Open <code>/</code> (this page) or <code>/map/</code> for the demo.</li>
    </ol>
    <p class="text-center text-muted mt-3">That’s it. You’re ready to build.</p>
  </div>
</section>
