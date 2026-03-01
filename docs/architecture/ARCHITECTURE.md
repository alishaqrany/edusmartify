# EduSmartify - وثيقة الهندسة المعمارية
# Architecture Decision Records & Design Patterns

> **الإصدار:** 1.0.0
> **تاريخ التحديث:** 2026-03-01

---

## جدول المحتويات

1. [نظرة عامة على البنية](#1-نظرة-عامة-على-البنية)
2. [القرارات المعمارية (ADR)](#2-القرارات-المعمارية)
3. [أنماط التصميم المستخدمة](#3-أنماط-التصميم)
4. [بنية الوحدات (Modular)](#4-بنية-الوحدات)
5. [تدفق البيانات](#5-تدفق-البيانات)
6. [بنية الواجهة الأمامية (Vue 3)](#6-بنية-vue-3)
7. [بنية تطبيق الموبايل (Flutter)](#7-بنية-flutter)
8. [لوحة الإدارة (Filament)](#8-لوحة-filament)
9. [البنية التحتية والنشر](#9-البنية-التحتية)
10. [الأمان](#10-الأمان)
11. [الأداء والتوسع](#11-الأداء-والتوسع)
12. [المراقبة والصيانة](#12-المراقبة)

---

## 1. نظرة عامة على البنية

### 1.1 المخطط العام

```
┌─────────────────────────────────────────────────────┐
│                     العملاء (Clients)                  │
├──────────┬──────────────────┬────────────────────────┤
│  Vue 3   │  Flutter App     │  Filament Admin (SSR)  │
│   SPA    │  iOS / Android   │   في نفس Laravel app   │
└────┬─────┴────────┬─────────┴─────────┬──────────────┘
     │              │                   │
     │   HTTPS / WSS (API-First)        │ (Server-Side)
     │              │                   │
┌────▼──────────────▼───────────────────▼──────────────┐
│              Laravel 11+ Backend (API)                │
│  ┌──────────────────────────────────────────────┐    │
│  │           Laravel Sanctum (Auth)             │    │
│  ├──────────────────────────────────────────────┤    │
│  │              API Routes (v1)                 │    │
│  ├──────────────────────────────────────────────┤    │
│  │           Controller Layer                   │    │
│  │    (Thin - validate → delegate → respond)    │    │
│  ├──────────────────────────────────────────────┤    │
│  │           Service Layer                      │    │
│  │    (Business Logic - the heart)              │    │
│  ├──────────────────────────────────────────────┤    │
│  │     Repository / Model Layer                 │    │
│  │    (Data Access via Eloquent)                │    │
│  ├──────────────────────────────────────────────┤    │
│  │           Event / Listener Layer             │    │
│  │    (Async side effects)                      │    │
│  └──────────────────────────────────────────────┘    │
│                                                      │
│  ┌──────────┐  ┌──────────┐  ┌──────────┐           │
│  │  MySQL   │  │  Redis   │  │  MinIO   │           │
│  │   8.0    │  │    7     │  │(S3-like) │           │
│  └──────────┘  └──────────┘  └──────────┘           │
│                                                      │
│  ┌──────────┐  ┌──────────┐  ┌──────────┐           │
│  │Meilisearch│  │  FFmpeg  │  │ Reverb   │           │
│  │ (Search) │  │ (Video)  │  │(WebSocket)│           │
│  └──────────┘  └──────────┘  └──────────┘           │
└──────────────────────────────────────────────────────┘
```

### 1.2 المبادئ الأساسية

| المبدأ | الوصف |
|--------|-------|
| **API-First** | كل شيء عبر REST API — لا يوجد Blade views (باستثناء Filament) |
| **Modular Monolith** | كود واحد لكن مقسّم إلى modules مستقلة (nwidart/laravel-modules) |
| **RTL-First** | واجهة عربية أولاً ثم الإنجليزية |
| **Event-Driven** | الأحداث الجانبية (إشعارات، نقاط، logs) عبر Events/Listeners |
| **Service Layer** | كل المنطق في Services — Controllers رقيقة |
| **UUID للـ API** | API تُرجع UUID وليس ID الرقمي |
| **Soft Delete** | الجداول الرئيسية لا تُحذف فعلياً |

---

## 2. القرارات المعمارية (ADR)

### ADR-001: Modular Monolith بدلاً من Microservices

**السياق:** الاختيار بين monolith أو microservices لمشروع LMS.

**القرار:** استخدام Modular Monolith عبر `nwidart/laravel-modules`.

**الأسباب:**
- فريق صغير-متوسط (1-5 مطورين)
- سهولة النشر والتشغيل على VPS واحد
- لا نحتاج توسع مستقل لكل خدمة حالياً
- Module يمكن فصله لاحقاً إلى Microservice عند الحاجة
- تقليل تعقيد الشبكات والـ inter-service communication
- أداء أفضل (لا network latency بين الخدمات)

**العواقب:**
- يجب الالتزام بحدود Module واضحة (لا تبعيات عكسية)
- Modules تتواصل عبر Events وليس استدعاء مباشر
- كل Module له Service Providers و Migrations و Routes مستقلة

---

### ADR-002: Laravel Sanctum بدلاً من Passport/JWT

**السياق:** اختيار نظام المصادقة للـ API.

**القرار:** استخدام Laravel Sanctum.

**الأسباب:**
- أبسط من Passport (لا نحتاج OAuth2 Server)
- مدعوم رسمياً من Laravel
- يدعم SPA authentication (cookie-based) و Mobile (token-based)
- كافٍ لمتطلبات المشروع
- أداء أفضل من JWT (لا تحقق تشفيري في كل طلب)

**آلية المصادقة:**
```
Vue SPA  →  Cookie-based (CSRF + Session)  →  سريع وآمن
Flutter  →  Token-based (Bearer Token)     →  مرن للأجهزة
Filament →  Session (Laravel default)      →  SSR
```

---

### ADR-003: Vue 3 SPA بدلاً من Inertia/Livewire

**السياق:** اختيار تقنية الواجهة الأمامية.

**القرار:** Vue 3 SPA مستقل تماماً.

**الأسباب:**
- فصل كامل بين Frontend و Backend
- أفضل تجربة مستخدم (SPA مع client-side routing)
- الفريق لديه خبرة Vue
- نفس API يخدم الموبايل والويب
- أسهل للتوسع والصيانة المنفصلة
- TypeScript يوفر أماناً إضافياً

**العواقب:**
- يجب إدارة SEO عبر SSR/Prerendering إذا لزم الأمر (صفحات عامة فقط)
- مسؤولية إدارة الحالة (Pinia) والتوجيه (Vue Router) على العميل

---

### ADR-004: MySQL بدلاً من PostgreSQL

**السياق:** اختيار قاعدة البيانات الرئيسية.

**القرار:** MySQL 8.0

**الأسباب:**
- المستخدم يعمل على XAMPP (يدعم MySQL أصلاً)
- أسهل في الإدارة والنشر على Shared/VPS
- دعم ممتاز من Laravel
- كافٍ لحجم المشروع المتوقع
- مجتمع أوسع بالعربية
- JSON columns مدعومة في MySQL 8

**ملاحظة:** يمكن الانتقال إلى PostgreSQL لاحقاً إذا احتجنا Full-Text Search متقدم أو JSONB.

---

### ADR-005: MinIO بدلاً من Local Storage أو AWS S3

**السياق:** تخزين الملفات (فيديو، مستندات، صور).

**القرار:** MinIO (S3-compatible self-hosted).

**الأسباب:**
- تحكم كامل في البيانات (self-hosted)
- متوافق مع S3 API (إذا أردنا الانتقال لـ AWS S3 لاحقاً، صفر تغييرات)
- مجاني
- يدعم CDN عبر Nginx reverse proxy
- أفضل من local filesystem (يعمل مع multi-server)
- تكوين buckets وسياسات وصول

**هيكل Buckets:**
```
edusmartify-public/     ← صور عامة، avatars, thumbnails
edusmartify-private/    ← فيديو، مستندات، تسليمات الواجبات
edusmartify-temp/       ← ملفات مؤقتة (تتنظف تلقائياً)
```

---

### ADR-006: Redis لكل شيء (Cache + Queue + Session + Broadcasting)

**السياق:** اختيار محركات التخزين المؤقت والطوابير.

**القرار:** Redis 7 لكل الأغراض.

**الأسباب:**
- سريع جداً (in-memory)
- يدعم كل الدوافع: Cache, Session, Queue, Broadcasting
- خدمة واحدة بدلاً من عدة (MemCached + RabbitMQ + ...)
- مدعوم أصلاً من Laravel
- مراقبة مركزية عبر Laravel Horizon

**تكوين Databases:**
```
Redis DB 0: Cache (الافتراضي)
Redis DB 1: Sessions
Redis DB 2: Queue
Redis DB 3: Broadcasting (Reverb)
```

---

### ADR-007: مسار الفيديو - FFmpeg + HLS

**السياق:** تشغيل الفيديو التعليمي بجودة عالية مع تتبع التقدم.

**القرار:** معالجة بـ FFmpeg → تحويل إلى HLS → تخزين في MinIO.

**المسار:**
```
1. المدرس يرفع فيديو (MP4, MOV, etc.)
2. Laravel يخزن الأصلي في MinIO (private bucket)
3. Job يُطلق: ProcessVideoJob
4. FFmpeg يحوّل إلى HLS:
   - 360p  (600kbps)
   - 480p  (1200kbps)
   - 720p  (2500kbps)
   - 1080p (5000kbps)  ← إذا الأصل يدعم
5. master.m3u8 + segments → MinIO
6. الطالب يشاهد عبر Video.js (adaptive bitrate)
7. JavaScript يُرسل heartbeat كل 15 ثانية (watched segments)
```

**أوامر FFmpeg الأساسية:**
```bash
# تحويل HLS متعدد الجودات
ffmpeg -i input.mp4 \
  -filter_complex "[0:v]split=3[v1][v2][v3]; \
    [v1]scale=w=640:h=360[v360]; \
    [v2]scale=w=854:h=480[v480]; \
    [v3]scale=w=1280:h=720[v720]" \
  -map "[v360]" -map "[v480]" -map "[v720]" -map 0:a \
  -c:v libx264 -preset fast -crf 22 \
  -c:a aac -b:a 128k \
  -hls_time 10 -hls_list_size 0 \
  -hls_segment_filename "segment_%v_%03d.ts" \
  -master_pl_name master.m3u8 \
  -var_stream_map "v:0,a:0 v:1,a:0 v:2,a:0" \
  stream_%v.m3u8
```

---

### ADR-008: Meilisearch بدلاً من Algolia أو Elasticsearch

**السياق:** محرك البحث الشامل.

**القرار:** Meilisearch (self-hosted).

**الأسباب:**
- مفتوح المصدر ومجاني 100%
- دعم ممتاز للعربية (tokenization, stemming)
- سهل التكوين والإدارة
- سريع جداً (<50ms)
- مدعوم من Laravel Scout
- API بسيط

**الجداول المفهرسة:**
```
courses     → title, short_description, category
activities  → title, description
users       → first_name, last_name, email
posts       → body
discussion_topics → title, body
```

---

### ADR-009: Laravel Reverb بدلاً من Pusher أو Socket.io

**السياق:** WebSocket للوقت الحقيقي (Chat, Notifications).

**القرار:** Laravel Reverb (self-hosted WebSocket server).

**الأسباب:**
- مفتوح المصدر (لا تكاليف)
- مدعوم رسمياً من Laravel (first-party)
- متوافق مع Pusher protocol (Laravel Echo يعمل بدون تغيير)
- أداء ممتاز
- إدارة عبر Horizon

**القنوات:**
```
private-user.{id}              → إشعارات شخصية
private-conversation.{id}      → رسائل المحادثة
private-course.{id}            → أحداث المقرر
presence-live-session.{id}     → حضور الحصة المباشرة
```

---

### ADR-010: Filament PHP 3 للوحة الإدارة

**السياق:** بناء لوحة تحكم الإدارة.

**القرار:** Filament PHP 3 (TALL stack: Tailwind + Alpine + Livewire + Laravel).

**الأسباب:**
- يعمل داخل نفس تطبيق Laravel (بدون frontend منفصل)
- جاهز مع CRUD, Forms, Tables, Widgets, Charts
- مخصص بالكامل
- يدعم RTL أصلاً
- يقلل وقت التطوير بنسبة 60%+ مقارنة ببناء لوحة مخصصة

**الوصول:** `/admin` — يتطلب دور `super_admin` أو `admin`

---

## 3. أنماط التصميم

### 3.1 Service Layer Pattern

> **القاعدة الذهبية:** Controller لا يحتوي منطق — فقط يستقبل ويُفوِّض ويُرجع.

```php
// ❌ خطأ - منطق في Controller
class CourseController
{
    public function store(Request $request)
    {
        $course = Course::create($request->validated());
        $course->teachers()->attach($request->user()->id);
        event(new CourseCreated($course));
        Cache::forget('courses_list');
        return new CourseResource($course);
    }
}

// ✅ صحيح - Service Layer
class CourseController
{
    public function __construct(
        private CourseService $courseService
    ) {}

    public function store(StoreCourseRequest $request)
    {
        $course = $this->courseService->create(
            $request->validated(),
            $request->user()
        );
        return new CourseResource($course);
    }
}

class CourseService
{
    public function create(array $data, User $creator): Course
    {
        return DB::transaction(function () use ($data, $creator) {
            $data['created_by'] = $creator->id;
            $course = Course::create($data);
            $course->teachers()->attach($creator->id, ['role' => 'lead']);
            event(new CourseCreated($course));
            return $course;
        });
    }
}
```

### 3.2 Event-Driven Architecture

> **متى نستخدم Events:** لأي عمل جانبي (Side Effect) لا يؤثر على النتيجة الأساسية.

```php
// الأحداث الأساسية في النظام:
// User Module
UserRegistered::class        → SendWelcomeEmail, CreateUserProfile, LogActivity
UserLoggedIn::class          → UpdateLoginSession, UpdateLoginStreak

// Course Module
CourseCreated::class         → LogActivity, NotifyAdmins
StudentEnrolled::class       → SendEnrollmentEmail, InitializeProgress, LogActivity
StudentUnenrolled::class     → CleanupProgress, LogActivity

// Content Module
ActivityCreated::class       → NotifyEnrolledStudents, IndexInSearch
VideoUploaded::class         → ProcessVideoJob (HLS conversion)

// Quiz Module
QuizAttemptSubmitted::class  → AutoGradeQuiz, CalculateScore, LogActivity
QuizGraded::class            → UpdateCompletion, AwardPoints, NotifyStudent

// Assignment Module
AssignmentSubmitted::class   → NotifyTeacher, LogActivity
AssignmentGraded::class      → UpdateCompletion, NotifyStudent, AwardPoints

// Completion Module
ActivityCompleted::class     → CheckCourseCompletion, AwardPoints, CheckBadges
CourseCompleted::class       → IssueCertificate, AwardBadge, NotifyStudent

// Chat Module
MessageSent::class           → BroadcastToChannel, SendPushNotification

// Social Module
PostCreated::class           → NotifyCourseMembers, IndexInSearch
```

### 3.3 Repository Pattern (اختياري)

> **ملاحظة:** لا نستخدم Repository كامل — Eloquent كافٍ. لكن نستخدم Query Scopes.

```php
// Eloquent Scopes بدلاً من Repository:
class Course extends Model
{
    // Scopes للاستعلامات الشائعة
    public function scopePublished(Builder $query): Builder
    {
        return $query->where('status', 'published');
    }

    public function scopeVisibleTo(Builder $query, User $user): Builder
    {
        return $query->where(function ($q) use ($user) {
            $q->where('visibility', 'public')
              ->orWhereHas('enrollments', fn ($e) => $e->where('user_id', $user->id))
              ->orWhereHas('teachers', fn ($t) => $t->where('user_id', $user->id));
        });
    }

    public function scopeInCategory(Builder $query, int $categoryId): Builder
    {
        return $query->where('category_id', $categoryId);
    }
}

// استخدام في Service:
$courses = Course::published()
    ->visibleTo($user)
    ->inCategory($categoryId)
    ->paginate(15);
```

### 3.4 DTO Pattern (Data Transfer Objects)

> **لماذا:** بدلاً من تمرير arrays، نستخدم DTOs لضمان النوعية (Type Safety).

```php
// app/Modules/Course/DTOs/CreateCourseDTO.php
readonly class CreateCourseDTO
{
    public function __construct(
        public string $title,
        public ?string $description,
        public ?int $categoryId,
        public string $status = 'draft',
        public string $visibility = 'public',
        public string $enrollmentType = 'open',
        public ?int $maxStudents = null,
        public ?string $startDate = null,
        public ?string $endDate = null,
    ) {}

    public static function fromRequest(StoreCourseRequest $request): self
    {
        return new self(
            title: $request->validated('title'),
            description: $request->validated('description'),
            categoryId: $request->validated('category_id'),
            // ...
        );
    }
}
```

### 3.5 Action Pattern

> **لعمليات معقدة محددة** — بديل عن methods كبيرة في Service.

```php
// app/Modules/Quiz/Actions/AutoGradeQuizAttemptAction.php
class AutoGradeQuizAttemptAction
{
    public function execute(QuizAttempt $attempt): QuizAttempt
    {
        $totalScore = 0;
        $totalPoints = 0;

        foreach ($attempt->answers as $answer) {
            $question = $answer->question;

            if (in_array($question->type, ['essay', 'short_answer'])) {
                continue; // يحتاج تصحيح يدوي
            }

            $gradeResult = $this->gradeAnswer($answer, $question);
            $answer->update([
                'is_correct' => $gradeResult->isCorrect,
                'points_earned' => $gradeResult->points,
            ]);

            $totalScore += $gradeResult->points;
            $totalPoints += $question->points;
        }

        $percentage = $totalPoints > 0 ? ($totalScore / $totalPoints) * 100 : 0;

        $attempt->update([
            'score' => $totalScore,
            'total_points' => $totalPoints,
            'percentage' => $percentage,
            'is_passed' => $percentage >= ($attempt->quiz->passing_score ?? 0),
            'status' => 'graded',
        ]);

        return $attempt->fresh();
    }
}
```

### 3.6 Strategy Pattern (لمعالجة المحتوى)

```php
// معالجة مختلفة لكل نوع محتوى:
interface ContentProcessorInterface
{
    public function process(Activity $activity, array $data): void;
    public function validate(array $data): array;
}

class VideoContentProcessor implements ContentProcessorInterface
{
    public function process(Activity $activity, array $data): void
    {
        $video = ContentVideo::create([
            'activity_id' => $activity->id,
            'video_source' => $data['source'],
            'file_path' => $data['file_path'] ?? null,
            'external_url' => $data['external_url'] ?? null,
        ]);

        if ($data['source'] === 'upload') {
            ProcessVideoJob::dispatch($video);
        }
    }
}

class TextContentProcessor implements ContentProcessorInterface { ... }
class FileContentProcessor implements ContentProcessorInterface { ... }

// Factory:
class ContentProcessorFactory
{
    public static function make(string $contentType): ContentProcessorInterface
    {
        return match ($contentType) {
            'video' => app(VideoContentProcessor::class),
            'text'  => app(TextContentProcessor::class),
            'pdf', 'document' => app(FileContentProcessor::class),
            // ...
        };
    }
}
```

### 3.7 Observer Pattern (Model Observers)

```php
// تلقائي عند إنشاء/تعديل/حذف Model:
class CourseObserver
{
    public function creating(Course $course): void
    {
        $course->uuid = Str::uuid();
        $course->slug = Str::slug($course->title);
    }

    public function created(Course $course): void
    {
        // مسح كاش قائمة المقررات
        Cache::tags(['courses'])->flush();
    }

    public function deleted(Course $course): void
    {
        // إزالة من فهرس البحث
        $course->unsearchable();
        Cache::tags(['courses'])->flush();
    }
}
```

---

## 4. بنية الوحدات (Modular)

### 4.1 هيكل وحدة واحدة

```
app/Modules/Course/
├── Config/
│   └── config.php                 # إعدادات الوحدة
├── Console/
│   └── Commands/                  # Artisan Commands
├── Database/
│   ├── Migrations/                # Migrations خاصة بالوحدة
│   └── Seeders/
├── DTOs/                          # Data Transfer Objects
├── Enums/                         # PHP 8.1 Enums
│   ├── CourseStatus.php
│   └── EnrollmentMethod.php
├── Events/
│   ├── CourseCreated.php
│   └── StudentEnrolled.php
├── Http/
│   ├── Controllers/
│   │   └── CourseController.php
│   ├── Middleware/
│   │   └── EnsureEnrolled.php
│   ├── Requests/
│   │   ├── StoreCourseRequest.php
│   │   └── UpdateCourseRequest.php
│   └── Resources/
│       ├── CourseResource.php
│       └── CourseCollection.php
├── Listeners/
│   ├── HandleCourseCreated.php
│   └── HandleStudentEnrolled.php
├── Models/
│   ├── Course.php
│   ├── CourseSection.php
│   └── Enrollment.php
├── Policies/
│   └── CoursePolicy.php           # Authorization
├── Providers/
│   ├── CourseServiceProvider.php
│   └── EventServiceProvider.php
├── Routes/
│   ├── api.php                    # API routes
│   └── web.php                    # Web routes (if any)
├── Services/
│   ├── CourseService.php
│   └── EnrollmentService.php
├── Tests/
│   ├── Feature/
│   └── Unit/
└── module.json                    # Module metadata
```

### 4.2 قواعد التبعيات بين الوحدات

```
                ┌──────────┐
                │  User    │  ← أساسي، لا يعتمد على أحد
                └────┬─────┘
                     │
           ┌─────────┴─────────┐
           ▼                   ▼
     ┌──────────┐        ┌──────────┐
     │  Course  │        │ Setting  │  ← مستقل
     └────┬─────┘        └──────────┘
          │
    ┌─────┴──────┬──────────┬───────────┐
    ▼            ▼          ▼           ▼
┌────────┐ ┌────────┐ ┌─────────┐ ┌──────────┐
│Content │ │  Quiz  │ │Assignment│ │Discussion│
└────────┘ └────────┘ └─────────┘ └──────────┘
    │            │          │           │
    └────────────┴──────────┴───────────┘
                     │
           ┌─────────┴─────────┐
           ▼                   ▼
     ┌──────────┐        ┌──────────┐
     │Completion│        │Analytics │
     └──────────┘        └──────────┘
           │
     ┌─────┴─────┐
     ▼           ▼
┌──────────┐ ┌──────────┐
│Competition│ │ Payment │
└──────────┘ └──────────┘

┌──────────┐ ┌──────────┐ ┌──────────┐
│   Chat   │ │  Social  │ │  Live    │  ← مستقلة نسبياً
│          │ │   Feed   │ │ Session  │     (تعتمد على User + Course)
└──────────┘ └──────────┘ └──────────┘

┌──────────┐
│Notification│ ← يعتمد عليه الجميع (دون تبعية عكسية)
└──────────┘
```

**القواعد:**
1. **User Module** أساسي — كل الوحدات تعتمد عليه
2. **Course Module** ثاني الأساسيات — معظم الوحدات تعتمد عليه
3. **Notification + Analytics** لا تعتمد عليهما وحدات أخرى (unidirectional)
4. **لا تبعيات دائرية** — إذا A يعتمد على B، فـ B لا يستدعي A مباشرة (يستخدم Events)
5. **الاتصال بين الوحدات عبر:**
   - Events (async/decoupled)
   - Interfaces (dependency injection)
   - Shared types/enums

### 4.3 التسجيل في Service Provider

```php
// app/Modules/Course/Providers/CourseServiceProvider.php
class CourseServiceProvider extends ServiceProvider
{
    protected string $moduleName = 'Course';

    public function boot(): void
    {
        // التسجيل التلقائي
        $this->registerMigrations();
        $this->registerConfig();
        $this->registerViews(); // إذا احتجنا
        $this->registerTranslations();

        // Routes
        $this->loadRoutesFrom(module_path('Course', 'Routes/api.php'));

        // Observers
        Course::observe(CourseObserver::class);

        // Policies
        Gate::policy(Course::class, CoursePolicy::class);
    }

    public function register(): void
    {
        // Service bindings
        $this->app->singleton(CourseService::class);
        $this->app->singleton(EnrollmentService::class);
    }
}
```

---

## 5. تدفق البيانات

### 5.1 دورة حياة طلب API (Request Lifecycle)

```
[Client Request]
      │
      ▼
[Nginx] → reverse proxy
      │
      ▼
[Laravel] → bootstrap
      │
      ▼
[Global Middleware]
   ├── TrustProxies
   ├── HandleCors
   ├── ValidatePostSize
   ├── TrimStrings
   └── ConvertEmptyStringsToNull
      │
      ▼
[Route Middleware]
   ├── auth:sanctum
   ├── verified (email)
   ├── role:teacher
   └── throttle:api
      │
      ▼
[FormRequest] → Validation + Authorization
      │
      ▼
[Controller] → Thin
      │
      ▼
[Service] → Business Logic + DB Transaction
      │
      ▼
[Model/Eloquent] → Database Query
      │
      ▼
[Event Dispatch] → Async side-effects
      │
      ▼
[API Resource] → Transform → JSON Response
      │
      ▼
[Response Middleware] → Add headers (CORS, Cache)
      │
      ▼
[Client Response]
```

### 5.2 تدفق رفع ومعالجة الفيديو

```
[المدرس يختار فيديو]
      │
      ▼
[Vue: تقطيع إلى chunks (5MB)]
      │
      ▼
[POST /api/v1/upload/chunk] × N مرات
      │
      ▼
[Laravel: تجميع الأجزاء في temp]
      │
      ▼
[POST /api/v1/activities] → إنشاء Activity + ContentVideo
      │
      ▼
[ProcessVideoJob::dispatch()] → Queue (Redis)
      │
      ▼
[Horizon Worker يلتقط الـ Job]
      │
      ▼
[FFmpeg: تحويل HLS متعدد الجودات]
   ├── 360p segments
   ├── 480p segments
   ├── 720p segments
   └── master.m3u8
      │
      ▼
[رفع إلى MinIO (private bucket)]
      │
      ▼
[تحديث ContentVideo: status=ready, hls_path]
      │
      ▼
[Event: VideoProcessed → إشعار المدرس]
```

### 5.3 تدفق الاختبار (Quiz Flow)

```
[الطالب يبدأ الاختبار]
      │
      ▼
[POST /api/v1/quizzes/{id}/attempts]
   → إنشاء QuizAttempt (status: in_progress)
   → اختيار الأسئلة (all أو random)
   → إرجاع الأسئلة بدون الإجابات الصحيحة
      │
      ▼
[الطالب يجيب على الأسئلة صفحة بصفحة]
   → PUT /api/v1/attempts/{id}/answers
   → حفظ كل إجابة في quiz_answers
   → تحديث last heartbeat
      │
      ▼
[الطالب يُسلّم / ينتهي الوقت]
   → POST /api/v1/attempts/{id}/submit
      │
      ▼
[AutoGradeQuizAttemptAction]
   → تصحيح الأسئلة الآلية (MCQ, True/False, etc.)
   → ترك المقالية بدون تصحيح (is_correct = null)
   → حساب الدرجة والنسبة
      │
      ▼
[Event: QuizAttemptSubmitted]
   ├── UpdateActivityCompletion
   ├── AwardPointsListener (+10 XP)
   ├── CheckBadgeCriteria
   └── NotifyStudentGrade (إذا show_results = immediately)
```

### 5.4 تدفق التسجيل في المقرر

```
[الطالب يضغط "سجّل الآن"]
      │
      ├── enrollment_type = 'open'
      │   → تسجيل فوري → Enrollment (status: active)
      │
      ├── enrollment_type = 'approval'
      │   → Enrollment (status: pending_approval)
      │   → إشعار المدرس → المدرس يوافق → status: active
      │
      ├── enrollment_type = 'payment'
      │   → صفحة الدفع → معالجة الدفع
      │   → Payment (status: completed) → Enrollment (status: active)
      │
      └── enrollment_type = 'key'
          → الطالب يُدخل المفتاح → تحقق
          → Enrollment (status: active)
      │
      ▼
[Event: StudentEnrolled]
   ├── InitializeProgress (إنشاء activity_completions فارغة)
   ├── SendEnrollmentEmail
   ├── AwardPoints (+5 XP)
   ├── LogActivity
   └── UpdateCourseStats (cached students_count)
```

---

## 6. بنية Vue 3

### 6.1 هيكل المشروع

```
frontend/
├── public/
├── src/
│   ├── api/                       # Axios instances + API modules
│   │   ├── client.ts              # Axios config + interceptors
│   │   ├── auth.api.ts
│   │   ├── courses.api.ts
│   │   └── ...
│   ├── assets/
│   │   ├── styles/
│   │   │   ├── _variables.scss
│   │   │   ├── _rtl.scss
│   │   │   └── main.scss
│   │   └── images/
│   ├── components/                # Shared/Reusable components
│   │   ├── ui/                    # Atomic (Button, Input, Modal)
│   │   ├── layout/                # Header, Sidebar, Footer
│   │   └── common/                # DataTable, FileUpload, RichEditor
│   ├── composables/               # Vue composables (hooks)
│   │   ├── useAuth.ts
│   │   ├── usePagination.ts
│   │   ├── useWebSocket.ts
│   │   └── useFileUpload.ts
│   ├── layouts/
│   │   ├── AuthLayout.vue
│   │   ├── DashboardLayout.vue
│   │   └── GuestLayout.vue
│   ├── locales/                   # i18n
│   │   ├── ar.json
│   │   └── en.json
│   ├── modules/                   # Feature modules (mirror backend)
│   │   ├── auth/
│   │   │   ├── views/
│   │   │   ├── components/
│   │   │   └── routes.ts
│   │   ├── courses/
│   │   ├── quiz/
│   │   └── ...
│   ├── router/
│   │   └── index.ts
│   ├── stores/                    # Pinia stores
│   │   ├── auth.store.ts
│   │   ├── course.store.ts
│   │   └── notification.store.ts
│   ├── types/                     # TypeScript types
│   │   ├── models.ts
│   │   ├── api.ts
│   │   └── enums.ts
│   ├── utils/
│   │   ├── helpers.ts
│   │   ├── validators.ts
│   │   └── formatters.ts
│   ├── App.vue
│   └── main.ts
├── .env
├── vite.config.ts
├── tsconfig.json
└── package.json
```

### 6.2 إدارة الحالة (Pinia)

```typescript
// stores/auth.store.ts
export const useAuthStore = defineStore('auth', () => {
  // State
  const user = ref<User | null>(null);
  const token = ref<string | null>(null);
  const isLoading = ref(false);

  // Getters
  const isAuthenticated = computed(() => !!user.value);
  const isTeacher = computed(() =>
    user.value?.roles?.includes('teacher') ?? false
  );
  const fullName = computed(() =>
    user.value ? `${user.value.first_name} ${user.value.last_name}` : ''
  );

  // Actions
  async function login(credentials: LoginCredentials) {
    isLoading.value = true;
    try {
      const response = await authApi.login(credentials);
      user.value = response.data.user;
      token.value = response.data.token;
      localStorage.setItem('token', response.data.token);
    } finally {
      isLoading.value = false;
    }
  }

  async function fetchUser() {
    const response = await authApi.me();
    user.value = response.data;
  }

  function logout() {
    user.value = null;
    token.value = null;
    localStorage.removeItem('token');
  }

  return { user, token, isLoading, isAuthenticated, isTeacher, fullName, login, fetchUser, logout };
});
```

### 6.3 API Client

```typescript
// api/client.ts
const apiClient = axios.create({
  baseURL: import.meta.env.VITE_API_URL + '/api/v1',
  headers: {
    'Accept': 'application/json',
    'Accept-Language': localStorage.getItem('locale') || 'ar',
  },
  withCredentials: true, // for Sanctum cookie auth
});

// Request interceptor
apiClient.interceptors.request.use((config) => {
  const token = localStorage.getItem('token');
  if (token) {
    config.headers.Authorization = `Bearer ${token}`;
  }
  return config;
});

// Response interceptor
apiClient.interceptors.response.use(
  (response) => response,
  (error) => {
    if (error.response?.status === 401) {
      useAuthStore().logout();
      router.push('/login');
    }
    if (error.response?.status === 422) {
      // Validation errors → handled by forms
    }
    return Promise.reject(error);
  }
);
```

---

## 7. بنية Flutter

### 7.1 هيكل المشروع

```
mobile/
├── lib/
│   ├── core/
│   │   ├── api/
│   │   │   ├── api_client.dart         # Dio config
│   │   │   ├── api_interceptors.dart
│   │   │   └── api_endpoints.dart
│   │   ├── config/
│   │   │   ├── app_config.dart
│   │   │   └── theme.dart
│   │   ├── constants/
│   │   ├── di/
│   │   │   └── injection.dart          # GetIt / Riverpod
│   │   ├── error/
│   │   │   ├── exceptions.dart
│   │   │   └── failures.dart
│   │   ├── network/
│   │   ├── router/
│   │   │   └── app_router.dart         # go_router
│   │   └── utils/
│   ├── features/                       # Feature-first structure
│   │   ├── auth/
│   │   │   ├── data/
│   │   │   │   ├── datasources/
│   │   │   │   ├── models/
│   │   │   │   └── repositories/
│   │   │   ├── domain/
│   │   │   │   ├── entities/
│   │   │   │   ├── repositories/       # Abstract
│   │   │   │   └── usecases/
│   │   │   └── presentation/
│   │   │       ├── providers/          # Riverpod
│   │   │       ├── screens/
│   │   │       └── widgets/
│   │   ├── courses/
│   │   ├── quiz/
│   │   └── ...
│   ├── shared/
│   │   ├── widgets/
│   │   └── providers/
│   └── main.dart
├── test/
├── pubspec.yaml
└── analysis_options.yaml
```

### 7.2 Clean Architecture Layers

```
┌─────────────────────────────┐
│     Presentation Layer      │  ← Screens, Widgets, Riverpod Providers
│    (UI + State Management)  │
├─────────────────────────────┤
│       Domain Layer          │  ← Entities, Use Cases, Repository Interfaces
│    (Business Rules)         │     (لا تعرف عن Flutter أو API)
├─────────────────────────────┤
│        Data Layer           │  ← Models, API DataSources, Repository Impls
│    (API + Local Storage)    │
└─────────────────────────────┘
```

### 7.3 الحزم المستخدمة

```yaml
dependencies:
  flutter_riverpod: ^2.5       # State management
  go_router: ^14.0             # Navigation
  dio: ^5.4                    # HTTP client
  freezed_annotation: ^2.4     # Immutable models
  json_annotation: ^4.9        # JSON serialization
  flutter_secure_storage: ^9.0 # Secure token storage
  hive_flutter: ^1.1           # Local caching
  cached_network_image: ^3.3   # Image caching
  video_player: ^2.8           # Video playback
  flutter_quill: ^9.0          # Rich text editor
  web_socket_channel: ^2.4     # WebSocket for chat
  firebase_messaging: ^14.7    # Push notifications
  flutter_local_notifications: ^16.0
  connectivity_plus: ^5.0      # Network status

dev_dependencies:
  freezed: ^2.5
  json_serializable: ^6.7
  build_runner: ^2.4
  mockito: ^5.4
  flutter_test:
```

---

## 8. لوحة Filament

### 8.1 هيكل الموارد

```
app/Filament/
├── Resources/
│   ├── UserResource.php
│   ├── UserResource/
│   │   ├── Pages/
│   │   │   ├── ListUsers.php
│   │   │   ├── CreateUser.php
│   │   │   └── EditUser.php
│   │   └── RelationManagers/
│   │       └── EnrollmentsRelationManager.php
│   ├── CourseResource.php
│   ├── CategoryResource.php
│   ├── QuestionBankResource.php
│   └── ...
├── Pages/
│   ├── Dashboard.php            # لوحة التحكم الرئيسية
│   └── Settings.php             # صفحة الإعدادات
├── Widgets/
│   ├── StatsOverview.php        # إحصائيات سريعة
│   ├── RecentEnrollments.php
│   ├── RevenueChart.php
│   ├── ActiveUsersChart.php
│   └── PendingApprovalsWidget.php
└── Middleware/
    └── AdminPanelMiddleware.php
```

### 8.2 أقسام الإدارة

```
/admin
├── Dashboard           → إحصائيات + رسوم بيانية + مهام معلقة
├── Users              → CRUD + أدوار + صلاحيات + تفعيل/تعطيل
├── Courses            → CRUD + أقسام + أنشطة + تسجيلات
├── Categories         → إدارة التصنيفات الهرمية
├── Question Banks     → بنوك أسئلة + إدارة الأسئلة
├── Discussions        → مراقبة + إغلاق/فتح المنتديات
├── Payments           → عرض + تأكيد يدوي + استرداد
├── Coupons            → إنشاء + تعطيل + إحصائيات
├── Badges             → إدارة الشارات والمعايير
├── Competitions       → إدارة المسابقات
├── Reports            → تقارير تفصيلية (PDF export)
├── Activity Log       → سجل كل الأحداث
├── Settings           → إعدادات المنصة العامة
└── Pages              → صفحات ثابتة (سياسة الخصوصية، الشروط...)
```

---

## 9. البنية التحتية

### 9.1 خريطة الخوادم (Single VPS)

```
VPS (Ubuntu 22.04 LTS) — 8GB RAM, 4 vCPU, 200GB SSD
│
├── Nginx (reverse proxy + static files)
│   ├── :443 (HTTPS) → Laravel API + Filament
│   ├── :443/assets  → Vue SPA static files
│   └── :443/ws      → proxy_pass → Reverb WebSocket
│
├── PHP-FPM 8.3
│   └── Laravel Application
│
├── MySQL 8.0
│   └── edusmartify database
│
├── Redis 7
│   ├── DB0: Cache
│   ├── DB1: Sessions
│   ├── DB2: Queue
│   └── DB3: Broadcasting
│
├── MinIO
│   ├── edusmartify-public   (public bucket)
│   ├── edusmartify-private  (private bucket)
│   └── edusmartify-temp     (temp bucket, auto-cleanup)
│
├── Meilisearch
│   └── Indexes: courses, activities, users, posts, topics
│
├── Laravel Reverb (WebSocket server)
│   └── :8080
│
├── Laravel Horizon (Queue Dashboard)
│   └── Workers × 4
│
├── Supervisor
│   ├── laravel-horizon (queue workers)
│   ├── laravel-reverb (websocket)
│   └── meilisearch
│
├── FFmpeg (video processing)
│
├── Certbot (Let's Encrypt SSL)
│
└── Cron
    └── * * * * * php artisan schedule:run
```

### 9.2 Nginx Configuration (مبسط)

```nginx
# API + Filament Admin
server {
    listen 443 ssl http2;
    server_name api.edusmartify.com;

    ssl_certificate /etc/letsencrypt/live/.../fullchain.pem;
    ssl_certificate_key /etc/letsencrypt/live/.../privkey.pem;

    root /var/www/edusmartify/backend/public;
    index index.php;

    # Laravel API
    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php8.3-fpm.sock;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
    }

    # WebSocket Proxy
    location /ws {
        proxy_pass http://127.0.0.1:8080;
        proxy_http_version 1.1;
        proxy_set_header Upgrade $http_upgrade;
        proxy_set_header Connection "upgrade";
        proxy_set_header Host $host;
    }

    # MinIO Public Bucket
    location /storage/ {
        proxy_pass http://127.0.0.1:9000/edusmartify-public/;
        expires 30d;
        add_header Cache-Control "public, immutable";
    }

    client_max_body_size 500M;
}

# Vue SPA
server {
    listen 443 ssl http2;
    server_name edusmartify.com www.edusmartify.com;

    root /var/www/edusmartify/frontend/dist;
    index index.html;

    location / {
        try_files $uri $uri/ /index.html;
    }

    location /assets/ {
        expires 1y;
        add_header Cache-Control "public, immutable";
    }
}
```

### 9.3 Docker Compose (للتطوير)

```yaml
version: '3.8'

services:
  app:
    build:
      context: ./backend
      dockerfile: Dockerfile
    volumes:
      - ./backend:/var/www/html
    ports:
      - "8000:8000"
    depends_on:
      - mysql
      - redis
      - minio
      - meilisearch
    environment:
      - APP_ENV=local

  mysql:
    image: mysql:8.0
    ports:
      - "3306:3306"
    environment:
      MYSQL_ROOT_PASSWORD: secret
      MYSQL_DATABASE: edusmartify
    volumes:
      - mysql_data:/var/lib/mysql

  redis:
    image: redis:7-alpine
    ports:
      - "6379:6379"

  minio:
    image: minio/minio
    ports:
      - "9000:9000"
      - "9001:9001"   # Console
    environment:
      MINIO_ROOT_USER: minioadmin
      MINIO_ROOT_PASSWORD: minioadmin
    volumes:
      - minio_data:/data
    command: server /data --console-address ":9001"

  meilisearch:
    image: getmeili/meilisearch:latest
    ports:
      - "7700:7700"
    environment:
      MEILI_MASTER_KEY: masterKey123
    volumes:
      - meilisearch_data:/meili_data

  mailpit:
    image: axllent/mailpit
    ports:
      - "8025:8025"  # Web UI
      - "1025:1025"  # SMTP

volumes:
  mysql_data:
  minio_data:
  meilisearch_data:
```

---

## 10. الأمان

### 10.1 طبقات الأمان

```
Layer 1: Network
├── HTTPS فقط (TLS 1.3)
├── Nginx rate limiting
├── Cloudflare (اختياري) — DDoS protection
└── Firewall (ufw) — فقط 80, 443, 22

Layer 2: Application
├── Laravel Sanctum authentication
├── CSRF protection (for SPA cookies)
├── CORS whitelist (origins محددة)
├── Rate Limiting per route group
├── Input validation (FormRequest)
├── SQL injection protection (Eloquent parameterized queries)
├── XSS protection (HTML sanitization)
└── File upload validation (MIME + extension + size)

Layer 3: Authorization
├── Spatie Roles/Permissions
├── Laravel Policies (per-model)
├── Module-level middleware
└── Row-level security (scope queries to user)

Layer 4: Data
├── Password hashing (bcrypt, 12 rounds)
├── Encryption at rest (APP_KEY)
├── UUID في API (لا تكشف IDs الرقمية)
├── Soft Delete (لا حذف فعلي)
└── SQL injection prevention (parameterized)
```

### 10.2 الأدوار والصلاحيات

```
Roles:
├── super_admin  → كل شيء (صلاحية *)
├── admin        → إدارة المنصة (بدون إعدادات حساسة)
├── teacher      → إدارة مقرراته فقط
├── student      → وصول للمقررات المسجل فيها
└── parent       → مراقبة أبنائه فقط

Permissions (أمثلة):
├── users.view, users.create, users.edit, users.delete
├── courses.view, courses.create, courses.edit, courses.delete
├── courses.enroll, courses.unenroll
├── quizzes.grade, assignments.grade
├── payments.view, payments.process, payments.refund
├── settings.view, settings.edit
└── reports.view, reports.export
```

### 10.3 Rate Limiting

```php
// API rate limits:
RateLimiter::for('api', function (Request $request) {
    return Limit::perMinute(60)->by($request->user()?->id ?: $request->ip());
});

RateLimiter::for('auth', function (Request $request) {
    return Limit::perMinute(10)->by($request->ip());
});

RateLimiter::for('upload', function (Request $request) {
    return Limit::perMinute(20)->by($request->user()->id);
});

RateLimiter::for('search', function (Request $request) {
    return Limit::perMinute(30)->by($request->user()?->id ?: $request->ip());
});
```

---

## 11. الأداء والتوسع

### 11.1 استراتيجية التخزين المؤقت (Caching)

```php
// المستويات:
// 1. Query Cache (Redis) — لاستعلامات تتكرر كثيراً
Cache::tags(['courses'])->remember('published_courses', 3600, function () {
    return Course::published()->with('category')->get();
});

// 2. Model Cache — لبيانات ثابتة نسبياً
Cache::remember("course:{$id}", 1800, function () use ($id) {
    return Course::with(['sections.activities', 'teachers'])->find($id);
});

// 3. Response Cache — لاستجابات API ثابتة
// (spatie/laravel-responsecache)

// 4. View/Fragment Cache — لأجزاء الصفحة في Filament
// (Laravel cache directive)

// 5. CDN Cache — لملفات static
// (Nginx expires headers + Cloudflare)
```

### 11.2 تحسين الاستعلامات

```php
// ❌ N+1 Problem
$courses = Course::all();
foreach ($courses as $course) {
    echo $course->teachers->count(); // N+1 queries!
}

// ✅ Eager Loading
$courses = Course::with(['teachers', 'category'])->get();

// ✅ Selective Loading
$courses = Course::select('id', 'title', 'slug', 'category_id')
    ->with(['teachers:id,first_name,last_name'])
    ->published()
    ->paginate(15);

// ✅ Chunking for large datasets
Course::chunk(100, function ($courses) {
    foreach ($courses as $course) {
        // process
    }
});

// ✅ Cursor for memory efficiency
foreach (ActivityLog::where('created_at', '<', now()->subYear())->cursor() as $log) {
    $log->delete();
}
```

### 11.3 Queue Jobs

```php
// الوظائف الخلفية (بالأولوية):
// High Priority (default queue)
SendNotificationJob::class
GradeQuizAttemptJob::class

// Medium Priority (processing queue)
ProcessVideoJob::class      // قد يستغرق دقائق
GenerateCertificatePdfJob::class
ExportReportJob::class

// Low Priority (analytics queue)
LogActivityJob::class
UpdateLeaderboardJob::class
SyncSearchIndexJob::class

// Horizon Configuration:
'environments' => [
    'production' => [
        'supervisor-high' => [
            'queue' => ['default', 'notifications'],
            'processes' => 4,
        ],
        'supervisor-medium' => [
            'queue' => ['processing'],
            'processes' => 2,
            'timeout' => 600, // 10 min for video
        ],
        'supervisor-low' => [
            'queue' => ['analytics'],
            'processes' => 1,
        ],
    ],
],
```

### 11.4 خطة التوسع المستقبلية

```
Phase 1 (حالي): Single VPS
├── VPS 8GB RAM
└── كل الخدمات على نفس السيرفر

Phase 2 (1000+ مستخدم): Separate Database
├── VPS 1: App + Redis + MinIO + Reverb
└── VPS 2: MySQL (dedicated)

Phase 3 (5000+ مستخدم): Horizontal Scaling
├── VPS 1: Load Balancer (Nginx)
├── VPS 2-3: App Servers (Laravel)
├── VPS 4: MySQL Primary
├── VPS 5: MySQL Replica (read)
├── VPS 6: Redis + MinIO + Meilisearch
└── VPS 7: Queue Workers + Reverb

Phase 4 (10000+): Cloud Migration
├── Kubernetes / Docker Swarm
├── AWS RDS / Google Cloud SQL
├── AWS S3 (بدل MinIO)
├── CloudFront CDN
└── Auto-scaling groups
```

---

## 12. المراقبة والصيانة

### 12.1 أدوات المراقبة

```
Laravel Telescope (تطوير):
├── الطلبات والاستجابات
├── الاستعلامات البطيئة
├── الاستثناءات
├── Jobs
├── Mail
└── Events

Laravel Horizon (إنتاج):
├── حالة Queue Workers
├── Jobs معلقة / فاشلة
├── Throughput charts
└── Failed job retry

Laravel Pulse (اختياري):
├── Dashboard تطبيقات
├── Slow queries
├── Slow requests
├── Memory usage
└── Queue health

External (اختياري):
├── Sentry → Error tracking
├── UptimeRobot → Uptime monitoring
└── Grafana + Prometheus → Metrics
```

### 12.2 الصيانة الدورية

```bash
# يومي:
php artisan cache:prune-stale-tags
php artisan sanctum:prune-expired --hours=24
php artisan telescope:prune --hours=48

# أسبوعي:
php artisan queue:prune-batches --hours=168
# Optimize indexes (MySQL)

# شهري:
# Archive old activity_logs
# Review failed_jobs
# Check disk usage (MinIO)
# Update dependencies (composer update, npm update)

# Laravel Scheduler (app/Console/Kernel.php):
$schedule->command('cache:prune-stale-tags')->daily();
$schedule->command('sanctum:prune-expired', ['--hours' => 24])->daily();
$schedule->command('telescope:prune', ['--hours' => 48])->daily();
$schedule->command('queue:prune-batches')->weekly();
$schedule->command('backup:run')->daily()->at('02:00');
$schedule->command('backup:clean')->daily()->at('03:00');
$schedule->command('completion:update-daily-stats')->dailyAt('00:30');
$schedule->command('analytics:aggregate-daily')->dailyAt('01:00');
$schedule->command('leaderboard:recalculate')->hourly();
```

### 12.3 النسخ الاحتياطي (Backup)

```bash
# spatie/laravel-backup
# يومي:
php artisan backup:run
# → database dump + .env + uploads → compress → local/S3

# الاحتفاظ:
# - يومي: 7 أيام
# - أسبوعي: 4 أسابيع
# - شهري: 6 أشهر
```

---

## ملحق: خريطة الملفات والمستندات

| الملف | الغرض |
|-------|--------|
| `PROJECT_SPEC.md` | المواصفات الوظيفية الشاملة |
| `docs/database/DATABASE_SCHEMA.md` | مخطط قاعدة البيانات التفصيلي |
| `docs/architecture/ARCHITECTURE.md` | القرارات المعمارية وأنماط التصميم (هذا الملف) |

---

> **نهاية وثيقة الهندسة المعمارية**
> هذا الملف يُكمّل `PROJECT_SPEC.md` ويجب قراءتهما معاً قبل بدء التنفيذ.
