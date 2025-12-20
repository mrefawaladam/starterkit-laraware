# Vuexy Laravel Admin Template

<p align="center">
  <img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo">
</p>

<p align="center">
  <strong>Vuexy Admin Template</strong> dengan integrasi <strong>Laravel 12</strong> dan <strong>Livewire 3</strong>
</p>

## 📋 Daftar Isi

- [Tentang Project](#tentang-project)
- [Persyaratan Sistem](#persyaratan-sistem)
- [Instalasi](#instalasi)
- [Konfigurasi](#konfigurasi)
- [Menjalankan Aplikasi](#menjalankan-aplikasi)
- [Livewire Integration](#livewire-integration)
- [Struktur Project](#struktur-project)
- [Troubleshooting](#troubleshooting)

---

## Tentang Project

Project ini adalah **Vuexy Admin Template** yang diintegrasikan dengan:

- ✅ **Laravel 12.43.1** - PHP Framework
- ✅ **Livewire 3.7.2** - Full-stack framework untuk Laravel
- ✅ **Vite 6.3.5** - Build tool untuk assets
- ✅ **Bootstrap 5** - CSS Framework
- ✅ **Vuexy Template** - Admin dashboard template

### Fitur Utama

- 🎨 Modern dan responsive admin dashboard
- ⚡ Livewire untuk interaktivitas tanpa JavaScript
- 🚀 Vite untuk build assets yang cepat
- 📦 Banyak komponen UI siap pakai
- 🔧 Mudah dikustomisasi

---

## Persyaratan Sistem

Sebelum memulai, pastikan sistem Anda memenuhi persyaratan berikut:

- **PHP**: >= 8.2
- **Composer**: >= 2.0
- **Node.js**: >= 18.x
- **NPM** atau **Yarn**: Latest version
- **Database**: MySQL 5.7+ / PostgreSQL / SQLite

### Ekstensi PHP yang Diperlukan

- BCMath
- Ctype
- Fileinfo
- JSON
- Mbstring
- OpenSSL
- PDO
- Tokenizer
- XML

---

## Instalasi

### 1. Clone atau Download Project

```bash
# Jika menggunakan git
git clone <repository-url>
cd starterkit-laraware

# Atau extract file zip yang sudah didownload
```

### 2. Install Dependencies PHP

```bash
composer install
```

Jika ada konflik dependency, gunakan:

```bash
composer install --legacy-peer-deps
```

### 3. Install Dependencies Node.js

```bash
# Menggunakan npm
npm install --legacy-peer-deps

# Atau menggunakan yarn
yarn install
```

**Catatan**: Flag `--legacy-peer-deps` diperlukan karena ada konflik dependency antara ESLint 9 dan eslint-config-airbnb-base.

### 4. Setup Environment

```bash
# Copy file environment
cp .env.example .env

# Generate application key
php artisan key:generate
```

### 5. Konfigurasi Database

Edit file `.env` dan sesuaikan konfigurasi database:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=nama_database
DB_USERNAME=username
DB_PASSWORD=password
```

### 6. Jalankan Migration

```bash
php artisan migrate
```

### 7. Build Assets

```bash
# Build untuk production
npm run build

# Atau untuk development (dengan hot reload)
npm run dev
```

### 8. Setup Storage Link

```bash
php artisan storage:link
```

---

## Konfigurasi

### File Environment (.env)

Pastikan file `.env` sudah dikonfigurasi dengan benar:

```env
APP_NAME="Vuexy Laravel"
APP_ENV=local
APP_KEY=base64:...
APP_DEBUG=true
APP_URL=http://localhost:8000

# Database Configuration
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=your_database
DB_USERNAME=your_username
DB_PASSWORD=your_password

# Cache & Session
CACHE_DRIVER=file
SESSION_DRIVER=file
QUEUE_CONNECTION=sync
```

### Konfigurasi Livewire

File konfigurasi Livewire ada di `config/livewire.php`. Biasanya tidak perlu diubah untuk penggunaan standar.

---

## Menjalankan Aplikasi

### Development Server

```bash
# Jalankan Laravel development server
php artisan serve

# Aplikasi akan berjalan di http://127.0.0.1:8000
```

### Dengan Vite Dev Server (Hot Reload)

```bash
# Terminal 1: Laravel server
php artisan serve

# Terminal 2: Vite dev server
npm run dev
```

### Production Build

```bash
# Build assets untuk production
npm run build

# Optimize Laravel
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

---

## Livewire Integration

Template ini sudah terintegrasi dengan **Livewire v3.7.2**. Berikut adalah panduan lengkap penggunaan Livewire.

### Overview

Livewire memungkinkan Anda membuat komponen dinamis dengan menggunakan PHP dan Blade tanpa perlu menulis JavaScript secara langsung.

### Fitur Livewire yang Tersedia

✅ Livewire v3.7.2 terinstall  
✅ Layout khusus untuk Livewire components  
✅ Support untuk Vite assets (CSS/JS)  
✅ Support untuk @stack directives  
✅ Route langsung ke Livewire components  
✅ Integrasi dengan template Vuexy yang sudah ada  

### Struktur File Livewire

```
app/
├── Livewire/
│   └── DashboardAnalytics.php          # Livewire component class

resources/
├── views/
│   ├── livewire/
│   │   └── dashboard-analytics.blade.php  # Livewire component view
│   └── components/
│       └── livewire-layout.blade.php      # Layout wrapper untuk Livewire

routes/
└── web.php                                 # Routes (sudah diupdate)

config/
└── livewire.php                            # Livewire configuration
```

### Cara Menggunakan Livewire

#### 1. Route dengan Livewire Component

Route sudah dikonfigurasi untuk menggunakan Livewire component langsung:

```php
// routes/web.php
Route::get('/dashboard/analytics', \App\Livewire\DashboardAnalytics::class)
    ->name('dashboard-analytics');
```

#### 2. Menggunakan Livewire Component di View

Anda bisa menggunakan Livewire component di view biasa dengan:

```blade
<livewire:dashboard-analytics />
```

#### 3. Membuat Component Baru

```bash
php artisan make:livewire NamaComponent
```

Ini akan membuat:
- `app/Livewire/NamaComponent.php`
- `resources/views/livewire/nama-component.blade.php`

### Contoh Component

**File**: `app/Livewire/Users/UserList.php`

```php
<?php

namespace App\Livewire\Users;

use App\Models\User;
use Livewire\Component;
use Livewire\Attributes\Layout;
use Livewire\WithPagination;

#[Layout('components.livewire-layout')]
class UserList extends Component
{
    use WithPagination;
    
    public $search = '';
    
    public function render()
    {
        $users = User::query()
            ->when($this->search, function ($query) {
                $query->where('name', 'like', '%' . $this->search . '%');
            })
            ->paginate(10);
            
        return view('livewire.users.user-list', [
            'users' => $users
        ]);
    }
}
```

**File**: `resources/views/livewire/users/user-list.blade.php`

```blade
@push('title')
User Management
@endpush

<div>
    <div class="card">
        <div class="card-header">
            <h5 class="card-title mb-0">Users</h5>
        </div>
        <div class="card-body">
            <input 
                type="text" 
                class="form-control" 
                placeholder="Search users..."
                wire:model.live="search"
            >
            
            <div class="table-responsive mt-3">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Email</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($users as $user)
                            <tr>
                                <td>{{ $user->name }}</td>
                                <td>{{ $user->email }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="2" class="text-center">No users found</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            
            <div class="mt-3">
                {{ $users->links() }}
            </div>
        </div>
    </div>
</div>
```

**Route**: `routes/web.php`

```php
Route::get('/users', \App\Livewire\Users\UserList::class)->name('users.index');
```

### Menambahkan CSS/JS ke Component

```blade
@push('title')
Judul Halaman
@endpush

@push('vendor-style')
@vite(['resources/assets/vendor/libs/package/package.scss'])
@endpush

@push('page-style')
@vite('resources/assets/vendor/scss/pages/page-name.scss')
@endpush

@push('vendor-script')
@vite(['resources/assets/vendor/libs/package/package.js'])
@endpush

@push('page-script')
@vite('resources/assets/js/page-name.js')
@endpush
```

### Wire Directives

```blade
<!-- Click event -->
<button wire:click="updateData">Update</button>

<!-- Model binding -->
<input type="text" wire:model="name">

<!-- Loading state -->
<button wire:click="save" wire:loading.attr="disabled">
    <span wire:loading.remove>Save</span>
    <span wire:loading>Saving...</span>
</button>
```

### Dokumentasi Livewire Lengkap

Untuk dokumentasi Livewire yang lebih lengkap, lihat file [LIVEWIRE_SETUP.md](./LIVEWIRE_SETUP.md).

---

## Struktur Project

```
starterkit-laraware/
├── app/
│   ├── Http/
│   │   ├── Controllers/        # Laravel Controllers
│   │   └── Middleware/        # Custom Middleware
│   ├── Livewire/              # Livewire Components
│   ├── Models/                # Eloquent Models
│   └── Providers/             # Service Providers
├── config/                     # Configuration files
├── database/
│   ├── migrations/            # Database migrations
│   └── seeders/               # Database seeders
├── public/                     # Public assets
│   └── build/                  # Vite build output
├── resources/
│   ├── assets/                # Source assets (SCSS/JS)
│   ├── views/                 # Blade templates
│   │   ├── components/        # Blade components
│   │   ├── layouts/           # Layout templates
│   │   └── livewire/          # Livewire views
│   ├── css/                   # CSS files
│   └── js/                    # JavaScript files
├── routes/
│   └── web.php                # Web routes
├── storage/                    # Storage files
├── tests/                      # Test files
├── vendor/                     # Composer dependencies
├── .env                        # Environment configuration
├── .env.example                # Environment example
├── composer.json               # PHP dependencies
├── package.json                # Node dependencies
├── vite.config.js              # Vite configuration
└── README.md                   # This file
```

---

## Troubleshooting

### 1. Error: Vite manifest not found

**Problem**: Error `ViteManifestNotFoundException`

**Solution**:
```bash
npm install --legacy-peer-deps
npm run build
```

### 2. Livewire tidak berfungsi

**Problem**: Livewire scripts tidak ter-load

**Solution**:
- Pastikan `@livewireStyles` ada di `<head>`
- Pastikan `@livewireScripts` ada sebelum `</body>`
- Clear cache: `php artisan view:clear`

### 3. Assets tidak ter-load

**Problem**: CSS/JS tidak muncul

**Solution**:
- Pastikan Vite manifest sudah di-build: `npm run build`
- Cek path assets di `@vite` directive
- Clear cache: `php artisan view:clear`

### 4. Error dependency conflict

**Problem**: Error saat `npm install`

**Solution**:
```bash
npm install --legacy-peer-deps
```

### 5. Route tidak ditemukan

**Problem**: 404 error

**Solution**:
```bash
php artisan route:clear
php artisan config:clear
php artisan cache:clear
```

### 6. Permission denied

**Problem**: Error permission pada storage atau cache

**Solution**:
```bash
chmod -R 775 storage bootstrap/cache
chown -R www-data:www-data storage bootstrap/cache
```

---

## Command Reference

### Laravel Commands

```bash
# Clear all cache
php artisan optimize:clear

# Cache configuration
php artisan config:cache

# Cache routes
php artisan route:cache

# Cache views
php artisan view:cache

# Run migrations
php artisan migrate

# Create migration
php artisan make:migration create_table_name

# Create controller
php artisan make:controller ControllerName

# Create Livewire component
php artisan make:livewire ComponentName
```

### NPM Commands

```bash
# Install dependencies
npm install --legacy-peer-deps

# Development with hot reload
npm run dev

# Build for production
npm run build

# Watch for changes
npm run watch
```

---

## Resources

- [Laravel Documentation](https://laravel.com/docs)
- [Livewire Documentation](https://livewire.laravel.com/docs)
- [Vite Documentation](https://vitejs.dev/)
- [Vuexy Template Documentation](https://pixinvent.com/demo/vuexy-html-bootstrap-admin-template/documentation/)
- [Bootstrap 5 Documentation](https://getbootstrap.com/docs/5.3/)

---

## Support

Jika ada pertanyaan atau masalah:

1. Cek dokumentasi di atas
2. Cek file [LIVEWIRE_SETUP.md](./LIVEWIRE_SETUP.md) untuk dokumentasi Livewire lengkap
3. Pastikan semua dependencies terinstall
4. Clear semua cache Laravel

---

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).

---

**Version**: 1.0.0  
**Laravel**: 12.43.1  
**Livewire**: 3.7.2  
**PHP**: 8.3.27  
**Last Updated**: December 2024
