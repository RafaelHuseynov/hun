# 🏛️ Lombard İdarəetmə Sistemi — Tam Layihə Spesifikasiyası

> **Bu fayl Claude Code üçün hazırlanıb.** Bu sənəddə təsvir olunan sistemi tam qur — **Laravel 11 + MySQL + Livewire 3** əsasında, **cPanel shared hosting**-də işləyəcək web tətbiq olaraq. Şəkildəki 1C:Müəssisə Lombard sisteminə uyğun, lakin müasir web texnologiyaları ilə, 3 ayrı panel ilə.

---

## ⚠️ HOSTING MƏHDUDİYYƏTİ — ÇOX VACİB

Bu layihə **cPanel shared hosting**-də deploy ediləcək. Bu səbəbdən:

- ❌ **Node.js / Next.js işlətmirik** (cPanel-də sabit deyil)
- ❌ **PostgreSQL işlətmirik** (cPanel default MySQL-dir)
- ❌ **Docker, Redis, Queue worker tələb etmə** (shared hosting-də limit var)
- ❌ **WebSocket istifadə etmə** (cPanel adətən dəstəkləmir)
- ✅ **PHP 8.2+** (cPanel MultiPHP ilə)
- ✅ **MySQL 8 / MariaDB**
- ✅ **Composer** (cPanel-də Terminal və ya manual upload)
- ✅ **Cron jobs** (cPanel-də mövcuddur)
- ✅ **Bütün assetlər `public_html`-də**

---

## 📋 Layihə haqqında

Azərbaycanda fəaliyyət göstərən **lombard (girov evi)** üçün tam funksional idarəetmə sistemi. Müştəri qızıl/zərgərlik əşyalarını girov qoyur, müəyyən faizlə kredit alır. Sistem bütün bu prosesi idarə edir: müştəri qeydiyyatından tutmuş müqavilənin bağlanmasına və ya girovun satışa çıxarılmasına qədər.

### Referans sistem
İstifadəçi hazırda 1C:Müəssisə Lombard sistemindən istifadə edir. Yeni sistem həmin sistemin **web versiyası** olacaq — eyni iş axını, eyni hesablamalar, lakin müasir UI və 3 ayrı panel, cPanel-də host olunan.

---

## 🎯 Texniki Stack (məcburi)

| Komponent | Texnologiya | Səbəb |
|---|---|---|
| **Backend Framework** | **Laravel 11** | cPanel-də problemsiz işləyir |
| **PHP versiyası** | **8.2 və ya 8.3** | Laravel 11 tələbi |
| **DB** | **MySQL 8** / MariaDB | cPanel default |
| **Frontend** | **Blade + Livewire 3** | SPA hissi, JS yazmadan |
| **Styling** | **TailwindCSS 3** | Lite, build sonrası static CSS |
| **JS** | **Alpine.js** (Livewire ilə gəlir) | Yüngül interaktivlik |
| **Auth** | **Laravel Breeze** (Blade stack) | Sadə, role-based |
| **Rollar** | **spatie/laravel-permission** | Industry standard |
| **PDF** | **barryvdh/laravel-dompdf** | Pure PHP, cPanel-də işləyir |
| **Excel** | **maatwebsite/excel** | İxrac üçün |
| **Datatables** | **Livewire native + Alpine** | Cədvəllər üçün |
| **Icons** | **Heroicons (blade-heroicons)** | Blade komponentlər |
| **Notifications** | Laravel native + **Toastr** | Toast bildirişlər |
| **Image upload** | Laravel Storage (`public` disk) | Girov foto |
| **HTTP Client** | Laravel HTTP (CBAR API üçün) | Built-in |
| **Form validation** | Laravel FormRequest + Livewire validate | Built-in |

### NPM dependencies (build üçün lokal)
- `tailwindcss`, `postcss`, `autoprefixer`
- `alpinejs` (Livewire ilə gəlir)
- `laravel-vite-plugin`

### Composer dependencies (əsas)
```bash
composer require livewire/livewire
composer require spatie/laravel-permission
composer require barryvdh/laravel-dompdf
composer require maatwebsite/excel
composer require blade-ui-kit/blade-heroicons
composer require league/iso3166  # ölkə kodları üçün opsional
```

---

## 📁 Layihə Strukturu

