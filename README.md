# TEAMKUCAI — Laravel 12

Website komunitas Growtopia bergaya **Frost / Crystal Arcade** (terinspirasi dari `teamsef.com`), dibangun dengan **Laravel 12**.

## Fitur Utama
- **Live Current World** + jumlah **Players Online** (auto-refresh setiap 10 detik via `/api/world`)
- **Copy World Name** 1 klik dengan notifikasi toast
- **Bilingual EN / ID** (tersimpan di `localStorage`)
- **Current Events Carousel** dengan kategori tab, autoplay progress bar, dan panduan klaim hadiah
- **Game Rules**, **YouTube Live**, **Social Links**, **Partner Teams**, dan **Trusted BGL Sellers**
- **Admin Panel (`/admin`)** untuk update Live World, Events, Rules, Partners, dan Sellers

## Akun Admin Default
- URL: `/admin`
- Email: `admin@teamkucai.com`
- Password: `password`

## Deploy ke Vercel (via GitHub)
Proyek ini sudah dikonfigurasi dengan `Dockerfile.vercel` (Vercel Container Images — PHP 8.2 + Apache).
1. Push repository ini ke GitHub.
2. Buka [Vercel Dashboard](https://vercel.com/new) → **Import Git Repository** → pilih repo `TEAMKUCAI`.
3. Tambahkan Environment Variable di Vercel:
   - `APP_KEY` (salin dari `.env` lokal atau generate baru)
   - `APP_URL` (`https://your-domain.vercel.app`)
   - *(Opsional untuk data permanen)* hubungkan **Neon Postgres** dari Vercel Marketplace dan set `DB_CONNECTION=pgsql` + `DATABASE_URL`.
4. Klik **Deploy**.
