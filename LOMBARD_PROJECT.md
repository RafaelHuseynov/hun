# 🏛️ Lombard İdarəetmə Sistemi — Tam Layihə Spesifikasiyası

> **Bu fayl Claude Code üçün hazırlanıb.** Bu sənəddə təsvir olunan sistemi tam qur — Next.js + PostgreSQL + Prisma əsasında, 3 panelli web tətbiq olaraq. Şəkildəki 1C:Müəssisə Lombard sisteminə uyğun, lakin müasir web texnologiyaları ilə.

---

## 📋 Layihə haqqında

Azərbaycanda fəaliyyət göstərən **lombard (girov evi)** üçün tam funksional idarəetmə sistemi. Müştəri qızıl/zərgərlik əşyalarını girov qoyur, müəyyən faizlə kredit alır. Sistem bütün bu prosesi idarə edir: müştəri qeydiyyatından tutmuş müqavilənin bağlanmasına və ya girovun satışa çıxarılmasına qədər.

### Referans sistem
İstifadəçi 1C:Müəssisə Lombard sistemindən istifadə edir. Yeni sistem həmin sistemin **web versiyası** olacaq — eyni iş axını, eyni hesablamalar, lakin müasir UI və 3 ayrı panel.

---

## 🎯 Texniki Stack (məcburi)

| Komponent | Texnologiya |
|---|---|
| Framework | **Next.js 14+** (App Router, Server Components) |
| Dil | **TypeScript** (strict mode) |
| DB | **PostgreSQL 15+** |
| ORM | **Prisma** |
| Styling | **TailwindCSS** + **shadcn/ui** |
| Auth | **NextAuth.js** (credentials + JWT) və ya **Lucia Auth** |
| Forms | **react-hook-form** + **zod** validation |
| Tables | **@tanstack/react-table** |
| PDF | **react-pdf** və ya **puppeteer** (server-side) |
| Date | **date-fns** (Azərbaycan localization) |
| State | **zustand** (lazım olarsa) |
| Charts | **recharts** (dashboard üçün) |
| Icons | **lucide-react** |
| Notifications | **sonner** (toast) |

### Layihə strukturu
```
/lombard-system
├── /app
│   ├── /(auth)/login
│   ├── /admin/...           # Müdriyyət paneli
│   ├── /panel/...           # İşçi paneli
│   ├── /kabinet/...         # Müştəri paneli
│   └── /api/...
├── /components
│   ├── /ui                  # shadcn komponentlər
│   ├── /admin
│   ├── /panel
│   └── /kabinet
├── /lib
│   ├── /calculations        # Faiz, kredit hesablamaları
│   ├── /pdf                 # PDF generasiya
│   ├── auth.ts
│   ├── db.ts
│   └── utils.ts
├── /prisma
│   └── schema.prisma
└── /public
```

---

## 🌐 Dil və Lokalizasiya

- **Əsas dil:** Azərbaycan dili (latın əlifbası)
- Tarix formatı: `08.05.2026`
- Vaxt formatı: 24 saat (`09:42:11`)
- Rəqəm formatı: `1 234,56` (vergüllə ondalıq)
- Valyuta simvolları: `AZN`, `USD`, `EUR`

---

## 👥 İstifadəçi Rolları və Panellər

Sistemdə 3 ayrı panel olmalıdır:

### 1. 🔴 ADMIN PANELİ — `/admin`
**Kim girir:** Sahibkar, direktor, baş mühasib

**Funksionallıq:**
- **Dashboard:** Aktiv kreditlər sayı, gündəlik dövriyyə, müddəti keçən girovlar, ümumi mənfəət, qrafiklər
- **İşçi idarəetməsi:** Əlavə et / sil / rol təyin et (admin / kassir / zərgər)
- **Müştəri bazası:** Bütün müştərilər, axtarış, qara siyahı, profil
- **Bütün müqavilələr:** Filtrlə baxış (status, tarix, məbləğ, işçi)
- **Sistem tənzimləmələri:**
  - İllik kredit faizi (default: 45%)
  - Gündəlik gecikmə faizi (default: 0.20%)
  - Güzəştli müddət (gün)
  - Komissiya məbləği
  - Zərgər xidməti haqqı
