CREATE DATABASE IF NOT EXISTS db_ecommerce CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE db_ecommerce;

CREATE TABLE IF NOT EXISTS produk (
  id_produk INT AUTO_INCREMENT PRIMARY KEY,
  nama_produk VARCHAR(150) NOT NULL,
  harga INT NOT NULL DEFAULT 0,
  stok INT NOT NULL DEFAULT 0,
  deskripsi TEXT NOT NULL,
  gambar VARCHAR(255) NOT NULL DEFAULT ''
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS pesanan (
  id_pesanan INT AUTO_INCREMENT PRIMARY KEY,
  nama_pembeli VARCHAR(100) NOT NULL,
  no_hp VARCHAR(20) NOT NULL,
  alamat TEXT NOT NULL,
  metode_pembayaran VARCHAR(50) NOT NULL,
  total_bayar INT NOT NULL,
  tanggal_pesan DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS detail_pesanan (
  id_detail INT AUTO_INCREMENT PRIMARY KEY,
  id_pesanan INT NOT NULL,
  id_produk INT NOT NULL,
  jumlah INT NOT NULL,
  subtotal INT NOT NULL,
  CONSTRAINT fk_detail_pesanan_pesanan FOREIGN KEY (id_pesanan)
    REFERENCES pesanan(id_pesanan) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT fk_detail_pesanan_produk FOREIGN KEY (id_produk)
    REFERENCES produk(id_produk) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO produk (nama_produk, harga, stok, deskripsi, gambar) VALUES
('Tumbler Termal Aruna', 189000, 25, 'Tumbler stainless steel berinsulasi untuk menjaga minuman tetap hangat atau dingin sepanjang hari.', 'https://images.unsplash.com/photo-1602143407151-7111542de6e8?auto=format&fit=crop&w=800&q=85'),
('Tas Kanvas Senja', 129000, 18, 'Tas kanvas kuat dengan desain minimalis, cocok untuk aktivitas harian dan akhir pekan.', 'https://images.unsplash.com/photo-1544816155-12df9643f363?auto=format&fit=crop&w=800&q=85'),
('Lampu Meja Rona', 245000, 12, 'Lampu meja dengan cahaya hangat dan desain sederhana untuk menemani waktu membaca.', 'https://images.unsplash.com/photo-1507473885765-e6ed057f782c?auto=format&fit=crop&w=800&q=85'),
('Botol Minum Sora', 95000, 30, 'Botol minum praktis berbahan aman dengan penutup rapat untuk dibawa bepergian.', 'https://images.unsplash.com/photo-1608270586620-248524c67de9?auto=format&fit=crop&w=800&q=85'),
('Buku Catatan Harian', 68000, 40, 'Buku catatan dengan kertas berkualitas untuk menulis ide, rencana, dan cerita harian.', 'https://images.unsplash.com/photo-1531346878377-a5be20888e57?auto=format&fit=crop&w=800&q=85'),
('Pouch Serbaguna Luma', 79000, 22, 'Pouch ringkas dengan beberapa kompartemen untuk menyimpan perlengkapan kecil.', 'https://images.unsplash.com/photo-1553062407-98eeb64c6a62?auto=format&fit=crop&w=800&q=85'),
('Cangkir Keramik Bumi', 112000, 16, 'Cangkir keramik buatan tangan dengan permukaan glazur lembut dan bentuk nyaman digenggam.', 'https://images.unsplash.com/photo-1514228742587-6b1558fcca3d?auto=format&fit=crop&w=800&q=85'),
('Organizer Meja Kecil', 85000, 20, 'Organizer meja minimalis untuk menjaga alat tulis dan aksesori tetap tertata.', 'https://images.unsplash.com/photo-1494438639946-1ebd1d20bf85?auto=format&fit=crop&w=800&q=85');