```
/lombard-system
├── /app
│   ├── /Http
│   │   ├── /Controllers
│   │   │   ├── /Admin
│   │   │   ├── /Panel
│   │   │   └── /Kabinet
│   │   ├── /Middleware
│   │   │   ├── EnsureAdmin.php
│   │   │   ├── EnsureEmployee.php
│   │   │   └── EnsureCustomer.php
│   │   └── /Requests
│   ├── /Livewire
│   │   ├── /Admin
│   │   ├── /Panel
│   │   │   ├── ContractForm.php       # Əsas kredit forması
│   │   │   ├── PledgeTable.php         # Girov cədvəli
│   │   │   ├── PaymentModal.php
│   │   │   └── CustomerSearch.php
│   │   └── /Kabinet
│   ├── /Models
│   │   ├── User.php
│   │   ├── Customer.php
│   │   ├── Contract.php
│   │   ├── Pledge.php
│   │   ├── Payment.php
│   │   ├── PaymentSchedule.php
│   │   ├── Setting.php
│   │   ├── GoldPrice.php
│   │   ├── ExchangeRate.php
│   │   └── AuditLog.php
│   ├── /Services
│   │   ├── ContractCalculator.php     # Bütün hesablamalar
│   │   ├── PdfService.php             # Müqavilə + qəbz PDF
│   │   ├── CbarService.php            # Məzənnə API
│   │   └── AuditLogger.php
│   └── /Policies
├── /database
│   ├── /migrations
│   ├── /seeders
│   └── /factories
├── /resources
│   ├── /views
│   │   ├── /layouts
│   │   │   ├── admin.blade.php
│   │   │   ├── panel.blade.php
│   │   │   └── kabinet.blade.php
│   │   ├── /admin
│   │   ├── /panel
│   │   ├── /kabinet
│   │   ├── /livewire
│   │   └── /pdf
│   │       ├── contract.blade.php
│   │       └── receipt.blade.php
│   ├── /css
│   │   └── app.css
│   ├── /js
│   │   └── app.js
│   └── /lang
│       └── /az
├── /routes
│   ├── web.php
│   └── admin.php
├── /public                  # cPanel-də public_html-ə çıxır
└── .env
```

---

## 🌐 Dil və Lokalizasiya

- **Əsas dil:** Azərbaycan dili (latın əlifbası)
- Laravel `App\Providers\AppServiceProvider`-də `Carbon::setLocale('az')`
- `config/app.php`: `'locale' => 'az'`, `'timezone' => 'Asia/Baku'`
- Tarix formatı: `08.05.2026`
- Vaxt formatı: 24 saat (`09:42:11`)
- Rəqəm formatı: `1 234,56` (vergüllə ondalıq)
- `resources/lang/az/` qovluğunda bütün tərcümələr
- Helper funksiya: `format_money($amount)` → "1 234,56 AZN"

---

## 👥 İstifadəçi Rolları və Panellər

3 ayrı panel — hər biri ayrı route prefix və ayrı layout:

### 1. 🔴 ADMIN PANELİ — `/admin`
**Kim girir:** Sahibkar, direktor, baş mühasib

**Route nümunəsi:**
```php
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', DashboardController::class)->name('dashboard');
    Route::resource('users', UserController::class);
    Route::resource('customers', CustomerController::class);
    Route::resource('contracts', ContractController::class)->only(['index', 'show']);
    Route::get('settings', [SettingController::class, 'index'])->name('settings');
    Route::post('settings', [SettingController::class, 'update']);
    Route::resource('gold-prices', GoldPriceController::class);
    Route::get('reports/daily', [ReportController::class, 'daily'])->name('reports.daily');
    Route::get('reports/monthly', [ReportController::class, 'monthly'])->name('reports.monthly');
    Route::get('audit-log', [AuditLogController::class, 'index'])->name('audit');
});
```

**Funksionallıq:**
- **Dashboard:** Aktiv kreditlər, gündəlik dövriyyə, müddəti keçən girovlar, ümumi mənfəət, qrafiklər (Chart.js)
- **İşçilər:** CRUD (admin / kassir / zərgər rolları)
- **Müştəri bazası:** Bütün müştərilər, axtarış, qara siyahı
- **Bütün müqavilələr:** Filtrlə baxış (status, tarix, məbləğ, işçi)
- **Sistem tənzimləmələri:**
  - İllik kredit faizi (default: 45%)
  - Gündəlik gecikmə faizi (default: 0.20%)
  - Güzəştli müddət (gün)
  - Komissiya məbləği
  - Zərgər xidməti haqqı
  - Lombard məlumatları (ad, ünvan, VÖEN, telefon, logo)
- **Qızıl əyarları:** 375, 500, **585**, 750, 916, 999 — hər birinin 1gr likvid qiyməti
- **Valyuta məzənnəsi:** Əl ilə daxil və ya **CBAR API** ilə avtomatik (cron job: `0 9 * * *`)
  - URL: `https://www.cbar.az/currencies/DD.MM.YYYY.xml`
- **Hesabatlar:** Gündəlik, aylıq, illik kassa + Excel ixracı
- **Audit log:** Kim, nə vaxt, hansı sənədi dəyişdi

---

### 2. 🟡 İŞÇİ PANELİ — `/panel`
**Kim girir:** Kassir, qiymətləndirici zərgər

**Funksionallıq:**

#### a) Müştəri əməliyyatları
- Yeni müştəri qeydiyyatı (FİN, S/V seriya, soyad-ad-ata adı, doğum tarixi, ünvan, telefon, foto)
- Müştəri axtarışı (ad / FİN / telefon / müqavilə nömrəsi) — **Livewire ilə real-time**
- Müştəri profili (bütün müqavilələri)