- **Qızıl əyarları:** 375, 500, **585**, 750, 916, 999 — hər birinin 1gr likvid qiyməti (manat və ya USD)
- **Valyuta məzənnəsi:** AZN/USD/EUR (əl ilə daxil və ya **CBAR API** ilə avtomatik: `https://www.cbar.az/currencies/DD.MM.YYYY.xml`)
- **Hesabatlar:**
  - Gündəlik kassa hesabatı
  - Aylıq mənfəət
  - İllik xülasə
  - Müddəti keçən girovlar (satışa hazır)
  - Excel ixracı
- **Audit log:** Kim, nə vaxt, hansı sənədi yaratdı/dəyişdi

---

### 2. 🟡 İŞÇİ PANELİ — `/panel`
**Kim girir:** Kassir, qiymətləndirici zərgər

**Funksionallıq:**

#### a) Müştəri əməliyyatları
- Yeni müştəri qeydiyyatı (FİN, S/V seriya, soyad-ad-ata adı, doğum tarixi, ünvan, telefon, foto)
- Müştəri axtarışı (ad / FİN / telefon / müqavilə nömrəsi)
- Müştəri profili (bütün müqavilələri)

#### b) Yeni Kredit Müqaviləsi (ƏN VACİB FORMA)
Bu forma **referans şəkildəki 1C formasına UYĞUN** olmalıdır. Aşağıdakı sahələri içərməlidir:

**Header:**
- Nömrə (avtomatik: `L00143`, `L00144`...)
- Tarix və vaxt
- Tabs: `MÜQAVİLƏ` | `CƏDVƏL GÜNDƏLİK FAİZLƏ`

**Müştəri seçimi:**
- Dropdown / axtarış (mövcud müştərilər)
- "+ Yeni müştəri" düyməsi
- Valyuta seçimi (AZN / USD)

**Kredit şərtləri (sol blok):**
| Sahə | Tip |
|---|---|
| Kredit məbləği | number, manatla |
| Kreditin müddəti (ay) | number, 1-24 |
| İllik kredit faizi (%) | number, default 45 |
| **Effektiv illik faiz dərəcəsi (%)** | auto-calculated |
| **Girovdan faiz (%)** | auto-calculated |

**Hesablamalar (orta blok):**
| Sahə | Tip |
|---|---|
| Real verilən məbləğ | number (kredit məbləği - komissiya) |
| Gecikmə faizi (gün) (%) | number, default 0.20 |
| **Aylıq ödəniş** | auto-calculated |
| **Ödəniləcək məbləğ** | auto-calculated |
| Akt nömrəsi | string (8 rəqəmli) |

**Əlavə (sağ blok):**
| Sahə | Tip |
|---|---|
| Zərgər xidməti | number |
| Komissiya məbləği | number |
| Güzəştli müddət (ay) | number |
| **İlk ödəniş tarixi** | auto (tarix + 1 ay) |
| Zərgər (qiymətləndirici) | dropdown (işçilərdən) |

**Girov cədvəli (cədvəl şəklində):**
Sətrlər əlavə/sil edilə bilməlidir. Sütunlar:

| N | Girov | Əyari | 1 gr likvid qiyməti | Əşyaların sayı | Ümumi çəkisi (gr) | Daşın çəkisi (gr) | Xalis çəkisi (gr) | Məmulatın likvid qiyməti | Valyuta | Brilliant |
|---|---|---|---|---|---|---|---|---|---|---|
| 1 | Sırğa | Qızıl 585 | 21,00 | 2 | 3,90 | 0,10 | 3,80 (auto) | 79,80 (auto) | USD | - |

