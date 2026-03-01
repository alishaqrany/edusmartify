# EduSmartify - خطة التطوير التفصيلية
# Development Plan & Execution Roadmap

> **الإصدار:** 1.0.0
> **تاريخ الإنشاء:** 2026-03-01
> **المدة الإجمالية المقدرة:** 70-95 يوم عمل (~14-19 أسبوع)
> **الحالة:** قيد التنفيذ — Sprint 1 مكتمل ✅

---

## جدول المحتويات

1. [ملخص تنفيذي](#1-ملخص-تنفيذي)
2. [الجدول الزمني الشامل (Gantt)](#2-الجدول-الزمني)
3. [مصفوفة التبعيات بين المراحل](#3-مصفوفة-التبعيات)
4. [تفصيل السبرنتات (Sprints)](#4-تفصيل-السبرنتات)
5. [Sprint 0: تهيئة المشروع](#5-sprint-0)
6. [Sprint 1: إدارة المستخدمين](#6-sprint-1)
7. [Sprint 2: المقررات والتصنيفات](#7-sprint-2)
8. [Sprint 3: المحتوى التعليمي](#8-sprint-3)
9. [Sprint 4: الاختبارات](#9-sprint-4)
10. [Sprint 5: الواجبات والمناقشات](#10-sprint-5)
11. [Sprint 6: الإشعارات وتتبع الإكمال](#11-sprint-6)
12. [Sprint 7: المحادثات الفورية](#12-sprint-7)
13. [Sprint 8: المحتوى الاجتماعي](#13-sprint-8)
14. [Sprint 9: التحليلات والتقارير](#14-sprint-9)
15. [Sprint 10: المسابقات والتحفيز](#15-sprint-10)
16. [Sprint 11: الحصص المباشرة والمدفوعات](#16-sprint-11)
17. [Sprint 12: الإعدادات والتحسين](#17-sprint-12)
18. [Sprint 13: الاختبار والنشر](#18-sprint-13)
19. [إدارة المخاطر](#19-إدارة-المخاطر)
20. [معايير القبول (Definition of Done)](#20-معايير-القبول)
21. [بروتوكول التواصل والتتبع](#21-بروتوكول-التتبع)
22. [الملحقات](#22-الملحقات)

---

## 1. ملخص تنفيذي

### 1.1 نبذة عن المشروع

**EduSmartify** منصة تعليمية (LMS) متكاملة تتنافس مع Moodle و Blackboard. مبنية بمعمارية API-First مع 15 وحدة مستقلة، تدعم العربية RTL أولاً، وتعمل على الويب (Vue 3) والموبايل (Flutter) مع لوحة إدارة (Filament).

### 1.2 التقنيات الأساسية

| المكوّن | التقنية |
|---------|---------|
| Backend | Laravel 11+ (PHP 8.3), Sanctum, Horizon, Reverb |
| Admin Panel | Filament PHP 3 (SSR) |
| Frontend Web | Vue 3 + TypeScript + PrimeVue 4 + Pinia |
| Mobile | Flutter 3 + Riverpod + go_router |
| Database | MySQL 8.0 |
| Cache/Queue | Redis 7 |
| Storage | MinIO (S3-compatible) |
| Search | Meilisearch |
| WebSocket | Laravel Reverb |
| Video | FFmpeg (HLS) |

### 1.3 نظرة سريعة على الخطة

```
السبرنت  │ المرحلة                          │ المدة        │ التاريخ المتوقع
─────────┼──────────────────────────────────┼─────────────┼─────────────────
  S0     │ تهيئة المشروع                    │ 3 أيام      │ 01-03 مارس 2026
  S1     │ إدارة المستخدمين (User)           │ 7 أيام      │ 04-12 مارس
  S2     │ المقررات (Course)                 │ 7 أيام      │ 13-21 مارس
  S3     │ المحتوى التعليمي (Content)        │ 10 أيام     │ 22 مارس - 02 أبريل
  S4     │ الاختبارات (Quiz)                 │ 10 أيام     │ 03-16 أبريل
  S5     │ الواجبات والمناقشات              │ 7 أيام      │ 17-25 أبريل
  S6     │ الإشعارات + الإكمال              │ 7 أيام      │ 26 أبريل - 04 مايو
  S7     │ المحادثات (Chat)                  │ 7 أيام      │ 05-13 مايو
  S8     │ المحتوى الاجتماعي               │ 5 أيام      │ 14-20 مايو
  S9     │ التحليلات والتقارير              │ 7 أيام      │ 21-29 مايو
  S10    │ المسابقات والتحفيز              │ 5 أيام      │ 30 مايو - 05 يونيو
  S11    │ الحصص المباشرة + المدفوعات       │ 7 أيام      │ 06-14 يونيو
  S12    │ الإعدادات والتحسين              │ 7 أيام      │ 15-23 يونيو
  S13    │ الاختبار والنشر                  │ 5 أيام      │ 24-30 يونيو
─────────┼──────────────────────────────────┼─────────────┼─────────────────
         │ الإجمالي                         │ ~94 يوم     │ مارس → يونيو 2026
```

### 1.4 المخرجات الرئيسية (Deliverables)

| # | المخرج | الوصف |
|---|--------|-------|
| D1 | **Laravel Backend API** | REST API كامل مع 15 وحدة، 100+ endpoint |
| D2 | **Filament Admin Panel** | لوحة إدارة شاملة على `/admin` |
| D3 | **Vue 3 SPA** | واجهة ويب كاملة (طلاب + مدرسين) |
| D4 | **Flutter App** | تطبيق iOS + Android |
| D5 | **API Documentation** | توثيق كامل لكل endpoint (Scramble) |
| D6 | **Test Suite** | اختبارات بتغطية 80%+ |
| D7 | **Deployment** | بيئة إنتاج جاهزة مع SSL + Backup |

---

## 2. الجدول الزمني

### 2.1 مخطط زمني بصري (Gantt Text)

```
مارس 2026
الأسبوع 1  │████████░░░░░░░░░░░░│ S0: تهيئة المشروع
الأسبوع 2  │░░░████████████░░░░░│ S1: User Module
الأسبوع 3  │░░░░░░░░░░████████░░│ S1 (تابع) + S2: Course Module
الأسبوع 4  │░░░░░░░░░░░░░░██████│ S2 (تابع)

أبريل 2026
الأسبوع 5  │████████████████░░░░│ S3: Content Module
الأسبوع 6  │░░░░████████████████│ S3 (تابع) + S4: Quiz Module
الأسبوع 7  │░░░░░░░░████████████│ S4 (تابع)
الأسبوع 8  │████████████████░░░░│ S5: Assignment + Discussion

مايو 2026
الأسبوع 9  │░░░░████████████████│ S5 (تابع) + S6: Notification + Completion
الأسبوع 10 │████████████████░░░░│ S6 (تابع) + S7: Chat Module
الأسبوع 11 │░░░░░░░░████████████│ S7 (تابع) + S8: Social Feed
الأسبوع 12 │████████████████████│ S9: Analytics Module

يونيو 2026
الأسبوع 13 │████████████░░░░░░░░│ S10: Competition + Gamification
الأسبوع 14 │░░░░████████████████│ S10 (تابع) + S11: LiveSession + Payment
الأسبوع 15 │████████████████░░░░│ S11 (تابع) + S12: Settings + Polish
الأسبوع 16 │░░░░░░░░████████████│ S12 (تابع) + S13: Test + Deploy
الأسبوع 17 │████████░░░░░░░░░░░░│ S13: Deploy v1.0 🚀
```

### 2.2 نقاط الفحص (Milestones)

| # | Milestone | التاريخ المستهدف | المعيار | الحالة |
|---|-----------|-----------------|---------|-------|
| **M0** | البنية الأساسية جاهزة | 03 مارس | Laravel + Vue + Flutter + Filament تعمل | ✅ مكتمل |
| **M1** | المصادقة تعمل | 12 مارس | تسجيل/دخول/خروج على كل المنصات | ✅ مكتمل |
| **M2** | المقررات تعمل | 21 مارس | CRUD مقررات + تسجيل طلاب | ⬜ |
| **M3** | المحتوى يعمل | 02 أبريل | فيديو HLS + PDF + نصوص + رفع ملفات | ⬜ |
| **M4** | الاختبارات تعمل | 16 أبريل | 10 أنواع أسئلة + تصحيح آلي ويدوي | ⬜ |
| **M5** | MVP جاهز | 04 مايو | نظام تعليمي أساسي كامل (M0→M4 + واجبات + إشعارات) | ⬜ |
| **M6** | التواصل يعمل | 20 مايو | Chat + Social Feed + Push Notifications | ⬜ |
| **M7** | التحليلات جاهزة | 05 يونيو | تتبع + تقارير + مسابقات | ⬜ |
| **M8** | المنصة مكتملة | 23 يونيو | كل الميزات + مدفوعات + حصص مباشرة | ⬜ |
| **M9** | **الإطلاق v1.0** | **30 يونيو** | **اختبارات 80%+ + بيئة إنتاج + نسخ احتياطي** | ⬜ |

### 2.3 الإصدارات (Releases)

```
v0.1.0-alpha  (M2)  │ المستخدمين + المقررات فقط (عرض داخلي)
v0.2.0-alpha  (M4)  │ + المحتوى + الاختبارات (اختبار محدود)
v0.5.0-beta   (M5)  │ MVP - النواة الأساسية (اختبار موسع)
v0.8.0-beta   (M7)  │ + تواصل + تحليلات (اختبار مستخدمين حقيقيين)
v1.0.0        (M9)  │ الإطلاق الرسمي 🚀
```

---

## 3. مصفوفة التبعيات بين المراحل

### 3.1 خريطة التبعيات

```
S0 (تهيئة) ──────────────────────────────────────────► أساس كل شيء
    │
    ▼
S1 (User) ────────────────────────────────────────────► أساس كل الوحدات
    │
    ▼
S2 (Course) ──────────────────────────────────────────► أساس المحتوى التعليمي
    │
    ├────► S3 (Content) ──► S6b (Completion) ──► S10 (Competition)
    │          │
    │          ├────► S4 (Quiz) ──► S6b (Completion)
    │          │
    │          └────► S5a (Assignment) ──► S6b (Completion)
    │
    ├────► S5b (Discussion)
    │
    ├────► S7 (Chat) ─────────► يحتاج S6a (Notification) لـ push
    │
    ├────► S8 (Social Feed)
    │
    ├────► S11a (LiveSession)
    │
    └────► S11b (Payment) ──► يحتاج Enrollment من S2
    
S6a (Notification) ──► مستقل نسبياً (يحتاج User فقط)
S9  (Analytics) ──────► يحتاج كل الوحدات السابقة لتتبع أنشطتها
S12 (Setting) ────────► مستقل (يحتاج S0 فقط)
S13 (Deploy) ─────────► بعد اكتمال كل شيء
```

### 3.2 جدول التبعيات

| السبرنت | يعتمد على | يجب إكماله قبل |
|---------|-----------|---------------|
| S0 | — | كل شيء |
| S1 | S0 | S2, S6a, S7, S8, S9, S10, S11 |
| S2 | S1 | S3, S4, S5, S7, S8, S11 |
| S3 | S2 | S6b (Completion tracking) |
| S4 | S2, S3 (activities table) | S6b, S10 |
| S5 | S2, S3 (activities table) | S6b |
| S6 | S1 (notification), S3-S5 (completion) | S7 (push), S10 (badges) |
| S7 | S1, S2, S6a (push) | — |
| S8 | S1, S2 | — |
| S9 | S1, S2, S3, S4, S5 | — |
| S10 | S1, S6b (completion events) | — |
| S11 | S1, S2, S3 | — |
| S12 | S0 | S13 |
| S13 | الكل | — |

### 3.3 المسار الحرج (Critical Path)

```
S0 → S1 → S2 → S3 → S4 → S6 → S13
            ↓              ↓
           S5 → ─────────→ ↑

المدة الحرجة: 3 + 7 + 7 + 10 + 10 + 7 + 5 = 49 يوم (الحد الأدنى المطلق)
مع الوحدات الأخرى: ~94 يوم (واقعي)
```

> **تحذير:** أي تأخير في المسار الحرج يؤخر الإطلاق بالكامل. الأولوية القصوى لـ S0→S1→S2→S3→S4.

---

## 4. تفصيل السبرنتات

### 4.1 هيكل كل سبرنت

كل سبرنت يتبع نفس البنية:

```
يوم 1-2:    Backend (Migrations + Models + Services)
يوم 2-3:    Backend (Controllers + Routes + Resources + Policies)
يوم 3-4:    Backend (Events + Jobs + Filament)
يوم 4-5:    Frontend Vue (Pages + Components + Stores)
يوم 5-6:    Flutter (Screens + Providers + Widgets)
يوم 6-7:    Testing + Bug fixes + Integration
```

### 4.2 توزيع الجهد لكل سبرنت

```
Backend (Laravel + Filament):  ~45% من الوقت
Frontend (Vue 3):              ~25% من الوقت
Mobile (Flutter):              ~15% من الوقت
Testing + Integration:         ~15% من الوقت
```

### 4.3 قواعد التنفيذ للوكلاء

> **تعليمات ملزمة لوكلاء البرمجة:**

1. **ابدأ دائماً بالـ Backend:** Migrations → Models → Services → Controllers → Tests
2. **لا تبني Frontend بدون API جاهز:** API يجب أن يكون مختبراً أولاً
3. **كل مهمة مرقمة:** استخدم الترقيم (مثل 3.5) عند الإبلاغ عن التقدم
4. **اختبر كل endpoint:** Feature test بـ Pest قبل الانتقال
5. **Commit بعد كل مهمة مكتملة:** رسالة واضحة `feat(module): description`
6. **لا تتجاوز مرحلة بدون اجتياز التحقق** (✓) المدرج في نهاية كل سبرنت
7. **أبلغ عن العوائق فوراً:** لا تضيع وقتاً على مشكلة أكثر من 30 دقيقة

---

## 5. Sprint 0: تهيئة المشروع ✅ مكتمل

> **المدة:** 3 أيام | **التاريخ:** 01-03 مارس 2026 | **المرحلة:** Phase 0
> **الحالة:** ✅ **مكتمل** — 03 مارس 2026

### 5.1 الأهداف

- إعداد بنية المشروع الأساسية لكل المنصات الثلاث
- تثبيت جميع الحزم والتبعيات
- إعداد بيئة التطوير (Docker)
- التأكد من أن كل شيء يعمل معاً

### 5.2 المهام التفصيلية

#### اليوم 1: Laravel Backend

| # | المهمة | الأولوية | المدة | الناتج |
|---|--------|----------|-------|--------|
| 0.1 | إنشاء مشروع Laravel | حرجة | 15 دقيقة | `backend/` directory |
| 0.2 | تثبيت الحزم الأساسية | حرجة | 30 دقيقة | `composer.json` محدّث |
| 0.3 | تهيئة Filament PHP | حرجة | 45 دقيقة | `/admin/login` يعمل |
| 0.4 | إنشاء `ApiResponse` helper | حرجة | 30 دقيقة | `app/Support/ApiResponse.php` |
| 0.5 | إنشاء Middleware | عالية | 45 دقيقة | 3 middleware files |
| 0.6 | إعداد Exception Handler | عالية | 30 دقيقة | JSON error responses |
| 0.7 | إعداد CORS | عالية | 15 دقيقة | `config/cors.php` |

**تفاصيل 0.2 — الحزم المطلوبة:**
```bash
composer require nwidart/laravel-modules
composer require spatie/laravel-permission
composer require spatie/laravel-activitylog
composer require spatie/laravel-medialibrary
composer require laravel/sanctum
composer require laravel/reverb
composer require laravel/horizon
composer require laravel/scout
composer require meilisearch/meilisearch-php
composer require spatie/laravel-backup
composer require barryvdh/laravel-dompdf
composer require maatwebsite/excel
composer require league/flysystem-aws-s3-v3

# Development
composer require --dev pestphp/pest
composer require --dev pestphp/pest-plugin-laravel
composer require --dev laravel/pint
composer require --dev dedoc/scramble
```

**تفاصيل 0.4 — ApiResponse Helper:**
```php
// app/Support/ApiResponse.php
class ApiResponse {
    static function success($data, string $message = '', int $code = 200): JsonResponse
    static function created($data, string $message = 'Created'): JsonResponse
    static function error(string $message, int $code = 400, $errors = null): JsonResponse
    static function notFound(string $message = 'Not found'): JsonResponse
    static function forbidden(string $message = 'Forbidden'): JsonResponse
    static function paginated($resource): JsonResponse
    static function noContent(): JsonResponse
}
```

**تفاصيل 0.5 — Middleware:**
```
ForceJsonResponse    → يضيف Accept: application/json لكل طلب API
SetLocale           → يضبط اللغة من header Accept-Language
TrackActivity       → يسجل النشاط في activity_logs (non-blocking via queue)
```

#### اليوم 2: Vue 3 + Flutter + Docker

| # | المهمة | الأولوية | المدة | الناتج |
|---|--------|----------|-------|--------|
| 0.8 | إنشاء مشروع Vue 3 + تثبيت الحزم | حرجة | 45 دقيقة | `frontend/` directory |
| 0.9 | تهيئة Vue: i18n, axios, router, layouts, theme | حرجة | 2 ساعات | بنية Vue جاهزة |
| 0.10 | إنشاء مشروع Flutter | حرجة | 30 دقيقة | `mobile/` directory |
| 0.11 | تهيئة Flutter: theme, routing, dio, riverpod | حرجة | 2 ساعات | بنية Flutter جاهزة |

**تفاصيل 0.8 — حزم Vue:**
```bash
npm create vite@latest frontend -- --template vue-ts
cd frontend
npm install primevue @primevue/themes primeicons
npm install pinia @pinia/colada
npm install vue-router@4
npm install axios
npm install vue-i18n@9
npm install laravel-echo pusher-js
npm install @vueuse/core
npm install sass
npm install -D vitest @vue/test-utils happy-dom
npm install -D @vitejs/plugin-vue
```

**تفاصيل 0.9 — ملفات Vue الأساسية:**
```
src/api/client.ts          → Axios instance + interceptors
src/router/index.ts        → Router setup + guards
src/stores/auth.store.ts   → Auth state (placeholder)
src/locales/ar.json        → ترجمة عربية
src/locales/en.json        → ترجمة إنجليزية  
src/layouts/AuthLayout.vue → تخطيط صفحات المصادقة
src/layouts/DashboardLayout.vue → تخطيط الداشبورد
src/layouts/GuestLayout.vue → تخطيط الزوار
src/assets/styles/main.scss → RTL styles
src/App.vue                → Root component
src/main.ts                → Entry point
```

**تفاصيل 0.11 — حزم Flutter:**
```yaml
# pubspec.yaml
dependencies:
  flutter_riverpod: ^2.5
  go_router: ^14.0
  dio: ^5.4
  freezed_annotation: ^2.4
  json_annotation: ^4.9
  flutter_secure_storage: ^9.0
  hive_flutter: ^1.1
  cached_network_image: ^3.3
  flutter_localizations:
    sdk: flutter
  intl: ^0.19.0

dev_dependencies:
  freezed: ^2.5
  json_serializable: ^6.7
  build_runner: ^2.4
  mockito: ^5.4
```

#### اليوم 3: Docker + التكامل + التحقق

| # | المهمة | الأولوية | المدة | الناتج |
|---|--------|----------|-------|--------|
| 0.12 | إعداد Docker Compose | حرجة | 1 ساعة | `docker-compose.yml` |
| 0.13 | إعداد `.env.example` لكل مشروع | عالية | 30 دقيقة | 3 ملفات `.env.example` |
| 0.14 | إعداد Git + .gitignore | عالية | 15 دقيقة | `.gitignore` شامل |
| 0.T1 | اختبار Health endpoint | حرجة | 15 دقيقة | `GET /api/v1/health → 200` |
| 0.T2 | اختبار Vue يعرض الصفحة | حرجة | 10 دقائق | الصفحة الرئيسية تظهر |
| 0.T3 | اختبار Flutter يعرض الشاشة | حرجة | 10 دقائق | الشاشة الرئيسية تظهر |
| 0.T4 | اختبار Filament login | حرجة | 10 دقائق | `/admin/login` يعمل |

**تفاصيل 0.12 — Docker Compose:**
```yaml
services:
  mysql:      # MySQL 8.0 on port 3306
  redis:      # Redis 7 on port 6379
  minio:      # MinIO on ports 9000/9001
  meilisearch: # Meilisearch on port 7700
  mailpit:    # Mail testing on ports 8025/1025
```

### 5.3 معايير القبول

```
✅ GET /api/v1/health → {"status":"ok","timestamp":"..."}
✅ Vue 3 SPA يعرض صفحة رئيسية بالعربية
✅ Flutter App يعرض شاشة رئيسية
✅ /admin/login يعرض صفحة تسجيل دخول Filament
✅ Docker services (MySQL, Redis, MinIO, Meilisearch) تعمل
✅ كل المشاريع الثلاثة تحت Git version control
✅ ApiResponse helper يعمل بجميع methods
✅ Middleware مسجل ويعمل
```

### 5.4 المخاطر والحلول

| المخاطر | الاحتمال | الحل |
|---------|----------|------|
| تعارض إصدارات الحزم | متوسط | تثبيت إصدارات محددة، اختبار التوافق |
| Docker لا يعمل على Windows | منخفض | استخدام XAMPP مباشرة كبديل |
| Filament لا يدعم RTL بالكامل | منخفض | تخصيص CSS يدوياً |

### 5.5 سجل التنفيذ (Execution Log)

> **تاريخ الإكمال الفعلي:** 03 مارس 2026

- بيئة التطوير: **XAMPP** (PHP 8.2.12, MySQL 8.0) بدلاً من Docker
- Laravel 12.53.0 + Filament v5.3.0 + Sanctum + Spatie Permission 7.2.3
- Vue 3 + TypeScript + Pinia + vue-router + vue-i18n + axios
- Flutter 3.38.1 + Dart 3.10.0 + Riverpod 2.6.1 + GoRouter + Dio
- جميع معايير القبول تحققت ✅

---

## 6. Sprint 1: إدارة المستخدمين ✅ مكتمل

> **المدة:** 7 أيام | **التاريخ:** 04-12 مارس 2026 | **المرحلة:** Phase 1
> **التبعيات:** S0 مكتمل
> **الحالة:** ✅ **مكتمل** — 12 مارس 2026

### 6.1 الأهداف

- نظام مصادقة كامل (تسجيل، دخول، خروج، نسيت كلمة المرور)
- إدارة مستخدمين مع 5 أدوار (super_admin, admin, teacher, student, parent)
- نظام صلاحيات متقدم (Spatie)
- مصادقة SPA (cookie) + Mobile (token)
- إدارة كاملة في Filament

### 6.2 المهام التفصيلية

#### Backend (أيام 1-4)

| # | المهمة | المدة | الملفات الناتجة |
|---|--------|-------|-----------------|
| 1.1 | إنشاء وحدة User | 15 دقيقة | `Modules/User/` scaffold |
| 1.2 | كتابة Migrations | 1 ساعة | 3 migration files |
| 1.3 | إنشاء Models + relationships | 1.5 ساعة | `User`, `ParentStudent`, `LoginSession` |
| 1.4 | إنشاء Enums | 30 دقيقة | `UserRole`, `DeviceType`, `ParentRelationship` |
| 1.5 | كتابة Services | 3 ساعات | `AuthService`, `UserService`, `ParentService` |
| 1.6 | كتابة Form Requests | 1.5 ساعة | 5+ request classes |
| 1.7 | كتابة API Resources | 1 ساعة | `UserResource`, `UserDetailResource`, `LoginSessionResource` |
| 1.8 | كتابة Controllers | 2 ساعات | `AuthController`, `UserController`, `ProfileController`, `ParentController` |
| 1.9 | تعريف API Routes | 30 دقيقة | `Routes/api.php` |
| 1.10 | كتابة Policies | 1 ساعة | `UserPolicy` |
| 1.11 | كتابة Observer | 30 دقيقة | `UserObserver` (UUID auto-generation) |
| 1.12 | كتابة Events + Listeners | 1 ساعة | `UserRegistered`, `UserLoggedIn` + listeners |
| 1.13 | كتابة Seeders | 1 ساعة | `RoleSeeder`, `PermissionSeeder`, `AdminUserSeeder` |
| 1.14 | إنشاء Filament Resources | 2 ساعات | `UserResource`, `RoleResource` + pages |
| 1.15 | Filament Widget | 30 دقيقة | `UsersStatsWidget` |

**API Endpoints المطلوبة:**
```
POST   /api/v1/auth/register           → تسجيل حساب جديد
POST   /api/v1/auth/login              → تسجيل دخول
POST   /api/v1/auth/logout             → تسجيل خروج
POST   /api/v1/auth/forgot-password    → طلب إعادة تعيين
POST   /api/v1/auth/reset-password     → إعادة تعيين كلمة المرور
GET    /api/v1/auth/me                 → بيانات المستخدم الحالي
PUT    /api/v1/profile                 → تعديل الملف الشخصي
PUT    /api/v1/profile/password        → تغيير كلمة المرور
POST   /api/v1/profile/avatar         → رفع صورة شخصية

GET    /api/v1/users                   → قائمة المستخدمين (admin)
POST   /api/v1/users                   → إنشاء مستخدم (admin)
GET    /api/v1/users/{uuid}            → عرض مستخدم
PUT    /api/v1/users/{uuid}            → تعديل مستخدم (admin)
DELETE /api/v1/users/{uuid}            → حذف مستخدم (admin)

GET    /api/v1/parents/children        → أبناء ولي الأمر
POST   /api/v1/parents/link            → ربط ولي أمر بطالب
```

**الأدوار والصلاحيات (Seeder):**
```
Roles: super_admin, admin, teacher, student, parent

Permissions:
├── users.view, users.create, users.edit, users.delete, users.import
├── courses.view, courses.create, courses.edit, courses.delete
├── quizzes.grade
├── assignments.grade
├── payments.view, payments.process, payments.refund
├── settings.view, settings.edit
├── reports.view, reports.export
└── ... (يُضاف مع كل وحدة جديدة)
```

#### Frontend Vue (أيام 4-5)

| # | المهمة | المدة | الملفات الناتجة |
|---|--------|-------|-----------------|
| 1.16 | صفحات المصادقة | 3 ساعات | `Login.vue`, `Register.vue`, `ForgotPassword.vue`, `ResetPassword.vue` |
| 1.17 | Auth Store | 2 ساعات | `stores/auth.store.ts` |
| 1.18 | Axios interceptor | 30 دقيقة | تحديث `api/client.ts` |
| 1.19 | Router guards | 1 ساعة | Auth guard middleware |
| 1.20 | Profile pages | 2 ساعات | `ProfileView.vue`, `EditProfileView.vue`, `ChangePasswordView.vue` |

#### Flutter (يوم 6)

| # | المهمة | المدة | الملفات الناتجة |
|---|--------|-------|-----------------|
| 1.21 | Auth screens | 3 ساعات | `LoginScreen`, `RegisterScreen`, `ForgotPasswordScreen` |
| 1.22 | Profile screens | 2 ساعات | `ProfileScreen`, `EditProfileScreen` |
| 1.23 | Navigation + auth guard | 1 ساعة | `app_router.dart` update |

#### Testing (يوم 7)

| # | المهمة | المدة |
|---|--------|-------|
| 1.T1 | Unit tests: AuthService, UserService | 2 ساعات |
| 1.T2 | Feature tests: كل API endpoint (15+ tests) | 3 ساعات |
| 1.T3 | Filament: CRUD tests | 1 ساعة |

### 6.3 معايير القبول

```
✅ تسجيل حساب جديد يعمل (email + password validation)
✅ تسجيل دخول يُرجع token (mobile) أو يضبط cookie (SPA)
✅ تسجيل خروج يلغي التوكنات
✅ نسيت/إعادة تعيين كلمة المرور يعمل
✅ Guards تمنع الوصول غير المصرح
✅ CRUD مستخدمين في Filament يعمل
✅ الأدوار (5) والصلاحيات مسجلة وتعمل
✅ ربط ولي الأمر بالطالب يعمل
✅ كل الاختبارات تمر (green) ✓
```

### 6.4 سجل التنفيذ (Execution Log)

> **تاريخ الإكمال الفعلي:** 12 مارس 2026

#### الملفات المُنشأة والمُعدّلة:

**Backend (Laravel 12 + Filament v5 + Spatie Permission 7.2.3):**
| الملف | الوصف |
|-------|-------|
| `database/migrations/2026_03_04_000001_modify_users_table_for_edusmartify.php` | uuid, first_name, last_name, phone, avatar, bio, locale, timezone, is_active, soft deletes |
| `database/migrations/2026_03_04_000002_create_parent_student_table.php` | ربط ولي الأمر بالطالب |
| `database/migrations/2026_03_04_000003_create_login_sessions_table.php` | جلسات الدخول |
| `app/Enums/UserRole.php`, `DeviceType.php`, `ParentRelationship.php` | Enums ثلاث |
| `app/Models/User.php`, `ParentStudent.php`, `LoginSession.php` | Models مع العلاقات |
| `app/Services/AuthService.php`, `UserService.php`, `ParentService.php` | طبقة الأعمال |
| `app/Http/Requests/Auth/*` (6 ملفات) | Form Requests للمصادقة |
| `app/Http/Requests/User/*` (3 ملفات) | Form Requests لإدارة المستخدمين |
| `app/Http/Resources/UserResource.php`, `UserDetailResource.php`, `LoginSessionResource.php` | API Resources |
| `app/Http/Controllers/Api/AuthController.php`, `UserController.php`, `ProfileController.php`, `ParentController.php` | Controllers |
| `app/Policies/UserPolicy.php` | سياسة الصلاحيات |
| `app/Observers/UserObserver.php` | مراقب (UUID + slug) |
| `app/Events/UserRegistered.php`, `UserLoggedIn.php` | أحداث |
| `database/seeders/RoleAndPermissionSeeder.php` | 18 صلاحية، 5 أدوار |
| `database/seeders/AdminUserSeeder.php` | 4 مستخدمين تجريبيين |
| `app/Filament/Resources/UserResource.php` + Pages + Widget | لوحة إدارة Filament |
| `routes/api.php` | 19 endpoint للـ API |

**Frontend Vue 3 (TypeScript + Pinia + vue-i18n):**
| الملف | الوصف |
|-------|-------|
| `src/stores/auth.store.ts` | Auth store مع error handling وTyped User interface |
| `src/api/auth.api.ts` | Auth API مع TypeScript interfaces |
| `src/views/auth/LoginView.vue` | صفحة تسجيل الدخول مع validation errors |
| `src/views/auth/RegisterView.vue` | صفحة التسجيل (first_name/last_name، 4 أدوار) |
| `src/views/auth/ForgotPasswordView.vue` | صفحة نسيت كلمة المرور |
| `src/views/auth/ResetPasswordView.vue` | صفحة إعادة تعيين كلمة المرور |
| `src/views/ProfileView.vue` | الملف الشخصي + تغيير كلمة المرور + رفع الصورة |
| `src/router/index.ts` | Route guards مع fetchUser عند التحديث |
| `src/locales/ar.json`, `en.json` | ترجمات المصادقة والملف الشخصي |

**Flutter (Riverpod + GoRouter + Dio):**
| الملف | الوصف |
|-------|-------|
| `lib/features/auth/data/models/user_model.dart` | UserModel مع fromJson/toJson |
| `lib/features/auth/data/repositories/auth_repository.dart` | Auth Repository (login, register, logout, me, etc.) |
| `lib/features/auth/providers/auth_provider.dart` | StateNotifier + AuthState |
| `lib/features/auth/presentation/login_screen.dart` | شاشة تسجيل الدخول |
| `lib/features/auth/presentation/register_screen.dart` | شاشة التسجيل |
| `lib/features/splash/presentation/splash_screen.dart` | شاشة البداية مع فحص المصادقة |
| `lib/features/home/presentation/profile_screen.dart` | شاشة الملف الشخصي |
| `lib/features/home/presentation/home_screen.dart` | الشاشة الرئيسية مع GoRouter |
| `lib/core/router/app_router.dart` | تحديث المسارات |

**اختبارات (PHPUnit 11.5 — 32 اختبار، 108 assertions):**
| الملف | عدد الاختبارات | الوصف |
|-------|---------------|-------|
| `tests/Feature/AuthApiTest.php` | 16 | تسجيل (4 أدوار)، دخول (صحيح/خاطئ/معطل)، me، خروج، نسيت كلمة المرور |
| `tests/Feature/ProfileApiTest.php` | 5 | تعديل الملف الشخصي، تغيير كلمة المرور، رفع الصورة |
| `tests/Feature/UserManagementApiTest.php` | 10 | CRUD مستخدمين (admin)، منع الوصول (student)، فلترة، بحث |
| **المجموع** | **32 اختبار** | **108 assertions — الكل أخضر ✅** |

#### ملاحظات تقنية:
- **Filament v5** (وليس v3): يستخدم `Filament\Schemas\Schema` بدل `Filament\Forms\Form`، خصائص `$navigationIcon` من نوع `BackedEnum|string|null`
- **PHPUnit 11** (وليس Pest): المشروع لا يستخدم Pest
- مصادقة SPA (cookie) + Mobile (token) عبر Sanctum
- Demo accounts: `admin@edusmartify.com`, `teacher@edusmartify.com`, `student@edusmartify.com`, `parent@edusmartify.com` (كلمة المرور: `password`)

---

## 7. Sprint 2: المقررات والتصنيفات

> **المدة:** 7 أيام | **التاريخ:** 13-21 مارس 2026 | **المرحلة:** Phase 2
> **التبعيات:** S1 مكتمل

### 7.1 الأهداف

- نظام تصنيفات هرمي (parent-child)
- CRUD كامل للمقررات مع حالات (draft/published/archived)
- أقسام داخل المقرر (sections) مع ترتيب
- تسجيل طلاب بـ 4 طرق (open, approval, payment, key)
- مجموعات طلاب داخل المقرر

### 7.2 المهام التفصيلية

| # | المهمة | المدة | التفاصيل |
|---|--------|-------|----------|
| 2.1 | إنشاء وحدة Course | 15 دقيقة | `php artisan module:make Course` |
| 2.2 | Migrations | 1.5 ساعة | 7 جداول: categories, courses, course_sections, course_teachers, enrollments, course_groups, course_group_members |
| 2.3 | Models + relationships | 2 ساعات | 7 models مع العلاقات |
| 2.4 | Enums | 30 دقيقة | `CourseStatus`, `EnrollmentStatus`, `EnrollmentMethod`, `CourseVisibility` |
| 2.5 | Services | 3 ساعات | `CategoryService`, `CourseService`, `SectionService`, `EnrollmentService`, `GroupService` |
| 2.6 | Form Requests + Resources + Controllers + Routes | 4 ساعات | CRUD endpoints كاملة |
| 2.7 | Policies | 1 ساعة | `CoursePolicy`, `SectionPolicy`, `EnrollmentPolicy` |
| 2.8 | Observers | 30 دقيقة | `CourseObserver`, `EnrollmentObserver` |
| 2.9 | Filament Resources | 3 ساعات | `CategoryResource`, `CourseResource` + RelationManagers |
| 2.10 | Seeders | 1 ساعة | بيانات تجريبية |
| 2.11 | Vue: CourseListView | 2 ساعات | شبكة + فلاتر + بحث |
| 2.12 | Vue: CourseDetailView | 2 ساعات | نظرة عامة + مدرسين |
| 2.13 | Vue: CourseContentView | 1.5 ساعة | أقسام + أنشطة (عناوين فقط) |
| 2.14 | Vue: Course Store + EnrollButton | 1.5 ساعة | Pinia store + زر التسجيل |
| 2.15 | Flutter: Course screens | 3 ساعات | `CourseListScreen`, `CourseDetailScreen`, `CourseContentScreen` |
| 2.T1 | Backend tests | 2 ساعات | Unit + Feature tests |

**API Endpoints المطلوبة:**
```
# Categories
GET    /api/v1/categories                    → قائمة هرمية
POST   /api/v1/categories                    → إنشاء (admin)
PUT    /api/v1/categories/{id}               → تعديل
DELETE /api/v1/categories/{id}               → حذف

# Courses
GET    /api/v1/courses                       → قائمة المقررات (filterable)
POST   /api/v1/courses                       → إنشاء (teacher/admin)
GET    /api/v1/courses/{uuid}                → تفاصيل المقرر
PUT    /api/v1/courses/{uuid}                → تعديل
DELETE /api/v1/courses/{uuid}                → حذف (soft)
POST   /api/v1/courses/{uuid}/duplicate      → نسخ مقرر
GET    /api/v1/courses/{uuid}/sections       → أقسام المقرر

# Sections
POST   /api/v1/courses/{uuid}/sections       → إنشاء قسم
PUT    /api/v1/sections/{id}                 → تعديل
DELETE /api/v1/sections/{id}                 → حذف
PUT    /api/v1/courses/{uuid}/sections/reorder → إعادة ترتيب

# Enrollment
POST   /api/v1/courses/{uuid}/enroll         → تسجيل في مقرر
POST   /api/v1/courses/{uuid}/unenroll       → إلغاء التسجيل
GET    /api/v1/courses/{uuid}/students       → طلاب المقرر
PUT    /api/v1/enrollments/{id}/approve      → موافقة (teacher)
GET    /api/v1/my/courses                    → مقرراتي

# Groups
GET    /api/v1/courses/{uuid}/groups         → مجموعات المقرر
POST   /api/v1/courses/{uuid}/groups         → إنشاء مجموعة
```

### 7.3 معايير القبول

```
✅ CRUD تصنيفات هرمية يعمل (2+ مستوى)
✅ CRUD مقررات مع حالات (draft → published → archived) يعمل
✅ أقسام المقرر مع إعادة ترتيب (drag & drop) يعمل
✅ تسجيل الطلاب بالطرق الأربع: open, approval, payment, key
✅ موافقة المدرس على التسجيل (approval mode) يعمل
✅ عرض المقررات مع فلاتر (تصنيف، حالة، بحث) يعمل
✅ نسخ مقرر (duplicate) يعمل
✅ Filament: إدارة كاملة للمقررات والتصنيفات
✅ كل الاختبارات تمر ✓
```

---

## 8. Sprint 3: المحتوى التعليمي

> **المدة:** 10 أيام | **التاريخ:** 22 مارس - 02 أبريل 2026 | **المرحلة:** Phase 3
> **التبعيات:** S2 مكتمل
> **⚠️ هذا أطول سبرنت — يتضمن معالجة الفيديو ودعم SCORM/H5P**

### 8.1 الأهداف

- جدول `activities` الموحد لكل أنواع المحتوى
- 8 أنواع محتوى: text, video, pdf, document, audio, image, embed, SCORM/H5P
- رفع ملفات بالأجزاء (chunked upload) مع شريط تقدم
- معالجة فيديو بالخلفية (FFmpeg → HLS)
- عارض SCORM مع واجهة تتبع

### 8.2 المهام التفصيلية (مفصّلة لأنها الأكثر تعقيداً)

#### أيام 1-2: Backend Core

| # | المهمة | الملفات |
|---|--------|---------|
| 3.1 | إنشاء وحدة Content | `Modules/Content/` |
| 3.2 | Migrations (8 جداول) | `activities`, `content_text`, `content_video`, `content_file`, `content_audio`, `content_embed`, `content_scorm`, `content_h5p` |
| 3.3 | Models مع polymorphic | 8 models + relationships |
| 3.4 | Enums | `ActivityType`, `ContentType`, `VideoSource`, `ProcessingStatus` |

#### أيام 3-4: Backend Services + Jobs

| # | المهمة | التفاصيل |
|---|--------|----------|
| 3.5a | `ActivityService` | CRUD أنشطة + ترتيب |
| 3.5b | `ContentService` | إنشاء المحتوى حسب النوع (Strategy Pattern) |
| 3.5c | `FileUploadService` | رفع عادي + chunked + تخزين MinIO |
| 3.5d | `VideoProcessingService` | استدعاء FFmpeg + إنشاء HLS |
| 3.5e | `ScormService` | فك ZIP + تحليل imsmanifest.xml |
| 3.5f | `H5pService` | معالجة حزم H5P |
| 3.6a | `ProcessVideoJob` | تحويل HLS بالخلفية |
| 3.6b | `GenerateVideoThumbnailJob` | استخراج صورة مصغرة |
| 3.6c | `ConvertDocumentToPdfJob` | تحويل Word/PPT إلى PDF |
| 3.6d | `ExtractScormPackageJob` | فك وتحليل SCORM |

#### أيام 5-6: Backend API + Filament

| # | المهمة |
|---|--------|
| 3.7 | Form Requests + Resources + Controllers + Routes |
| 3.8 | Chunked Upload endpoint |
| 3.9 | Filament ActivityResource |
| 3.10 | إعداد MinIO storage disk |

#### أيام 7-8: Frontend Vue

| # | المهمة | المكون |
|---|--------|--------|
| 3.11 | ContentViewer.vue | حاوية ذكية تختار المكون حسب النوع |
| 3.12 | TextContent.vue | عرض HTML منسق |
| 3.13 | VideoPlayer.vue | Video.js + HLS.js + تتبع المشاهدة |
| 3.14 | PdfViewer.vue | PDF.js + تتبع الصفحات |
| 3.15 | FileDownload.vue | عرض معلومات + زر تنزيل |
| 3.16 | ScormPlayer.vue | iframe + SCORM RTE API |
| 3.17 | H5pPlayer.vue | iframe + H5P xAPI |
| 3.18 | EmbedViewer.vue | iframe آمن |
| 3.19 | FileUploader.vue | chunked upload + progress bar |
| 3.20 | RichTextEditor.vue | TipTap مع RTL + صور + فيديو |
| 3.21 | واجهة إدارة الأنشطة للمدرس | إنشاء/تعديل/حذف/ترتيب |

#### يوم 9: Flutter

| # | المهمة |
|---|--------|
| 3.22 | Content widgets: Text, Video (Chewie), PDF, File, Embed (WebView) |
| 3.23 | File upload مع progress bar |

#### يوم 10: Testing + Integration

| # | المهمة |
|---|--------|
| 3.T1 | Unit tests: ActivityService, FileUploadService |
| 3.T2 | Feature tests: كل endpoint |
| 3.T3 | Integration: رفع فيديو → FFmpeg → HLS → مشاهدة |

**API Endpoints المطلوبة:**
```
# Activities
GET    /api/v1/sections/{id}/activities      → أنشطة القسم
POST   /api/v1/sections/{id}/activities      → إنشاء نشاط
GET    /api/v1/activities/{uuid}             → عرض نشاط + محتواه
PUT    /api/v1/activities/{uuid}             → تعديل
DELETE /api/v1/activities/{uuid}             → حذف
PUT    /api/v1/sections/{id}/activities/reorder → إعادة ترتيب

# Upload
POST   /api/v1/upload                        → رفع ملف عادي
POST   /api/v1/upload/chunk                  → رفع جزء
POST   /api/v1/upload/complete               → تجميع الأجزاء

# Video
GET    /api/v1/activities/{uuid}/video/stream → HLS manifest URL
GET    /api/v1/activities/{uuid}/video/status → حالة المعالجة

# SCORM
GET    /api/v1/activities/{uuid}/scorm/launch → رابط SCORM player
POST   /api/v1/activities/{uuid}/scorm/track  → تسجيل بيانات CMI
```

### 8.3 معايير القبول

```
✅ كل أنواع المحتوى (8) تُعرض بشكل صحيح
✅ رفع فيديو → معالجة FFmpeg → HLS streaming → مشاهدة ✓
✅ رفع ملفات بالأجزاء (chunked) مع شريط تقدم ✓
✅ PDF يعرض بشكل صحيح مع تنقل بين الصفحات
✅ SCORM يعمل مع تتبع الحالة (lesson_status, score)
✅ محرر نصوص غني (TipTap) يعمل بالعربية RTL
✅ MinIO يخزن الملفات في البنية الصحيحة
✅ صورة مصغرة تُولّد تلقائياً للفيديو
✅ إدارة الأنشطة (إنشاء/تعديل/حذف/ترتيب) تعمل للمدرس
✅ كل الاختبارات تمر ✓
```

---

## 9-18: الملخص التنفيذي للسبرنتات 4-13

> **ملاحظة:** السبرنتات 4-13 تتبع نفس البنية التفصيلية أعلاه. فيما يلي الملخص التنفيذي مع أهم النقاط.

---

### Sprint 4: الاختبارات (Quiz) — 10 أيام

**المحاور الرئيسية:**
- بنك أسئلة مع تصنيف وترقيم
- 10 أنواع أسئلة (MCQ, True/False, Fill Blank, Matching, Ordering, Short Answer, Essay, Hotspot, Drag & Drop, Multiple Answer)
- تصحيح تلقائي فوري (8 أنواع) + يدوي (Essay, Short Answer)
- إعدادات متقدمة: وقت محدد، محاولات متعددة، خلط أسئلة/خيارات
- Auto-save كل 30 ثانية للإجابات غير المسلّمة

**المهام الحرجة:**
```
4.5  GradingService    → التصحيح التلقائي لـ 8 أنواع (أعقد service)
4.9  QuizAttemptView   → أعقد صفحة (timer + navigation + auto-save + confirm exit)
4.10 Question components → 10 مكونات مختلفة (أكبر عدد مكونات في سبرنت واحد)
```

**عدد Endpoints:** ~15 endpoint
**عدد الجداول:** 7 جداول
**⚠️ أعلى مخاطر تعقيد في المشروع**

---

### Sprint 5: الواجبات والمناقشات — 7 أيام

**المحاور الرئيسية:**
- تسليم واجبات (file/text/url) مع عدة محاولات
- تقييم مع ملاحظات + ملف ملاحظات مرفق
- تسليم متأخر مع خصم درجات
- منتديات نقاش مع مواضيع وردود متداخلة
- تقييم المشاركة (graded forums)

**المهام الحرجة:**
```
5.1-5.3  Assignment module   → تسليم + تقييم + late penalty
5.4-5.6  Discussion module   → threaded replies + graded participation
```

**عدد Endpoints:** ~18 endpoint
**عدد الجداول:** 6 جداول

---

### Sprint 6: الإشعارات وتتبع الإكمال — 7 أيام

**المحاور الرئيسية:**
- 10+ Notification classes (Laravel)
- 3 قنوات: داخل التطبيق، Push (FCM), بريد إلكتروني
- تفضيلات إشعارات لكل مستخدم
- تسجيل أجهزة Push
- تتبع إكمال النشاطات (تلقائي ليدوي)
- شروط وصول مركبة (prerequisite, grade, date, group)
- إصدار شهادات PDF عند إكمال المقرر

**المهام الحرجة:**
```
6.6-6.7   CompletionService          → منطق معقد (كيف نحسب الإكمال لكل نوع)
6.8       AccessRestrictionService   → شروط مركبة (AND/OR) لتقييد الوصول
6.9       Certificate generation     → DomPDF + قالب HTML
```

**عدد Endpoints:** ~12 endpoint
**عدد الجداول:** 7 جداول

---

### Sprint 7: المحادثات الفورية (Chat) — 7 أيام

**المحاور الرئيسية:**
- محادثات خاصة (1-1) ومجموعات ومحادثات مقرر
- WebSocket real-time عبر Laravel Reverb
- مؤشر كتابة (typing indicator) + مؤشر قراءة (read receipts)
- إرسال صور/ملفات/صوت
- رد على رسالة (reply) + تعديل + حذف
- infinite scroll + lazy loading

**المهام الحرجة:**
```
7.1-7.5   WebSocket Events + Broadcasting channels + Reverb setup
7.7       ConversationView   → أعقد مكون UI (infinite scroll + real-time + attachments)
```

**⚠️ أول استخدام فعلي لـ WebSocket — قد يحتاج debug إضافي**

**عدد Endpoints:** ~10 endpoint
**عدد الجداول:** 4 جداول

---

### Sprint 8: المحتوى الاجتماعي (Social Feed) — 5 أيام

**المحاور الرئيسية:**
- منشورات (نص/صورة/فيديو/مستند/رابط) داخل المقرر أو عام
- إعجاب + تعليقات (مستوى واحد)
- تثبيت منشورات
- رقابة المحتوى (pending → published/rejected)

**أبسط سبرنت** — يعتمد على أنماط مكررة من S7 و S5.

**عدد Endpoints:** ~10 endpoint
**عدد الجداول:** 4 جداول

---

### Sprint 9: التحليلات والتقارير — 7 أيام

**المحاور الرئيسية:**
- تتبع شامل لكل حدث (activity logs)
- تتبع مشاهدة الفيديو بالثانية (watched segments)
- تتبع قراءة المستندات بالصفحة
- تتبع SCORM (CMI data)
- تتبع مدة الجلسات (heartbeat)
- لوحة معلومات المدرس (ApexCharts)
- تصدير تقارير PDF/Excel

**المهام الحرجة:**
```
9.1-9.3   TrackingService    → تجميع بيانات من عدة جداول
9.5       ReportService      → تقارير معقدة بإحصائيات مجمعة
9.9-9.12  Teacher Dashboard  → رسوم بيانية متعددة (ApexCharts)
```

**عدد Endpoints:** ~8 endpoint
**عدد الجداول:** 5 جداول

---

### Sprint 10: المسابقات والتحفيز — 5 أيام

**المحاور الرئيسية:**
- نظام نقاط XP (يُمنح تلقائياً عند أنشطة محددة)
- شارات (badges) مع معايير تلقائية
- لوحة متصدرين (leaderboard) في المقرر
- مسابقات (quiz race, live quiz)
- مستوى المستخدم (level) يزداد بالنقاط

**جدول النقاط:**
```
تسجيل دخول يومي:    +2 XP
إكمال نشاط:          +5 XP
تسليم واجب:          +10 XP
اجتياز اختبار:       +15 XP
إكمال مقرر:          +50 XP
أول تعليق في منتدى:  +3 XP
مشاركة في مسابقة:    +5 XP
```

**عدد Endpoints:** ~10 endpoint
**عدد الجداول:** 6 جداول

---

### Sprint 11: الحصص المباشرة والمدفوعات — 7 أيام

**المحاور الرئيسية:**
- تكامل Jitsi Meet (أو Zoom API)
- جدولة حصص + تذكيرات
- تسجيل حضور تلقائي (join/leave)
- تسجيل الحصة (recording)
- بوابات دفع: Stripe, Tap (سعودي), دفع يدوي
- WebHook handling لتأكيد الدفع
- كوبونات خصم (نسبة/مبلغ ثابت)
- فواتير PDF تلقائية

**المهام الحرجة:**
```
11.4-11.7  Payment Gateway    → تكامل Stripe + Tap + Webhook
11.8       Invoice generation → فاتورة PDF مع QR code (ZATCA)
```

**عدد Endpoints:** ~15 endpoint
**عدد الجداول:** 6 جداول
**⚠️ يحتاج Stripe/Tap API keys للاختبار (sandbox mode)**

---

### Sprint 12: الإعدادات والتحسين — 7 أيام

**المحاور الرئيسية:**
- إعدادات المنصة (ديناميكية من DB مع cache)
- صفحات ثابتة (من Filament)
- بحث شامل عبر Meilisearch
- وضع الصيانة
- نسخ احتياطي (spatie/laravel-backup)
- Dark/Light mode
- تحسين الأداء (lazy loading, skeleton, error states)
- استجابة (responsive) على كل الشاشات
- صفحات خطأ (404, 403, 500)

**عدد Endpoints:** ~8 endpoint
**عدد الجداول:** 2 جداول

---

### Sprint 13: الاختبار والنشر — 5 أيام

**المحاور الرئيسية:**
- إكمال Unit/Feature tests (هدف: 80%+ coverage)
- Frontend tests (Vitest): مكونات حرجة
- Flutter tests: widget + integration
- Load testing: 500 مستخدم متزامن (Artillery/k6)
- Security audit: OWASP Top 10
- Performance audit: Lighthouse + DevTools
- إعداد VPS الإنتاجي
- Deploy script (zero-downtime)
- SSL + Backup cron
- API Documentation (Scramble)

**الترتيب اليومي:**
```
يوم 1: إكمال Backend tests + إصلاح أي bugs
يوم 2: Frontend/Flutter tests + Load testing
يوم 3: Security audit + Performance optimization
يوم 4: إعداد VPS + Deploy script + SSL
يوم 5: Deploy v1.0 + Smoke testing + Documentation
```

---

## 19. إدارة المخاطر

### 19.1 مصفوفة المخاطر

| # | الخطر | الاحتمال | التأثير | الخطورة | خطة التخفيف |
|---|-------|----------|---------|---------|------------|
| R1 | **تأخر معالجة الفيديو (FFmpeg)** | عالي | عالي | 🔴 حرج | اختبار FFmpeg مبكراً في S0، إعداد timeout + retry، تقليل الجودات إلى 2 بدل 4 |
| R2 | **تعقيد SCORM أكثر من المتوقع** | عالي | متوسط | 🟠 عالي | البدء بـ SCORM 1.2 فقط، تأجيل 2004 لمرحلة لاحقة |
| R3 | **WebSocket غير مستقر** | متوسط | عالي | 🟠 عالي | اختبار Reverb مبكراً في S0، فallow polling كـ fallback |
| R4 | **بوابات الدفع ترفض الاتصال** | متوسط | عالي | 🟠 عالي | إعداد Sandbox accounts مبكراً، البدء بـ Stripe (الأسهل) |
| R5 | **تعارض حزم Laravel** | متوسط | متوسط | 🟡 متوسط | تثبيت أصدارت محددة، اختبار التوافق في S0 |
| R6 | **أداء ضعيف مع بيانات كبيرة** | متوسط | متوسط | 🟡 متوسط | Indexes صحيحة، Eager loading، Redis cache |
| R7 | **RTL لا يعمل بشكل صحيح في PrimeVue** | منخفض | متوسط | 🟡 متوسط | PrimeVue 4 يدعم RTL أصلاً، تخصيص CSS عند الحاجة |
| R8 | **تأخر تنفيذ سبرنت** | عالي | متوسط | 🟠 عالي | Buffer في كل سبرنت (يوم إضافي)، تقليم الميزات غير الضرورية |
| R9 | **مشاكل ذاكرة مع ملفات كبيرة** | متوسط | متوسط | 🟡 متوسط | Chunked upload، Stream processing، حد أقصى للملف |
| R10 | **Flutter performance على أجهزة قديمة** | منخفض | منخفض | 🟢 منخفض | Lazy loading، const widgets، تجنب rebuilds |

### 19.2 خطة الطوارئ

> إذا تأخر المشروع عن الجدول المحدد:

**المستوى 1 — تأخر 1-2 أسبوع:**
- تقليم Social Feed (S8) إلى الأساسيات فقط (نص + صورة)
- تأجيل H5P لمرحلة لاحقة (الاكتفاء بـ SCORM)
- تبسيط Competition (S10) إلى نقاط + لوحة متصدرين فقط (بدون شارات)

**المستوى 2 — تأخر 3-4 أسابيع:**
- تأجيل Flutter للإصدار v1.1 (التركيز على الويب فقط)
- تأجيل LiveSession لمرحلة لاحقة
- تأجيل Payment لما بعد الإطلاق (البدء بمقررات مجانية)

**المستوى 3 — تأخر 5+ أسابيع:**
- إطلاق MVP (User + Course + Content + Quiz + Assignment) كـ v1.0
- كل شيء آخر في v2.0

### 19.3 الميزات القابلة للتأجيل (مرتبة بالأولوية)

```
يمكن تأجيلها بدون تأثير كبير:
1. H5P support                → v1.1
2. Hotspot + DragDrop questions → v1.1
3. Flutter app                → v1.1
4. Social Feed               → v1.1
5. Competition/Gamification   → v1.2
6. Live Session              → v1.2
7. SCORM 2004                → v1.2
8. Payment integration       → v1.2

لا يمكن تأجيلها (MVP):
1. Users + Auth              → v1.0 ✓
2. Courses + Categories      → v1.0 ✓
3. Content (text/video/pdf)  → v1.0 ✓
4. Quiz (6 أنواع أساسية)    → v1.0 ✓
5. Assignments               → v1.0 ✓
6. Notifications             → v1.0 ✓
7. Completion tracking       → v1.0 ✓
8. Basic Analytics           → v1.0 ✓
9. Filament Admin Panel      → v1.0 ✓
```

---

## 20. معايير القبول (Definition of Done)

### 20.1 معايير قبول كل مهمة

```
✅ الكود يعمل ويؤدي الغرض المطلوب
✅ الكود يتبع Coding Standards المحددة في PROJECT_SPEC.md §14
✅ لا يوجد أخطاء في IDE (no warnings/errors)
✅ تم كتابة اختبار واحد على الأقل
✅ الكود لا يكسر اختبارات سابقة (all tests pass)
✅ تم عمل Commit برسالة واضحة
```

### 20.2 معايير قبول كل سبرنت

```
✅ كل المهام المدرجة مكتملة
✅ كل نقاط التحقق (✓) في نهاية السبرنت محققة
✅ اختبارات Backend (Pest) تمر 100%
✅ لا يوجد errors في console (Vue + Flutter)
✅ Filament CRUD يعمل بالكامل للوحدة
✅ API Documentation محدثة (Scramble auto-generates)
✅ تم عمل merge إلى main branch
```

### 20.3 معايير قبول الإطلاق (v1.0)

```
✅ كل الوحدات الـ 15 مكتملة ومختبرة
✅ تغطية اختبارات Backend ≥ 80%
✅ Lighthouse score ≥ 90 (Performance, Accessibility)
✅ Load test: 500 مستخدم متزامن بدون أخطاء
✅ Security: OWASP Top 10 checklist passed
✅ SSL certificate (Let's Encrypt) مثبت
✅ Backup تلقائي يعمل يومياً
✅ Monitoring (Horizon + Pulse) يعمل
✅ API Documentation كاملة ومنشورة
✅ صفحات الخطأ (404, 403, 500) مخصصة
✅ وضع الصيانة يعمل
✅ RTL يعمل بشكل صحيح على كل الصفحات
✅ الواجهة متجاوبة (responsive) على mobile/tablet/desktop
```

---

## 21. بروتوكول التواصل والتتبع

### 21.1 تسمية الـ Commits

```
النمط: type(scope): description

الأنواع:
feat     → ميزة جديدة
fix      → إصلاح خطأ
refactor → إعادة هيكلة بدون تغيير السلوك
test     → إضافة/تعديل اختبارات
docs     → توثيق
style    → تنسيق كود
chore    → مهام صيانة (تحديث حزم، إعداد)
perf     → تحسين أداء

أمثلة:
feat(user): implement registration API endpoint
feat(course): add course duplication
fix(quiz): fix timer not stopping on submit
test(content): add video upload feature tests
refactor(chat): extract message service from controller
chore(deps): update laravel to 11.5
docs(api): update course endpoints documentation
```

### 21.2 تسمية الـ Branches

```
النمط: type/sprint-description

أمثلة:
feature/s0-project-setup
feature/s1-user-module
feature/s2-course-module
fix/s3-video-processing-timeout
hotfix/auth-token-expiry
```

### 21.3 تتبع التقدم

عند الإبلاغ عن التقدم، استخدم هذا النموذج:

```
📊 تقرير تقدم Sprint X — يوم Y/Z

✅ المهام المكتملة:
  - [X.1] وصف المهمة
  - [X.2] وصف المهمة

🔄 قيد التنفيذ:
  - [X.3] وصف المهمة (50%)

⏳ متبقي:
  - [X.4] وصف المهمة
  - [X.5] وصف المهمة

🚧 عوائق:
  - وصف العائق + الحل المقترح

📈 التقدم العام: XX%
```

---

## 22. الملحقات

### 22.1 خريطة الملفات المرجعية

| الملف | الغرض | حالته |
|-------|--------|-------|
| `PROJECT_SPEC.md` | المواصفات الوظيفية الشاملة (2660 سطر) | ✅ مكتمل |
| `docs/database/DATABASE_SCHEMA.md` | مخطط قاعدة البيانات التفصيلي (50+ جدول) | ✅ مكتمل |
| `docs/architecture/ARCHITECTURE.md` | القرارات المعمارية وأنماط التصميم | ✅ مكتمل |
| `docs/DEVELOPMENT_PLAN.md` | خطة التطوير التفصيلية (هذا الملف) | ✅ مكتمل |

### 22.2 ملخص الأرقام

| المقياس | القيمة |
|---------|--------|
| عدد الوحدات (Modules) | 15 |
| عدد جداول قاعدة البيانات | 50+ |
| عدد API Endpoints (تقديري) | 120+ |
| عدد صفحات Vue | 40+ |
| عدد شاشات Flutter | 30+ |
| عدد Filament Resources | 15+ |
| عدد الاختبارات (هدف) | 300+ |
| مدة التنفيذ | ~94 يوم عمل |
| عدد السبرنتات | 14 (S0-S13) |
| عدد نقاط الفحص (Milestones) | 10 (M0-M9) |

### 22.3 جدول أنواع الأسئلة والتصحيح

| النوع | التصحيح | التعقيد | السبرنت |
|-------|---------|---------|---------|
| Multiple Choice | تلقائي | منخفض | S4 |
| Multiple Answer | تلقائي | منخفض | S4 |
| True/False | تلقائي | منخفض | S4 |
| Fill Blank | تلقائي | متوسط | S4 |
| Matching | تلقائي | متوسط | S4 |
| Ordering | تلقائي | متوسط | S4 |
| Short Answer | يدوي + تلقائي (regex) | متوسط | S4 |
| Essay | يدوي | منخفض (التصحيح) / عالي (UI) | S4 |
| Hotspot | تلقائي | عالي | S4 (قابل للتأجيل) |
| Drag & Drop | تلقائي | عالي | S4 (قابل للتأجيل) |

### 22.4 جدول أنواع المحتوى والتقنية

| النوع | التقنية (عرض) | التقنية (تخزين) | التتبع |
|-------|--------------|----------------|--------|
| Text | TipTap/HTML | DB (content_text) | وقت القراءة |
| Video | Video.js + HLS.js | MinIO (HLS segments) | watched_segments |
| PDF | PDF.js | MinIO | pages_viewed |
| Document | PDF preview | MinIO (أصلي + PDF) | وقت العرض |
| Audio | HTML5 Audio | MinIO | وقت الاستماع |
| Image | `<img>` | MinIO | مشاهدة |
| Embed | iframe | URL في DB | مشاهدة |
| SCORM | iframe + RTE API | MinIO (package) | CMI data |
| H5P | iframe + xAPI | MinIO (package) | xAPI statements |

### 22.5 أمر بدء العمل

> **للوكيل:** ابدأ بتنفيذ Sprint 0 باتباع المهام المرقمة (0.1 → 0.14) بالتتابع.
> اقرأ المواصفات التالية قبل البدء:
> 1. `PROJECT_SPEC.md` — المواصفات الوظيفية
> 2. `docs/database/DATABASE_SCHEMA.md` — مخطط قاعدة البيانات
> 3. `docs/architecture/ARCHITECTURE.md` — القرارات المعمارية
> 4. `docs/DEVELOPMENT_PLAN.md` — هذا الملف (خطة التطوير)

```bash
# البدء:
cd c:\xampp\htdocs\edusmartify
# تنفيذ المهمة 0.1: إنشاء مشروع Laravel
composer create-project laravel/laravel backend
```

---

> **نهاية خطة التطوير** — هذا الملف هو خارطة الطريق الرئيسية لتنفيذ مشروع EduSmartify.
> ابدأ من Sprint 0 واتبع الترتيب. لا تتجاوز سبرنت بدون اجتياز معايير القبول.