#### b) Yeni Kredit Müqaviləsi (ƏN VACİB FORMA — Livewire Component)
Bu forma **referans şəkildəki 1C formasına UYĞUN** olmalıdır.

Livewire component: `app/Livewire/Panel/ContractForm.php`

**Header:**
- Nömrə (avtomatik: `L00143`, `L00144`...)
- Tarix və vaxt
- Tabs: `MÜQAVİLƏ` | `CƏDVƏL GÜNDƏLİK FAİZLƏ`

**Müştəri seçimi:**
- Livewire search dropdown (mövcud müştərilər)
- "+ Yeni müştəri" düyməsi (modal açır)
- Valyuta seçimi (AZN / USD)

**Kredit şərtləri (sol blok):**
| Sahə | Tip | Qeyd |
|---|---|---|
| Kredit məbləği | number | wire:model.live |
| Kreditin müddəti (ay) | number | 1-24 |
| İllik kredit faizi (%) | number | default 45 |
| **Effektiv illik faiz dərəcəsi (%)** | computed | avtomatik |
| **Girovdan faiz (%)** | computed | avtomatik |

**Hesablamalar (orta blok):**
| Sahə | Tip |
|---|---|
| Real verilən məbləğ | computed (kredit - komissiya) |
| Gecikmə faizi (gün) (%) | number, default 0.20 |
| **Aylıq ödəniş** | computed |
| **Ödəniləcək məbləğ** | computed |
| Akt nömrəsi | string (8 rəqəm) |

**Əlavə (sağ blok):**
| Sahə | Tip |
|---|---|
| Zərgər xidməti | number |
| Komissiya məbləği | number |
| Güzəştli müddət (ay) | number |
| **İlk ödəniş tarixi** | computed (tarix + 1 ay) |
| Zərgər (qiymətləndirici) | select (işçilərdən) |

**Girov cədvəli (Livewire component: PledgeTable):**
Sətr əlavə/sil. Sütunlar:

| N | Girov | Əyari | 1gr likvid | Sayı | Ümumi çəki | Daş çəkisi | Xalis çəki | Likvid qiymət | Valyuta | Brilliant |
|---|---|---|---|---|---|---|---|---|---|---|
| 1 | Sırğa | Qızıl 585 | 21,00 | 2 | 3,90 | 0,10 | 3,80 (auto) | 79,80 (auto) | USD | ☐ |

- **Girov növləri (enum):** Sırğa, Üzük, Zəncir, Bilərzik, Saat, Qolbaq, Sancaq, Külçə, Digər
- **Əyarlar (enum):** Qızıl 375, 500, **585**, 750, 916, 999, Gümüş 925, Platin
- **Xalis çəki = Ümumi çəki - Daş çəkisi** (Livewire computed)
- **Likvid qiymət = Xalis çəki × 1gr likvid qiyməti** (Livewire computed)
- **Girov dəyəri = Σ likvid qiymətlər** (footer)
- Əyar seçilərkən `GoldPrice` cədvəlindən 1gr qiyməti avtomatik gəlsin

**Aşağıda:**
- Qeydlər (textarea)
- 2 düymə: **🖨️ Qəbz çapı** | **📄 Müqavilə çapı**
- Saxla düyməsi

**Tab 2: Cədvəl gündəlik faizlə**
Hər gün üçün cədvəl — ödəniş tarixi, məbləğ, status (ödənildi / gözləyir / gecikdi).

#### c) Ödəniş əməliyyatları (Modal Livewire)
- Aylıq faiz ödənişi qəbulu
- Qismən ödəniş
- Tam bağlanma (müştəri girovu götürür)
- Prolongasiya (müqavilənin uzadılması)

#### d) Çap
- **A4 PDF müqavilə** (DomPDF, qanuni format, imzalanmaq üçün)
- **A5/Qəbz PDF** (DomPDF, sadə format — istifadəçi öz printerində çap edir)
- Print preview brauzerdə açılır → istifadəçi `Ctrl+P` ilə çap edir

#### e) Gündəlik kassa
- Smen başı / smen sonu hesabatı
- Bu gün qəbul edilən ödənişlər
- Bu gün verilən kreditlər
- Kassa balansı

---

### 3. 🟢 MÜŞTƏRİ KABİNETİ — `/kabinet`
**Kim girir:** Lombarda gələn şəxs (öz hesabı)

**Funksionallıq:**
- **Qeydiyyat / Giriş:**
  - Telefon nömrəsi + OTP (SMS kod) — Azərbaycan SMS provayderi inteqrasiyası
  - Və ya email + parol (Laravel Breeze default)
