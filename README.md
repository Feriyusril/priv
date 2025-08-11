# PT Lapangan Bola - Website & Sistem Absensi

Website profesional untuk PT yang bergerak di bidang pembuatan lapangan bola dan penyediaan material, dilengkapi dengan sistem absensi karyawan real-time dengan geolokasi.

## 🎯 Fitur Utama

### Website Company Profile
- **Beranda**: Hero section, showcase proyek, testimoni, statistik
- **Tentang Perusahaan**: Visi & misi, sejarah, struktur organisasi
- **Layanan**: Pembuatan lapangan bola, katalog material, FAQ
- **Portofolio**: Grid proyek dengan filter, detail proyek dengan peta
- **Kontak**: Form konsultasi, alamat kantor, peta lokasi

### Sistem Absensi Karyawan
- **Portal Karyawan**: Check-in/out dengan GPS, riwayat absensi, pengajuan izin
- **Geofencing**: Validasi lokasi dalam radius 100m dari job site
- **Dashboard Admin**: Monitoring real-time, peta live, manajemen data
- **Laporan**: Ekspor CSV/XLSX, rekap kehadiran, analisis keterlambatan

## 🛠️ Tech Stack

### Frontend
- **Next.js 14** dengan App Router
- **TypeScript** untuk type safety
- **Tailwind CSS** dengan Japanese design system
- **Leaflet** untuk maps dan geolokasi
- **Zustand** untuk state management

### Backend
- **Laravel 11** dengan PHP 8.2+
- **PostgreSQL** database
- **Laravel Sanctum** untuk API authentication
- **Laravel Echo + Pusher** untuk real-time features
- **Redis** untuk caching dan sessions

### Deployment
- **Frontend**: Vercel/Netlify atau Node.js server
- **Backend**: cPanel, VPS, atau Docker
- **Database**: PostgreSQL (local/cloud)

## 🚀 Quick Start

### Prerequisites
- PHP 8.2+
- Node.js 18+
- PostgreSQL 14+
- Composer
- Redis (opsional untuk development)

### Backend Setup

```bash
# Clone repository
git clone <repository-url>
cd pt-lapangan-bola

# Setup Laravel backend
cd backend
composer install
cp .env.example .env

# Configure database di .env
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=pt_lapangan_bola
DB_USERNAME=your_username
DB_PASSWORD=your_password

# Generate key dan setup database
php artisan key:generate
php artisan migrate
php artisan db:seed

# Start development server
php artisan serve
```

### Frontend Setup

```bash
# Setup Next.js frontend
cd frontend
npm install
cp .env.example .env.local

# Configure API endpoint di .env.local
NEXT_PUBLIC_API_URL=http://localhost:8000/api
NEXT_PUBLIC_PUSHER_KEY=your_pusher_key
NEXT_PUBLIC_PUSHER_CLUSTER=ap1

# Start development server
npm run dev
```

## 📱 Desain UI/UX - Modern Japanese Style

### Prinsip Desain
- **Minimalis**: Whitespace luas, elemen essential saja
- **Tipografi**: Noto Sans JP, hirarki yang jelas
- **Warna**: Palet netral dengan aksen lembut
- **Interaksi**: Micro-animations halus, durasi 150-250ms

### Komponen UI
- Cards dengan rounded-2xl dan shadow lembut
- Buttons dengan hover states yang smooth
- Forms dengan focus states yang jelas
- Navigation yang sticky dan responsive

## 🗃️ Database Schema

### Core Tables
- `users` - Admin, supervisor, karyawan
- `job_sites` - Lokasi kerja dengan koordinat
- `attendances` - Record absensi dengan GPS
- `projects` - Portofolio proyek
- `materials` - Katalog material
- `leads` - Prospek dari form konsultasi

### Relationships
- User belongsToMany JobSites (assignment)
- Attendance belongsTo User, JobSite
- Project hasMany ProjectImages
- Lead belongsTo Service

## 🔐 Authentication & Authorization

### Roles
- **Admin HR**: Full access ke dashboard dan manajemen
- **Supervisor**: Monitoring tim dan approval izin
- **Karyawan**: Portal absensi dan riwayat pribadi

### API Authentication
- Laravel Sanctum untuk SPA authentication
- Rate limiting untuk login dan absensi
- CSRF protection untuk forms

## 📍 Geolocation & Geofencing

### Fitur Lokasi
- GPS capture dengan accuracy validation
- Haversine formula untuk distance calculation
- Geofencing dengan radius configurable per job site
- Anti-spoofing dengan server-side validation

### Privacy & Security
- Location data encrypted at rest
- Bundling/blur untuk privacy (≤100m radius)
- Audit logging untuk perubahan absensi

## 🔄 Real-time Features

### WebSocket Events
- Attendance check-in/out notifications
- Dashboard statistics updates
- Live location tracking (admin only)
- System alerts dan notifications

### Broadcasting
- Laravel Echo untuk client-side listening
- Pusher untuk reliable message delivery
- Channel authorization untuk security

## 📊 Reporting & Analytics

### Dashboard Metrics
- Total kehadiran harian/bulanan
- Tingkat keterlambatan per site
- Distribusi karyawan per lokasi
- Trend absensi dan produktivitas

### Export Features
- CSV/XLSX untuk rekap absensi
- PDF untuk laporan formal
- Filtering berdasarkan tanggal, lokasi, karyawan

## 🧪 Testing

### Backend Tests
```bash
cd backend
php artisan test
```

### Frontend Tests
```bash
cd frontend
npm run test
npm run test:e2e
```

### Test Coverage
- Unit tests untuk geofencing logic
- Feature tests untuk API endpoints
- E2E tests untuk user journeys
- Performance tests untuk real-time features

## 🚀 Deployment

### cPanel Deployment
1. Upload files ke public_html
2. Set document root ke `backend/public`
3. Import database dan run migrations
4. Configure .env untuk production

### Docker Deployment
```bash
docker-compose up -d
```

### Vercel + VPS
- Frontend deploy ke Vercel
- Backend deploy ke VPS dengan nginx
- Database di cloud provider

## 📝 Environment Variables

### Backend (.env)
```env
APP_NAME="PT Lapangan Bola"
APP_ENV=production
APP_KEY=base64:...
APP_DEBUG=false
APP_URL=https://your-domain.com

DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=pt_lapangan_bola
DB_USERNAME=username
DB_PASSWORD=password

BROADCAST_DRIVER=pusher
PUSHER_APP_ID=your_app_id
PUSHER_APP_KEY=your_app_key
PUSHER_APP_SECRET=your_app_secret
PUSHER_APP_CLUSTER=ap1

MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=your_email
MAIL_PASSWORD=your_password
```

### Frontend (.env.local)
```env
NEXT_PUBLIC_API_URL=https://api.your-domain.com/api
NEXT_PUBLIC_PUSHER_KEY=your_pusher_key
NEXT_PUBLIC_PUSHER_CLUSTER=ap1
NEXT_PUBLIC_MAP_PROVIDER=leaflet
```

## 🤝 Contributing

1. Fork repository
2. Create feature branch
3. Commit changes
4. Push to branch
5. Create Pull Request

## 📄 License

Private project untuk PT Lapangan Bola.

## 📞 Support

Untuk pertanyaan teknis atau support, hubungi tim development.

---

**Dibuat dengan ❤️ menggunakan modern web technologies**

