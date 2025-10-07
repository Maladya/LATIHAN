<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <title>Galeri Sekolah</title>
</head>
<body>
    <?php
    include 'compoment/navbar.php'
    ?>
    <div class="container">
    <div class="col text-center mt-5 pb-5">
        <h1>GALERI</h1>
        </div>
    <?php
    $galeri = [
        ["img"=>"https://lsptop.co.id/wp-content/uploads/2022/01/SMKN-4-TASIKMALAYA.jpg", "judul"=>"Gedung Utama"],
        ["img"=>"https://www.smkn4-tsm.sch.id/images/sarpras/prasarana/large/11/tp1.jpg", "judul"=>"Lab Komputer"],
        ["img"=>"https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTXJ8EOjzyKNCy4C9YgL9k9Gb_LgDek-J4-QQ&s", "judul"=>"Lapangan"],
        ["img"=>"https://www.smkn4-tsm.sch.id/images/sarpras/prasarana/small/58/main.jpg", "judul"=>"Ruang PPLG"],
        ["img"=>"https://smkn4tsm-frida.vercel.app/_nuxt/tjkt.XeO8V4_I.png", "judul"=>"Ruang TJKT"],
        ["img"=>"https://smkn4tsm-frida.vercel.app/_nuxt/tbsm.5YZNeyvV.png", "judul"=>"Ruang TBSM"],
        ["img"=>"https://smkn4tsm-frida.vercel.app/_nuxt/dkv.Btdc-HP2.png", "judul"=>"Ruang DKV"],
        ["img"=>"https://smkn4tsm-frida.vercel.app/_nuxt/toi.BFD6ZBmB.png", "judul"=>"Ruang TOI"],
        ["img"=>"https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSY8cMC8umHQctANOds6PUmrG9MieCldoo3pg&s", "judul"=>"Job Fair"],
        ["img"=>"https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTU1oyhdl332_dlmCnq-o8cecFSF6vPU9-IVA&s", "judul"=>"Upacara"],
        ["img"=>"https://www.smkn4-tsm.sch.id/images/sarpras/prasarana/large/12/main.jpg", "judul"=>"Masjid"],
        ["img"=>"https://asset.kompas.com/crops/HVv0q6xGbJDFT4SQXXEb3VWoWDg=/0x0:0x0/1200x800/data/photo/2024/07/24/66a07447032c2.jpg", "judul"=>"SRL"],
    ];
    $chunk = array_chunk($galeri, 3);
    foreach($chunk as $row) {
    ?>
    <div class="row justify-content-center mb-4">
        <?php foreach($row as $item) { ?>
        <div class="col-md-4 mb-3">
            <div class="card shadow" style="width: 100%; min-height: 300px;">
                <img src="<?= $item['img'] ?>" class="card-img-top object-fit-cover" alt="<?= $item['judul'] ?>" style="height: 200px; width: 100%;">
                <div class="card-body text-center">
                    <h5 class="card-title"><?= $item['judul'] ?></h5>
                </div>
            </div>
        </div>
        <?php } ?>
    </div>
    <?php } ?>
</div>
</div>
    <?php
    include 'compoment/footer.php'
    ?>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>
</html>