- **Profilim:** Şəxsi məlumatlar (redaktə)
- **Aktiv müqavilələrim:** Kart şəklində — əşyanın foto, məbləğ, növbəti ödəniş tarixi
- **Müqavilə detalı:** Tam məlumat, ödəniş cədvəli
- **Ödəniş tarixçəsi:** Bütün edilmiş ödənişlər
- **PDF müqavilə yüklə:** Öz nüsxəsi
- **Online ödəniş** *(opsional, sonra)*: Epoint / Azericard inteqrasiyası
- **Bildirişlər:** Ödəniş yaxınlaşır, gecikmə, prolongasiya təklifi
- **Lombara əlaqə:** Telefon, ünvan, xəritə (iframe Google Maps)

---

## 🗄️ Verilənlər Bazası — Laravel Migrations

### Migration nümunələri

**`database/migrations/2026_05_20_000001_create_users_table.php`**
```php
Schema::create('users', function (Blueprint $table) {
    $table->id();
    $table->string('first_name');
    $table->string('last_name');
    $table->string('middle_name')->nullable();
    $table->string('email')->unique()->nullable();
    $table->string('phone')->unique()->nullable();
    $table->timestamp('email_verified_at')->nullable();
    $table->string('password');
    $table->boolean('is_active')->default(true);
    $table->rememberToken();
    $table->timestamps();
});
```

**`create_customers_table`**
```php
Schema::create('customers', function (Blueprint $table) {
    $table->id();
    $table->foreignId('user_id')->nullable()->unique()->constrained()->nullOnDelete();
    $table->string('fin', 20)->unique();
    $table->string('passport_series', 10)->nullable();
    $table->string('passport_number', 20)->nullable();
    $table->string('first_name');
    $table->string('last_name');
    $table->string('middle_name')->nullable();
    $table->date('birth_date')->nullable();
    $table->text('address')->nullable();
    $table->string('phone');
    $table->string('email')->nullable();
    $table->string('photo_url')->nullable();
    $table->boolean('is_blacklisted')->default(false);
    $table->text('blacklist_reason')->nullable();
    $table->text('notes')->nullable();
    $table->timestamps();
    $table->index('fin');
    $table->index('phone');
    $table->index(['last_name', 'first_name']);
});
```

**`create_contracts_table`**
```php
Schema::create('contracts', function (Blueprint $table) {
    $table->id();
    $table->string('number', 20)->unique();            // L00143
    $table->string('act_number', 20)->nullable();      // 23333682

    $table->foreignId('customer_id')->constrained()->cascadeOnDelete();
    $table->foreignId('created_by_id')->constrained('users');
    $table->foreignId('appraiser_id')->nullable()->constrained('users');

    $table->decimal('credit_amount', 12, 2);
    $table->decimal('real_amount', 12, 2);
    $table->enum('currency', ['AZN', 'USD', 'EUR'])->default('AZN');
    $table->unsignedTinyInteger('term_months');
    $table->decimal('annual_rate', 5, 2);
    $table->decimal('effective_rate', 5, 2)->nullable();
    $table->decimal('pledge_rate', 6, 2)->nullable();
    $table->decimal('daily_penalty_rate', 5, 2)->default(0.20);
    $table->decimal('monthly_payment', 12, 2);
    $table->decimal('total_payable', 12, 2);
    $table->decimal('appraiser_fee', 10, 2)->default(0);
    $table->decimal('commission', 10, 2)->default(0);
    $table->unsignedTinyInteger('grace_months')->default(0);

    $table->date('start_date');
    $table->date('first_payment_date');
    $table->date('end_date');
    $table->dateTime('closed_at')->nullable();

    $table->enum('status', ['active', 'closed', 'overdue', 'extended', 'auctioned'])
          ->default('active');
    $table->text('notes')->nullable();

    $table->timestamps();
    $table->index('number');
    $table->index('status');
});
```

**`create_pledges_table`**
```php
Schema::create('pledges', function (Blueprint $table) {
    $table->id();
    $table->foreignId('contract_id')->constrained()->cascadeOnDelete();
    $table->enum('type', ['earring','ring','chain','bracelet','watch','bangle','pin','bar','other']);
    $table->enum('karat', ['k375','k500','k585','k750','k916','k999','silver_925','platinum']);
    $table->decimal('price_per_gram', 10, 2);
    $table->unsignedInteger('quantity')->default(1);
    $table->decimal('total_weight', 8, 3);
    $table->decimal('stone_weight', 8, 3)->default(0);
    $table->decimal('net_weight', 8, 3);
    $table->decimal('liquid_price', 12, 2);
    $table->enum('currency', ['AZN', 'USD', 'EUR'])->default('USD');
    $table->boolean('has_brilliant')->default(false);
    $table->text('description')->nullable();
    $table->json('photo_urls')->nullable();
    $table->timestamps();
});
```

**`create_payments_table`**
```php
Schema::create('payments', function (Blueprint $table) {
    $table->id();
    $table->foreignId('contract_id')->constrained();
    $table->enum('type', ['interest', 'partial', 'full', 'prolongation', 'commission']);
    $table->decimal('amount', 12, 2);
    $table->enum('currency', ['AZN', 'USD', 'EUR']);
    $table->dateTime('paid_at');
    $table->foreignId('received_by_id')->constrained('users');
    $table->text('notes')->nullable();
    $table->timestamps();
    $table->index('contract_id');
    $table->index('paid_at');
});
```