- **Girov növləri:** Sırğa, Üzük, Zəncir, Bilərzik, Saat, Qolbaq, Sancaq, Külçə, Digər
- **Əyarlar:** Qızıl 375, 500, **585**, 750, 916, 999, Gümüş 925, Platin
- **Xalis çəkisi = Ümumi çəkisi - Daşın çəkisi** (avtomatik)
- **Məmulatın likvid qiyməti = Xalis çəkisi × 1gr likvid qiyməti** (avtomatik)
- **Girov dəyəri = Σ məmulatların likvid qiymətləri** (avtomatik)

**Aşağıda:**
- Qeydlər (textarea)
- 2 düymə: **🖨️ Qəbz çapı** | **📄 Müqavilə çapı**

**Tab 2: Cədvəl gündəlik faizlə**
Hər gün üçün cədvəl — ödəniş tarixi, məbləğ, status (ödənildi / gözləyir / gecikdi).

#### c) Ödəniş əməliyyatları
- Aylıq faiz ödənişi qəbulu
- Qismən ödəniş
- Tam bağlanma (müştəri girovu götürür)
- Prolongasiya (müqavilənin uzadılması)

#### d) Çap
- Termal printerdə qəbz (kiçik format, 80mm)
- A4 PDF müqavilə (qanuni format, imzalanmaq üçün)

#### e) Gündəlik kassa
- Smen başı / smen sonu hesabatı
- Bu gün qəbul edilən ödənişlər
- Bu gün verilən kreditlər

---

### 3. 🟢 MÜŞTƏRİ KABİNETİ — `/kabinet`
**Kim girir:** Lombarda gələn şəxs (öz hesabı)

**Funksionallıq:**
- **Qeydiyyat / Giriş:**
  - Telefon nömrəsi + OTP (SMS kod)
  - Və ya email + parol
- **Profilim:** Şəxsi məlumatlar
- **Aktiv müqavilələrim:** Kart şəklində — əşyanın foto, məbləğ, növbəti ödəniş tarixi
- **Müqavilə detalı:** Tam məlumat, ödəniş cədvəli
- **Ödəniş tarixçəsi:** Bütün edilmiş ödənişlər
- **PDF müqavilə yüklə:** Öz nüsxəsini götürmək üçün
- **Online ödəniş** *(opsional, sonra)*: Kart ilə (Epoint və ya Azericard inteqrasiyası)
- **Bildirişlər:** Ödəniş yaxınlaşır, gecikmə, prolongasiya təklifi
- **Lombarda əlaqə:** Telefon, ünvan, xəritə

---

## 🗄️ Verilənlər Bazası Sxemi (Prisma)

