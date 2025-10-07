<div class="sticky-top shadow-lg mb-5 bg-body-tertiary rounded">
<nav class="navbar navbar-expand-lg text-light bg-success">
  <div class="container-fluid">
    <img  width="50" src="https://smkn4tsm-frida.vercel.app/_nuxt/LOGO-SMK4.Ba-Cc_BE.png" alt="">
    <h4 class="text-dark">SMK NEGERI 4 TASIKMLAYA</h4>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="ms-auto my-3">
    <div class="collapse navbar-collapse" id="navbarSupportedContent">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
          <?php
          $menu = [
            ['label' => 'BERANDA', 'href' => 'index.php'],
            ['label' => 'PROFIL SEKOLAH', 'href' => 'profil.php'],
            ['label' => 'EKSTRAKURIKULER', 'href' => 'eskul.php'],
            ['label' => 'GALERI', 'href' => 'galeri.php'],
          ];
          foreach ($menu as $item) {
          ?>
          <li class="nav-item">
            <a class="nav-link active" aria-current="page" href="<?= $item['href'] ?>"><?= $item['label'] ?></a>
          </li>
          <?php } ?>
      </ul>
    </div>
    </div>
  </div>
</nav>
</div>