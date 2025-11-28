-- Update password untuk admin@admin.com
USE inventaris_peminjaman;

-- Hash untuk password 'admin123' menggunakan Laravel bcrypt
UPDATE users
SET password = '$2y$10$2oMuJG7lU2JkB9Y9n5z6X.XS5E7kQfU9zNmKfQ5m7L5j8KqRqV82a', updated_at = NOW()
WHERE email = 'admin@admin.com';

```

Setelah membuat file ini, Anda perlu menjalankannya di database MySQL Anda. Caranya:

1. Buka phpMyAdmin atau MySQL client favorit Anda
2. Import atau jalankan file `update_password.sql`
3. Atau jalankan perintah SQL berikut langsung:
   ```sql
   UPDATE inventaris_peminjaman.users
   SET password = '$2y$10$2oMuJG7lU2JkB9Y9n5z6X.XS5E7kQfU9zNmKfQ5m7L5j8KqRqV82a', updated_at = NOW()
   WHERE email = 'admin@admin.com';
   ```

Setelah itu, Anda seharusnya bisa login dengan:
- **Email**: admin@admin.com
- **Password**: admin123

## Masalah Lain yang Mungkin Terjadi

Jika Anda masih tidak bisa login setelah mengupdate password, kemungkinan masalahnya adalah:

1. **Database tidak terhubung dengan benar**: Pastikan konfigurasi database di file `.env` sesuai dengan database yang Anda gunakan
2. **Session atau cache**: Coba hapus cache Laravel dengan menjalankan:
   ```
   php artisan cache:clear
   php artisan config:clear
   php artisan session:clear
   ```

3. **Database belum di-import**: Pastikan Anda sudah mengimport file `database.sql` ke database MySQL Anda

Semoga solusi ini membantu Anda masuk ke sistem!