**`create_payment_schedules_table`**
```php
Schema::create('payment_schedules', function (Blueprint $table) {
    $table->id();
    $table->foreignId('contract_id')->constrained()->cascadeOnDelete();
    $table->date('due_date');
    $table->decimal('amount', 12, 2);
    $table->boolean('is_paid')->default(false);
    $table->dateTime('paid_at')->nullable();
    $table->decimal('penalty_amount', 12, 2)->default(0);
    $table->timestamps();
    $table->index('due_date');
});
```

**`create_settings_table`**
```php
Schema::create('settings', function (Blueprint $table) {
    $table->string('key')->primary();
    $table->text('value')->nullable();
    $table->text('description')->nullable();
    $table->timestamps();
});
```

**`create_gold_prices_table`**
```php
Schema::create('gold_prices', function (Blueprint $table) {
    $table->id();
    $table->enum('karat', ['k375','k500','k585','k750','k916','k999','silver_925','platinum']);
    $table->decimal('price_per_gram', 10, 2);
    $table->enum('currency', ['AZN', 'USD', 'EUR'])->default('USD');
    $table->dateTime('effective_from')->default(now());
    $table->timestamps();
});
```

**`create_exchange_rates_table`**
```php
Schema::create('exchange_rates', function (Blueprint $table) {
    $table->id();
    $table->enum('from_currency', ['AZN', 'USD', 'EUR']);
    $table->enum('to_currency', ['AZN', 'USD', 'EUR']);
    $table->decimal('rate', 10, 4);
    $table->date('date');
    $table->timestamps();
    $table->unique(['from_currency', 'to_currency', 'date']);
});
```

**`create_audit_logs_table`**
```php
Schema::create('audit_logs', function (Blueprint $table) {
    $table->id();
    $table->foreignId('user_id')->constrained();
    $table->string('action');                  // create, update, delete
    $table->string('entity');                  // Contract, Customer...
    $table->unsignedBigInteger('entity_id')->nullable();
    $table->json('old_value')->nullable();
    $table->json('new_value')->nullable();
    $table->string('ip_address')->nullable();
    $table->timestamps();
    $table->index('user_id');
    $table->index(['entity', 'entity_id']);
});
```

**`create_notifications_table`** — Laravel-in öz `notifications` cədvəlindən istifadə et.

### Spatie Permission migrations
```bash
php artisan vendor:publish --provider="Spatie\Permission\PermissionServiceProvider"
php artisan migrate
```

### Rollar (DatabaseSeeder)
```php
Role::create(['name' => 'admin']);
Role::create(['name' => 'cashier']);     // Kassir
Role::create(['name' => 'appraiser']);   // Zərgər
Role::create(['name' => 'customer']);
```

---

## 🧮 Hesablama Düsturları

**`app/Services/ContractCalculator.php`**

### 1. Xalis çəki
```php
public function netWeight(float $totalWeight, float $stoneWeight): float
{
    return round($totalWeight - $stoneWeight, 3);
}
```

### 2. Məmulatın likvid qiyməti
```php
public function liquidPrice(float $netWeight, float $pricePerGram): float
{
    return round($netWeight * $pricePerGram, 2);
}
```

### 3. Aylıq ödəniş (annuitet)
```php
public function monthlyPayment(float $credit, float $annualRate, int $months): float
{
    $r = $annualRate / 12 / 100;
    if ($r == 0) return round($credit / $months, 2);

    $payment = $credit * ($r * pow(1 + $r, $months)) / (pow(1 + $r, $months) - 1);
    return round($payment, 2);
}
```

### 4. Ödəniləcək məbləğ
```php
$totalPayable = $monthlyPayment * $months;
```

### 5. Gecikmə faizi
```php
public function penalty(float $overdueAmount, float $dailyRate, int $days): float
{
    return round($overdueAmount * $dailyRate / 100 * $days, 2);
}
```

### 6. Effektiv illik faiz (IRR)
Newton-Raphson metodu ilə hesablanır. `ContractCalculator::effectiveRate()` metodunda implementasiya et.

### 7. Girovdan faiz
```php
$pledgeRate = ($totalPayable / $totalPledgeValue) * 100;
```

### Vacib qayda
Bütün hesablamalar Livewire-də `#[Computed]` attribute və ya `updated()` hook-larla **real-time** olmalıdır:

```php
#[Computed]
public function monthlyPayment(): float
{
    return app(ContractCalculator::class)->monthlyPayment(
        $this->creditAmount,
        $this->annualRate,
        $this->termMonths
    );
}
```

**Diqqət:** Pul əməliyyatı üçün `float` deyil, `decimal` (string) istifadə et. `bcmath` PHP extension-dan istifadə et və ya `brick/math` paketi. Float rounding errors qadağandır.

---