```prisma
// schema.prisma

generator client {
  provider = "prisma-client-js"
}

datasource db {
  provider = "postgresql"
  url      = env("DATABASE_URL")
}

enum UserRole {
  ADMIN
  CASHIER       // Kassir
  APPRAISER     // Zərgər (qiymətləndirici)
  CUSTOMER      // Müştəri
}

enum ContractStatus {
  ACTIVE        // Aktiv
  CLOSED        // Bağlanmış (geri alındı)
  OVERDUE       // Gecikmiş
  EXTENDED      // Uzadılmış (prolongasiya)
  AUCTIONED     // Satışa çıxarılmış
}

enum PaymentType {
  INTEREST      // Faiz ödənişi
  PARTIAL       // Qismən
  FULL          // Tam bağlanma
  PROLONGATION  // Prolongasiya
  COMMISSION    // Komissiya
}

enum PledgeType {
  EARRING       // Sırğa
  RING          // Üzük
  CHAIN         // Zəncir
  BRACELET      // Bilərzik
  WATCH         // Saat
  BANGLE        // Qolbaq
  PIN           // Sancaq
  BAR           // Külçə
  OTHER         // Digər
}

enum GoldKarat {
  K375
  K500
  K585
  K750
  K916
  K999
  SILVER_925
  PLATINUM
}

enum Currency {
  AZN
  USD
  EUR
}

model User {
  id          String   @id @default(cuid())
  email       String?  @unique
  phone       String?  @unique
  passwordHash String?
  role        UserRole
  firstName   String
  lastName    String
  middleName  String?
  isActive    Boolean  @default(true)
  createdAt   DateTime @default(now())
  updatedAt   DateTime @updatedAt

  // Əgər işçidirsə
  contractsCreated Contract[] @relation("CreatedBy")
  contractsAppraised Contract[] @relation("Appraiser")
  auditLogs   AuditLog[]
}

model Customer {
  id              String   @id @default(cuid())
  userId          String?  @unique  // Online kabinet üçün
  user            User?    @relation(fields: [userId], references: [id])

  fin             String   @unique  // FİN kod
  passportSeries  String?  // S/V seriya
  passportNumber  String?
  firstName       String
  lastName        String
  middleName      String?
  birthDate       DateTime?
  address         String?
  phone           String
  email           String?
  photoUrl        String?
  isBlacklisted   Boolean  @default(false)
  blacklistReason String?
  notes           String?
  createdAt       DateTime @default(now())
  updatedAt       DateTime @updatedAt

  contracts       Contract[]

  @@index([fin])
  @@index([phone])
  @@index([lastName, firstName])
}

model Contract {
  id              String   @id @default(cuid())
  number          String   @unique  // L00143
  actNumber       String?           // 23333682

  customerId      String
  customer        Customer @relation(fields: [customerId], references: [id])

  createdById     String
  createdBy       User     @relation("CreatedBy", fields: [createdById], references: [id])

  appraiserId     String?
  appraiser       User?    @relation("Appraiser", fields: [appraiserId], references: [id])

  // Kredit şərtləri
  creditAmount    Decimal  @db.Decimal(12, 2)  // Kredit məbləği
  realAmount      Decimal  @db.Decimal(12, 2)  // Real verilən
  currency        Currency @default(AZN)
  termMonths      Int                          // Müddət (ay)
  annualRate      Decimal  @db.Decimal(5, 2)   // İllik faiz
  effectiveRate   Decimal? @db.Decimal(5, 2)   // Effektiv faiz
  pledgeRate      Decimal? @db.Decimal(6, 2)   // Girovdan faiz
  dailyPenaltyRate Decimal @db.Decimal(5, 2)   // Gündəlik gecikmə (0.20%)
  monthlyPayment  Decimal  @db.Decimal(12, 2)  // Aylıq ödəniş
  totalPayable    Decimal  @db.Decimal(12, 2)  // Ödəniləcək məbləğ
  appraiserFee    Decimal  @db.Decimal(10, 2) @default(0)
  commission      Decimal  @db.Decimal(10, 2) @default(0)
  graceMonths     Int      @default(0)

  // Tarixlər
  startDate       DateTime @default(now())
  firstPaymentDate DateTime
  endDate         DateTime
  closedAt        DateTime?

  status          ContractStatus @default(ACTIVE)
  notes           String?

  pledges         Pledge[]
  payments        Payment[]
  schedule        PaymentSchedule[]

  createdAt       DateTime @default(now())
  updatedAt       DateTime @updatedAt

  @@index([number])
  @@index([customerId])
  @@index([status])
}

model Pledge {
  id                String     @id @default(cuid())
  contractId        String
  contract          Contract   @relation(fields: [contractId], references: [id], onDelete: Cascade)

  type              PledgeType
  karat             GoldKarat
  pricePerGram      Decimal    @db.Decimal(10, 2)  // 1gr likvid qiyməti
  quantity          Int        @default(1)         // Əşyaların sayı
  totalWeight       Decimal    @db.Decimal(8, 3)   // Ümumi çəki
  stoneWeight       Decimal    @db.Decimal(8, 3) @default(0)  // Daşın çəkisi
  netWeight         Decimal    @db.Decimal(8, 3)   // Xalis çəki (auto)
  liquidPrice       Decimal    @db.Decimal(12, 2)  // Məmulatın likvid qiyməti (auto)
  currency          Currency   @default(USD)
  hasBrilliant      Boolean    @default(false)
  description       String?
  photoUrls         String[]                       // Fotoşəkillər

  createdAt         DateTime   @default(now())
}

model Payment {
  id              String      @id @default(cuid())
  contractId      String
  contract        Contract    @relation(fields: [contractId], references: [id])

  type            PaymentType
  amount          Decimal     @db.Decimal(12, 2)
  currency        Currency
  paidAt          DateTime    @default(now())
  receivedBy      String      // User ID (kassir)
  notes           String?

  @@index([contractId])
  @@index([paidAt])
}

model PaymentSchedule {
  id              String   @id @default(cuid())
  contractId      String
  contract        Contract @relation(fields: [contractId], references: [id], onDelete: Cascade)

  dueDate         DateTime
  amount          Decimal  @db.Decimal(12, 2)
  isPaid          Boolean  @default(false)
  paidAt          DateTime?
  penaltyAmount   Decimal  @db.Decimal(12, 2) @default(0)

  @@index([dueDate])
}

model Setting {
  key             String   @id
  value           String
  description     String?
  updatedAt       DateTime @updatedAt
}

model GoldPrice {
  id              String    @id @default(cuid())
  karat           GoldKarat
  pricePerGram    Decimal   @db.Decimal(10, 2)
  currency        Currency  @default(USD)
  effectiveFrom   DateTime  @default(now())
}

model ExchangeRate {
  id              String   @id @default(cuid())
  fromCurrency    Currency
  toCurrency      Currency
  rate            Decimal  @db.Decimal(10, 4)
  date            DateTime @default(now())

  @@unique([fromCurrency, toCurrency, date])
}

model AuditLog {
  id              String   @id @default(cuid())
  userId          String
  user            User     @relation(fields: [userId], references: [id])
  action          String   // CREATE, UPDATE, DELETE
  entity          String   // Contract, Customer, Payment...
  entityId        String?
  oldValue        Json?
  newValue        Json?
  ipAddress       String?
  createdAt       DateTime @default(now())

  @@index([userId])
  @@index([entity, entityId])
  @@index([createdAt])
}

model Notification {
  id              String   @id @default(cuid())
  customerId      String?
  userId          String?
  title           String
  body            String
  type            String   // PAYMENT_DUE, OVERDUE, INFO
  isRead          Boolean  @default(false)
  createdAt       DateTime @default(now())
}
```

