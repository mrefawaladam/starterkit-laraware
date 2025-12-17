# Livewire Integration Guide

Dokumentasi lengkap untuk integrasi Livewire pada template Vuexy Laravel.

## 📋 Daftar Isi

- [Overview](#overview)
- [Instalasi](#instalasi)
- [Struktur File](#struktur-file)
- [Cara Menggunakan](#cara-menggunakan)
- [Membuat Component Baru](#membuat-component-baru)
- [Layout dan Styling](#layout-dan-styling)
- [Best Practices](#best-practices)
- [Troubleshooting](#troubleshooting)

---

## Overview

Template Vuexy telah terintegrasi dengan **Livewire v3.7.2** untuk memungkinkan pengembangan aplikasi yang lebih interaktif tanpa perlu menulis JavaScript secara langsung. Livewire memungkinkan Anda membuat komponen dinamis dengan menggunakan PHP dan Blade.

### Fitur yang Tersedia

✅ Livewire v3.7.2 terinstall  
✅ Layout khusus untuk Livewire components  
✅ Support untuk Vite assets (CSS/JS)  
✅ Support untuk @stack directives  
✅ Route langsung ke Livewire components  
✅ Integrasi dengan template Vuexy yang sudah ada  

---

## Instalasi

Livewire sudah terinstall pada project ini. Jika Anda perlu menginstall ulang:

```bash
composer require livewire/livewire
php artisan livewire:publish --config
```

### Verifikasi Instalasi

Pastikan Livewire sudah terinstall dengan benar:

```bash
php artisan about
```

Atau cek di `composer.json`:

```json
"require": {
    "livewire/livewire": "^3.7"
}
```

---

## Struktur File

### File yang Sudah Dibuat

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

### File yang Dimodifikasi

- `resources/views/layouts/sections/styles.blade.php` - Menambahkan `@livewireStyles`
- `resources/views/layouts/sections/scripts.blade.php` - Menambahkan `@livewireScripts`
- `resources/views/layouts/commonMaster.blade.php` - Support untuk `@stack('title')`
- `routes/web.php` - Route menggunakan Livewire component

---

## Cara Menggunakan

### 1. Route dengan Livewire Component

Route sudah dikonfigurasi untuk menggunakan Livewire component langsung:

```php
// routes/web.php
Route::get('/dashboard/analytics', \App\Livewire\DashboardAnalytics::class)
    ->name('dashboard-analytics');
```

### 2. Menggunakan Livewire Component di View

Anda bisa menggunakan Livewire component di view biasa dengan:

```blade
<livewire:dashboard-analytics />
```

Atau dengan namespace:

```blade
<livewire:livewire.dashboard-analytics />
```

### 3. Menggunakan Livewire Component di Route

Route langsung ke component:

```php
Route::get('/dashboard', \App\Livewire\DashboardAnalytics::class);
```

---

## Membuat Component Baru

### 1. Membuat Component dengan Artisan

```bash
php artisan make:livewire NamaComponent
```

Ini akan membuat:
- `app/Livewire/NamaComponent.php`
- `resources/views/livewire/nama-component.blade.php`

### 2. Struktur Component Class

```php
<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\Attributes\Layout;

#[Layout('components.livewire-layout')]
class NamaComponent extends Component
{
    // Properties
    public $property = 'default value';
    
    // Methods
    public function mount()
    {
        // Initialize component
    }
    
    public function render()
    {
        return view('livewire.nama-component');
    }
}
```

### 3. Struktur Component View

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

<div>
    <!-- Konten component Anda di sini -->
    <h1>{{ $property }}</h1>
    
    <button wire:click="updateProperty">Update</button>
</div>
```

### 4. Menambahkan Route

```php
// routes/web.php
Route::get('/path', \App\Livewire\NamaComponent::class)->name('route-name');
```

---

## Layout dan Styling

### Layout yang Tersedia

#### 1. Livewire Layout (Recommended)

Layout khusus untuk Livewire components:

```php
#[Layout('components.livewire-layout')]
class MyComponent extends Component
{
    // ...
}
```

Layout ini sudah include:
- Menu sidebar
- Navbar
- Footer
- Semua assets Vuexy (CSS/JS)
- Livewire scripts

#### 2. Custom Layout

Anda bisa membuat layout sendiri:

```php
#[Layout('layouts.custom-layout')]
class MyComponent extends Component
{
    // ...
}
```

### Menambahkan CSS/JS ke Component

#### Menggunakan @push untuk Styles

```blade
@push('vendor-style')
@vite([
    'resources/assets/vendor/libs/apex-charts/apex-charts.scss',
    'resources/assets/vendor/libs/swiper/swiper.scss'
])
@endpush

@push('page-style')
@vite('resources/assets/vendor/scss/pages/cards-advance.scss')
@endpush
```

#### Menggunakan @push untuk Scripts

```blade
@push('vendor-script')
@vite([
    'resources/assets/vendor/libs/apex-charts/apexcharts.js',
    'resources/assets/vendor/libs/swiper/swiper.js'
])
@endpush

@push('page-script')
@vite('resources/assets/js/dashboards-analytics.js')
@endpush
```

### Menambahkan Title

```blade
@push('title')
Dashboard - Analytics
@endpush
```

---

## Best Practices

### 1. Naming Convention

- **Component Class**: PascalCase (contoh: `DashboardAnalytics`)
- **Component View**: kebab-case (contoh: `dashboard-analytics.blade.php`)
- **Route Name**: kebab-case (contoh: `dashboard-analytics`)

### 2. Organisasi File

```
app/Livewire/
├── Dashboard/
│   ├── Analytics.php
│   └── Crm.php
├── Users/
│   ├── UserList.php
│   └── UserForm.php
└── Products/
    └── ProductList.php
```

### 3. Component Properties

```php
// ✅ Good: Public properties untuk data yang bisa diubah
public $name = '';
public $email = '';

// ✅ Good: Computed properties untuk data yang dihitung
public function getTotalProperty()
{
    return $this->items->sum('price');
}

// ❌ Bad: Jangan gunakan private/protected untuk data yang perlu reactive
private $name; // Tidak akan reactive
```

### 4. Wire Directives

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

<!-- Polling (auto refresh) -->
<div wire:poll.5s>
    <!-- Update setiap 5 detik -->
</div>
```

### 5. Lifecycle Hooks

```php
public function mount()
{
    // Dipanggil sekali saat component di-mount
    $this->loadData();
}

public function updated($propertyName)
{
    // Dipanggil setiap kali property di-update
    if ($propertyName === 'search') {
        $this->search();
    }
}

public function hydrate()
{
    // Dipanggil setiap kali component di-hydrate dari server
}

public function dehydrate()
{
    // Dipanggil sebelum component di-serialize
}
```

---

## Troubleshooting

### 1. Livewire Scripts Tidak Ter-load

**Problem**: Livewire tidak berfungsi, tidak ada interaksi.

**Solution**:
- Pastikan `@livewireStyles` ada di `<head>`
- Pastikan `@livewireScripts` ada sebelum `</body>`
- Clear cache: `php artisan view:clear`

### 2. Layout Tidak Ter-render

**Problem**: Layout tidak muncul atau error.

**Solution**:
- Pastikan layout path benar: `components.livewire-layout`
- Pastikan file layout ada di `resources/views/components/livewire-layout.blade.php`
- Cek namespace di component class

### 3. Assets (CSS/JS) Tidak Ter-load

**Problem**: Styles atau scripts tidak ter-load.

**Solution**:
- Pastikan menggunakan `@push` bukan `@section`
- Pastikan Vite manifest sudah di-build: `npm run build`
- Cek path assets di `@vite` directive

### 4. Route Tidak Ditemukan

**Problem**: 404 error saat akses route.

**Solution**:
- Pastikan route sudah ditambahkan di `routes/web.php`
- Clear route cache: `php artisan route:clear`
- Cek namespace component class

### 5. Component Tidak Update

**Problem**: Perubahan di component tidak terlihat.

**Solution**:
- Clear view cache: `php artisan view:clear`
- Clear config cache: `php artisan config:clear`
- Hard refresh browser (Ctrl+Shift+R / Cmd+Shift+R)

### 6. Error: Component Not Found

**Problem**: Error "Component [nama-component] not found".

**Solution**:
- Pastikan class component ada di `app/Livewire/`
- Pastikan namespace benar: `App\Livewire\`
- Run: `php artisan livewire:discover`

---

## Contoh Lengkap

### Component: UserList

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
    public $perPage = 10;
    
    public function updatingSearch()
    {
        $this->resetPage();
    }
    
    public function render()
    {
        $users = User::query()
            ->when($this->search, function ($query) {
                $query->where('name', 'like', '%' . $this->search . '%');
            })
            ->paginate($this->perPage);
            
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

@push('vendor-style')
@vite(['resources/assets/vendor/libs/datatables-bs5/datatables.bootstrap5.scss'])
@endpush

@push('vendor-script')
@vite(['resources/assets/vendor/libs/datatables-bs5/datatables-bootstrap5.js'])
@endpush

<div>
    <div class="card">
        <div class="card-header">
            <h5 class="card-title mb-0">Users</h5>
        </div>
        <div class="card-body">
            <div class="mb-3">
                <input 
                    type="text" 
                    class="form-control" 
                    placeholder="Search users..."
                    wire:model.live="search"
                >
            </div>
            
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Created At</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($users as $user)
                            <tr>
                                <td>{{ $user->name }}</td>
                                <td>{{ $user->email }}</td>
                                <td>{{ $user->created_at->format('Y-m-d') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="text-center">No users found</td>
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

---

## Resources

- [Livewire Documentation](https://livewire.laravel.com/docs)
- [Livewire v3 Upgrade Guide](https://livewire.laravel.com/docs/upgrading)
- [Vuexy Template Documentation](https://pixinvent.com/demo/vuexy-html-bootstrap-admin-template/documentation/)

---

## Support

Jika ada pertanyaan atau masalah dengan integrasi Livewire:

1. Cek dokumentasi Livewire resmi
2. Cek troubleshooting section di atas
3. Pastikan semua dependencies terinstall
4. Clear semua cache Laravel

---

**Last Updated**: December 2024  
**Livewire Version**: 3.7.2  
**Laravel Version**: 12.43.1
