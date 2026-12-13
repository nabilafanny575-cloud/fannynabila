<?php
require_once __DIR__.'/koneksi.php';
if (isset($_GET['tambah'])) {
    $id=filter_input(INPUT_GET,'tambah',FILTER_VALIDATE_INT); $jumlah=max(1,(int)($_GET['jumlah']??1));
    if (!$id) { flash('Produk tidak valid.','danger'); header('Location: index.php'); exit; }
    $stmt=$koneksi->prepare('SELECT nama_produk, stok FROM produk WHERE id_produk=?'); $stmt->bind_param('i',$id); $stmt->execute(); $p=$stmt->get_result()->fetch_assoc();
    if (!$p) flash('Produk tidak ditemukan.','danger');
    elseif ((int)$p['stok']<1) flash('Stok produk sedang habis.','warning');
    else { $lama=(int)($_SESSION['keranjang'][$id]??0); $_SESSION['keranjang'][$id]=min((int)$p['stok'],$lama+$jumlah); flash('Produk berhasil ditambahkan ke keranjang.'); }
    header('Location: index.php'.(!empty($_GET['cari'])?'?cari='.urlencode((string)$_GET['cari']):'')); exit;
}
$cari=trim((string)($_GET['cari']??''));
if ($cari!=='') { $stmt=$koneksi->prepare('SELECT * FROM produk WHERE nama_produk LIKE ? OR deskripsi LIKE ? ORDER BY id_produk DESC'); $like='%'.$cari.'%'; $stmt->bind_param('ss',$like,$like); $stmt->execute(); $produk=$stmt->get_result(); }
else $produk=$koneksi->query('SELECT * FROM produk ORDER BY id_produk DESC');
page_start('Belanja kebutuhan pilihan','home');
?>
<section class="hero mb-5"><div class="eyebrow mb-3"><i class="bi bi-stars me-1"></i>Temukan yang kamu suka</div><h1>Belanja nyaman,<br>hidup lebih <span class="text-primary">berarti.</span></h1><p class="mt-3">Pilihan produk berkualitas untuk menemani keseharianmu. Jelajahi koleksi pilihan kami.</p><a href="#produk" class="btn btn-primary rounded-pill px-4 py-2 mt-2">Jelajahi produk <i class="bi bi-arrow-down ms-2"></i></a></section>
<section id="produk"><div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end gap-3 mb-4"><div><div class="eyebrow mb-2">Koleksi kami</div><h2 class="section-title mb-0">Produk pilihan</h2></div><form class="d-flex gap-2" method="get"><div class="input-group"><span class="input-group-text bg-white border-end-0"><i class="bi bi-search muted"></i></span><input class="form-control border-start-0" name="cari" value="<?= e($cari) ?>" placeholder="Cari produk..."></div><button class="btn btn-outline-dark rounded-3 px-3">Cari</button></form></div>
<div class="row g-3 g-lg-4"><?php if ($produk->num_rows===0): ?><div class="col-12"><div class="empty-state"><div class="empty-icon"><i class="bi bi-search"></i></div><h5 class="mt-3">Produk belum ditemukan</h5><p class="muted mb-0">Coba kata kunci lain.</p></div></div><?php endif; ?>
<?php while($p=$produk->fetch_assoc()): ?><div class="col-6 col-lg-3"><article class="product-card"><?php if($p['gambar']): ?><img class="product-img" src="<?= e($p['gambar']) ?>" alt="<?= e($p['nama_produk']) ?>" onerror="this.style.display='none'" loading="lazy"><?php else: ?><div class="product-placeholder"><i class="bi bi-box-seam"></i></div><?php endif; ?><div class="card-body"><div class="d-flex justify-content-between gap-2"><span class="stock-pill mb-2"><?= (int)$p['stok']>0?'Stok '.(int)$p['stok']:'Habis' ?></span></div><div class="product-name text-truncate" title="<?= e($p['nama_produk']) ?>"><?= e($p['nama_produk']) ?></div><div class="price mt-2"><?= rupiah((int)$p['harga']) ?></div><p class="small muted mt-2 mb-3"><?= e(mb_strimwidth((string)$p['deskripsi'],0,75,'…','UTF-8')) ?></p><a class="btn btn-sm <?= (int)$p['stok']>0?'btn-primary':'btn-secondary disabled' ?> w-100 rounded-pill" href="index.php?tambah=<?= (int)$p['id_produk'] ?><?= $cari!==''?'&cari='.urlencode($cari):'' ?>"><i class="bi bi-bag-plus me-1"></i>Tambah ke keranjang</a></div></article></div><?php endwhile; ?></div></section>
<?php page_end(); ?>
