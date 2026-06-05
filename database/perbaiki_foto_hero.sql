-- Perbaiki foto_hero yang masih menunjuk ke file lama (sudah dihapus)
-- Jalankan sekali di phpMyAdmin jika perlu, atau biarkan aplikasi memperbaiki otomatis.

UPDATE provinsi
SET foto_hero = foto
WHERE foto IS NOT NULL
  AND foto != ''
  AND (foto_hero IS NULL OR foto_hero = '' OR foto_hero != foto);