---

## 🧮 Hesablama Düsturları

### 1. Xalis çəki
```
netWeight = totalWeight - stoneWeight
```

### 2. Məmulatın likvid qiyməti
```
liquidPrice = netWeight × pricePerGram
```

### 3. Girov dəyəri (cəm)
```
totalPledgeValue = Σ liquidPrice (bütün girov sətrləri)
```

### 4. Aylıq ödəniş (annuitet düsturu)
```
P = creditAmount × (r × (1+r)^n) / ((1+r)^n - 1)

r = annualRate / 12 / 100   (aylıq faiz dərəcəsi)
n = termMonths
```

### 5. Ödəniləcək məbləğ
```
totalPayable = monthlyPayment × termMonths
```

### 6. Effektiv illik faiz
Daxili dərəcəsi gəlirlilik (IRR) düsturu ilə hesablanır — `npm install financial` kitabxanasından istifadə et.

### 7. Gecikmə faizi
```
penalty = overdueAmount × dailyPenaltyRate / 100 × overdueDays
```

### 8. Girovdan faiz
```
pledgeRate = (totalPayable / totalPledgeValue) × 100
```

### Vacib qayda
Bütün hesablamalar **real-time** olaraq formada baş verməlidir — istifadəçi rəqəm yazdıqca avtomatik yenilənməlidir. `react-hook-form` `watch()` istifadə et.

---

## 📄 PDF Şablonları

