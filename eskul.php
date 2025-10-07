<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <title>Ekstrakurikuler Sekolah</title>
</head>
<body>
    <?php
    include 'compoment/navbar.php'
    ?>
      <div class="col text-center mt-5 pb-5">
        <h1>EKSTRAKURIKULER</h1>
      </div>
        <div class="container">
            <?php
            $eskul = [
                ["img"=>"https://smkn4tsm-frida.vercel.app/_nuxt/pks.Dq5fCjv5.png", "nama"=>"PKS"],
                ["img"=>"https://smkn4tsm-frida.vercel.app/_nuxt/paskibra.CUSrUT02.png", "nama"=>"PASKIBRA"],
                ["img"=>"https://smkn4tsm-frida.vercel.app/_nuxt/pramuka._o46wF_H.png", "nama"=>"PRAMUKA"],
                ["img"=>"https://smkn4tsm-frida.vercel.app/_nuxt/plh.CiRRajfk.png", "nama"=>"PLH"],
                ["img"=>"https://smkn4tsm-frida.vercel.app/_nuxt/pmr.DcEPzLrL.png", "nama"=>"PMR"],
                ["img"=>"https://smkn4tsm-frida.vercel.app/_nuxt/pd.BOb73STp.jpg", "nama"=>"Perisai Diri"],
                ["img"=>"https://smkn4tsm-frida.vercel.app/_nuxt/irma.DWG1-rKq.png", "nama"=>"Irma"],
                ["img"=>"https://smkn4tsm-frida.vercel.app/_nuxt/volly.Cc0VXRG-.jpeg", "nama"=>"Voli"],
            ];
            $chunk = array_chunk($eskul, 4);
            foreach($chunk as $row) {
            ?>
            <div class="d-flex flex-row justify-content-center gap-3 flex-wrap mb-5 my-5">
                <?php foreach($row as $item) { ?>
                <div class="card shadow text-center" style="width: 16rem; min-height: 270px;">
                    <img src="<?= $item['img'] ?>" class="card-img-top object-fit-contain mt-3" alt="..." style="height:150px; width:120px; margin:auto;">
                    <div class="card-body">
                        <h5 class="card-title"><?= $item['nama'] ?></h5>
                    </div>
                </div>
                <?php } ?>
            </div>
            <?php } ?>
        </div>
    <?php
    include 'compoment/footer.php'
    ?>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>
</html>