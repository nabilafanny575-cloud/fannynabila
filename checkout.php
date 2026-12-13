<?php
require_once __DIR__.'/koneksi.php';
if (empty($_SESSION['keranjang'])) { flash('Keranjang masih kosong.','warning'); header('Location: keranjang.php'); exit; }
$errors=[];$nama=trim((string)($_POST['nama_pembeli']??''));$hp=trim((string)($_POST['no_hp']??''));$alamat=trim((string)($_POST['alamat']??''));$metode=(string)($_POST['metode_pembayaran']??'');
if($_SERVER['REQUEST_METHOD']==='POST'){
    csrf_check();
    if(mb_strlen($nama)>100||$nama==='')$errors[]='Nama wajib diisi (maksimal 100 karakter).';
    if(!preg_match('/^[0-9+()\-\s]{8,20}$/',$hp))$errors[]='Nomor HP harus berisi 8–20 karakter angka yang valid.';
    if($alamat===''||mb_strlen($alamat)>5000)$errors[]='Alamat lengkap wajib diisi.';
    if(!in_array($metode,['Transfer Bank','QRIS/E-Wallet','COD'],true))$errors[]='Pilih metode pembayaran yang tersedia.';
    if(!$errors){
        try {
            $koneksi->begin_transaction();$items=[];$total=0;
            foreach($_SESSION['keranjang'] as $id=>$jumlah){$id=(int)$id;$jumlah=(int)$jumlah;$q=$koneksi->prepare('SELECT id_produk,nama_produk,harga,stok FROM produk WHERE id_produk=? FOR UPDATE');$q->bind_param('i',$id);$q->execute();$p=$q->get_result()->fetch_assoc();if(!$p||$jumlah<1||(int)$p['stok']<$jumlah)throw new RuntimeException('Stok produk berubah. Periksa keranjang lalu coba lagi.');$p['jumlah']=$jumlah;$p['subtotal']=$jumlah*(int)$p['harga'];$total+=$p['subtotal'];$items[]=$p;}
            if(!$items)throw new RuntimeException('Keranjang masih kosong.');
            $q=$koneksi->prepare('INSERT INTO pesanan(nama_pembeli,no_hp,alamat,metode_pembayaran,total_bayar) VALUES(?,?,?,?,?)');$q->bind_param('ssssi',$nama,$hp,$alamat,$metode,$total);$q->execute();$orderId=$koneksi->insert_id;
            $detail=$koneksi->prepare('INSERT INTO detail_pesanan(id_pesanan,id_produk,jumlah,subtotal) VALUES(?,?,?,?)');$update=$koneksi->prepare('UPDATE produk SET stok=stok-? WHERE id_produk=? AND stok>=?');
            foreach($items as $p){$pid=(int)$p['id_produk'];$qty=(int)$p['jumlah'];$sub=(int)$p['subtotal'];$detail->bind_param('iiii',$orderId,$pid,$qty,$sub);$detail->execute();$update->bind_param('iii',$qty,$pid,$qty);$update->execute();if($update->affected_rows!==1)throw new RuntimeException('Stok tidak mencukupi.');}
            $koneksi->commit();unset($_SESSION['keranjang']);header('Location: nota.php?id='.$orderId);exit;
        } catch(Throwable $ex){$koneksi->rollback();$errors[]=$ex instanceof RuntimeException?$ex->getMessage():'Pesanan gagal disimpan. Silakan coba kembali.';}
    }
}
$items=[];$total=0;foreach($_SESSION['keranjang'] as $id=>$qty){$id=(int)$id;$q=$koneksi->prepare('SELECT * FROM produk WHERE id_produk=?');$q->bind_param('i',$id);$q->execute();if($p=$q->get_result()->fetch_assoc()){$p['jumlah']=(int)$qty;$p['subtotal']=$p['jumlah']*(int)$p['harga'];$items[]=$p;$total+=$p['subtotal'];}}
page_start('Checkout'); ?>
<div class="d-flex justify-content-between align-items-center mb-4"><div><div class="eyebrow">Hampir selesai</div><h1 class="section-title mt-1">Checkout</h1></div><div class="step"><span class="active">01 Keranjang</span> <i class="bi bi-chevron-right mx-2"></i> <span class="active">02 Checkout</span> <i class="bi bi-chevron-right mx-2"></i> 03 Selesai</div></div>
<?php foreach($errors as $error): ?><div class="alert alert-danger"><i class="bi bi-exclamation-circle me-2"></i><?= e($error) ?></div><?php endforeach; ?>
<form method="post" class="row g-4"><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><div class="col-lg-7"><div class="panel"><h5 class="fw-bold mb-4">Informasi pembeli</h5><div class="mb-3"><label class="form-label fw-semibold">Nama lengkap</label><input class="form-control" name="nama_pembeli" maxlength="100" required value="<?= e($nama) ?>" autocomplete="name"></div><div class="mb-3"><label class="form-label fw-semibold">Nomor HP</label><input class="form-control" name="no_hp" maxlength="20" required value="<?= e($hp) ?>" placeholder="Contoh: 081234567890" autocomplete="tel"></div><div class="mb-3"><label class="form-label fw-semibold">Alamat lengkap</label><textarea class="form-control" name="alamat" rows="4" required placeholder="Nama jalan, nomor rumah, kecamatan, kota, kode pos"><?= e($alamat) ?></textarea></div><div><label class="form-label fw-semibold">Metode pembayaran</label><select class="form-select" name="metode_pembayaran" required><option value="">Pilih metode pembayaran</option><?php foreach(['Transfer Bank','QRIS/E-Wallet','COD'] as $m): ?><option value="<?= e($m) ?>" <?= $metode===$m?'selected':'' ?>><?= e($m) ?></option><?php endforeach; ?></select></div></div></div>
<div class="col-lg-5"><div class="summary-card"><h5 class="fw-bold mb-3">Pesanan kamu</h5><?php foreach($items as $p): ?><div class="d-flex justify-content-between gap-3 py-2 border-bottom"><div><div class="fw-semibold"><?= e($p['nama_produk']) ?></div><small class="muted"><?= (int)$p['jumlah'] ?> × <?= rupiah((int)$p['harga']) ?></small></div><span class="fw-semibold text-nowrap"><?= rupiah($p['subtotal']) ?></span></div><?php endforeach; ?><div class="d-flex justify-content-between mt-3"><span class="muted">Subtotal</span><span><?= rupiah($total) ?></span></div><div class="d-flex justify-content-between fw-bold fs-5 mt-3 mb-4"><span>Total bayar</span><span class="text-primary"><?= rupiah($total) ?></span></div><button class="btn btn-primary rounded-pill w-100 py-2"><i class="bi bi-lock me-2"></i>Buat pesanan</button><a href="keranjang.php" class="btn btn-link text-secondary w-100 mt-2">Kembali ke keranjang</a><p class="small muted text-center mb-0"><i class="bi bi-shield-check me-1"></i>Stok dikonfirmasi kembali saat pesanan dibuat.</p></div></div></form>
<?php page_end(); ?>