### 1. Müqavilə (A4)
Qanuni format. Aşağıdakı bölmələri içərməlidir:
- Lombard adı, ünvanı, VÖEN
- Müqavilə nömrəsi və tarixi
- Müştəri tam məlumatı (FİN, ünvan, telefon)
- Kredit şərtləri (məbləğ, faiz, müddət)
- Girov siyahısı (cədvəl)
- Ödəniş cədvəli
- Tərəflərin imza yerləri
- Möhür yeri

### 2. Qəbz (kiçik format, 80mm termal printer)
- Lombard logosu
- Tarix, müqavilə nömrəsi
- Müştəri adı
- Verilən məbləğ
- Girov xülasəsi
- İlk ödəniş tarixi və məbləği

---

## 🗺️ Mərhələli İnkişaf Planı

### **FAZA 1 — Təməl (2-3 gün)**
1. `npx create-next-app@latest lombard-system --typescript --tailwind --app`
2. shadcn/ui qurulumu
3. Prisma + PostgreSQL bağlantısı
4. Yuxarıdakı `schema.prisma` faylını yarat
5. `npx prisma migrate dev --name init`
6. Seed faylı (`prisma/seed.ts`): default admin, qızıl qiymətləri, məzənnələr
7. NextAuth.js qurulumu (credentials provider, 3 rol)
8. Layout struktur (3 ayrı `/admin`, `/panel`, `/kabinet`)
9. Role-based middleware (`middleware.ts`)

### **FAZA 2 — Admin Paneli (3-4 gün)**
1. Admin layout + sidebar
2. Dashboard səhifəsi (stat kartlar, qrafik)
3. İşçilər CRUD
4. Tənzimləmələr səhifəsi (faiz, əyar qiymətləri, valyuta)
5. Müştərilər siyahısı (axtarış, filtr, qara siyahı)
6. Bütün müqavilələr (cədvəl, filtr)
7. Audit log görüntüsü

### **FAZA 3 — İşçi Paneli (5-7 gün) — ƏN VACİB**
1. Panel layout
2. Müştəri qeydiyyatı forması
3. Müştəri axtarışı (autocomplete)
4. **Yeni Kredit Müqaviləsi forması:**
   - Bütün sahələr (yuxarıda təsvir olunduğu kimi)
   - Real-time hesablamalar
   - Girov cədvəli (sətr əlavə/sil)
   - Validasiya (zod)
   - Saxla + Çap düymələri
5. Müqavilə görüntüsü (read-only baxış)
6. Ödəniş qəbulu modal
7. Prolongasiya
8. Müqavilənin bağlanması
9. Gündəlik kassa hesabatı

### **FAZA 4 — PDF Çap (2-3 gün)**
1. `react-pdf` qurulumu
2. Müqavilə şablonu (A4)
3. Qəbz şablonu (80mm)
4. Print preview səhifəsi
5. Download və birbaşa çap

### **FAZA 5 — Müştəri Kabineti (3-4 gün)**
1. Login (telefon + OTP — SMS API stub-la dayan, sonra inteqrasiya)
2. Kabinet layout
3. Aktiv müqavilələrim (kart UI)
4. Müqavilə detalı + ödəniş cədvəli
5. PDF müqavilə yükləmə
6. Bildirişlər siyahısı

### **FAZA 6 — Hesabatlar (3 gün)**
1. Gündəlik / aylıq / illik kassa
2. Mənfəət hesabatı
3. Müddəti keçən girovlar (satışa hazır siyahı)
4. Excel ixracı (`xlsx` kitabxanası)
5. CBAR API ilə avtomatik məzənnə yeniləməsi (cron job)

### **FAZA 7 — Test və Deploy (2 gün)**
1. Bütün hesablamaları test et (xüsusilə annuitet, gecikmə)
2. Seed data ilə demo
3. Hosting üçün hazırla:
   - Vercel (frontend) + Neon/Supabase (DB)
   - Və ya VPS + Docker