## 📄 PDF Şablonları (DomPDF)

### 1. Müqavilə (A4)
`resources/views/pdf/contract.blade.php`

Qanuni format, aşağıdakı bölmələri içərməlidir:
- Lombard adı, ünvanı, VÖEN, telefon
- Müqavilə nömrəsi və tarixi
- Müştəri tam məlumatı (FİN, ünvan, telefon)
- Kredit şərtləri (məbləğ, faiz, müddət)
- Girov siyahısı (cədvəl)
- Ödəniş cədvəli (Tab 2 məlumatları)
- Şərtlər və qaydalar (boilerplate text)
- Tərəflərin imza yerləri
- Möhür yeri

**Generate:**
```php
$pdf = Pdf::loadView('pdf.contract', ['contract' => $contract]);
return $pdf->stream("muqavile-{$contract->number}.pdf");
```

### 2. Qəbz (kiçik format)
`resources/views/pdf/receipt.blade.php`
- A5 və ya custom size
- Sadə format, çap üçün
- Tarix, müqavilə nömrəsi
- Müştəri adı
- Verilən məbləğ
- Girov xülasəsi
- İlk ödəniş tarixi və məbləği

**Şrift qeydi:** DomPDF Azərbaycan hərflərini (ə, ğ, ş, ç, ı, ö, ü) düzgün göstərmək üçün **DejaVu Sans** və ya **Roboto** font istifadə et. `config/dompdf.php`-da `"font_family" => "dejavu sans"` təyin et.

---

## 🛡️ Auth və Rollar (spatie/laravel-permission)

### Middleware
```php
// routes/web.php

Route::middleware(['auth', 'role:admin'])->prefix('admin')->group(/*...*/);
Route::middleware(['auth', 'role:cashier|appraiser|admin'])->prefix('panel')->group(/*...*/);
Route::middleware(['auth', 'role:customer'])->prefix('kabinet')->group(/*...*/);
```

### Login routing
Login uğurlu olduqdan sonra istifadəçinin roluna görə redirect:
```php
if ($user->hasRole('admin')) return redirect('/admin');
if ($user->hasAnyRole(['cashier', 'appraiser'])) return redirect('/panel');
if ($user->hasRole('customer')) return redirect('/kabinet');
```

---

## 🎨 UI Dizayn

- **Üslub:** Müasir, peşəkar, az rənglə (mavi və ya yaşıl + neytral boz)
- **Font:** Inter (Google Fonts), system-ui fallback
- **Layout:** Sidebar (sol) + main content (sağ) — admin və panel üçün
- **Cədvəllər:** Sıx, çoxlu məlumat üçün (1C üslubunda) — TailwindCSS table classes
- **Forms:** Inline validation, real-time hesablamalar (Livewire `wire:model.live`)
- **Mobile-friendly:** Kabinet tam responsive; admin və panel desktop-priority
- **Toast bildirişlər:** Livewire flash messages → Toastr.js

### Komponentlər
- `<x-button>`, `<x-input>`, `<x-select>`, `<x-card>` — Blade komponentlər
- `<x-heroicon-o-user />` — ikonlar

---

## 📦 Seed Data

`database/seeders/DatabaseSeeder.php`:

```php
// 1 Admin
User::factory()->create([
    'first_name' => 'Admin',
    'last_name' => 'User',
    'email' => 'admin@lombard.az',
    'password' => Hash::make('admin123'),
])->assignRole('admin');

// 2 Kassir
User::factory()->create(['email' => 'kassir1@lombard.az', ...])->assignRole('cashier');

// 1 Zərgər
User::factory()->create([
    'first_name' => 'Vüqar',
    'email' => 'zerger@lombard.az',
    ...
])->assignRole('appraiser');

// Default qızıl qiymətləri (USD/gr)
GoldPrice::create(['karat' => 'k375', 'price_per_gram' => 13.50]);
GoldPrice::create(['karat' => 'k500', 'price_per_gram' => 18.00]);
GoldPrice::create(['karat' => 'k585', 'price_per_gram' => 21.00]);  // şəkildəki dəyər
GoldPrice::create(['karat' => 'k750', 'price_per_gram' => 28.00]);
GoldPrice::create(['karat' => 'k916', 'price_per_gram' => 34.00]);
GoldPrice::create(['karat' => 'k999', 'price_per_gram' => 38.00]);

// Default settings
Setting::create(['key' => 'annual_rate', 'value' => '45.00']);
Setting::create(['key' => 'daily_penalty_rate', 'value' => '0.20']);
Setting::create(['key' => 'lombard_name', 'value' => 'Lombard MMC']);
Setting::create(['key' => 'lombard_voen', 'value' => '1234567890']);
Setting::create(['key' => 'lombard_address', 'value' => 'Bakı şəhəri, ...']);

// Məzənnə
ExchangeRate::create(['from_currency' => 'USD', 'to_currency' => 'AZN', 'rate' => 1.70, 'date' => today()]);
```

---

