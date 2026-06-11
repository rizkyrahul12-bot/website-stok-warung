CARA DEPLOY WEBSITE STOK WARUNG KE VERCEL

1. Import file db_stok_warung_vercel.sql ke database MySQL online.
   Jangan memakai localhost XAMPP saat di Vercel.

2. Upload semua file project ini ke GitHub.

3. Buka Vercel, lalu import repository GitHub tersebut.

4. Tambahkan Environment Variables di Vercel:
   DB_HOST
   DB_PORT
   DB_USER
   DB_PASS
   DB_NAME
   AUTH_SECRET

   Jika provider database memberi MYSQL_URL, boleh pakai MYSQL_URL saja.

5. Deploy.

6. Akun contoh dari SQL awal:
   username: admin
   password: admin123

Catatan:
- Project ini memakai PHP Community Runtime untuk Vercel.
- Database harus online karena Vercel tidak bisa mengakses MySQL localhost dari XAMPP.
- Login dibuat stateless memakai signed cookie agar lebih cocok untuk serverless Vercel.