4. SSL
5. README + istifadəçi təlimatı

---

## 🎨 UI Dizayn Qaydaları

- **Üslub:** Müasir, peşəkar, az rənglə (mavi və ya yaşıl ton + neytral boz)
- **Font:** Inter, system-ui
- **Layout:** Sidebar (sol) + main content (sağ)
- **Cədvəllər:** Sıx, çoxlu məlumat üçün optimal (1C üslubunda)
- **Forms:** Inline validation, real-time hesablamalar
- **Mobile-friendly:** Müştəri kabineti tam responsive olmalıdır (admin və panel üçün desktop-priority)
- **Dark mode:** Opsional, lakin əlavə et

---

## 🔐 Təhlükəsizlik

- Parolları **bcrypt** ilə hash et
- CSRF qoruması (NextAuth özü qoruyur)
- Rate limiting (login, OTP göndərmə üçün)
- SQL injection — Prisma özü qoruyur, raw SQL istifadə etmə
- XSS — React özü qoruyur, `dangerouslySetInnerHTML` istifadə etmə
- Bütün API endpoint-lərində rol yoxlaması (`getServerSession`)
- Audit log — bütün dəyişikliklər qeyd olunsun
- Sensitive məlumat (FİN, pasport) database-də encrypt et

---

## 📦 Seed Data (demo üçün)

```typescript
// prisma/seed.ts
- 1 Admin: admin@lombard.az / admin123
- 2 Kassir: kassir1@lombard.az, kassir2@lombard.az / 123456
- 1 Zərgər (Vüqar): zerger@lombard.az / 123456
- 5 demo müştəri
- 3 aktiv müqavilə
- Default qızıl qiymətləri:
  - K585: 21.00 USD/gr
  - K750: 28.00 USD/gr
  - K999: 38.00 USD/gr
- Məzənnə: 1 USD = 1.70 AZN
```

---

## 🚀 Başla

Aşağıdakı sıra ilə davranış göstər:

1. ✅ `package.json` yarat və dependencies əlavə et
2. ✅ Layihə strukturunu qur
3. ✅ Prisma schema-nı yarat və migration et
4. ✅ Auth qurulumu
5. ✅ Layout-ları yarat (3 panel ayrı)
6. ✅ Mərhələ-mərhələ funksionallıq əlavə et (yuxarıdakı faza sırası ilə)
7. ✅ Hər mərhələdə test et
8. ✅ Seed data ilə demo göstər
9. ✅ README.md (istifadəçi təlimatı) yarat

---

## ⚠️ Vacib qeydlər

1. **Referans şəkildəki forma sahə-sahə uyğun olmalıdır** — bütün adlar Azərbaycan dilində, eyni terminologiya
2. **Hesablamalar dəqiq olmalıdır** — pul əməliyyatıdır, Decimal istifadə et (float YOX)
3. **Müqavilə nömrəsi unikal olmalıdır** — `L` + 5 rəqəmli ardıcıllıq
4. **Hər əməliyyat AuditLog-a yazılmalıdır**
5. **Bütün tarixlər UTC-də saxla, göstərərkən Asia/Baku zaman zolağına çevir**
6. **Mobile responsive** — müştəri kabineti üçün məcburi
7. **Print CSS** — qəbz və müqavilə üçün ayrıca print stylesheet

---

## 📞 Növbəti addımlar (MVP-dən sonra)

- Online kart ödənişi (Epoint / Azericard)
- SMS bildirişlər (Azərbaycan SMS provayderləri: SMS.az, Smsservice)
- Mobil tətbiq (React Native + eyni API)
- Çoxfilial dəstəyi
- Qızıl bazar qiymətinin avtomatik çəkilməsi (GoldPrice API)
- Müştərinin biometrik tanınması (foto + FİN)
- E-imza inteqrasiyası (Asan İmza)

---

**Tarix:** 2026-05-20
**Versiya:** 1.0
**Status:** Hazırdır — inkişafa başlana bilər
