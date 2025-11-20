<?php
// ===============================================
// File: views/landing/home.php
// Tampilan Home menampilkan daftar Gaji
// ===============================================

// Query ambil 12 gaji terbaru
$query = "
    SELECT 
        idgaji, namagaji, nominalgaji
    FROM gaji
    ORDER BY idgaji DESC
    LIMIT 12
";

$gaji = $koneksi->query($query);

// Include Hero Section
$heroFile = PAGES_PATH . 'landing/hero.php';
if (file_exists($heroFile)) {
    include_once $heroFile;
}
?>

<div class="container-fluid my-4 px-4">
  <div class="row justify-content-center">

    <!-- KONTEN UTAMA -->
    <div class="col-lg-10">

      <h3 class="mb-4 border-bottom pb-2">Daftar Jenis Gaji</h3>

      <?php if ($gaji && $gaji->num_rows > 0): ?>
        <?php while ($g = $gaji->fetch_assoc()): ?>

          <div class="card mb-3 shadow-sm">
            <div class="row g-0 align-items-center">

              <!-- FOTO (gunakan placeholder karena tabel gaji tidak punya foto) -->
              <div class="col-md-3">
                <img src="<?= $base_url . 'assets/dist/img/placeholder.png'; ?>"
                     class="img-fluid rounded-start"
                     alt="Gaji">
              </div>

              <!-- KETERANGAN -->
              <div class="col-md-9">
                <div class="card-body">

                  <h5 class="card-title mb-1">
                    <?= htmlspecialchars($g['namagaji']); ?>
                  </h5>

                  <p class="text-muted small mb-2">
                    Nominal Gaji:
                    <strong>Rp <?= number_format($g['nominalgaji'], 0, ',', '.'); ?></strong>
                  </p>

                  <a href="<?= $base_url . '?hal=detailgaji&id=' . $g['idgaji']; ?>" 
                     class="btn btn-sm btn-success">
                     Lihat Detail
                  </a>

                </div>
              </div>

            </div>
          </div>

        <?php endwhile; ?>
      <?php else: ?>
        <p class="text-muted">Belum ada data gaji.</p>
      <?php endif; ?>
    </div>

    <!-- SIDEBAR KANAN -->
    <div class="col-lg-2">
      <?php 
      $sidebarFile = PAGES_PATH . 'landing/sidebar-right.php';
      if (file_exists($sidebarFile)) {
          include_once $sidebarFile;
      } else {
          echo '<div class="text-muted small">Sidebar kanan belum tersedia.</div>';
      }
      ?>
    </div>

  </div>
</div>