## 🚀 cPanel-də Deploy Təlimatı

### 1. Lokal hazırlıq
```bash
# Lokal layihə hazırla
composer install --no-dev --optimize-autoloader
npm install
npm run build

# Bütün lazımi cache
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

### 2. cPanel-də quruluş

cPanel-də Laravel struktur:
```
/home/username/
├── /lombard/                     # Laravel root (public_html xaricində)
│   ├── /app
│   ├── /bootstrap
│   ├── /config
│   ├── /database
│   ├── /resources
│   ├── /routes
│   ├── /storage
│   ├── /vendor
│   ├── .env
│   └── artisan
└── /public_html/                 # Web root
    ├── index.php                 # Modify edilmiş
    ├── .htaccess
    └── /build                    # Vite assets
```

### 3. `public_html/index.php`-ni modify et
```php
<?php

use Illuminate\Contracts\Http\Kernel;
use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

require __DIR__.'/../lombard/vendor/autoload.php';

$app = require_once __DIR__.'/../lombard/bootstrap/app.php';

$kernel = $app->make(Kernel::class);

$response = $kernel->handle(
    $request = Request::capture()
)->send();

$kernel->terminate($request, $response);
```

### 4. `.htaccess` (`public_html`-də)
Laravel-in default `public/.htaccess` məzmununu kopyala.

### 5. cPanel addımları
1. **MySQL Database Wizard** — DB yarat, user, parol
2. **PHP Version** — 8.2 və ya 8.3 seç (MultiPHP Manager)
3. **PHP Extensions** — bütün lazımi extension-lar aktiv olsun:
   - `bcmath`, `ctype`, `fileinfo`, `json`, `mbstring`, `openssl`, `pdo`, `pdo_mysql`, `tokenizer`, `xml`, `curl`, `zip`, `gd`
4. **File Manager** — Layihəni `/home/username/lombard/`-a yüklə (zip ilə)
5. **Terminal** (varsa) — `php artisan migrate --seed`
   - Terminal yoxdursa, lokal-da migrate et və DB export/import et
6. **`.env`** — Production üçün dəyişikliklər:
   ```env
   APP_ENV=production
   APP_DEBUG=false
   APP_URL=https://senin-domain.az
   DB_HOST=localhost
   DB_DATABASE=username_lombard
   DB_USERNAME=username_lombarduser
   DB_PASSWORD=...
   ```
7. **`storage/` və `bootstrap/cache/`** — chmod 775
8. **Symbolic link** — `php artisan storage:link` (cPanel-də manual da olar)

### 6. Cron Jobs (cPanel → Cron Jobs)
```
* * * * * cd /home/username/lombard && php artisan schedule:run >> /dev/null 2>&1
```

Bu kifayətdir — Laravel öz `Console/Kernel.php`-da bütün task-ları idarə edir:
- Günlük məzənnə yeniləməsi (CBAR API)
- Müddəti keçən müqavilələri yoxlamaq
- SMS bildirişlər

### 7. SSL
cPanel-də **AutoSSL** (Let's Encrypt) aktivləşdir — pulsuzdur.

---

## 🗺️ Mərhələli İnkişaf Planı

### **FAZA 1 — Təməl (2 gün)**
1. `composer create-project laravel/laravel lombard-system`
2. `composer require livewire/livewire spatie/laravel-permission barryvdh/laravel-dompdf maatwebsite/excel`
3. `npm install -D tailwindcss postcss autoprefixer`
4. `npx tailwindcss init -p`
5. TailwindCSS qurulumu (`tailwind.config.js`, `app.css`)
6. Laravel Breeze qurulumu (Blade stack): `composer require laravel/breeze --dev && php artisan breeze:install blade`
7. Bütün migration faylları (yuxarıdakı sxem)
8. Spatie Permission qurulumu
9. `php artisan migrate --seed`

### **FAZA 2 — Routing & Layouts (1 gün)**
1. 3 layout: `admin.blade.php`, `panel.blade.php`, `kabinet.blade.php`
2. Route group-ları (admin, panel, kabinet)
3. Login sonrası rol-based redirect
4. Sidebar komponenti

### **FAZA 3 — Admin Paneli (3 gün)**
1. Dashboard (stat kartlar, Chart.js)
2. İşçilər CRUD
3. Müştərilər siyahısı (Livewire datatable)
4. Tənzimləmələr səhifəsi
5. Qızıl qiymətləri CRUD
6. Audit log görüntüsü

### **FAZA 4 — İşçi Paneli (5-7 gün) — ƏN VACİB**
1. Müştəri qeydiyyatı (Livewire)
2. **Yeni Kredit Müqaviləsi forması** (referans şəkil)
   - Bütün sahələr
   - Real-time hesablamalar
   - Girov cədvəli (Livewire repeater)
   - Validasiya
3. Müqavilə görüntüsü
4. Ödəniş qəbulu (modal)
5. Prolongasiya
6. Müqavilənin bağlanması
7. Gündəlik kassa

### **FAZA 5 — PDF Çap (2 gün)**
1. Müqavilə şablonu (A4, DomPDF)
2. Qəbz şablonu
3. Print routes
4. Azərbaycan font fix

### **FAZA 6 — Müştəri Kabineti (3 gün)**
1. Login/Register (telefon + OTP stub)
2. Müqavilələrim
3. Müqavilə detalı
4. PDF yükləmə
5. Bildirişlər

### **FAZA 7 — Hesabatlar (2 gün)**
1. Gündəlik / aylıq kassa
2. Müddəti keçən girovlar
3. Excel ixracı

### **FAZA 8 — Test və cPanel Deploy (2 gün)**
1. Bütün hesablamaları test et
2. Seed data ilə demo
3. `composer install --no-dev`
4. cPanel-ə upload
5. SSL, cron
6. README + istifadəçi təlimatı

---

## ⚠️ cPanel Üçün Xüsusi Qeydlər

1. **`php artisan storage:link`** — cPanel-də işləməyə bilər. Manual symbolic link yarat və ya yüklənmiş şəkilləri birbaşa `public_html/uploads/`-a saxla
2. **Queue worker** — shared hosting-də işləmir. `sync` driver istifadə et (`QUEUE_CONNECTION=sync`). Heavy task üçün cron istifadə et
3. **WebSocket** — Livewire 3 WebSocket TƏLƏB ETMİR, polling işləyir (default)
4. **Cache driver** — `file` istifadə et (`CACHE_DRIVER=file`). Redis cPanel-də nadirdir
5. **Session driver** — `file` və ya `database`
6. **Mail** — cPanel-də öz SMTP serveri var (`mail.domain.az`), istifadə et
7. **Memory limit** — cPanel-də adətən 256MB. PDF generasiyada böyük müqavilələrdə nəzərə al
8. **Max upload size** — `php.ini`-də `upload_max_filesize`, `post_max_size` yoxla (foto upload üçün)
9. **Composer** — cPanel-də olmaya bilər. Lokal-da `vendor/` yarat və FTP ilə yüklə
10. **`.env` təhlükəsizliyi** — `public_html` xaricində qalsın (yuxarıdakı struktur kimi)

---

## 🔐 Təhlükəsizlik

- Parolları **bcrypt** ilə hash et (Laravel default)
- CSRF token (Laravel default)
- Rate limiting: `throttle:6,1` login üçün
- SQL injection — Eloquent qoruyur, raw query istifadə etmə
- XSS — Blade `{{ }}` qoruyur, `{!! !!}` istifadə etmə
- Bütün route-larda middleware yoxlaması
- `AuditLog` — bütün dəyişikliklər qeyd olunsun (model observer)
- FİN, pasport — DB-də encrypt et (Laravel `Crypt` facade)
- Foto upload — `validate('image|max:2048')`

---

## 📞 Növbəti addımlar (MVP-dən sonra)

- Online kart ödənişi (Epoint / Azericard)
- SMS API inteqrasiyası (SMS.az, Smsservice)
- Çoxfilial dəstəyi (multi-tenancy)
- Avtomatik qızıl bazar qiyməti
- E-imza (Asan İmza)
- 2FA (Google Authenticator)

---

## ⚠️ ƏN VACİB QEYDLƏR

1. **Referans şəkildəki forma sahə-sahə uyğun olmalıdır** — bütün adlar Azərbaycan dilində
2. **Hesablamalar dəqiq olmalıdır** — pul əməliyyatıdır, `bcmath` istifadə et
3. **Müqavilə nömrəsi unikal olmalıdır** — `L` + 5 rəqəm
4. **Hər əməliyyat AuditLog-a yazılmalıdır** (Eloquent Observer)
5. **Bütün tarixlər DB-də UTC, göstərərkən Asia/Baku**
6. **cPanel hostinq məhdudiyyətləri nəzərə alın** (yuxarıdakı bölmə)
7. **Mobile responsive** — müştəri kabineti üçün məcburi
8. **Print CSS** — qəbz və müqavilə üçün ayrıca

---

## 🎬 Başla

Yeni Claude Code sessiyasında bu sənədi oxuyandan sonra aşağıdakı sıra ilə davam et:

1. ✅ Laravel layihəsini yarat
2. ✅ Composer və NPM dependencies
3. ✅ Migration faylları
4. ✅ Models və relations
5. ✅ Auth (Breeze + Spatie roles)
6. ✅ 3 layout
7. ✅ Faza-faza UI və funksionallıq
8. ✅ Seed data
9. ✅ PDF şablonlar
10. ✅ cPanel deploy təlimatı (README.md)

**Hər mərhələdə işin nəticəsini göstər, sonrakına keç.**

---

**Tarix:** 2026-05-20
**Versiya:** 2.0 (cPanel-uyumlu)
**Status:** Hazırdır — inkişafa başlana bilər
**Stack:** Laravel 11 + MySQL + Livewire 3 + TailwindCSS + DomPDF
