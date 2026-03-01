# EduSmartify - منصة تعليمية متكاملة
# مواصفات المشروع الشاملة لوكلاء البرمجة

> **الإصدار:** 1.0.0
> **تاريخ التحديث:** 2026-03-01
> **الاسم الرمزي:** EduSmartify
> **الحالة:** مرحلة التخطيط والتصميم

---

## جدول المحتويات

1. [نظرة عامة على المشروع](#1-نظرة-عامة-على-المشروع)
2. [المعمارية التقنية](#2-المعمارية-التقنية)
3. [مجموعة التقنيات](#3-مجموعة-التقنيات)
4. [هيكل المشروع](#4-هيكل-المشروع)
5. [نظام الوحدات - التفصيل الكامل](#5-نظام-الوحدات---التفصيل-الكامل)
6. [تصميم API](#6-تصميم-api)
7. [واجهة الويب Vue 3](#7-واجهة-الويب-vue-3)
8. [تطبيق Flutter](#8-تطبيق-flutter)
9. [لوحة الإدارة Filament](#9-لوحة-الإدارة-filament)
10. [الأمان](#10-الأمان)
11. [الأداء والتحسين](#11-الأداء-والتحسين)
12. [البنية التحتية والنشر](#12-البنية-التحتية-والنشر)
13. [مراحل التنفيذ التفصيلية](#13-مراحل-التنفيذ-التفصيلية)
14. [معايير الكود والاختبار](#14-معايير-الكود-والاختبار)
15. [ملحقات ومراجع](#15-ملحقات-ومراجع)

---

## 1. نظرة عامة على المشروع

### 1.1 الهدف

بناء منصة تعليمية (LMS) متكاملة وقابلة للتوسع تنافس Moodle و Blackboard، مبنية على معمارية **API-first**، تدعم اللغة العربية RTL أولاً، وتعمل على الويب والموبايل. المنصة تُسمى **EduSmartify**.

### 1.2 الجمهور المستهدف

| السيناريو | الوصف |
|-----------|-------|
| **مدرس واحد** | يدير مقرراته وطلابه بشكل مستقل |
| **عدة مدرسين** | يتشاركون المنصة ويتعاونون |
| **مدرسة** | إدارة مركزية لجميع الصفوف والمقررات |
| **كلية / جامعة** | أقسام متعددة وتخصصات وأعداد كبيرة |

### 1.3 الحجم المستهدف

- **المرحلة الأولى:** حتى 1,000 مستخدم متزامن
- **قابلية التوسع:** معمارية تسمح بالتوسع لـ 10,000+ لاحقاً

### 1.4 المبادئ الأساسية

| المبدأ | التفصيل |
|--------|---------|
| **API-First** | كل الوظائف عبر REST API واحد يخدم الويب والموبايل |
| **Modular Architecture** | كل وحدة مستقلة قابلة للتفعيل/التعطيل عبر `nwidart/laravel-modules` |
| **RTL-First** | التصميم من اليمين لليسار أولاً مع دعم LTR |
| **Performance** | خفيفة وسريعة - أقل من 200ms لاستجابة API |
| **Security** | حماية شاملة متعددة الطبقات |
| **Offline-Ready** | تطبيق الموبايل يدعم المحتوى بدون إنترنت (مرحلة متقدمة) |
| **Scalable** | قابلة للتوسع أفقياً وعمودياً |
| **Accessible** | تتبع معايير WCAG 2.1 AA للوصولية |

### 1.5 الملخص الوظيفي (Feature Summary)

المنصة تدعم:

- **إدارة المستخدمين:** طلاب، مدرسين، أولياء أمور، مشرفين، ومساعدي تدريس
- **المقررات الدراسية:** هيكل هرمي (مقرر ← أقسام ← أنشطة) مع تصنيفات هرمية
- **المحتوى المتعدد:** نصوص منسقة، فيديو (HLS streaming)، PDF، Word، عروض تقديمية، صوت، صور
- **الأنشطة التفاعلية:** SCORM 1.2 & 2004، H5P، محتوى مضمن (iFrame/oEmbed)
- **الاختبارات:** 10+ أنواع أسئلة، بنك أسئلة، تصحيح تلقائي ويدوي، اختبارات تدريبية وامتحانات
- **الواجبات:** تسليم ملفات/نص/روابط مع تقييم وملاحظات
- **المناقشات:** منتديات نقاش مع ردود متداخلة وتقييم المشاركة
- **المحادثات الفورية:** خاصة وجماعية وعلى مستوى المقرر (WebSocket)
- **المحتوى الاجتماعي:** منشورات (نص/صور/فيديو) مع إعجاب وتعليقات كمنصات السوشيال ميديا
- **الإشعارات:** داخل التطبيق، Push للموبايل، بريد إلكتروني
- **تتبع الإكمال:** تلقائي ويدوي مع شروط مسبقة وتقييد الوصول
- **المسابقات:** مسابقات داخل المقررات، لوحات متصدرين، شارات، نقاط (Gamification)
- **الحصص المباشرة:** تكامل مع Jitsi/Zoom مع تسجيل حضور تلقائي
- **المدفوعات:** بوابات دفع إلكتروني + يدوي + كوبونات خصم
- **التحليلات والتتبع:** سجل شامل لكل أنشطة الطالب مع تقارير مفصلة

---

## 2. المعمارية التقنية

### 2.1 الرسم المعماري العام

```
┌──────────────────────────────────────────────────────────────┐
│                        العملاء (Clients)                      │
├──────────────┬───────────────┬──────────────┬────────────────┤
│   Flutter    │    Flutter    │   Vue 3 SPA  │   Filament     │
│   Android    │    iOS        │   (الطلاب/   │   Admin Panel  │
│   App        │    App        │    المدرسين) │   (المشرفين)   │
└──────┬───────┴───────┬───────┴──────┬───────┴───────┬────────┘
       │               │              │               │
       └───────────────┴──────┬───────┘               │
                              │                       │
                    REST API (JSON)            Filament (SSR)
                    + WebSocket               داخل Laravel
                              │                       │
              ┌───────────────┴───────────────────────┘
              │
              ▼
┌─────────────────────────────────────┐
│         Laravel 11+ Application     │
│                                     │
│  ┌─────────────────────────────┐   │
│  │    API Layer (Sanctum)      │   │
│  │    Routes → Controllers     │   │
│  │    FormRequests → Resources │   │
│  └──────────────┬──────────────┘   │
│                 │                   │
│  ┌──────────────▼──────────────┐   │
│  │    Service Layer            │   │
│  │    Business Logic           │   │
│  └──────────────┬──────────────┘   │
│                 │                   │
│  ┌──────────────▼──────────────┐   │
│  │    Model Layer (Eloquent)   │   │
│  │    Observers + Events       │   │
│  └─────────────────────────────┘   │
│                                     │
│  ┌─────────────────────────────┐   │
│  │  nwidart/laravel-modules    │   │
│  │  15 Independent Modules     │   │
│  └─────────────────────────────┘   │
│                                     │
│  ┌─────────────────────────────┐   │
│  │  Filament Admin Panel 3     │   │
│  │  Resources + Pages + Widgets│   │
│  └─────────────────────────────┘   │
└──────┬──────────┬──────────┬───────┘
       │          │          │
       ▼          ▼          ▼
┌─────────┐ ┌─────────┐ ┌──────────┐
│  MySQL  │ │  Redis  │ │  MinIO   │
│   8.0   │ │ Cache/  │ │  (S3)    │
│         │ │ Queue/  │ │  Files   │
│         │ │ Session │ │  Storage │
└─────────┘ └────┬────┘ └──────────┘
                 │
           ┌─────┴──────┐
           ▼            ▼
    ┌────────────┐ ┌──────────┐
    │  Laravel   │ │ Laravel  │
    │  Horizon   │ │ Reverb   │
    │  (Queues)  │ │(WebSocket)│
    └────────────┘ └──────────┘
```

### 2.2 تدفق البيانات (Data Flow)

```
المستخدم → Client (Flutter/Vue) → HTTP Request
  → Nginx (Reverse Proxy + SSL)
    → Laravel Router → Middleware (Auth, RateLimit, CORS, Locale)
      → Controller → FormRequest (Validation)
        → Service (Business Logic)
          → Model (Eloquent) → MySQL
        ← API Resource (Transform)
      ← JSON Response
    → Client
```

### 2.3 نمط التصميم لكل وحدة (Module Pattern)

> **تعليمات للوكيل:** كل وحدة يجب أن تتبع هذا الهيكل الداخلي بالضبط.

```
Modules/ModuleName/
├── Config/
│   └── config.php                 # إعدادات الوحدة
├── Database/
│   ├── Migrations/                # جداول قاعدة البيانات
│   ├── Seeders/                   # بيانات تجريبية
│   └── Factories/                 # مصانع للاختبار
├── App/
│   ├── Models/                    # Eloquent Models
│   ├── Http/
│   │   ├── Controllers/
│   │   │   └── Api/               # API Controllers
│   │   ├── Requests/              # Form Request Validation
│   │   ├── Resources/             # API Resources (JSON transform)
│   │   └── Middleware/            # Module-specific middleware
│   ├── Services/                  # Business Logic Layer
│   ├── Events/                    # Domain Events
│   ├── Listeners/                 # Event Handlers
│   ├── Notifications/             # Notification classes
│   ├── Policies/                  # Authorization Policies
│   ├── Observers/                 # Model Observers
│   ├── Enums/                     # PHP 8.3 Enums
│   ├── DTOs/                      # Data Transfer Objects
│   ├── Jobs/                      # Queue Jobs
│   └── Filament/
│       ├── Resources/             # Filament CRUD Resources
│       ├── Pages/                 # Filament Custom Pages
│       └── Widgets/               # Filament Dashboard Widgets
├── Routes/
│   ├── api.php                    # API routes for this module
│   └── web.php                    # Web routes (if needed)
├── Tests/
│   ├── Unit/                      # Unit tests
│   └── Feature/                   # Feature/Integration tests
├── Providers/
│   └── ModuleNameServiceProvider.php
└── module.json                    # Module manifest
```

---

## 3. مجموعة التقنيات (Tech Stack)

### 3.1 Backend

| التقنية | الإصدار | الاستخدام |
|---------|---------|-----------|
| PHP | 8.3+ | لغة البرمجة الأساسية |
| Laravel | 11.x | إطار العمل الرئيسي |
| Laravel Sanctum | 4.x | مصادقة API (tokens + sessions) |
| Laravel Reverb | 1.x | WebSocket server أصلي |
| Laravel Horizon | 5.x | مراقبة وإدارة الطوابير |
| Laravel Telescope | 5.x | تصحيح وتطوير (dev only) |
| Laravel Pulse | 1.x | مراقبة الأداء (production) |
| Laravel Scout | 10.x | بحث نصي كامل |
| Filament PHP | 3.x | لوحة إدارة متكاملة |
| nwidart/laravel-modules | 11.x | نظام الوحدات المستقلة |
| spatie/laravel-permission | 6.x | أدوار وصلاحيات دقيقة |
| spatie/laravel-activitylog | 4.x | سجل الأنشطة |
| spatie/laravel-medialibrary | 11.x | إدارة الملفات والوسائط |
| spatie/laravel-backup | 9.x | نسخ احتياطي تلقائي |
| maatwebsite/excel | 3.x | استيراد/تصدير Excel |
| barryvdh/laravel-dompdf | 3.x | توليد PDF (شهادات، فواتير) |
| intervention/image | 3.x | معالجة وضغط الصور |
| league/flysystem-aws-s3-v3 | 3.x | تخزين S3/MinIO |
| kreait/laravel-firebase | 5.x | Firebase Push Notifications |
| dedoc/scramble | 0.11+ | توليد API Documentation تلقائي |

### 3.2 Frontend (Vue 3 SPA)

| التقنية | الاستخدام |
|---------|-----------|
| Vue 3 (Composition API + `<script setup>`) | إطار العمل الأساسي |
| TypeScript | أمان الأنواع |
| Vite 6 | أداة البناء والتطوير |
| Vue Router 4 | التوجيه (lazy loading) |
| Pinia | إدارة الحالة |
| PrimeVue 4 | مكتبة المكونات (RTL-ready) |
| Axios | طلبات HTTP مع interceptors |
| Laravel Echo | استقبال أحداث WebSocket |
| vue-i18n 10 | ترجمة وتدويل (ar, en) |
| TipTap 2 | محرر نصوص غني WYSIWYG (RTL) |
| ApexCharts + vue3-apexcharts | رسوم بيانية تفاعلية |
| Day.js | تعامل مع التواريخ والأوقات |
| video.js + hls.js | تشغيل فيديو HLS |
| pdfjs-dist | عرض ملفات PDF |
| SortableJS | سحب وإفلات (drag & drop) |
| VueUse | composables مساعدة جاهزة |

### 3.3 Mobile (Flutter)

| التقنية | الاستخدام |
|---------|-----------|
| Flutter 3 + Dart 3.x | إطار العمل الأساسي |
| Riverpod | إدارة الحالة |
| Dio | طلبات HTTP مع interceptors |
| go_router | التوجيه مع guards |
| flutter_secure_storage | تخزين tokens آمن |
| firebase_messaging | إشعارات Push (FCM + APNs) |
| cached_network_image | تخزين صور مؤقت |
| video_player / chewie | تشغيل فيديو |
| flutter_pdfview | عرض PDF |
| web_socket_channel | WebSocket للمحادثات |
| hive / drift | تخزين محلي (offline) |
| flutter_local_notifications | إشعارات محلية |
| image_picker | التقاط صور للواجبات |
| freezed + json_serializable | نماذج بيانات immutable |

### 3.4 البنية التحتية

| التقنية | الاستخدام |
|---------|-----------|
| Ubuntu 22.04 LTS | نظام التشغيل |
| Nginx | خادم ويب + reverse proxy + SSL |
| PHP-FPM 8.3 | معالج PHP |
| MySQL 8.0 | قاعدة البيانات الرئيسية |
| Redis 7 | cache, sessions, queues, broadcasting |
| MinIO | تخزين ملفات S3-compatible (self-hosted) |
| Meilisearch | محرك بحث سريع (دعم عربي ممتاز) |
| FFmpeg | معالجة وتحويل الفيديو (HLS) |
| Supervisor | إدارة العمليات الخلفية |
| Certbot | شهادات SSL مجانية (Let's Encrypt) |

---

## 4. هيكل المشروع

### 4.1 المجلد الجذري

```
edusmartify/
├── backend/                          # Laravel Application
├── frontend/                         # Vue 3 SPA
├── mobile/                           # Flutter App
├── docs/                             # وثائق المشروع
│   ├── api/                          # API documentation
│   ├── database/                     # Database schema & ERD
│   │   └── DATABASE_SCHEMA.md
│   └── architecture/                 # Architecture decisions
│       └── ARCHITECTURE.md
├── docker/                           # Docker configs (للتطوير المحلي)
│   ├── docker-compose.yml
│   ├── nginx/
│   ├── php/
│   └── mysql/
├── scripts/                          # سكربتات مساعدة
│   ├── deploy.sh                     # نشر تلقائي
│   ├── backup.sh                     # نسخ احتياطي
│   └── setup.sh                      # إعداد بيئة التطوير
├── .github/                          # CI/CD workflows
│   └── workflows/
├── PROJECT_SPEC.md                   # هذا الملف
└── README.md                         # نظرة عامة سريعة
```

### 4.2 Backend (Laravel) - الهيكل التفصيلي

```
backend/
├── app/
│   ├── Console/
│   │   └── Commands/                 # Artisan commands مخصصة
│   ├── Exceptions/
│   │   └── Handler.php               # معالجة استثناءات API موحدة
│   ├── Http/
│   │   ├── Middleware/
│   │   │   ├── ForceJsonResponse.php # إجبار JSON response لكل API
│   │   │   ├── SetLocale.php         # تحديد اللغة من Accept-Language
│   │   │   └── TrackActivity.php     # تسجيل نشاط المستخدم تلقائياً
│   │   └── Kernel.php
│   ├── Models/
│   │   └── Concerns/                 # Traits مشتركة للنماذج
│   │       ├── HasUuid.php           # توليد UUID تلقائي
│   │       ├── HasSlug.php           # توليد slug من الاسم
│   │       └── Trackable.php         # تتبع التغييرات
│   ├── Providers/
│   └── Support/
│       ├── ApiResponse.php           # Helper لاستجابات API موحدة
│       └── helpers.php               # دوال مساعدة عامة
├── Modules/                          # ← كل الوحدات هنا (15 وحدة)
│   ├── User/
│   ├── Course/
│   ├── Content/
│   ├── Quiz/
│   ├── Assignment/
│   ├── Discussion/
│   ├── Chat/
│   ├── SocialFeed/
│   ├── Notification/
│   ├── Completion/
│   ├── Competition/
│   ├── LiveSession/
│   ├── Payment/
│   ├── Analytics/
│   └── Setting/
├── config/
├── database/
│   └── seeders/
│       └── DatabaseSeeder.php        # ينادي seeders كل الوحدات
├── routes/
│   ├── api.php                       # يُحمّل routes من كل وحدة
│   ├── web.php                       # Filament admin routes
│   └── channels.php                  # WebSocket broadcast channels
├── storage/
├── tests/
├── composer.json
├── .env.example
└── phpunit.xml
```

### 4.3 Frontend (Vue 3 SPA) - الهيكل التفصيلي

```
frontend/
├── public/
│   └── favicon.ico
├── src/
│   ├── main.ts                       # Entry point
│   ├── App.vue                       # Root component
│   ├── api/                          # طبقة API
│   │   ├── client.ts                 # Axios instance + interceptors
│   │   ├── auth.api.ts              # Auth endpoints
│   │   ├── courses.api.ts           # Course endpoints
│   │   ├── content.api.ts           # Content endpoints
│   │   ├── quiz.api.ts             # Quiz endpoints
│   │   ├── assignments.api.ts      # Assignment endpoints
│   │   ├── discussions.api.ts      # Discussion endpoints
│   │   ├── chat.api.ts             # Chat endpoints
│   │   ├── social.api.ts           # Social feed endpoints
│   │   ├── notifications.api.ts    # Notification endpoints
│   │   ├── payments.api.ts         # Payment endpoints
│   │   ├── analytics.api.ts        # Analytics endpoints
│   │   └── settings.api.ts         # Settings endpoints
│   ├── stores/                       # Pinia stores
│   │   ├── auth.store.ts
│   │   ├── courses.store.ts
│   │   ├── notifications.store.ts
│   │   ├── chat.store.ts
│   │   └── app.store.ts            # إعدادات عامة (theme, locale)
│   ├── router/
│   │   ├── index.ts                  # Router setup
│   │   ├── guards.ts                # Navigation guards (auth, roles)
│   │   └── routes/                  # Route definitions per module
│   │       ├── auth.routes.ts
│   │       ├── courses.routes.ts
│   │       ├── quiz.routes.ts
│   │       ├── chat.routes.ts
│   │       └── ...
│   ├── composables/                  # Vue Composables مشتركة
│   │   ├── useAuth.ts
│   │   ├── useApi.ts
│   │   ├── useWebSocket.ts
│   │   ├── useNotifications.ts
│   │   ├── useTracking.ts           # تسجيل أنشطة الطالب
│   │   ├── useTheme.ts
│   │   └── useLocale.ts
│   ├── components/
│   │   ├── common/                   # مكونات مشتركة عامة
│   │   │   ├── AppHeader.vue
│   │   │   ├── AppSidebar.vue
│   │   │   ├── AppFooter.vue
│   │   │   ├── DataTable.vue
│   │   │   ├── FileUploader.vue
│   │   │   ├── RichTextEditor.vue
│   │   │   ├── ConfirmDialog.vue
│   │   │   ├── EmptyState.vue
│   │   │   ├── SkeletonLoader.vue
│   │   │   └── SearchBar.vue
│   │   └── content/                  # مكونات عرض المحتوى
│   │       ├── ContentViewer.vue     # اختيار المكون حسب النوع
│   │       ├── TextContent.vue
│   │       ├── VideoPlayer.vue
│   │       ├── PdfViewer.vue
│   │       ├── FileDownload.vue
│   │       ├── ScormPlayer.vue
│   │       ├── H5pPlayer.vue
│   │       └── EmbedViewer.vue
│   ├── views/                        # صفحات (مرتبة حسب الوحدة)
│   │   ├── auth/
│   │   │   ├── LoginView.vue
│   │   │   ├── RegisterView.vue
│   │   │   └── ForgotPasswordView.vue
│   │   ├── dashboard/
│   │   │   └── DashboardView.vue
│   │   ├── courses/
│   │   │   ├── CourseListView.vue
│   │   │   ├── CourseDetailView.vue
│   │   │   ├── CourseContentView.vue
│   │   │   └── CourseManageView.vue  # للمدرس
│   │   ├── quiz/
│   │   │   ├── QuizAttemptView.vue
│   │   │   ├── QuizReviewView.vue
│   │   │   └── QuizManageView.vue
│   │   ├── assignments/
│   │   │   ├── AssignmentDetailView.vue
│   │   │   └── AssignmentSubmitView.vue
│   │   ├── discussions/
│   │   │   ├── DiscussionForumView.vue
│   │   │   └── DiscussionTopicView.vue
│   │   ├── chat/
│   │   │   ├── ChatListView.vue
│   │   │   └── ConversationView.vue
│   │   ├── social/
│   │   │   └── FeedView.vue
│   │   ├── profile/
│   │   │   ├── ProfileView.vue
│   │   │   └── EditProfileView.vue
│   │   ├── notifications/
│   │   │   └── NotificationsView.vue
│   │   ├── calendar/
│   │   │   └── CalendarView.vue
│   │   ├── competitions/
│   │   │   ├── LeaderboardView.vue
│   │   │   └── BadgesView.vue
│   │   ├── payments/
│   │   │   ├── CheckoutView.vue
│   │   │   └── PaymentHistoryView.vue
│   │   └── teacher/
│   │       ├── TeacherDashboardView.vue
│   │       └── CourseAnalyticsView.vue
│   ├── layouts/
│   │   ├── DefaultLayout.vue         # الطلاب والمدرسين
│   │   ├── AuthLayout.vue            # صفحات تسجيل الدخول
│   │   └── EmptyLayout.vue           # بدون شريط (اختبارات)
│   ├── i18n/
│   │   ├── index.ts
│   │   ├── ar.json                   # العربية
│   │   └── en.json                   # الإنجليزية
│   ├── assets/
│   │   ├── styles/
│   │   │   ├── main.scss
│   │   │   ├── _variables.scss
│   │   │   ├── _rtl.scss
│   │   │   └── _dark.scss
│   │   ├── images/
│   │   └── fonts/
│   ├── types/                        # TypeScript types
│   │   ├── models.ts                 # يعكس backend models
│   │   ├── api.ts                    # API response types
│   │   └── index.ts
│   └── utils/
│       ├── date.ts
│       ├── format.ts
│       ├── validation.ts
│       └── constants.ts
├── index.html
├── vite.config.ts
├── tsconfig.json
├── package.json
└── .env
```

### 4.4 Mobile (Flutter) - الهيكل التفصيلي

```
mobile/
├── lib/
│   ├── main.dart                     # Entry point
│   ├── app.dart                      # MaterialApp + Theme + Router
│   ├── core/
│   │   ├── config/
│   │   │   ├── app_config.dart       # Environment config (API URLs)
│   │   │   ├── theme.dart            # App theme (RTL, colors, fonts)
│   │   │   └── routes.dart           # go_router setup
│   │   ├── network/
│   │   │   ├── api_client.dart       # Dio instance + interceptors
│   │   │   ├── api_endpoints.dart    # All endpoint constants
│   │   │   └── api_exceptions.dart   # Error handling & mapping
│   │   ├── storage/
│   │   │   ├── secure_storage.dart   # Token storage
│   │   │   └── local_storage.dart    # Hive for caching
│   │   ├── services/
│   │   │   ├── notification_service.dart  # FCM + local notifications
│   │   │   ├── websocket_service.dart     # Chat WebSocket
│   │   │   └── download_service.dart      # File downloads
│   │   ├── utils/
│   │   │   ├── date_utils.dart
│   │   │   ├── validators.dart
│   │   │   └── constants.dart
│   │   └── widgets/                  # مكونات مشتركة reusable
│   │       ├── app_scaffold.dart
│   │       ├── loading_widget.dart
│   │       ├── error_widget.dart
│   │       ├── empty_state.dart
│   │       ├── file_uploader.dart
│   │       └── video_player_widget.dart
│   ├── features/                     # وحدات التطبيق (Clean Architecture)
│   │   ├── auth/
│   │   │   ├── data/
│   │   │   │   ├── models/           # JSON serializable models
│   │   │   │   ├── repositories/     # Repository implementations
│   │   │   │   └── datasources/      # API data sources
│   │   │   ├── domain/
│   │   │   │   ├── entities/         # Business entities
│   │   │   │   └── usecases/         # Use cases
│   │   │   └── presentation/
│   │   │       ├── providers/        # Riverpod providers
│   │   │       ├── screens/          # UI screens
│   │   │       └── widgets/          # Feature-specific widgets
│   │   ├── courses/   (same structure)
│   │   ├── content/   (same structure)
│   │   ├── quiz/      (same structure)
│   │   ├── assignments/ (same structure)
│   │   ├── chat/      (same structure)
│   │   ├── social_feed/ (same structure)
│   │   ├── notifications/ (same structure)
│   │   ├── profile/   (same structure)
│   │   ├── competitions/ (same structure)
│   │   ├── live_sessions/ (same structure)
│   │   └── payments/  (same structure)
│   └── l10n/                         # Localization
│       ├── app_ar.arb                # العربية
│       └── app_en.arb                # الإنجليزية
├── android/
├── ios/
├── test/
├── pubspec.yaml
└── analysis_options.yaml
```

---

## 5. نظام الوحدات - التفصيل الكامل

> **تعليمات للوكيل:** كل وحدة تُنشأ باستخدام: `php artisan module:make ModuleName`
> ثم يُبنى محتواها حسب الهيكل المذكور في القسم 2.3.
> قاعدة البيانات التفصيلية موجودة في ملف `docs/database/DATABASE_SCHEMA.md`.

---

### الوحدة 1: User Module (إدارة المستخدمين)

**الغرض:** إدارة جميع أنواع المستخدمين والمصادقة والصلاحيات وعلاقات أولياء الأمور.

**الأدوار (Roles):**
- `super_admin` - مشرف عام (كل الصلاحيات)
- `institution_admin` - مدير المؤسسة
- `teacher` - مدرس
- `assistant_teacher` - مساعد تدريس
- `student` - طالب
- `parent` - ولي أمر
- `content_creator` - مُنشئ محتوى

**API Endpoints:**

```
# المصادقة
POST   /api/v1/auth/register              # تسجيل حساب جديد
POST   /api/v1/auth/login                 # تسجيل دخول → إرجاع token
POST   /api/v1/auth/logout                # تسجيل خروج → إلغاء token
POST   /api/v1/auth/forgot-password       # طلب إعادة تعيين كلمة المرور
POST   /api/v1/auth/reset-password        # إعادة تعيين كلمة المرور
POST   /api/v1/auth/verify-email          # تأكيد البريد الإلكتروني
POST   /api/v1/auth/refresh               # تجديد Token
GET    /api/v1/auth/me                    # بيانات المستخدم الحالي

# إدارة المستخدمين (admin)
GET    /api/v1/users                      # قائمة المستخدمين (مع فلاتر وبحث)
POST   /api/v1/users                      # إنشاء مستخدم
GET    /api/v1/users/{uuid}               # تفاصيل مستخدم
PUT    /api/v1/users/{uuid}               # تعديل مستخدم
DELETE /api/v1/users/{uuid}               # حذف مستخدم (soft delete)
PUT    /api/v1/users/{uuid}/activate      # تفعيل/تعطيل حساب
POST   /api/v1/users/import               # استيراد من Excel/CSV
GET    /api/v1/users/export               # تصدير إلى Excel

# الملف الشخصي
GET    /api/v1/profile                    # ملفي الشخصي
PUT    /api/v1/profile                    # تعديل ملفي
POST   /api/v1/profile/avatar             # رفع صورة شخصية
PUT    /api/v1/profile/password           # تغيير كلمة المرور
PUT    /api/v1/profile/notifications      # تفضيلات الإشعارات

# ولي الأمر
GET    /api/v1/parents/children           # أبنائي (ولي أمر)
POST   /api/v1/parents/link              # ربط ولي أمر بطالب
DELETE /api/v1/parents/unlink/{id}        # إلغاء الربط
GET    /api/v1/parents/child/{id}/progress  # تقدم ابني في المقررات

# الأدوار والصلاحيات (admin)
GET    /api/v1/roles                      # قائمة الأدوار
POST   /api/v1/roles                      # إنشاء دور جديد
PUT    /api/v1/roles/{id}                 # تعديل دور
DELETE /api/v1/roles/{id}                 # حذف دور
```

**Validation Rules الرئيسية:**

```php
// RegisterRequest
'first_name' => 'required|string|max:100',
'last_name'  => 'required|string|max:100',
'email'      => 'required|email|unique:users',
'password'   => 'required|min:8|confirmed',
'role'       => 'sometimes|in:student,teacher,parent',

// UpdateProfileRequest
'first_name' => 'sometimes|string|max:100',
'last_name'  => 'sometimes|string|max:100',
'phone'      => 'sometimes|nullable|string|max:20',
'bio'        => 'sometimes|nullable|string|max:1000',
'locale'     => 'sometimes|in:ar,en',
'timezone'   => 'sometimes|timezone',
```

**Services:**
- `AuthService` → register, login, logout, refresh, resetPassword, verifyEmail
- `UserService` → CRUD, activate/deactivate, import/export
- `ParentService` → link, unlink, getChildren, getChildProgress

**Events:**
- `UserRegistered` → Listener: `SendVerificationEmail`
- `UserLoggedIn` → Listener: `RecordLoginSession`
- `UserDeactivated` → Listener: `RevokeAllTokens`, `SendDeactivationNotification`

**Filament Resources:**
- `UserResource` — CRUD كامل مع فلاتر (بالدور، الحالة، تاريخ التسجيل)، استيراد/تصدير
- `RoleResource` — إدارة الأدوار والصلاحيات
- Dashboard Widget: `UsersStatsWidget` (عدد المستخدمين، جدد اليوم، نشطين الآن)

---

### الوحدة 2: Course Module (إدارة المقررات)

**الغرض:** إدارة المقررات والتصنيفات الهرمية والأقسام والتسجيل والمجموعات.

**API Endpoints:**

```
# التصنيفات
GET    /api/v1/categories                 # شجرة التصنيفات الهرمية
POST   /api/v1/categories                 # إنشاء تصنيف (admin/teacher)
PUT    /api/v1/categories/{id}            # تعديل تصنيف
DELETE /api/v1/categories/{id}            # حذف تصنيف

# المقررات
GET    /api/v1/courses                    # مقرراتي (حسب دور المستخدم)
GET    /api/v1/courses/browse             # تصفح المقررات المتاحة للتسجيل
POST   /api/v1/courses                    # إنشاء مقرر (teacher+)
GET    /api/v1/courses/{uuid}             # تفاصيل المقرر
PUT    /api/v1/courses/{uuid}             # تعديل المقرر
DELETE /api/v1/courses/{uuid}             # حذف المقرر (soft)
POST   /api/v1/courses/{uuid}/duplicate   # نسخ المقرر بالكامل
PUT    /api/v1/courses/{uuid}/publish     # نشر/إلغاء نشر
GET    /api/v1/courses/{uuid}/students    # قائمة طلاب المقرر
GET    /api/v1/courses/{uuid}/progress    # تقدم جميع الطلاب

# أقسام المقرر
GET    /api/v1/courses/{uuid}/sections              # أقسام المقرر
POST   /api/v1/courses/{uuid}/sections              # إنشاء قسم
PUT    /api/v1/courses/{uuid}/sections/{id}         # تعديل قسم
DELETE /api/v1/courses/{uuid}/sections/{id}         # حذف قسم
PUT    /api/v1/courses/{uuid}/sections/reorder      # إعادة ترتيب الأقسام

# التسجيل في المقررات
POST   /api/v1/courses/{uuid}/enroll               # تسجيل في المقرر
DELETE /api/v1/courses/{uuid}/unenroll              # إلغاء التسجيل
POST   /api/v1/courses/{uuid}/enroll-students       # تسجيل طلاب متعددين (teacher+)
PUT    /api/v1/enrollments/{id}/status              # تغيير حالة التسجيل

# المجموعات
GET    /api/v1/courses/{uuid}/groups                # مجموعات المقرر
POST   /api/v1/courses/{uuid}/groups                # إنشاء مجموعة
PUT    /api/v1/courses/{uuid}/groups/{id}           # تعديل مجموعة
POST   /api/v1/courses/{uuid}/groups/{id}/members   # إضافة أعضاء
DELETE /api/v1/courses/{uuid}/groups/{id}/members/{userId}  # إزالة عضو
```

**Services:**
- `CategoryService` → CRUD, getTree, reorder
- `CourseService` → CRUD, duplicate (مع sections + activities), publish, archive
- `SectionService` → CRUD, reorder
- `EnrollmentService` → enroll, unenroll, suspend, activate, enrollByPayment, checkAccess, getProgress
- `GroupService` → CRUD, addMembers, removeMembers

**Business Logic المهم:**

```
طرق التسجيل في المقرر:
1. open: أي طالب يسجل بحرية
2. approval: يحتاج موافقة المدرس
3. payment: يفتح تلقائياً بعد الدفع
4. key: يحتاج مفتاح تسجيل (enrollment key)

نسخ المقرر (duplicate):
- ينسخ المقرر + جميع الأقسام + جميع الأنشطة + محتواها
- لا ينسخ الطلاب أو التسليمات
- ينسخ الاختبارات مع أسئلتها
```

---

### الوحدة 3: Content Module (المحتوى التعليمي)

**الغرض:** إدارة جميع أنواع المحتوى التعليمي (نص، فيديو، PDF، SCORM، H5P...).

**أنواع المحتوى المدعومة:**

| النوع | التفاصيل |
|-------|----------|
| **نص منسق** | محرر TipTap WYSIWYG مع RTL، صور مضمنة، معادلات رياضية (KaTeX) |
| **فيديو** | رفع فيديو مع معالجة خلفية (FFmpeg → HLS)، دعم YouTube/Vimeo embed |
| **PDF** | عارض PDF مدمج (PDF.js) مع تتبع الصفحات المقروءة |
| **ملفات Word/PPT** | تحويل لـ PDF للعرض + تنزيل الأصلي |
| **عروض تقديمية** | عرض شرائح تفاعلي في المتصفح |
| **صوت** | مشغل صوتي مع تتبع الاستماع |
| **SCORM 1.2 & 2004** | تشغيل حزم SCORM مع تتبع CMI كامل |
| **H5P** | تضمين أنشطة H5P التفاعلية مع تتبع النتائج |
| **تضمين خارجي** | iFrame لأي محتوى خارجي (oEmbed) |
| **روابط** | روابط خارجية مع تتبع النقر |

**API Endpoints:**

```
# الأنشطة
GET    /api/v1/sections/{id}/activities              # أنشطة القسم
POST   /api/v1/sections/{id}/activities              # إنشاء نشاط
GET    /api/v1/activities/{uuid}                      # تفاصيل النشاط + المحتوى
PUT    /api/v1/activities/{uuid}                      # تعديل نشاط
DELETE /api/v1/activities/{uuid}                      # حذف نشاط
PUT    /api/v1/sections/{id}/activities/reorder       # إعادة ترتيب

# رفع الملفات
POST   /api/v1/upload/video                          # رفع فيديو (chunked upload)
POST   /api/v1/upload/file                           # رفع ملف عام
POST   /api/v1/upload/image                          # رفع صورة
GET    /api/v1/upload/status/{id}                    # حالة معالجة الملف

# SCORM
POST   /api/v1/activities/{uuid}/scorm/upload        # رفع حزمة SCORM (ZIP)
GET    /api/v1/activities/{uuid}/scorm/launch         # إطلاق SCORM Player
POST   /api/v1/activities/{uuid}/scorm/track          # تسجيل بيانات CMI

# H5P
POST   /api/v1/activities/{uuid}/h5p/upload           # رفع محتوى H5P
GET    /api/v1/activities/{uuid}/h5p/render            # عرض H5P
POST   /api/v1/activities/{uuid}/h5p/result            # تسجيل نتيجة H5P

# تتبع المحتوى
POST   /api/v1/activities/{uuid}/track                 # تسجيل تقدم (فيديو، PDF)
```

**Video Processing Pipeline (معالجة الفيديو):**

```
1. المستخدم يرفع الفيديو (chunked upload لدعم الملفات الكبيرة)
2. يُحفظ الفيديو الأصلي في MinIO
3. يُضاف Job للطابور: ProcessVideoJob
4. ProcessVideoJob يعمل في الخلفية:
   a. يستخرج metadata (duration, resolution, codec)
   b. يولد thumbnail تلقائياً
   c. يحول لـ HLS بجودات متعددة (360p, 480p, 720p, 1080p)
   d. يحدث حالة المعالجة → ready
5. يُبث event عبر WebSocket لإعلام المستخدم بانتهاء المعالجة
```

**SCORM Integration:**

```
1. المستخدم يرفع ZIP package
2. يُفك الضغط في مجلد مخصص على MinIO
3. يُقرأ imsmanifest.xml لاستخراج بيانات الحزمة
4. يُحدد entry point و SCORM version
5. عند إطلاق SCORM:
   - يُحمل في iframe مع SCORM API adapter (JavaScript)
   - API adapter يتواصل مع Backend لتسجيل CMI data
   - يُحدث completion status عند الإنهاء
```

---

### الوحدة 4: Quiz Module (الاختبارات والتقييم)

**الغرض:** نظام اختبارات متكامل مع بنك أسئلة وتصحيح تلقائي/يدوي.

**أنواع الأسئلة (10+ أنواع):**

| النوع | الوصف | التصحيح |
|-------|-------|---------|
| `multiple_choice` | اختيار من متعدد (إجابة واحدة) | تلقائي |
| `multiple_answer` | اختيار من متعدد (إجابات متعددة) | تلقائي |
| `true_false` | صح وخطأ | تلقائي |
| `fill_blank` | إكمال الفراغات | تلقائي |
| `matching` | مطابقة (عمودين) | تلقائي |
| `ordering` | ترتيب عناصر | تلقائي |
| `short_answer` | إجابة قصيرة | تلقائي/يدوي |
| `essay` | إجابة مقالية طويلة | يدوي |
| `hotspot` | نقطة ساخنة على صورة | تلقائي |
| `drag_drop` | سحب وإفلات | تلقائي |

**API Endpoints:**

```
# بنك الأسئلة
GET    /api/v1/courses/{uuid}/question-banks          # بنوك أسئلة المقرر
POST   /api/v1/question-banks                         # إنشاء بنك
GET    /api/v1/question-banks/{id}/questions           # أسئلة البنك

# الأسئلة
POST   /api/v1/questions                              # إنشاء سؤال
PUT    /api/v1/questions/{id}                          # تعديل سؤال
DELETE /api/v1/questions/{id}                          # حذف سؤال
POST   /api/v1/questions/import                        # استيراد أسئلة (Excel)

# إعدادات الاختبار
GET    /api/v1/activities/{uuid}/quiz                  # إعدادات الاختبار
PUT    /api/v1/activities/{uuid}/quiz                  # تعديل إعدادات
POST   /api/v1/activities/{uuid}/quiz/questions         # إضافة أسئلة
PUT    /api/v1/activities/{uuid}/quiz/questions/reorder  # ترتيب الأسئلة

# محاولات الاختبار (الطالب)
POST   /api/v1/quizzes/{id}/attempts                   # بدء محاولة جديدة
GET    /api/v1/quiz-attempts/{id}                       # تفاصيل المحاولة الحالية
POST   /api/v1/quiz-attempts/{id}/answer                # حفظ إجابة سؤال
POST   /api/v1/quiz-attempts/{id}/submit                # تسليم المحاولة نهائياً
GET    /api/v1/quiz-attempts/{id}/review                # مراجعة المحاولة بعد التسليم

# التصحيح (للمدرس)
GET    /api/v1/quizzes/{id}/submissions                 # كل التسليمات
PUT    /api/v1/quiz-answers/{id}/grade                  # تصحيح إجابة مقالية يدوياً

# التقارير
GET    /api/v1/quizzes/{id}/statistics                  # إحصائيات الاختبار
GET    /api/v1/quizzes/{id}/item-analysis               # تحليل الأسئلة (صعوبة، تمييز)
```

**Quiz Flow (تدفق الاختبار):**

```
1. المدرس ينشئ اختبار ويحدد الإعدادات (نوع، وقت، محاولات...)
2. يضيف أسئلة من بنك الأسئلة أو ينشئ أسئلة جديدة
3. الطالب يبدأ محاولة:
   a. يُتحقق من: عدد المحاولات، الوقت المتاح، كلمة المرور
   b. يُنشأ quiz_attempt record (status: in_progress)
   c. إذا shuffle_questions: تُخلط الأسئلة عشوائياً
   d. إذا shuffle_options: تُخلط خيارات كل سؤال
   e. إذا question_selection = 'random': تُختار N أسئلة عشوائياً
   f. يبدأ المؤقت (countdown timer) إذا time_limit محدد
4. الطالب يجيب → تُحفظ الإجابة فوراً (auto-save كل 30 ثانية)
5. عند التسليم (أو انتهاء الوقت):
   a. تُصحح الأسئلة الموضوعية تلقائياً
   b. تُحسب الدرجة الأولية
   c. الأسئلة المقالية تبقى pending حتى التصحيح اليدوي
   d. عند اكتمال التصحيح: يُحدث الحالة → graded
6. تُحدث activity_completion حسب النتيجة (pass/fail)
7. يُرسل إشعار بالدرجة للطالب (وولي الأمر إن وُجد)
```

---

### الوحدة 5: Assignment Module (الواجبات)

**الغرض:** إدارة الواجبات وتسليمات الطلاب وتقييمها.

**API Endpoints:**

```
GET    /api/v1/activities/{uuid}/assignment             # تفاصيل الواجب وإعداداته
PUT    /api/v1/activities/{uuid}/assignment             # تعديل إعدادات الواجب

POST   /api/v1/assignments/{id}/submissions             # تسليم واجب
PUT    /api/v1/assignment-submissions/{id}              # تعديل تسليم (قبل الموعد)
GET    /api/v1/assignment-submissions/{id}              # تفاصيل تسليمي

GET    /api/v1/assignments/{id}/all-submissions          # كل التسليمات (للمدرس)
PUT    /api/v1/assignment-submissions/{id}/grade          # تقييم التسليم (درجة + ملاحظات)
POST   /api/v1/assignment-submissions/{id}/return         # إرجاع للتعديل
```

**ميزات الواجب:**
- أنواع التسليم: رفع ملف، كتابة نص، رابط خارجي، أو الكل
- أنواع الملفات المسموحة: قابلة للتحديد (PDF, DOCX, JPG, etc.)
- تحديد حجم أقصى للملف وعدد الملفات
- موعد تسليم مع إمكانية التسليم المتأخر (بخصم درجات)
- موعد قطعي (cutoff) لا يُقبل بعده أي تسليم
- عدد محاولات قابل للتحديد (للتصحيح والإعادة)
- تقييم: درجة رقمية + ملاحظات نصية + ملف ملاحظات (اختياري)

---

### الوحدة 6: Discussion Module (المناقشات)

**الغرض:** منتديات نقاش مع مواضيع وردود متداخلة وتقييم المشاركة.

**API Endpoints:**

```
GET    /api/v1/courses/{uuid}/forums                    # منتديات المقرر
POST   /api/v1/forums                                    # إنشاء منتدى جديد
GET    /api/v1/forums/{id}/topics                        # مواضيع المنتدى
POST   /api/v1/forums/{id}/topics                        # إنشاء موضوع
GET    /api/v1/discussion-topics/{id}                     # الموضوع + كل الردود
POST   /api/v1/discussion-topics/{id}/replies             # إضافة رد
PUT    /api/v1/discussion-replies/{id}                    # تعديل رد
DELETE /api/v1/discussion-replies/{id}                    # حذف رد (soft)
PUT    /api/v1/discussion-topics/{id}/pin                 # تثبيت/إلغاء تثبيت
PUT    /api/v1/discussion-topics/{id}/lock                # قفل/فتح الموضوع
```

**الميزات:**
- ردود متداخلة (threaded replies) - مستوى واحد أو متعدد
- تثبيت المواضيع المهمة (pin)
- قفل المواضيع (lock) - يمنع الردود الجديدة
- إشعار عند رد جديد على موضوعي
- تقييم المشاركة: درجات على عدد ونوعية المشاركات
- ربط المنتدى بنشاط (مناقشة مرتبطة بدرس معين)

---

### الوحدة 7: Chat Module (المحادثات الفورية)

**الغرض:** نظام محادثات real-time كامل عبر WebSocket.

**API Endpoints:**

```
GET    /api/v1/conversations                             # محادثاتي
POST   /api/v1/conversations                             # إنشاء محادثة جديدة
GET    /api/v1/conversations/{uuid}                      # تفاصيل المحادثة
GET    /api/v1/conversations/{uuid}/messages              # الرسائل (paginated)
POST   /api/v1/conversations/{uuid}/messages              # إرسال رسالة
PUT    /api/v1/messages/{uuid}                            # تعديل رسالة
DELETE /api/v1/messages/{uuid}                            # حذف رسالة
PUT    /api/v1/conversations/{uuid}/read                  # تعليم كمقروء
POST   /api/v1/conversations/{uuid}/participants          # إضافة أعضاء
DELETE /api/v1/conversations/{uuid}/participants/{id}     # إزالة عضو
PUT    /api/v1/conversations/{uuid}/mute                  # كتم/إلغاء كتم
```

**WebSocket Events (عبر Laravel Reverb):**

```
Channel: private-conversation.{uuid}
Events:
  - MessageSent:    { message, sender }
  - MessageUpdated: { message }
  - MessageDeleted: { message_uuid }
  - UserTyping:     { user, is_typing }

Channel: private-user.{id}
Events:
  - NewConversation:  { conversation }
  - UnreadCount:      { total_count }
  - UserOnlineStatus: { user_id, is_online }
```

**أنواع المحادثات:**
- `private` — محادثة خاصة بين شخصين
- `group` — مجموعة مخصصة (ينشئها أي مستخدم)
- `course` — مجموعة لكل مقرر (تُنشأ تلقائياً مع المقرر)

**Implementation Notes:**

```
- استخدم Laravel Reverb كـ WebSocket server (بدون خدمات خارجية)
- استخدم Laravel Echo في Vue و web_socket_channel في Flutter
- خزّن الرسائل في MySQL مع تخزين مؤقت للمحادثات النشطة في Redis
- الرسائل تُرسل عبر WebSocket (real-time) وتُحفظ عبر API
- عند الاتصال: اجلب آخر 50 رسالة من API
- التمرير للأعلى: infinite scroll لجلب المزيد
- Online presence: يُحدث عبر heartbeat كل 30 ثانية
```

---

### الوحدة 8: SocialFeed Module (المحتوى الاجتماعي)

**الغرض:** جدار أخبار يشبه منصات السوشيال ميديا مع منشورات وتفاعل.

**API Endpoints:**

```
GET    /api/v1/feed                                      # جدار الأخبار العام
GET    /api/v1/courses/{uuid}/feed                       # أخبار المقرر
POST   /api/v1/posts                                     # إنشاء منشور
GET    /api/v1/posts/{uuid}                              # تفاصيل منشور
PUT    /api/v1/posts/{uuid}                              # تعديل منشور
DELETE /api/v1/posts/{uuid}                              # حذف منشور
POST   /api/v1/posts/{uuid}/like                         # إعجاب
DELETE /api/v1/posts/{uuid}/like                         # إلغاء إعجاب
GET    /api/v1/posts/{uuid}/comments                     # تعليقات المنشور
POST   /api/v1/posts/{uuid}/comments                     # إضافة تعليق
PUT    /api/v1/comments/{id}                             # تعديل تعليق
DELETE /api/v1/comments/{id}                             # حذف تعليق
```

**أنواع المنشورات:** نص، صور (متعددة)، فيديو، مستندات، روابط.

**الميزات:** إعجاب، تعليقات (متداخلة مستوى واحد)، تثبيت المنشورات المهمة، موافقة المشرف على المنشورات (اختياري).

---

### الوحدة 9: Notification Module (الإشعارات)

**الغرض:** نظام إشعارات متعدد القنوات.

**API Endpoints:**

```
GET    /api/v1/notifications                             # إشعاراتي
GET    /api/v1/notifications/unread-count                 # عدد غير المقروءة
PUT    /api/v1/notifications/{id}/read                   # تعليم كمقروء
PUT    /api/v1/notifications/read-all                     # تعليم الكل مقروء
DELETE /api/v1/notifications/{id}                         # حذف إشعار

GET    /api/v1/notification-preferences                   # تفضيلات الإشعارات
PUT    /api/v1/notification-preferences                   # تعديل تفضيلات

POST   /api/v1/push-devices                              # تسجيل جهاز push token
DELETE /api/v1/push-devices/{token}                       # إزالة جهاز
```

**قنوات الإشعارات:**
1. **In-app** — داخل التطبيق (قائمة + badge count)
2. **Push** — إشعارات الموبايل (FCM/APNs)
3. **Email** — بريد إلكتروني (اختياري حسب تفضيلات المستخدم)

**أنواع الإشعارات والمحفزات:**

| الإشعار | المحفز | المستلمون |
|---------|--------|-----------|
| `NewContentNotification` | محتوى جديد يُنشر في مقرر | طلاب المقرر |
| `GradePostedNotification` | مدرس يُقيّم واجب/اختبار | الطالب + ولي الأمر |
| `DueDateReminderNotification` | 24h قبل موعد التسليم | طلاب لم يسلّموا |
| `NewMessageNotification` | رسالة جديدة في محادثة | أعضاء المحادثة |
| `EnrollmentNotification` | تسجيل أو تسجيل طالب | الطالب + المدرس |
| `LiveSessionReminderNotification` | 15min قبل حصة مباشرة | طلاب المقرر |
| `QuizSubmittedNotification` | طالب يُسلّم اختبار | المدرس |
| `NewDiscussionReplyNotification` | رد جديد على موضوعي | صاحب الموضوع |
| `PaymentSuccessNotification` | دفع ناجح | الطالب |
| `BadgeEarnedNotification` | طالب يحصل على شارة | الطالب |

---

### الوحدة 10: Completion Module (تتبع الإكمال وتقييد الوصول)

**الغرض:** تتبع إكمال الأنشطة والمقررات مع شروط مسبقة وتقييد الوصول.

**API Endpoints:**

```
GET    /api/v1/courses/{uuid}/completion                  # تقدمي في المقرر (%)
GET    /api/v1/activities/{uuid}/completion                # حالة إكمال نشاط معين
POST   /api/v1/activities/{uuid}/complete                  # إكمال يدوي

GET    /api/v1/activities/{uuid}/restrictions               # شروط الوصول للنشاط
POST   /api/v1/activities/{uuid}/restrictions               # إضافة شرط (teacher)
PUT    /api/v1/restrictions/{id}                            # تعديل شرط
DELETE /api/v1/restrictions/{id}                            # حذف شرط
GET    /api/v1/activities/{uuid}/access-check                # هل يحق لي الوصول؟

GET    /api/v1/courses/{uuid}/certificate                   # شهادتي
POST   /api/v1/courses/{uuid}/certificate/issue             # إصدار شهادة إتمام
```

**قواعد الإكمال التلقائي:**

```
content (text):    → complete فوراً عند فتح الصفحة
content (video):   → complete عند مشاهدة ≥ 90% من المدة
content (pdf):     → complete عند عرض ≥ 80% من الصفحات
content (audio):   → complete عند الاستماع ≥ 90%
quiz (practice):   → complete عند أي محاولة
quiz (exam):       → complete عند اجتياز passing_score
assignment:        → complete عند التسليم (أو عند التقييم - حسب الإعداد)
discussion:        → complete عند إضافة ≥ N مشاركات
scorm:             → complete حسب CMI lesson_status
h5p:               → complete حسب نتيجة H5P
live_session:      → complete عند تسجيل الحضور
```

**أنواع تقييد الوصول (Access Restrictions):**

| النوع | الوصف | مثال |
|-------|-------|------|
| `completion` | إكمال نشاط سابق | "أكمل الدرس 1 أولاً" |
| `grade` | درجة معينة في نشاط | "احصل على 60% في الاختبار" |
| `date` | تاريخ بداية/نهاية | "متاح من 1 يناير حتى 30 يونيو" |
| `group` | الانتماء لمجموعة | "متاح فقط للمجموعة أ" |
| `enrollment` | حالة التسجيل | "يجب أن تكون مسجلاً نشطاً" |

- الشروط يمكن ربطها بـ **AND** (كل الشروط مطلوبة) أو **OR** (أي شرط يكفي)
- شهادة الإتمام: تُصدر تلقائياً عند إكمال كل الأنشطة الإجبارية (PDF)

---

### الوحدة 11: Competition Module (المسابقات والتحفيز)

**الغرض:** مسابقات داخل المقررات مع نظام نقاط وشارات (Gamification).

**API Endpoints:**

```
GET    /api/v1/courses/{uuid}/competitions                 # مسابقات المقرر
POST   /api/v1/competitions                                # إنشاء مسابقة
GET    /api/v1/competitions/{id}                            # تفاصيل المسابقة
GET    /api/v1/competitions/{id}/leaderboard                # لوحة المتصدرين
POST   /api/v1/competitions/{id}/participate                # المشاركة في المسابقة

GET    /api/v1/badges                                       # كل الشارات المتاحة
GET    /api/v1/users/{uuid}/badges                          # شارات مستخدم معين
GET    /api/v1/users/{uuid}/points                          # نقاط ومستوى المستخدم
GET    /api/v1/leaderboard/global                           # المتصدرين على مستوى المنصة
```

**Gamification Points System:**

```
مشاهدة محتوى:         +5 XP
إكمال نشاط:            +10 XP
تسليم واجب:            +15 XP
اجتياز اختبار:         +20 XP (+ bonus حسب الدرجة)
أول تعليق في نقاش:     +5 XP
مشاركة في مسابقة:      +10 XP
إكمال مقرر كامل:       +100 XP
دخول يومي متتالي:      +2 XP × عدد الأيام المتتالية (حد أقصى 30)

المستويات:
  Level 1:   0 - 99 XP      (مبتدئ)
  Level 2:   100 - 299 XP   (متعلم)
  Level 3:   300 - 599 XP   (نشيط)
  Level 4:   600 - 999 XP   (متميز)
  Level 5:   1000 - 1499 XP (خبير)
  Level 6+:  1500+ XP       (أسطوري)
```

**أنواع المسابقات:**
- `leaderboard` — ترتيب حسب مجموع النقاط في المقرر
- `quiz_race` — أسئلة سريعة مع ترتيب بالزمن
- `live_quiz` — مسابقة مباشرة real-time (نمط Kahoot)

---

### الوحدة 12: LiveSession Module (الحصص المباشرة)

**الغرض:** حصص مباشرة (فيديو) مع تسجيل حضور وجدولة.

**API Endpoints:**

```
GET    /api/v1/activities/{uuid}/live-session               # تفاصيل الحصة
PUT    /api/v1/activities/{uuid}/live-session               # تعديل إعدادات
POST   /api/v1/live-sessions/{id}/start                     # بدء الحصة
POST   /api/v1/live-sessions/{id}/end                       # إنهاء الحصة
POST   /api/v1/live-sessions/{id}/join                      # الانضمام للحصة
GET    /api/v1/live-sessions/{id}/attendance                 # سجل الحضور

GET    /api/v1/calendar                                      # تقويمي (كل الأحداث)
```

**التكامل مع Jitsi Meet:**

```
- Jitsi Meet (مفتوح المصدر) كـ self-hosted أو Jitsi Cloud
- إنشاء room URL ديناميكياً مع JWT token للمصادقة
- تسجيل الحضور تلقائياً عند الانضمام
- دعم تسجيل الحصة (recording) عبر Jibri (لاسترجاعها لاحقاً)
- إشعار قبل الحصة بـ 15 دقيقة (Scheduled Job)
- التسجيل (recording) يُحفظ كفيديو في المحتوى للمشاهدة لاحقاً
```

---

### الوحدة 13: Payment Module (المدفوعات)

**الغرض:** نظام مدفوعات مع بوابات إلكترونية ويدوية وكوبونات.

**API Endpoints:**

```
GET    /api/v1/plans                                        # خطط الاشتراك المتاحة
GET    /api/v1/plans/{id}                                   # تفاصيل خطة

POST   /api/v1/payments/initiate                             # بدء عملية دفع
POST   /api/v1/payments/webhook/{provider}                   # Webhook من البوابة
GET    /api/v1/payments/verify/{uuid}                        # التحقق من حالة الدفع
GET    /api/v1/payments/history                               # سجل مدفوعاتي

POST   /api/v1/coupons/validate                              # التحقق من صلاحية كوبون
GET    /api/v1/payments/{uuid}/invoice                       # تنزيل الفاتورة (PDF)

# Admin endpoints
POST   /api/v1/admin/payments/manual                         # إنشاء دفع يدوي (admin)
GET    /api/v1/admin/payments                                 # كل المدفوعات
GET    /api/v1/admin/payments/stats                           # إحصائيات الإيرادات
POST   /api/v1/admin/coupons                                  # إنشاء كوبون
GET    /api/v1/admin/coupons                                  # قائمة الكوبونات
PUT    /api/v1/admin/coupons/{id}                             # تعديل كوبون
```

**Payment Flow (تدفق الدفع):**

```
1. الطالب يختار مقرر أو خطة اشتراك
2. (اختياري) يدخل كوبون خصم → POST /coupons/validate → يُطبق الخصم
3. يختار بوابة دفع (Stripe, PayPal, بوابة محلية)
4. POST /payments/initiate:
   - يُنشأ payment record (status: pending)
   - يُنشأ session/checkout في البوابة
   - يُعاد redirect URL للبوابة
5. الطالب يُكمل الدفع على صفحة البوابة
6. البوابة تُرسل webhook → POST /payments/webhook/{provider}
7. يُحدث payment status → completed
8. يُنشأ enrollment تلقائياً للمقرر (status: active)
9. يُرسل إشعار للطالب + فاتورة PDF بالبريد

الدفع اليدوي (manual):
1. الطالب يدفع خارجياً (تحويل بنكي، نقدي...)
2. المشرف يؤكد الدفع من لوحة الإدارة
3. يُنشأ payment record (method: manual) + enrollment
```

**بوابات الدفع المدعومة:**
- Stripe (عالمي)
- PayPal (عالمي)
- Tap (الخليج العربي)
- Moyasar (السعودية)
- Manual (يدوي - بدون بوابة)

---

### الوحدة 14: Analytics Module (التحليلات والتتبع)

**الغرض:** سجل تتبع شامل لجميع أنشطة الطلاب مع تقارير مفصلة.

**API Endpoints:**

```
# تسجيل الأحداث (الكلاينت يرسلها)
POST   /api/v1/track                                        # تسجيل حدث عام
POST   /api/v1/track/video                                  # تحديث تقدم فيديو
POST   /api/v1/track/document                               # تحديث قراءة مستند
POST   /api/v1/track/session                                # بدء/إنهاء جلسة

# تقارير الطالب
GET    /api/v1/students/{uuid}/activity-log                  # سجل النشاط الكامل
GET    /api/v1/students/{uuid}/course-progress/{courseUuid}   # تقدم في مقرر معين
GET    /api/v1/students/{uuid}/grades                        # كل الدرجات
GET    /api/v1/students/{uuid}/time-spent                    # وقت الاستخدام

# تقارير المدرس
GET    /api/v1/courses/{uuid}/analytics/overview             # نظرة عامة على المقرر
GET    /api/v1/courses/{uuid}/analytics/students             # نشاط كل طالب
GET    /api/v1/courses/{uuid}/analytics/content              # أكثر المحتوى مشاهدة
GET    /api/v1/courses/{uuid}/analytics/inactive             # الطلاب غير النشطين
GET    /api/v1/courses/{uuid}/analytics/grades               # ملخص الدرجات

# تقارير المشرف
GET    /api/v1/admin/analytics/overview                      # إحصائيات المنصة الكلية
GET    /api/v1/admin/analytics/users                         # نشاط المستخدمين
GET    /api/v1/admin/analytics/courses                       # أداء المقررات
GET    /api/v1/admin/analytics/revenue                       # الإيرادات والمبيعات

# تصدير التقارير
GET    /api/v1/analytics/export/{type}                       # تصدير تقرير (PDF/Excel)
```

**Tracking Implementation (كيفية التتبع):**

```
Frontend (Vue/Flutter) يُرسل أحداث تتبع:

1. Page View (عند فتح أي صفحة):
   POST /track { action: 'view', loggable_type: 'activity', loggable_id: 123 }

2. Video Progress (كل 10 ثواني أثناء المشاهدة):
   POST /track/video {
     activity_id: 123,
     current_position: 45,
     watched_segments: [[0,45]],
     total_watched: 45
   }

3. Document Scroll (عند تغيير الصفحة في PDF):
   POST /track/document {
     activity_id: 123,
     current_page: 5,
     pages_viewed: [1,2,3,4,5]
   }

4. Session Heartbeat (كل 60 ثانية طالما المستخدم نشط):
   POST /track/session { course_id: 1 }
   → عدم إرسال heartbeat لمدة 120 ثانية = إنهاء الجلسة تلقائياً

Backend:
  - يُخزن الأحداث في activity_logs (bulk insert كل 10 أحداث أو 30 ثانية)
  - الأحداث المتكررة (فيديو، جلسة) تُحدّث السجل الموجود بدل إنشاء جديد
  - بيانات قديمة (>1 سنة) تُؤرشف دورياً (Scheduled Job)
```

---

### الوحدة 15: Setting Module (إعدادات المنصة)

**الغرض:** إعدادات عامة للمنصة وصفحات ثابتة ونسخ احتياطي.

**API Endpoints:**

```
GET    /api/v1/settings/public                              # إعدادات عامة (بدون مصادقة)
       # → اسم المنصة، شعار، ألوان، لغات، صفحات ثابتة

# Admin فقط
GET    /api/v1/admin/settings                                # كل الإعدادات
PUT    /api/v1/admin/settings                                # تحديث إعدادات
POST   /api/v1/admin/settings/logo                           # رفع شعار المنصة

GET    /api/v1/admin/pages                                   # الصفحات الثابتة
POST   /api/v1/admin/pages                                   # إنشاء صفحة
PUT    /api/v1/admin/pages/{id}                              # تعديل صفحة
DELETE /api/v1/admin/pages/{id}                              # حذف صفحة

POST   /api/v1/admin/maintenance/toggle                      # تشغيل/إيقاف وضع الصيانة
POST   /api/v1/admin/backup                                  # إنشاء نسخة احتياطية فورية
```

**مجموعات الإعدادات:**
- `general` — اسم المنصة، شعار، وصف، ألوان (CSS variables)
- `mail` — إعدادات SMTP
- `storage` — مسار الملفات، حد أقصى لحجم الرفع
- `payment` — مفاتيح بوابات الدفع
- `notification` — إعدادات FCM
- `security` — محاولات تسجيل الدخول، قفل الحساب

---

## 6. تصميم API

### 6.1 API Conventions (اتفاقيات API)

```
Base URL: https://api.edusmartify.com/api/v1

Required Headers:
  Content-Type: application/json
  Accept: application/json
  Authorization: Bearer {token}          # للمسارات المحمية
  Accept-Language: ar|en                  # اللغة المطلوبة
  X-Device-Type: web|android|ios         # نوع الجهاز (للتتبع)
  X-App-Version: 1.0.0                   # إصدار التطبيق

Pagination:
  ?page=1&per_page=20
  Response: { data: [...], meta: { current_page, last_page, total, per_page } }

Filtering:
  ?filter[status]=active&filter[category_id]=5

Sorting:
  ?sort=-created_at                      # - = descending, بدون = ascending

Search:
  ?search=كلمة البحث

Including Relations:
  ?include=sections,teachers,category
```

### 6.2 Response Format (صيغة الاستجابة الموحدة)

```json
// Success (عنصر واحد)
{
  "success": true,
  "data": { ... },
  "message": "تمت العملية بنجاح"
}

// Success (قائمة مع pagination)
{
  "success": true,
  "data": [ ... ],
  "meta": {
    "current_page": 1,
    "last_page": 5,
    "per_page": 20,
    "total": 95
  }
}

// Error
{
  "success": false,
  "message": "نص الخطأ للمستخدم",
  "errors": {
    "email": ["البريد الإلكتروني مُستخدم بالفعل"],
    "password": ["كلمة المرور يجب أن تكون 8 أحرف على الأقل"]
  },
  "error_code": "VALIDATION_ERROR"
}
```

**HTTP Status Codes:**

| الكود | الاستخدام |
|-------|-----------|
| `200` | OK - نجاح عام |
| `201` | Created - إنشاء ناجح |
| `204` | No Content - حذف ناجح |
| `400` | Bad Request - طلب غير صالح |
| `401` | Unauthorized - غير مسجل الدخول |
| `403` | Forbidden - ليس لديك صلاحية |
| `404` | Not Found - العنصر غير موجود |
| `422` | Validation Error - خطأ في البيانات المدخلة |
| `429` | Too Many Requests - تم تجاوز حد الطلبات |
| `500` | Server Error - خطأ في الخادم |

### 6.3 API Resource Transform Pattern

```php
// للوكيل: استخدم هذا النمط لكل API Resource

class CourseResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'id'                => $this->uuid,          // دائماً UUID في API (ليس int)
            'title'             => $this->title,
            'slug'              => $this->slug,
            'description'       => $this->description,
            'short_description' => $this->short_description,
            'thumbnail'         => $this->thumbnail_url, // URL كامل (signed)
            'status'            => $this->status,
            'enrollment_type'   => $this->enrollment_type,
            'students_count'    => $this->whenCounted('enrollments'),
            'progress'          => $this->when(
                auth()->check(),
                fn() => $this->getProgressForUser(auth()->user())
            ),
            'category'          => new CategoryResource($this->whenLoaded('category')),
            'teachers'          => UserResource::collection($this->whenLoaded('teachers')),
            'sections'          => SectionResource::collection($this->whenLoaded('sections')),
            'is_enrolled'       => $this->when(
                auth()->check(),
                fn() => $this->isEnrolled(auth()->user())
            ),
            'created_at'        => $this->created_at->toISOString(),
            'updated_at'        => $this->updated_at->toISOString(),
        ];
    }
}
```

### 6.4 ApiResponse Helper

```php
// للوكيل: أنشئ هذا الكلاس في app/Support/ApiResponse.php

class ApiResponse
{
    public static function success($data = null, string $message = 'Success', int $code = 200): JsonResponse
    {
        return response()->json([
            'success' => true,
            'data'    => $data,
            'message' => $message,
        ], $code);
    }

    public static function created($data = null, string $message = 'Created'): JsonResponse
    {
        return self::success($data, $message, 201);
    }

    public static function error(string $message, int $code = 400, array $errors = []): JsonResponse
    {
        return response()->json([
            'success'    => false,
            'message'    => $message,
            'errors'     => $errors ?: null,
            'error_code' => self::getErrorCode($code),
        ], $code);
    }

    public static function paginated($resource): JsonResponse
    {
        return response()->json([
            'success' => true,
            'data'    => $resource->items(),
            'meta'    => [
                'current_page' => $resource->currentPage(),
                'last_page'    => $resource->lastPage(),
                'per_page'     => $resource->perPage(),
                'total'        => $resource->total(),
            ],
        ]);
    }
}
```

---

## 7. واجهة الويب Vue 3

### 7.1 معايير التطوير

- Vue 3 Composition API مع `<script setup lang="ts">` **حصراً**
- TypeScript إجباري في كل الملفات
- PrimeVue 4 كمكتبة مكونات أساسية (RTL-ready)
- Pinia store لكل وحدة رئيسية (auth, courses, notifications, chat, app)
- Vue Router مع lazy loading لكل route
- vue-i18n للترجمة — لا نص مباشر أبداً (استخدم `$t('key')` دائماً)
- Axios instance مركزي مع interceptors (auth header, error handling, locale)
- كل component أقل من 300 سطر (قسّم الأكبر لمكونات فرعية)

### 7.2 Theme & RTL

```
- PrimeVue Aura theme كأساس مع تخصيص الألوان عبر CSS variables
- الألوان قابلة للتعديل من إعدادات المنصة (admin)
- dir="rtl" على <html> افتراضياً (عربي أولاً)
- الخط العربي: Noto Sans Arabic أو IBM Plex Arabic
- الخط الإنجليزي: Inter أو Poppins
- استخدم CSS Logical Properties دائماً:
    margin-left → margin-inline-start
    padding-right → padding-inline-end
    text-align: left → text-align: start
    border-left → border-inline-start
- Dark/Light mode: CSS class toggle على <html> مع تخزين التفضيل
- Skeleton Loading في كل صفحة بدل الشاشات الفارغة
- جميع الأيقونات من PrimeIcons أو مكتبة أيقونات موحدة
```

### 7.3 Routes الرئيسية

```
/                              → الصفحة الرئيسية (Dashboard + Feed)
/login                         → تسجيل الدخول
/register                      → تسجيل حساب جديد
/forgot-password               → نسيت كلمة المرور
/reset-password/:token         → إعادة تعيين كلمة المرور

/courses                       → تصفح المقررات المتاحة
/courses/:slug                 → صفحة المقرر (نظرة عامة)
/courses/:slug/content         → محتوى المقرر (أقسام + أنشطة)
/courses/:slug/grades          → درجاتي في المقرر
/courses/:slug/members         → أعضاء المقرر
/courses/:slug/discussions     → مناقشات المقرر
/courses/:slug/feed            → أخبار المقرر
/courses/:slug/competitions    → مسابقات المقرر

/activities/:uuid              → عرض النشاط (محتوى/واجب/مناقشة/...)
/quiz/:uuid/attempt            → واجهة الاختبار (full-screen)
/quiz/:uuid/review/:id         → مراجعة محاولة

/chat                          → المحادثات (قائمة)
/chat/:uuid                    → محادثة محددة

/feed                          → جدار الأخبار العام
/notifications                 → الإشعارات
/calendar                      → التقويم

/profile                       → ملفي الشخصي
/profile/edit                  → تعديل الملف الشخصي
/settings                      → إعدادات الحساب

/leaderboard                   → المتصدرين
/badges                        → الشارات والإنجازات

# صفحات المدرس
/teacher/dashboard             → لوحة معلومات المدرس
/teacher/courses/:slug/manage  → إدارة المقرر (محتوى + إعدادات)
/teacher/courses/:slug/students → إدارة الطلاب
/teacher/courses/:slug/analytics → تقارير وتحليلات المقرر
/teacher/courses/:slug/grades  → سجل الدرجات

# صفحات ولي الأمر
/parent/children               → أبنائي
/parent/child/:id/progress     → تقدم ابني
```

### 7.4 Component Architecture Example

```
واجهة محتوى المقرر (CourseContentView.vue):

CourseContentView.vue
├── CourseSidebar.vue               # قائمة الأقسام والأنشطة + شريط تقدم
├── ContentViewer.vue               # يختار المكون المناسب حسب نوع المحتوى
│   ├── TextContent.vue             # عرض نص HTML آمن
│   ├── VideoPlayer.vue             # مشغل فيديو HLS مع tracking
│   ├── PdfViewer.vue               # عارض PDF مع page tracking
│   ├── FileDownload.vue            # تنزيل ملف مع معلومات
│   ├── ScormPlayer.vue             # مشغل SCORM في iframe
│   ├── H5pPlayer.vue              # مشغل H5P في iframe
│   └── EmbedViewer.vue            # محتوى مضمن (iFrame)
├── CompletionCheckbox.vue         # زر إكمال النشاط
├── AccessRestrictionBanner.vue    # رسالة تقييد الوصول (إذا مقيد)
└── NavigationButtons.vue          # أزرار "السابق" و "التالي"
```

---

## 8. تطبيق Flutter

### 8.1 معايير التطوير

- Flutter 3 + Dart 3.x مع null safety
- Riverpod لإدارة الحالة
- Clean Architecture: Data → Domain → Presentation في كل feature
- go_router للتنقل مع redirect guards للمصادقة
- Dio مع interceptors (auth token, retry on 401, error mapping)
- Material Design 3 مع RTL أولاً
- الخط العربي: Noto Sans Arabic (مطابق للويب)
- Responsive: يدعم هواتف صغيرة + كبيرة + tablets
- كل feature في مجلد مستقل (features/)
- Freezed لـ data models (immutable + JSON serialization)

### 8.2 شاشات التطبيق

```
Splash → Onboarding (أول مرة فقط) → Login/Register

Bottom Navigation (4 tabs):
  1. 🏠 الرئيسية (Dashboard + Feed)
  2. 📚 مقرراتي
  3. 💬 المحادثات
  4. 👤 الملف الشخصي

من الرئيسية:
  → 🔔 الإشعارات (أيقونة bell مع badge)
  → 🔍 البحث الشامل

من مقرراتي:
  → تصفح المقررات المتاحة (Browse)
  → صفحة المقرر (Overview)
  → محتوى المقرر (Sections → Activities)
  → عرض المحتوى (Content Player)
  → اختبار (Quiz Attempt)
  → واجب (Assignment Submit)
  → مناقشة (Discussion)
  → مسابقة (Competition)

من المحادثات:
  → قائمة المحادثات
  → شاشة محادثة (رسائل real-time)
  → إنشاء محادثة جديدة

من الملف الشخصي:
  → تعديل الملف الشخصي
  → الإعدادات (لغة، تمظهر، إشعارات)
  → شاراتي ونقاطي
  → سجل المدفوعات
  → أبنائي (لولي الأمر)
  → تسجيل خروج
```

### 8.3 Offline Support (مرحلة متقدمة)

```
- Hive/Drift للتخزين المحلي
- عند فتح مقرر: تُخزّن بيانات الأقسام والأنشطة محلياً
- المحتوى النصي يُخزّن محلياً تلقائياً
- الفيديو: زر "تنزيل للمشاهدة لاحقاً"
- PDF: يُخزن محلياً بعد أول فتح
- التقدم يُسجل محلياً ويُزامن عند الاتصال (queue sync)
- التقاط صور مباشرة من الكاميرا لتسليم الواجبات
```

---

## 9. لوحة الإدارة Filament

### 9.1 الهيكل والتنقل

```
Filament Admin Panel: https://api.edusmartify.com/admin

Dashboard (لوحة المعلومات):
  - Widget: إحصائيات سريعة (إجمالي المستخدمين، المقررات، الإيرادات، النشطين الآن)
  - Widget: رسم بياني للتسجيلات الجديدة (آخر 30 يوم)
  - Widget: آخر المدفوعات
  - Widget: الطلاب غير النشطين (تنبيه)

Navigation (القائمة الجانبية):
  📊 لوحة المعلومات
  👥 المستخدمون
  ├── كل المستخدمين (CRUD + filters + import/export)
  ├── الأدوار والصلاحيات
  └── أولياء الأمور
  📚 المقررات
  ├── كل المقررات (CRUD + RelationManagers)
  ├── التصنيفات (هرمية)
  └── التسجيلات
  ❓ الاختبارات
  └── بنوك الأسئلة (مع أسئلة + استيراد)
  🏆 المسابقات
  ├── المسابقات
  └── الشارات
  💰 المدفوعات
  ├── كل المدفوعات
  ├── خطط الاشتراك
  └── الكوبونات
  📊 التقارير
  ├── نشاط المستخدمين
  ├── أداء المقررات
  └── الإيرادات
  📢 الإشعارات
  └── إرسال إشعار جماعي
  ⚙️ الإعدادات
  ├── عامة (اسم، شعار، ألوان)
  ├── البريد الإلكتروني
  ├── التخزين
  ├── بوابات الدفع
  ├── الصفحات الثابتة
  └── النسخ الاحتياطي
```

### 9.2 Filament Resources المطلوبة

كل Resource يشمل: List (جدول + بحث + فلاتر + تصدير)، Create (نموذج + validation)، Edit، View (اختياري)، Actions (حذف، تفعيل، إجراءات مخصصة).

| Resource | الجدول | الفلاتر | الإجراءات الخاصة |
|----------|--------|---------|-------------------|
| `UserResource` | الاسم، البريد، الدور، الحالة، آخر دخول | بالدور، الحالة، تاريخ التسجيل | تفعيل/تعطيل، إعادة كلمة مرور، تسجيل دخول باسمه |
| `CourseResource` | العنوان، التصنيف، المدرس، الحالة، عدد الطلاب | بالتصنيف، الحالة، المدرس | نشر/سحب، نسخ |
| `PaymentResource` | الطالب، المبلغ، البوابة، الحالة، التاريخ | بالحالة، البوابة، التاريخ | تأكيد دفع يدوي، استرداد |
| `CouponResource` | الكود، النوع، القيمة، الاستخدامات | بالحالة، الصلاحية | - |
| `QuestionBankResource` | الاسم، المقرر، عدد الأسئلة | بالمقرر | استيراد أسئلة |
| `BadgeResource` | الاسم، الأيقونة، المعايير | - | - |
| `PageResource` | العنوان، الرابط، الحالة | بالحالة | - |

---

## 10. الأمان

### 10.1 المصادقة (Authentication)

```
- Mobile: Token-based (Sanctum PersonalAccessToken)
  - Token lifetime: 30 يوم
  - Refresh عند كل فتح للتطبيق
  - Token rotation: token جديد عند refresh

- Web SPA: Cookie-based (Sanctum SPA Authentication)
  - Session lifetime: 120 دقيقة
  - CSRF protection مدمج

- Filament Admin: Session-based (Laravel default)
  - Session lifetime: 60 دقيقة
  - IP whitelist (اختياري)

- Rate Limiting:
  - Login: 5 محاولات / دقيقة
  - تسجيل المحاولات الفاشلة في login_sessions
  - قفل الحساب بعد 10 محاولات فاشلة (30 دقيقة)
  - API عام: 60 طلب / دقيقة
  - API محمي: 120 طلب / دقيقة
```

### 10.2 Authorization (الصلاحيات)

```php
// استخدم Laravel Policies لكل model رئيسي
// + spatie/laravel-permission للأدوار والصلاحيات الدقيقة

// مثال:
class CoursePolicy
{
    public function view(User $user, Course $course): bool
    {
        return $user->isAdmin()
            || $course->isTeacher($user)
            || $course->isEnrolled($user);
    }

    public function update(User $user, Course $course): bool
    {
        return $user->isAdmin() || $course->isTeacher($user);
    }

    public function delete(User $user, Course $course): bool
    {
        return $user->isAdmin() || $course->created_by === $user->id;
    }
}
```

### 10.3 File Security

```
- جميع الملفات تُخزن في MinIO (لا تُخزن في public/ أبداً)
- الوصول عبر Signed URLs مع صلاحية 1 ساعة
- الفيديو: HLS مع signed URLs لكل segment
- CORS مُعدّ بدقة: فقط النطاقات المسموحة
```

### 10.4 Quiz Security

```
- الأسئلة تُرسل للكلاينت بدون الإجابات الصحيحة (تُحذف من Response)
- التصحيح يتم على الـ server فقط
- منع إعادة تسليم محاولة مُسلّمة (server validation)
- التحقق من الوقت المنقضي server-side (لا نثق بالكلاينت)
- تبديل عشوائي للأسئلة والخيارات (per student)
- (متقدم) تسجيل أحداث tab switching / focus loss
```

### 10.5 General Security

```
- HTTPS إجباري على كل شيء
- CSRF Protection على Web
- Input Validation شاملة (Form Requests)
- XSS Protection: تنقية HTML المدخل (Bleach/Purifier)
- SQL Injection Protection: Eloquent parameterized queries
- تشفير البيانات الحساسة في قاعدة البيانات (passwords, tokens)
- سجل تسجيل دخول: IP, User Agent, Device, وقت
- API versioning: /api/v1/ للإصدارات المستقبلية
```

---

## 11. الأداء والتحسين

### 11.1 Backend

```
1. Redis Caching:
   - Settings: cache forever, invalidate on update
   - Course list: cache 5 min, tag-based invalidation
   - User permissions: cache per request (middleware)
   - API responses: ETag + conditional GET

2. Database:
   - Eager Loading دائماً (منع N+1 queries)
   - withCount() بدل count() في loops
   - Indexes على أعمدة البحث والفرز والعلاقات
   - chunk() للمعالجات الكبيرة (export, bulk operations)

3. Queue (Background Jobs):
   - إرسال البريد الإلكتروني
   - معالجة الفيديو (FFmpeg)
   - إرسال إشعارات جماعية
   - توليد تقارير PDF
   - استيراد/تصدير بيانات كبيرة

4. Response:
   - JSON compression
   - Pagination لكل القوائم
   - API Resource: لا تُحمّل relations غير مطلوبة
```

### 11.2 Frontend

```
Vue 3:
  - Lazy load routes: () => import('./views/...')
  - Code splitting per module
  - Virtual scrolling للقوائم الطويلة (vue-virtual-scroller)
  - Image lazy loading (v-lazy أو Intersection Observer)
  - Debounce على search inputs (300ms)
  - Memoize expensive computed properties
  - Web Workers للمعالجات الثقيلة

Flutter:
  - Image caching (cached_network_image)
  - Pagination في كل القوائم
  - ListView.builder (لا تبني كل العناصر مرة واحدة)
  - تأخير الطلبات المتكررة (debounce/throttle)
  - Skeleton loading screens
  - Const constructors حيثما أمكن
```

### 11.3 Database Optimization

```
- Indexes المهمة (مفصلة في DATABASE_SCHEMA.md)
- Partitioning للجداول الكبيرة (مرحلة متقدمة):
    activity_logs: partition by month
    messages: partition by month
- Read Replicas عند التوسع (Laravel 'read'/'write' connections)
```

---

## 12. البنية التحتية والنشر

### 12.1 متطلبات السيرفر

| السيناريو | CPU | RAM | Storage (App) | Storage (Files) |
|-----------|-----|-----|---------------|-----------------|
| الحد الأدنى (1,000 مستخدم) | 4 cores | 8 GB | 100 GB SSD | 500 GB+ |
| الموصى (5,000 مستخدم) | 8 cores | 16 GB | 200 GB NVMe | 1 TB+ |

### 12.2 Server Setup

```bash
# نظام التشغيل: Ubuntu 22.04 LTS

# Web Server
Nginx:
  → Reverse proxy to PHP-FPM (Laravel API + Filament)
  → Static files serving (Vue SPA dist/)
  → WebSocket proxy to Reverb
  → SSL termination (Certbot)

# PHP
PHP 8.3 + Extensions:
  php8.3-fpm, php8.3-mysql, php8.3-redis, php8.3-mbstring,
  php8.3-xml, php8.3-curl, php8.3-zip, php8.3-gd,
  php8.3-intl, php8.3-bcmath

# Database
MySQL 8.0:
  innodb_buffer_pool_size = 2G (25% of RAM)
  max_connections = 200

# Cache & Queue
Redis 7:
  maxmemory 1gb
  maxmemory-policy allkeys-lru

# File Storage
MinIO (latest):
  bucket: edusmartify (private)
  access via signed URLs only

# Search
Meilisearch (latest):
  indexes: users, courses, activities, posts

# Video Processing
FFmpeg:
  used by queue worker for HLS conversion
  qualities: 360p, 480p, 720p, 1080p

# Process Manager (Supervisor)
Programs:
  - laravel-worker     (php artisan queue:work --queue=default,notifications,video)
  - laravel-reverb     (php artisan reverb:start)
  - laravel-horizon    (php artisan horizon)
  - meilisearch
  - minio

# SSL: Certbot (Let's Encrypt) with auto-renewal
# Backup: Daily cron (mysqldump + MinIO mirror)
```

### 12.3 Nginx Configuration Structure

```
# 3 server blocks:

# 1. API + Filament Admin (Laravel)
server {
    listen 443 ssl http2;
    server_name api.edusmartify.com;
    root /var/www/edusmartify/backend/public;
    # PHP-FPM + WebSocket proxy for /app (Reverb)
}

# 2. Vue 3 SPA (Frontend)
server {
    listen 443 ssl http2;
    server_name app.edusmartify.com;
    root /var/www/edusmartify/frontend/dist;
    # try_files $uri $uri/ /index.html;
}

# 3. MinIO (File Storage) - اختياري
server {
    listen 443 ssl http2;
    server_name files.edusmartify.com;
    # proxy_pass http://127.0.0.1:9000;
}
```

### 12.4 Deployment Process

```bash
# Zero-downtime deployment:

# 1. Pull latest code
git pull origin main

# 2. Backend
cd backend
composer install --no-dev --optimize-autoloader
php artisan migrate --force
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan event:cache
php artisan icons:cache
php artisan filament:cache-components

# 3. Frontend
cd ../frontend
npm ci
npm run build

# 4. Restart services
sudo supervisorctl restart laravel-worker
sudo supervisorctl restart laravel-reverb
php artisan horizon:terminate
sudo systemctl reload php8.3-fpm
sudo systemctl reload nginx

# 5. Clear caches
php artisan cache:clear
```

---

## 13. مراحل التنفيذ التفصيلية

> **تعليمات للوكيل:** نفّذ كل مرحلة بالترتيب. لا تبدأ المرحلة التالية حتى تكتمل الحالية وتُختبر. كل مهمة مرقمة بشكل فريد (مثل 0.1, 1.5, 2.3) للتتبع.

---

### المرحلة 0: تهيئة المشروع (2-3 أيام)

**الهدف:** إعداد بنية المشروع الأساسية وأدوات التطوير.

```
□ 0.1   إنشاء مشروع Laravel: laravel new backend
□ 0.2   تثبيت وتهيئة الحزم الأساسية:
        - nwidart/laravel-modules
        - spatie/laravel-permission
        - spatie/laravel-activitylog
        - spatie/laravel-medialibrary
        - laravel/sanctum
        - laravel/reverb
        - laravel/horizon
        - laravel/scout + meilisearch driver
□ 0.3   تثبيت وتهيئة Filament PHP:
        - إنشاء AdminPanelProvider
        - تكوين RTL والعربية
□ 0.4   إنشاء app/Support/ApiResponse.php
□ 0.5   إنشاء Middleware: ForceJsonResponse, SetLocale, TrackActivity
□ 0.6   إعداد Exception Handler للـ API (JSON errors)
□ 0.7   إعداد CORS configuration
□ 0.8   إنشاء مشروع Vue 3:
        npm create vite@latest frontend -- --template vue-ts
        تثبيت: PrimeVue, Pinia, Vue Router, Axios, vue-i18n, Laravel Echo
□ 0.9   تهيئة Vue: i18n, axios client, router, layouts, theme
□ 0.10  إنشاء مشروع Flutter:
        flutter create --org com.edusmartify mobile
□ 0.11  تهيئة Flutter: theme, routing (go_router), dio client, riverpod
□ 0.12  إعداد Docker Compose للتطوير (MySQL, Redis, MinIO, Meilisearch)
□ 0.13  إعداد .env.example لكل مشروع
□ 0.14  إعداد Git repository + .gitignore

✓ التحقق: Laravel يستجيب لـ GET /api/v1/health → {"status":"ok"}
✓ التحقق: Vue يعرض صفحة رئيسية
✓ التحقق: Flutter يعرض شاشة رئيسية
✓ التحقق: Filament يعرض /admin/login
```

---

### المرحلة 1: إدارة المستخدمين - User Module (5-7 أيام)

**الهدف:** نظام مصادقة وإدارة مستخدمين كامل.

```
Backend:
□ 1.1   إنشاء وحدة: php artisan module:make User
□ 1.2   Migrations: تعديل users + parent_student + login_sessions
□ 1.3   Models: User, ParentStudent, LoginSession (مع relationships)
□ 1.4   Enums: UserRole, DeviceType, ParentRelationship
□ 1.5   Services: AuthService, UserService, ParentService
□ 1.6   Form Requests: Register, Login, UpdateProfile, CreateUser, ImportUsers
□ 1.7   API Resources: UserResource, UserDetailResource, LoginSessionResource
□ 1.8   Controllers: AuthController, UserController, ProfileController, ParentController
□ 1.9   API Routes (routes/api.php)
□ 1.10  Policies: UserPolicy
□ 1.11  Observers: UserObserver
□ 1.12  Events + Listeners: UserRegistered, UserLoggedIn
□ 1.13  Seeders: RoleSeeder, PermissionSeeder, AdminUserSeeder
□ 1.14  Filament: UserResource, RoleResource
□ 1.15  Filament Widget: UsersStatsWidget

Frontend (Vue):
□ 1.16  صفحات المصادقة: Login, Register, ForgotPassword, ResetPassword
□ 1.17  Auth Store (Pinia): login, register, logout, refreshUser
□ 1.18  Axios interceptor: Authorization header تلقائي
□ 1.19  Router guard: حماية الصفحات الداخلية
□ 1.20  Profile: ProfileView, EditProfileView, ChangePasswordView

Mobile (Flutter):
□ 1.21  Auth feature: LoginScreen, RegisterScreen, ForgotPasswordScreen
□ 1.22  Profile feature: ProfileScreen, EditProfileScreen
□ 1.23  Navigation setup مع auth guard

Testing:
□ 1.T1  Unit tests: AuthService, UserService
□ 1.T2  Feature tests: كل API endpoint
□ 1.T3  Filament: إنشاء/تعديل/حذف مستخدم

✓ التحقق: تسجيل دخول/خروج يعمل على الويب والموبايل
✓ التحقق: CRUD مستخدمين في Filament يعمل
✓ التحقق: الأدوار والصلاحيات تعمل بشكل صحيح
```

---

### المرحلة 2: المقررات والتصنيفات - Course Module (5-7 أيام)

**الهدف:** نظام مقررات كامل مع تصنيفات هرمية وتسجيل طلاب.

```
Backend:
□ 2.1   إنشاء وحدة: php artisan module:make Course
□ 2.2   Migrations: categories, courses, course_sections, course_teachers,
        enrollments, course_groups, course_group_members
□ 2.3   Models مع العلاقات (relationships)
□ 2.4   Enums: CourseStatus, EnrollmentStatus, EnrollmentMethod, CourseVisibility
□ 2.5   Services: CategoryService, CourseService, SectionService,
        EnrollmentService, GroupService
□ 2.6   Form Requests, API Resources, Controllers, Routes
□ 2.7   Policies: CoursePolicy, SectionPolicy, EnrollmentPolicy
□ 2.8   Observers: CourseObserver, EnrollmentObserver
□ 2.9   Filament: CategoryResource, CourseResource (RelationManagers)
□ 2.10  Seeders: بيانات تجريبية

Frontend:
□ 2.11  CourseListView (شبكة + فلاتر + بحث)
□ 2.12  CourseDetailView (نظرة عامة، وصف، مدرسين)
□ 2.13  CourseContentView (أقسام + أنشطة - عنوان فقط بدون محتوى بعد)
□ 2.14  Course Store (Pinia), EnrollButton component

Flutter:
□ 2.15  Courses feature: CourseListScreen, CourseDetailScreen, CourseContentScreen

✓ التحقق: إنشاء/تعديل/نسخ مقررات يعمل
✓ التحقق: تصنيفات هرمية تعمل
✓ التحقق: تسجيل الطلاب بجميع الطرق يعمل
```

---

### المرحلة 3: المحتوى التعليمي - Content Module (7-10 أيام)

**الهدف:** دعم جميع أنواع المحتوى التعليمي.

```
Backend:
□ 3.1   إنشاء وحدة: php artisan module:make Content
□ 3.2   Migrations: activities, content_text, content_video, content_file,
        content_audio, content_embed, content_scorm, content_h5p
□ 3.3   Models مع polymorphic relations
□ 3.4   Enums: ActivityType, ContentType, VideoSource, ProcessingStatus
□ 3.5   Services: ActivityService, ContentService, FileUploadService,
        VideoProcessingService, ScormService, H5pService
□ 3.6   Jobs: ProcessVideoJob, GenerateVideoThumbnailJob,
        ConvertDocumentToPdfJob, ExtractScormPackageJob
□ 3.7   Form Requests, Resources, Controllers, Routes
□ 3.8   Chunked Upload controller
□ 3.9   Filament: ActivityResource
□ 3.10  إعداد MinIO storage disk

Frontend:
□ 3.11  ContentViewer.vue (اختيار مكون حسب النوع)
□ 3.12  TextContent.vue
□ 3.13  VideoPlayer.vue (HLS + tracking)
□ 3.14  PdfViewer.vue (page tracking)
□ 3.15  FileDownload.vue
□ 3.16  ScormPlayer.vue (iframe + SCORM API)
□ 3.17  H5pPlayer.vue (iframe + H5P API)
□ 3.18  EmbedViewer.vue
□ 3.19  FileUploader.vue (chunked + progress)
□ 3.20  RichTextEditor.vue (TipTap RTL)
□ 3.21  واجهة إدارة الأنشطة للمدرس

Flutter:
□ 3.22  Content widgets: Text, Video, PDF, File, Embed, SCORM (WebView)
□ 3.23  File upload مع progress bar

✓ التحقق: كل أنواع المحتوى تعرض بشكل صحيح
✓ التحقق: رفع فيديو → معالجة FFmpeg → HLS streaming يعمل
✓ التحقق: SCORM/H5P يعمل مع تتبع
```

---

### المرحلة 4: الاختبارات - Quiz Module (7-10 أيام)

**الهدف:** نظام اختبارات متكامل مع بنك أسئلة.

```
Backend:
□ 4.1   إنشاء وحدة: php artisan module:make Quiz
□ 4.2   Migrations: question_banks, questions, question_options,
        quizzes, quiz_questions, quiz_attempts, quiz_answers
□ 4.3   Models مع العلاقات
□ 4.4   Enums: QuestionType, QuizType, AttemptStatus, ResultVisibility
□ 4.5   Services: QuestionBankService, QuestionService, QuizService,
        AttemptService, GradingService, QuizStatisticsService
□ 4.6   Jobs: AutoGradeAttemptJob, GenerateQuizReportJob
□ 4.7   Import questions from Excel (Maatwebsite)
□ 4.8   Filament: QuestionBankResource, QuizResource

Frontend:
□ 4.9   QuizAttemptView.vue (timer, auto-save, navigation, confirm exit)
□ 4.10  Question components (10 أنواع): MultipleChoice, TrueFalse,
        FillBlank, Matching, Ordering, ShortAnswer, Essay, Hotspot, DragDrop
□ 4.11  QuizReviewView.vue
□ 4.12  QuizManageView.vue (للمدرس)
□ 4.13  GradeEssayView.vue (تصحيح مقالي)
□ 4.14  QuizStatsView.vue (إحصائيات)

Flutter:
□ 4.15  Quiz feature: QuizAttemptScreen + Question widgets + ReviewScreen

✓ التحقق: كل أنواع الأسئلة تعمل بشكل صحيح
✓ التحقق: تصحيح تلقائي + يدوي يعمل
✓ التحقق: auto-save يحفظ الإجابات
```

---

### المرحلة 5: الواجبات والمناقشات (5-7 أيام)

**الهدف:** أنشطة الواجبات والمناقشات.

```
□ 5.1-5.3   وحدة Assignment: Migrations, Models, Services, Controllers, Filament
□ 5.4-5.6   وحدة Discussion: Migrations, Models, Services, Controllers, Filament

Frontend:
□ 5.7   AssignmentDetailView, AssignmentSubmitView, AssignmentGradeView
□ 5.8   DiscussionForumView, DiscussionTopicView, CreateTopicDialog

Flutter:
□ 5.9   Assignment + Discussion features

✓ التحقق: تسليم واجبات (ملف/نص/رابط) يعمل
✓ التحقق: تقييم الواجبات مع ملاحظات
✓ التحقق: مناقشات مع ردود متداخلة
```

---

### المرحلة 6: الإشعارات وتتبع الإكمال (5-7 أيام)

**الهدف:** إشعارات متعددة القنوات + تتبع إكمال + تقييد وصول.

```
□ 6.1-6.5   وحدة Notification: Migrations, Services, Notification classes (10+),
            FCM integration, Push device registration
□ 6.6-6.10  وحدة Completion: Migrations, Services, CompletionService,
            AccessRestrictionService, Certificate generation (DomPDF)
□ 6.11      Scheduled Jobs: DueDateReminder, LiveSessionReminder

Frontend:
□ 6.12-6.14 NotificationsView, NotificationDropdown, WebSocket notifications
□ 6.15-6.17 CompletionCheckbox, ProgressBar, AccessRestrictionBanner

Flutter:
□ 6.18-6.20 Push notifications, Notifications feature, Completion UI

✓ التحقق: إشعارات فورية تصل على الويب والموبايل
✓ التحقق: تتبع الإكمال يعمل لكل نوع نشاط
✓ التحقق: تقييد الوصول بشروط مركبة يعمل
✓ التحقق: شهادات إتمام PDF تُصدر بشكل صحيح
```

---

### المرحلة 7: المحادثات الفورية - Chat Module (5-7 أيام)

**الهدف:** نظام محادثات real-time كامل.

```
□ 7.1-7.5   وحدة Chat: Migrations, Models, Services, WebSocket Events,
            Broadcasting channels, Reverb setup

Frontend:
□ 7.6   ChatListView (قائمة المحادثات مع آخر رسالة)
□ 7.7   ConversationView (infinite scroll, real-time, typing indicator,
        read receipts, upload, reply, edit, delete)
□ 7.8   NewConversationDialog
□ 7.9   Laravel Echo integration

Flutter:
□ 7.10  Chat: ConversationListScreen, ChatScreen (WebSocket), image/file picker

✓ التحقق: محادثات خاصة (1-1) ومجموعات تعمل
✓ التحقق: رسائل فورية real-time
✓ التحقق: مرفقات (صور، ملفات) ترسل وتعرض
```

---

### المرحلة 8: المحتوى الاجتماعي - Social Feed (3-5 أيام)

```
□ 8.1-8.3   وحدة SocialFeed: Migrations, Models, Services, Controllers, Filament

Frontend:
□ 8.4   FeedView (infinite scroll)
□ 8.5   PostCard (إعجاب + تعليقات)
□ 8.6   CreatePostDialog (نص + صور + فيديو)

Flutter:
□ 8.7   Social feed feature

✓ التحقق: منشورات بأنواعها + إعجاب + تعليقات تعمل
```

---

### المرحلة 9: التحليلات والتقارير - Analytics Module (5-7 أيام)

```
□ 9.1-9.8   وحدة Analytics: Migrations, TrackingService, ReportService,
            Video/Document tracking, Session tracking, Export (PDF/Excel)

Frontend:
□ 9.9-9.12  StudentProgressView, TeacherDashboardView (ApexCharts),
            CourseAnalyticsView, Tracking composable (useTracking)
□ 9.13      Filament Widgets: Platform Stats, Revenue Chart

Flutter:
□ 9.14-9.15 Analytics tracking, Progress/grades screens

✓ التحقق: تتبع شامل يعمل لكل أنشطة الطالب
✓ التحقق: لوحات معلومات للمدرس والمشرف تعرض بيانات صحيحة
✓ التحقق: التقارير قابلة للتصدير
```

---

### المرحلة 10: المسابقات والتحفيز - Competition Module (4-5 أيام)

```
□ 10.1-10.6  وحدة Competition: Migrations, Services (Points, Badge, Leaderboard),
             Listeners لمنح النقاط تلقائياً, Filament resources

Frontend:
□ 10.7-10.10 LeaderboardView, BadgesView, CompetitionView, XP في Header/Profile

Flutter:
□ 10.11      Competitions, badges, leaderboard features

✓ التحقق: نقاط تُمنح تلقائياً عند الأنشطة
✓ التحقق: شارات تُمنح عند تحقيق المعايير
✓ التحقق: لوحة المتصدرين تعمل
```

---

### المرحلة 11: الحصص المباشرة والمدفوعات (5-7 أيام)

```
□ 11.1-11.3  وحدة LiveSession: Jitsi integration, Calendar, Attendance
□ 11.4-11.10 وحدة Payment: Gateway interfaces (Stripe, Tap, Manual),
             Webhook handling, Coupons, Invoice PDF, Filament resources

Frontend:
□ 11.11-11.14 LiveSessionView, CalendarView, CheckoutView, PaymentHistoryView

Flutter:
□ 11.15-11.17 Live session (Jitsi SDK), Calendar, Payment/checkout

✓ التحقق: حصص مباشرة مع Jitsi تعمل
✓ التحقق: دفع إلكتروني + يدوي يعمل
✓ التحقق: الدفع يفتح المقرر تلقائياً
```

---

### المرحلة 12: الإعدادات والتحسين - Setting Module + Polish (5-7 أيام)

```
□ 12.1-12.7  وحدة Setting: Settings CRUD + cache, Static pages,
             Theme customization, Backup (spatie/laravel-backup),
             Maintenance mode, Search (Meilisearch), Filament pages

Frontend:
□ 12.8-12.15 Global search, Settings pages, Static pages, Dark/Light mode,
             UI polish (animations, skeleton, empty states), Error pages,
             Responsive fixes

Flutter:
□ 12.16-12.18 Settings, search, dark mode, UI polish

✓ التحقق: إعدادات المنصة قابلة للتعديل من Admin
✓ التحقق: بحث شامل يعمل بالعربي
✓ التحقق: واجهة محسّنة ومتجاوبة
```

---

### المرحلة 13: الاختبار والنشر (3-5 أيام)

```
□ 13.1   كتابة/إكمال Unit Tests لكل Service
□ 13.2   Feature Tests لكل API endpoint (Pest)
□ 13.3   Frontend tests: المكونات الحرجة (Vitest)
□ 13.4   Flutter tests: widget + integration tests
□ 13.5   Load testing: 500 مستخدم متزامن
□ 13.6   Security audit: OWASP Top 10 checklist
□ 13.7   Performance audit: Lighthouse (web) + Flutter DevTools
□ 13.8   إعداد السيرفر الإنتاجي (VPS)
□ 13.9   Deploy script (deploy.sh)
□ 13.10  SSL certificates (Certbot)
□ 13.11  Monitoring (Pulse + Horizon)
□ 13.12  Backup cron job
□ 13.13  Deploy v1.0 🚀
□ 13.14  API Documentation (Scramble)

✓ التحقق: المنصة تعمل في بيئة الإنتاج
✓ التحقق: اختبارات تغطي 80%+ من الكود
✓ التحقق: نسخ احتياطي تلقائي يعمل
```

---

## 14. معايير الكود والاختبار

### 14.1 Laravel Coding Standards

```php
// 1. strict types دائماً في كل ملف
declare(strict_types=1);

// 2. استخدم PHP 8.3 features:
//    Enums, readonly properties, constructor promotion,
//    match expressions, named arguments, union types

// 3. تسمية الملفات والكلاسات:
//    Models: PascalCase مفرد (User, Course, QuizAttempt)
//    Controllers: PascalCase + Controller (CourseController)
//    Services: PascalCase + Service (CourseService)
//    Form Requests: PascalCase + Request (CreateCourseRequest)
//    Resources: PascalCase + Resource (CourseResource)
//    Events: PascalCase فعل ماضي (CourseCreated, UserRegistered)
//    Listeners: PascalCase فعل مضارع (SendWelcomeEmail)
//    Jobs: PascalCase فعل (ProcessVideo, SendNotification)
//    Enums: PascalCase (CourseStatus, QuestionType)
//    Policies: PascalCase + Policy (CoursePolicy)

// 4. API Controllers دائماً ترجع ApiResponse:
public function index(IndexCourseRequest $request): JsonResponse
{
    $courses = $this->courseService->list($request->validated());
    return ApiResponse::paginated(CourseResource::collection($courses));
}

// 5. طبقات واضحة:
//    Controller → validation + call service + return response
//    Service → business logic (القواعد والمنطق)
//    Model → data access + relationships + scopes

// 6. استخدم Events للعمليات الجانبية:
//    لا تُرسل بريد أو إشعار مباشرة من Controller
//    بدلاً من ذلك: fire event → listener handles side effects

// 7. استخدم Enums بدل strings للحالات:
//    CourseStatus::Published بدل 'published'
```

### 14.2 Vue 3 Coding Standards

```typescript
// 1. دائماً <script setup lang="ts">
// 2. defineProps<{}>() مع TypeScript interfaces
// 3. defineEmits<{}>() مع TypeScript
// 4. computed() بدل methods للقيم المشتقة
// 5. watch() بحذر - فضّل computed
// 6. كل store في ملف منفصل (auth.store.ts)
// 7. كل API module في ملف منفصل (courses.api.ts)
// 8. ترجمة: لا نص مباشر أبداً → $t('key')
// 9. PrimeVue components بدل HTML عادي قدر الإمكان
// 10. كل component < 300 سطر → قسّم الأكبر
```

### 14.3 Flutter Coding Standards

```dart
// 1. Clean Architecture: data → domain → presentation
// 2. Riverpod providers لكل حالة
// 3. Freezed لـ data models (immutable + serialization)
// 4. Dio interceptors (auth + error + retry)
// 5. go_router مع redirect guards
// 6. كل feature في مجلد مستقل
// 7. shared widgets في core/widgets/
// 8. لا نص مباشر → l10n files
// 9. ألوان من Theme.of(context) (لا ألوان مباشرة)
// 10. const constructors حيثما أمكن
```

### 14.4 Testing Standards

```
Backend (Pest):
  - كل Service يجب أن يكون له Unit Test
  - كل API endpoint يجب أن يكون له Feature Test
  - Factories لكل Model
  - تغطية هدف: 80%+
  - استخدم RefreshDatabase trait

Frontend (Vitest):
  - اختبر المكونات الحرجة (Quiz, Auth, Chat)
  - Mock API calls
  - اختبر stores

Flutter:
  - Widget tests للمكونات الأساسية
  - Integration tests للتدفقات الحرجة (login → browse → content)
```

---

## 15. ملحقات ومراجع

### 15.1 Environment Variables

```env
# Backend (.env) - أهم المتغيرات
APP_NAME=EduSmartify
APP_ENV=production
APP_URL=https://api.edusmartify.com
FRONTEND_URL=https://app.edusmartify.com

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_DATABASE=edusmartify

REDIS_HOST=127.0.0.1
CACHE_DRIVER=redis
SESSION_DRIVER=redis
QUEUE_CONNECTION=redis

FILESYSTEM_DISK=s3
AWS_ENDPOINT=http://localhost:9000    # MinIO

BROADCAST_DRIVER=reverb
SCOUT_DRIVER=meilisearch

# Frontend (.env)
VITE_API_URL=https://api.edusmartify.com/api/v1
VITE_WS_HOST=api.edusmartify.com
```

### 15.2 الأوامر المهمة

```bash
# إنشاء وحدة جديدة
php artisan module:make ModuleName

# إنشاء migration/model/controller داخل وحدة
php artisan module:make-migration create_table_name ModuleName
php artisan module:make-model ModelName ModuleName
php artisan module:make-controller Api/ModelController ModuleName

# تشغيل خدمات التطوير
php artisan serve           # Laravel API
php artisan horizon         # Queue monitor
php artisan reverb:start    # WebSocket
php artisan schedule:work   # Scheduler

# Vue
cd frontend && npm run dev

# Flutter
cd mobile && flutter run
```

### 15.3 ميزات إضافية مقترحة (مراحل مستقبلية)

| الميزة | الوصف | الأولوية |
|--------|-------|----------|
| **التقويم المدمج** | عرض جميع المواعيد والأحداث | عالية |
| **تطبيق ولي الأمر** | واجهة مخصصة لمتابعة الابن | عالية |
| **استيراد أسئلة** | من QTI, Moodle XML, GIFT | عالية |
| **نظام النسخ الاحتياطي** | نسخ واستعادة المقررات | عالية |
| **سجل التغييرات (Audit Log)** | تتبع تغييرات المشرفين | عالية |
| **بحث شامل** | بحث في كل المنصة (Meilisearch) | عالية |
| **إشعارات ذكية** | تذكير بالمواعيد + تحفيز غير النشطين | عالية |
| **تقارير PDF تلقائية** | تقرير أداء دوري لكل طالب | متوسطة |
| **API مفتوح** | لتكامل مع أنظمة خارجية | متوسطة |
| **دعم LTI** | ربط مع أدوات تعليمية خارجية | متوسطة |
| **ملاحظات الطالب** | تدوين ملاحظات على المحتوى | متوسطة |
| **وضع عدم الاتصال** | محتوى بدون إنترنت (Flutter) | متوسطة |
| **Multi-tenancy** | مدرسة/كلية لكل مستأجر | منخفضة |
| **تكامل AI** | تلخيص محتوى، توليد أسئلة | منخفضة |

---

> **نهاية المواصفات** — هذا الملف هو المرجع الرئيسي لوكلاء البرمجة. راجع أيضاً:
> - `docs/database/DATABASE_SCHEMA.md` — مخطط قاعدة البيانات التفصيلي
> - `docs/architecture/ARCHITECTURE.md` — قرارات معمارية وأنماط التصميم
