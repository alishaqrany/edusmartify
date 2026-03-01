# EduSmartify - مخطط قاعدة البيانات التفصيلي
# Database Schema Reference

> **الإصدار:** 1.0.0
> **تاريخ التحديث:** 2026-03-01
> **محرك قاعدة البيانات:** MySQL 8.0
> **الترميز:** utf8mb4_unicode_ci (دعم كامل للعربية والإيموجي)

---

## جدول المحتويات

1. [اتفاقيات عامة](#1-اتفاقيات-عامة)
2. [User Module](#2-user-module)
3. [Course Module](#3-course-module)
4. [Content Module](#4-content-module)
5. [Quiz Module](#5-quiz-module)
6. [Assignment Module](#6-assignment-module)
7. [Discussion Module](#7-discussion-module)
8. [Chat Module](#8-chat-module)
9. [Social Feed Module](#9-social-feed-module)
10. [Notification Module](#10-notification-module)
11. [Completion Module](#11-completion-module)
12. [Competition Module](#12-competition-module)
13. [Live Session Module](#13-live-session-module)
14. [Payment Module](#14-payment-module)
15. [Analytics Module](#15-analytics-module)
16. [Setting Module](#16-setting-module)
17. [الجداول المساعدة (Laravel/Spatie)](#17-الجداول-المساعدة)
18. [الفهارس (Indexes)](#18-الفهارس)
19. [مخطط العلاقات (ERD)](#19-مخطط-العلاقات)

---

## 1. اتفاقيات عامة

> **تعليمات للوكيل:** التزم بهذه الاتفاقيات عند إنشاء أي migration.

### 1.1 قواعد التسمية

| العنصر | الاتفاقية | أمثلة |
|--------|-----------|-------|
| **اسم الجدول** | snake_case، جمع | `users`, `courses`, `quiz_attempts` |
| **اسم العمود** | snake_case، مفرد | `first_name`, `created_at`, `course_id` |
| **المفتاح الأساسي** | `id` (bigint auto_increment) | `$table->id()` |
| **المفتاح الأجنبي** | `{table_singular}_id` | `user_id`, `course_id` |
| **UUID** | `uuid` (char(36)) | `$table->uuid('uuid')->unique()` |
| **Timestamps** | `created_at`, `updated_at` | `$table->timestamps()` |
| **Soft Delete** | `deleted_at` | `$table->softDeletes()` |
| **Boolean** | `is_` prefix | `is_active`, `is_visible`, `is_correct` |
| **Enum** | عمود string مع enum values | `$table->enum('status', [...])` |
| **JSON** | عمود json | `$table->json('metadata')->nullable()` |
| **Polymorphic** | `{name}_type`, `{name}_id` | `loggable_type`, `loggable_id` |

### 1.2 أعمدة مشتركة في كل جدول رئيسي

```php
// أعمدة أساسية مطلوبة في كل جدول رئيسي:
$table->id();                                    // bigint PK auto_increment
$table->uuid('uuid')->unique();                  // معرف خارجي للـ API
$table->timestamps();                            // created_at, updated_at
$table->softDeletes();                           // deleted_at (حذف ناعم)

// أعمدة اختيارية شائعة:
$table->integer('sort_order')->default(0);       // الترتيب
$table->boolean('is_active')->default(true);     // حالة التفعيل
$table->boolean('is_visible')->default(true);    // حالة الظهور
$table->foreignId('created_by')->constrained('users'); // المُنشئ
```

### 1.3 قواعد المفاتيح الأجنبية

```php
// دائماً استخدم constrained() مع cascadeOnDelete عند الحاجة:
$table->foreignId('user_id')->constrained()->cascadeOnDelete();

// أو restrict عندما لا يجب حذف المرتبط:
$table->foreignId('course_id')->constrained()->restrictOnDelete();

// أو nullable:
$table->foreignId('parent_id')->nullable()->constrained('categories')->nullOnDelete();
```

### 1.4 ملاحظات مهمة

- كل الجداول تستخدم `InnoDB` engine (الافتراضي في MySQL 8)
- الترميز: `utf8mb4_unicode_ci` لدعم العربية والإيموجي
- `UUID` يُستخدم في API responses بدلاً من `id` الرقمي (أمان)
- `id` الرقمي يبقى للعلاقات الداخلية (أداء أفضل)
- Soft Delete في الجداول الرئيسية (users, courses, activities, posts, messages)
- بدون Soft Delete في جداول العلاقات والتتبع (enrollments, completions, logs)

---

## 2. User Module

### 2.1 users (المستخدمون)

> **ملاحظة:** هذا الجدول موجود أصلاً في Laravel. نُعدّل عليه ونضيف الأعمدة.

```sql
CREATE TABLE users (
    id                      BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    uuid                    CHAR(36) NOT NULL UNIQUE,
    first_name              VARCHAR(100) NOT NULL,
    last_name               VARCHAR(100) NOT NULL,
    email                   VARCHAR(255) NOT NULL UNIQUE,
    email_verified_at       TIMESTAMP NULL,
    phone                   VARCHAR(20) NULL,
    password                VARCHAR(255) NOT NULL,
    avatar                  VARCHAR(500) NULL              COMMENT 'مسار صورة الملف الشخصي في MinIO',
    bio                     TEXT NULL                      COMMENT 'نبذة شخصية',
    locale                  VARCHAR(5) NOT NULL DEFAULT 'ar' COMMENT 'اللغة المفضلة: ar, en',
    timezone                VARCHAR(50) NOT NULL DEFAULT 'Asia/Riyadh',
    is_active               BOOLEAN NOT NULL DEFAULT TRUE  COMMENT 'حالة الحساب',
    last_login_at           TIMESTAMP NULL,
    last_login_ip           VARCHAR(45) NULL               COMMENT 'IPv4 or IPv6',
    two_factor_secret       TEXT NULL                      COMMENT 'مفتاح 2FA مشفر',
    two_factor_confirmed_at TIMESTAMP NULL,
    remember_token          VARCHAR(100) NULL,
    created_at              TIMESTAMP NULL,
    updated_at              TIMESTAMP NULL,
    deleted_at              TIMESTAMP NULL,

    INDEX idx_users_email (email),
    INDEX idx_users_is_active (is_active),
    INDEX idx_users_deleted_at (deleted_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

```php
// Laravel Migration:
Schema::table('users', function (Blueprint $table) {
    $table->uuid('uuid')->unique()->after('id');
    $table->string('first_name', 100)->after('uuid');
    $table->string('last_name', 100)->after('first_name');
    // حذف عمود 'name' الافتراضي
    $table->string('phone', 20)->nullable()->after('email_verified_at');
    $table->string('avatar', 500)->nullable()->after('password');
    $table->text('bio')->nullable()->after('avatar');
    $table->string('locale', 5)->default('ar')->after('bio');
    $table->string('timezone', 50)->default('Asia/Riyadh')->after('locale');
    $table->boolean('is_active')->default(true)->after('timezone');
    $table->timestamp('last_login_at')->nullable()->after('is_active');
    $table->string('last_login_ip', 45)->nullable()->after('last_login_at');
    $table->text('two_factor_secret')->nullable()->after('last_login_ip');
    $table->timestamp('two_factor_confirmed_at')->nullable()->after('two_factor_secret');
    $table->softDeletes();
});
```

### 2.2 parent_student (علاقة ولي الأمر - الطالب)

```sql
CREATE TABLE parent_student (
    id              BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    parent_id       BIGINT UNSIGNED NOT NULL,
    student_id      BIGINT UNSIGNED NOT NULL,
    relationship    ENUM('father', 'mother', 'guardian', 'other') NOT NULL DEFAULT 'guardian',
    is_approved     BOOLEAN NOT NULL DEFAULT FALSE    COMMENT 'هل تمت الموافقة على الربط',
    created_at      TIMESTAMP NULL,
    updated_at      TIMESTAMP NULL,

    UNIQUE KEY uniq_parent_student (parent_id, student_id),
    FOREIGN KEY (parent_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (student_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

```php
// Laravel Migration:
Schema::create('parent_student', function (Blueprint $table) {
    $table->id();
    $table->foreignId('parent_id')->constrained('users')->cascadeOnDelete();
    $table->foreignId('student_id')->constrained('users')->cascadeOnDelete();
    $table->enum('relationship', ['father', 'mother', 'guardian', 'other'])->default('guardian');
    $table->boolean('is_approved')->default(false);
    $table->timestamps();
    $table->unique(['parent_id', 'student_id']);
});
```

### 2.3 login_sessions (جلسات تسجيل الدخول)

```sql
CREATE TABLE login_sessions (
    id              BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id         BIGINT UNSIGNED NOT NULL,
    ip_address      VARCHAR(45) NOT NULL,
    user_agent      TEXT NULL,
    device_type     ENUM('desktop', 'mobile', 'tablet', 'unknown') NOT NULL DEFAULT 'unknown',
    logged_in_at    TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    logged_out_at   TIMESTAMP NULL,
    is_successful   BOOLEAN NOT NULL DEFAULT TRUE     COMMENT 'هل نجح تسجيل الدخول',

    INDEX idx_login_sessions_user (user_id, logged_in_at DESC),
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

```php
Schema::create('login_sessions', function (Blueprint $table) {
    $table->id();
    $table->foreignId('user_id')->constrained()->cascadeOnDelete();
    $table->string('ip_address', 45);
    $table->text('user_agent')->nullable();
    $table->enum('device_type', ['desktop', 'mobile', 'tablet', 'unknown'])->default('unknown');
    $table->timestamp('logged_in_at')->useCurrent();
    $table->timestamp('logged_out_at')->nullable();
    $table->boolean('is_successful')->default(true);
    $table->index(['user_id', 'logged_in_at']);
});
```

---

## 3. Course Module

### 3.1 categories (التصنيفات الهرمية)

```sql
CREATE TABLE categories (
    id              BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    parent_id       BIGINT UNSIGNED NULL               COMMENT 'تصنيف أب (هرمي)',
    name            VARCHAR(255) NOT NULL,
    slug            VARCHAR(255) NOT NULL UNIQUE,
    description     TEXT NULL,
    icon            VARCHAR(100) NULL                  COMMENT 'أيقونة التصنيف',
    color           VARCHAR(7) NULL                    COMMENT 'لون التصنيف (#hex)',
    sort_order      INT NOT NULL DEFAULT 0,
    is_active       BOOLEAN NOT NULL DEFAULT TRUE,
    created_at      TIMESTAMP NULL,
    updated_at      TIMESTAMP NULL,

    INDEX idx_categories_parent (parent_id),
    INDEX idx_categories_slug (slug),
    INDEX idx_categories_sort (sort_order),
    FOREIGN KEY (parent_id) REFERENCES categories(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

```php
Schema::create('categories', function (Blueprint $table) {
    $table->id();
    $table->foreignId('parent_id')->nullable()->constrained('categories')->nullOnDelete();
    $table->string('name', 255);
    $table->string('slug', 255)->unique();
    $table->text('description')->nullable();
    $table->string('icon', 100)->nullable();
    $table->string('color', 7)->nullable();
    $table->integer('sort_order')->default(0);
    $table->boolean('is_active')->default(true);
    $table->timestamps();
});
```

### 3.2 courses (المقررات الدراسية)

```sql
CREATE TABLE courses (
    id                          BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    uuid                        CHAR(36) NOT NULL UNIQUE,
    category_id                 BIGINT UNSIGNED NULL,
    title                       VARCHAR(500) NOT NULL,
    slug                        VARCHAR(500) NOT NULL UNIQUE,
    description                 TEXT NULL                  COMMENT 'وصف كامل (HTML)',
    short_description           VARCHAR(500) NULL          COMMENT 'وصف مختصر',
    thumbnail                   VARCHAR(500) NULL          COMMENT 'صورة مصغرة',
    cover_image                 VARCHAR(500) NULL          COMMENT 'صورة غلاف كبيرة',
    status                      ENUM('draft', 'published', 'archived') NOT NULL DEFAULT 'draft',
    visibility                  ENUM('public', 'private', 'password') NOT NULL DEFAULT 'public',
    password                    VARCHAR(255) NULL          COMMENT 'كلمة مرور الوصول',
    enrollment_type             ENUM('open', 'approval', 'payment', 'key') NOT NULL DEFAULT 'open',
    enrollment_key              VARCHAR(100) NULL          COMMENT 'مفتاح التسجيل',
    max_students                INT UNSIGNED NULL           COMMENT 'الحد الأقصى للطلاب (null = غير محدود)',
    start_date                  DATE NULL                  COMMENT 'تاريخ بداية المقرر',
    end_date                    DATE NULL                  COMMENT 'تاريخ نهاية المقرر',
    enable_completion_tracking  BOOLEAN NOT NULL DEFAULT TRUE,
    enable_discussions          BOOLEAN NOT NULL DEFAULT TRUE,
    enable_chat                 BOOLEAN NOT NULL DEFAULT TRUE,
    enable_social_feed          BOOLEAN NOT NULL DEFAULT TRUE,
    created_by                  BIGINT UNSIGNED NOT NULL   COMMENT 'المُنشئ',
    created_at                  TIMESTAMP NULL,
    updated_at                  TIMESTAMP NULL,
    deleted_at                  TIMESTAMP NULL,

    INDEX idx_courses_status (status),
    INDEX idx_courses_category (category_id),
    INDEX idx_courses_created_by (created_by),
    INDEX idx_courses_slug (slug),
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL,
    FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

```php
Schema::create('courses', function (Blueprint $table) {
    $table->id();
    $table->uuid('uuid')->unique();
    $table->foreignId('category_id')->nullable()->constrained()->nullOnDelete();
    $table->string('title', 500);
    $table->string('slug', 500)->unique();
    $table->text('description')->nullable();
    $table->string('short_description', 500)->nullable();
    $table->string('thumbnail', 500)->nullable();
    $table->string('cover_image', 500)->nullable();
    $table->enum('status', ['draft', 'published', 'archived'])->default('draft');
    $table->enum('visibility', ['public', 'private', 'password'])->default('public');
    $table->string('password', 255)->nullable();
    $table->enum('enrollment_type', ['open', 'approval', 'payment', 'key'])->default('open');
    $table->string('enrollment_key', 100)->nullable();
    $table->unsignedInteger('max_students')->nullable();
    $table->date('start_date')->nullable();
    $table->date('end_date')->nullable();
    $table->boolean('enable_completion_tracking')->default(true);
    $table->boolean('enable_discussions')->default(true);
    $table->boolean('enable_chat')->default(true);
    $table->boolean('enable_social_feed')->default(true);
    $table->foreignId('created_by')->constrained('users')->restrictOnDelete();
    $table->timestamps();
    $table->softDeletes();
});
```

### 3.3 course_sections (أقسام المقرر)

```sql
CREATE TABLE course_sections (
    id                  BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    course_id           BIGINT UNSIGNED NOT NULL,
    title               VARCHAR(500) NOT NULL,
    description         TEXT NULL,
    sort_order          INT NOT NULL DEFAULT 0,
    is_visible          BOOLEAN NOT NULL DEFAULT TRUE,
    availability_start  TIMESTAMP NULL                 COMMENT 'يُعرض بداية من',
    availability_end    TIMESTAMP NULL                 COMMENT 'يُخفى بعد',
    created_at          TIMESTAMP NULL,
    updated_at          TIMESTAMP NULL,

    INDEX idx_sections_course_sort (course_id, sort_order),
    FOREIGN KEY (course_id) REFERENCES courses(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

```php
Schema::create('course_sections', function (Blueprint $table) {
    $table->id();
    $table->foreignId('course_id')->constrained()->cascadeOnDelete();
    $table->string('title', 500);
    $table->text('description')->nullable();
    $table->integer('sort_order')->default(0);
    $table->boolean('is_visible')->default(true);
    $table->timestamp('availability_start')->nullable();
    $table->timestamp('availability_end')->nullable();
    $table->timestamps();
    $table->index(['course_id', 'sort_order']);
});
```

### 3.4 course_teachers (مدرسو المقرر)

```sql
CREATE TABLE course_teachers (
    id          BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    course_id   BIGINT UNSIGNED NOT NULL,
    user_id     BIGINT UNSIGNED NOT NULL,
    role        ENUM('lead', 'assistant') NOT NULL DEFAULT 'lead',
    created_at  TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,

    UNIQUE KEY uniq_course_teacher (course_id, user_id),
    FOREIGN KEY (course_id) REFERENCES courses(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

```php
Schema::create('course_teachers', function (Blueprint $table) {
    $table->id();
    $table->foreignId('course_id')->constrained()->cascadeOnDelete();
    $table->foreignId('user_id')->constrained()->cascadeOnDelete();
    $table->enum('role', ['lead', 'assistant'])->default('lead');
    $table->timestamp('created_at')->useCurrent();
    $table->unique(['course_id', 'user_id']);
});
```

### 3.5 enrollments (تسجيل الطلاب في المقررات)

```sql
CREATE TABLE enrollments (
    id                  BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    course_id           BIGINT UNSIGNED NOT NULL,
    user_id             BIGINT UNSIGNED NOT NULL,
    status              ENUM('active', 'suspended', 'completed', 'expired', 'pending_approval') NOT NULL DEFAULT 'active',
    enrolled_at         TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    completed_at        TIMESTAMP NULL,
    expires_at          TIMESTAMP NULL                 COMMENT 'انتهاء صلاحية التسجيل',
    enrollment_method   ENUM('manual', 'self', 'payment', 'key', 'auto') NOT NULL DEFAULT 'self',
    progress_percentage DECIMAL(5,2) NOT NULL DEFAULT 0.00 COMMENT 'نسبة التقدم 0-100',
    last_accessed_at    TIMESTAMP NULL                 COMMENT 'آخر وصول للمقرر',
    created_at          TIMESTAMP NULL,
    updated_at          TIMESTAMP NULL,

    UNIQUE KEY uniq_enrollment (course_id, user_id),
    INDEX idx_enrollments_user_status (user_id, status),
    INDEX idx_enrollments_course_status (course_id, status),
    FOREIGN KEY (course_id) REFERENCES courses(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

```php
Schema::create('enrollments', function (Blueprint $table) {
    $table->id();
    $table->foreignId('course_id')->constrained()->cascadeOnDelete();
    $table->foreignId('user_id')->constrained()->cascadeOnDelete();
    $table->enum('status', ['active', 'suspended', 'completed', 'expired', 'pending_approval'])->default('active');
    $table->timestamp('enrolled_at')->useCurrent();
    $table->timestamp('completed_at')->nullable();
    $table->timestamp('expires_at')->nullable();
    $table->enum('enrollment_method', ['manual', 'self', 'payment', 'key', 'auto'])->default('self');
    $table->decimal('progress_percentage', 5, 2)->default(0);
    $table->timestamp('last_accessed_at')->nullable();
    $table->timestamps();
    $table->unique(['course_id', 'user_id']);
    $table->index(['user_id', 'status']);
    $table->index(['course_id', 'status']);
});
```

### 3.6 course_groups (مجموعات الطلاب)

```sql
CREATE TABLE course_groups (
    id          BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    course_id   BIGINT UNSIGNED NOT NULL,
    name        VARCHAR(255) NOT NULL,
    description TEXT NULL,
    created_at  TIMESTAMP NULL,
    updated_at  TIMESTAMP NULL,

    FOREIGN KEY (course_id) REFERENCES courses(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

### 3.7 course_group_members (أعضاء المجموعات)

```sql
CREATE TABLE course_group_members (
    id          BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    group_id    BIGINT UNSIGNED NOT NULL,
    user_id     BIGINT UNSIGNED NOT NULL,
    created_at  TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,

    UNIQUE KEY uniq_group_member (group_id, user_id),
    FOREIGN KEY (group_id) REFERENCES course_groups(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

---

## 4. Content Module

### 4.1 activities (الأنشطة / عناصر المحتوى)

> **هذا الجدول الأهم** — كل عنصر داخل المقرر هو "نشاط" بنوعه الخاص.

```sql
CREATE TABLE activities (
    id                  BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    uuid                CHAR(36) NOT NULL UNIQUE,
    section_id          BIGINT UNSIGNED NOT NULL        COMMENT 'القسم المحتوي',
    title               VARCHAR(500) NOT NULL,
    description         TEXT NULL                       COMMENT 'وصف مختصر للنشاط',
    type                ENUM(
                            'content',        -- محتوى تعليمي (نص، فيديو، pdf...)
                            'quiz',           -- اختبار
                            'assignment',     -- واجب
                            'discussion',     -- مناقشة
                            'scorm',          -- حزمة SCORM
                            'h5p',            -- محتوى H5P
                            'live_session',   -- حصة مباشرة
                            'external_link',  -- رابط خارجي
                            'competition'     -- مسابقة
                        ) NOT NULL,
    content_type        ENUM(
                            'text',           -- نص منسق HTML
                            'video',          -- فيديو (رفع أو خارجي)
                            'pdf',            -- ملف PDF
                            'document',       -- Word, PPT, etc.
                            'presentation',   -- عرض تقديمي
                            'audio',          -- ملف صوتي
                            'image',          -- صورة
                            'embed'           -- محتوى مضمن (iFrame)
                        ) NULL             COMMENT 'نوع المحتوى (فقط إذا type=content)',
    sort_order          INT NOT NULL DEFAULT 0,
    is_visible          BOOLEAN NOT NULL DEFAULT TRUE,
    is_mandatory        BOOLEAN NOT NULL DEFAULT FALSE COMMENT 'إجباري لإكمال المقرر',
    estimated_duration  INT UNSIGNED NULL               COMMENT 'المدة التقديرية بالدقائق',
    max_score           DECIMAL(8,2) NULL               COMMENT 'أقصى درجة',
    pass_score          DECIMAL(8,2) NULL               COMMENT 'درجة النجاح',
    created_by          BIGINT UNSIGNED NOT NULL,
    created_at          TIMESTAMP NULL,
    updated_at          TIMESTAMP NULL,
    deleted_at          TIMESTAMP NULL,

    INDEX idx_activities_section_sort (section_id, sort_order),
    INDEX idx_activities_type (type),
    FOREIGN KEY (section_id) REFERENCES course_sections(id) ON DELETE CASCADE,
    FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

```php
Schema::create('activities', function (Blueprint $table) {
    $table->id();
    $table->uuid('uuid')->unique();
    $table->foreignId('section_id')->constrained('course_sections')->cascadeOnDelete();
    $table->string('title', 500);
    $table->text('description')->nullable();
    $table->enum('type', [
        'content', 'quiz', 'assignment', 'discussion', 'scorm',
        'h5p', 'live_session', 'external_link', 'competition'
    ]);
    $table->enum('content_type', [
        'text', 'video', 'pdf', 'document', 'presentation',
        'audio', 'image', 'embed'
    ])->nullable();
    $table->integer('sort_order')->default(0);
    $table->boolean('is_visible')->default(true);
    $table->boolean('is_mandatory')->default(false);
    $table->unsignedInteger('estimated_duration')->nullable();
    $table->decimal('max_score', 8, 2)->nullable();
    $table->decimal('pass_score', 8, 2)->nullable();
    $table->foreignId('created_by')->constrained('users')->restrictOnDelete();
    $table->timestamps();
    $table->softDeletes();
    $table->index(['section_id', 'sort_order']);
});
```

### 4.2 content_text (محتوى النص المنسق)

```sql
CREATE TABLE content_text (
    id              BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    activity_id     BIGINT UNSIGNED NOT NULL UNIQUE,
    body            LONGTEXT NOT NULL                  COMMENT 'محتوى HTML من محرر TipTap',
    created_at      TIMESTAMP NULL,
    updated_at      TIMESTAMP NULL,

    FOREIGN KEY (activity_id) REFERENCES activities(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

### 4.3 content_video (محتوى الفيديو)

```sql
CREATE TABLE content_video (
    id                  BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    activity_id         BIGINT UNSIGNED NOT NULL UNIQUE,
    video_source        ENUM('upload', 'youtube', 'vimeo', 'embed') NOT NULL DEFAULT 'upload',
    file_path           VARCHAR(1000) NULL             COMMENT 'مسار الفيديو الأصلي في MinIO',
    external_url        VARCHAR(2000) NULL             COMMENT 'رابط الفيديو الخارجي',
    duration            INT UNSIGNED NULL               COMMENT 'مدة الفيديو بالثواني',
    thumbnail           VARCHAR(500) NULL              COMMENT 'صورة مصغرة تلقائية',
    hls_path            VARCHAR(1000) NULL             COMMENT 'مسار ملفات HLS المحولة',
    file_size           BIGINT UNSIGNED NULL            COMMENT 'حجم الملف بالبايت',
    resolution          VARCHAR(20) NULL               COMMENT 'دقة الفيديو الأصلي مثل 1920x1080',
    processing_status   ENUM('pending', 'processing', 'ready', 'failed') NOT NULL DEFAULT 'pending',
    processing_error    TEXT NULL                       COMMENT 'رسالة الخطأ إذا فشلت المعالجة',
    captions            JSON NULL                      COMMENT '[{"lang":"ar","url":"..."},{"lang":"en","url":"..."}]',
    created_at          TIMESTAMP NULL,
    updated_at          TIMESTAMP NULL,

    INDEX idx_content_video_status (processing_status),
    FOREIGN KEY (activity_id) REFERENCES activities(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

### 4.4 content_file (ملفات: PDF, Word, PPT, إلخ)

```sql
CREATE TABLE content_file (
    id              BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    activity_id     BIGINT UNSIGNED NOT NULL UNIQUE,
    file_path       VARCHAR(1000) NOT NULL             COMMENT 'مسار الملف في MinIO',
    original_name   VARCHAR(500) NOT NULL              COMMENT 'اسم الملف الأصلي',
    mime_type       VARCHAR(100) NOT NULL              COMMENT 'نوع MIME',
    file_size       BIGINT UNSIGNED NOT NULL            COMMENT 'حجم الملف بالبايت',
    preview_path    VARCHAR(1000) NULL                 COMMENT 'مسار PDF preview (لملفات Word/PPT)',
    pages_count     INT UNSIGNED NULL                   COMMENT 'عدد الصفحات (PDF)',
    is_downloadable BOOLEAN NOT NULL DEFAULT TRUE      COMMENT 'هل يمكن تنزيله',
    created_at      TIMESTAMP NULL,
    updated_at      TIMESTAMP NULL,

    FOREIGN KEY (activity_id) REFERENCES activities(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

### 4.5 content_audio (محتوى صوتي)

```sql
CREATE TABLE content_audio (
    id              BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    activity_id     BIGINT UNSIGNED NOT NULL UNIQUE,
    file_path       VARCHAR(1000) NOT NULL,
    original_name   VARCHAR(500) NOT NULL,
    duration        INT UNSIGNED NULL                   COMMENT 'المدة بالثواني',
    file_size       BIGINT UNSIGNED NOT NULL,
    created_at      TIMESTAMP NULL,
    updated_at      TIMESTAMP NULL,

    FOREIGN KEY (activity_id) REFERENCES activities(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

### 4.6 content_embed (محتوى مضمن خارجي)

```sql
CREATE TABLE content_embed (
    id              BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    activity_id     BIGINT UNSIGNED NOT NULL UNIQUE,
    embed_url       VARCHAR(2000) NOT NULL             COMMENT 'رابط المحتوى المضمن',
    embed_code      TEXT NULL                          COMMENT 'كود HTML embed (اختياري)',
    provider        VARCHAR(100) NULL                  COMMENT 'المزود: YouTube, Vimeo, Genially...',
    created_at      TIMESTAMP NULL,
    updated_at      TIMESTAMP NULL,

    FOREIGN KEY (activity_id) REFERENCES activities(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

### 4.7 content_scorm (حزم SCORM)

```sql
CREATE TABLE content_scorm (
    id              BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    activity_id     BIGINT UNSIGNED NOT NULL UNIQUE,
    package_path    VARCHAR(1000) NOT NULL             COMMENT 'مسار الحزمة المفكوكة في MinIO',
    original_file   VARCHAR(500) NOT NULL              COMMENT 'اسم ملف ZIP الأصلي',
    entry_point     VARCHAR(500) NOT NULL              COMMENT 'ملف البداية (index.html)',
    scorm_version   ENUM('1.2', '2004') NOT NULL       COMMENT 'إصدار SCORM',
    manifest        JSON NULL                          COMMENT 'بيانات imsmanifest.xml المحللة',
    file_size       BIGINT UNSIGNED NULL,
    created_at      TIMESTAMP NULL,
    updated_at      TIMESTAMP NULL,

    FOREIGN KEY (activity_id) REFERENCES activities(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

### 4.8 content_h5p (محتوى H5P)

```sql
CREATE TABLE content_h5p (
    id              BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    activity_id     BIGINT UNSIGNED NOT NULL UNIQUE,
    h5p_content_id  BIGINT UNSIGNED NULL               COMMENT 'معرف محتوى H5P في مكتبته',
    library         VARCHAR(255) NOT NULL              COMMENT 'اسم مكتبة H5P (مثل: H5P.InteractiveVideo)',
    parameters      JSON NOT NULL                      COMMENT 'بيانات المحتوى التفاعلي',
    file_path       VARCHAR(1000) NULL                 COMMENT 'مسار الملف المرفوع',
    created_at      TIMESTAMP NULL,
    updated_at      TIMESTAMP NULL,

    FOREIGN KEY (activity_id) REFERENCES activities(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

---

## 5. Quiz Module

### 5.1 question_banks (بنوك الأسئلة)

```sql
CREATE TABLE question_banks (
    id          BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    course_id   BIGINT UNSIGNED NULL                   COMMENT 'null = بنك عام',
    name        VARCHAR(255) NOT NULL,
    description TEXT NULL,
    created_by  BIGINT UNSIGNED NOT NULL,
    created_at  TIMESTAMP NULL,
    updated_at  TIMESTAMP NULL,

    INDEX idx_qbanks_course (course_id),
    FOREIGN KEY (course_id) REFERENCES courses(id) ON DELETE CASCADE,
    FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

### 5.2 questions (الأسئلة)

```sql
CREATE TABLE questions (
    id                  BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    question_bank_id    BIGINT UNSIGNED NOT NULL,
    type                ENUM(
                            'multiple_choice',  -- اختيار واحد
                            'multiple_answer',  -- اختيارات متعددة
                            'true_false',       -- صح وخطأ
                            'fill_blank',       -- إكمال فراغات
                            'matching',         -- مطابقة
                            'ordering',         -- ترتيب
                            'short_answer',     -- إجابة قصيرة
                            'essay',            -- إجابة مقالية
                            'hotspot',          -- نقطة على صورة
                            'drag_drop'         -- سحب وإفلات
                        ) NOT NULL,
    title               TEXT NOT NULL                   COMMENT 'نص السؤال (HTML)',
    explanation         TEXT NULL                       COMMENT 'شرح الإجابة الصحيحة',
    difficulty          ENUM('easy', 'medium', 'hard') NOT NULL DEFAULT 'medium',
    points              DECIMAL(6,2) NOT NULL DEFAULT 1.00 COMMENT 'النقاط الافتراضية',
    negative_points     DECIMAL(6,2) NOT NULL DEFAULT 0.00 COMMENT 'نقاط سالبة (خصم)',
    tags                JSON NULL                       COMMENT '["جبر", "معادلات", "الفصل الأول"]',
    media               JSON NULL                       COMMENT 'وسائط مرفقة: [{type, url, alt}]',
    config              JSON NULL                       COMMENT 'إعدادات خاصة بنوع السؤال',
    created_by          BIGINT UNSIGNED NOT NULL,
    created_at          TIMESTAMP NULL,
    updated_at          TIMESTAMP NULL,
    deleted_at          TIMESTAMP NULL,

    INDEX idx_questions_bank (question_bank_id),
    INDEX idx_questions_type (type),
    INDEX idx_questions_difficulty (difficulty),
    FOREIGN KEY (question_bank_id) REFERENCES question_banks(id) ON DELETE CASCADE,
    FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

> **config JSON أمثلة حسب النوع:**
> - `fill_blank`: `{"case_sensitive": false, "accept_regex": false}`
> - `matching`: `{"shuffle_targets": true}`
> - `hotspot`: `{"image_url": "...", "regions": [{"x":10,"y":20,"w":50,"h":50}]}`
> - `ordering`: `{"partial_scoring": true}`

### 5.3 question_options (خيارات الأسئلة)

```sql
CREATE TABLE question_options (
    id              BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    question_id     BIGINT UNSIGNED NOT NULL,
    content         TEXT NOT NULL                       COMMENT 'نص الخيار (HTML)',
    is_correct      BOOLEAN NOT NULL DEFAULT FALSE,
    sort_order      INT NOT NULL DEFAULT 0,
    match_target    VARCHAR(500) NULL                  COMMENT 'هدف المطابقة (matching questions)',
    feedback        TEXT NULL                          COMMENT 'ملاحظة عند اختيار هذا (اختياري)',

    INDEX idx_options_question (question_id, sort_order),
    FOREIGN KEY (question_id) REFERENCES questions(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

### 5.4 quizzes (إعدادات الاختبارات)

> **ملاحظة:** كل اختبار مرتبط بـ activity واحد (type = 'quiz').

```sql
CREATE TABLE quizzes (
    id                      BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    activity_id             BIGINT UNSIGNED NOT NULL UNIQUE,
    quiz_type               ENUM('practice', 'exam') NOT NULL DEFAULT 'practice',
    time_limit              INT UNSIGNED NULL               COMMENT 'بالدقائق (null = بدون وقت)',
    max_attempts            INT UNSIGNED NULL               COMMENT 'null = غير محدود',
    passing_score           DECIMAL(5,2) NULL               COMMENT 'نسبة النجاح % (مثلاً 60.00)',
    shuffle_questions       BOOLEAN NOT NULL DEFAULT FALSE,
    shuffle_options         BOOLEAN NOT NULL DEFAULT FALSE,
    show_results            ENUM('immediately', 'after_close', 'after_grading', 'never') NOT NULL DEFAULT 'immediately',
    show_correct_answers    BOOLEAN NOT NULL DEFAULT TRUE,
    show_feedback           BOOLEAN NOT NULL DEFAULT TRUE,
    allow_review            BOOLEAN NOT NULL DEFAULT TRUE   COMMENT 'السماح بمراجعة المحاولة',
    require_password        BOOLEAN NOT NULL DEFAULT FALSE,
    quiz_password           VARCHAR(255) NULL,
    available_from          TIMESTAMP NULL                  COMMENT 'متاح بداية من',
    available_until         TIMESTAMP NULL                  COMMENT 'متاح حتى',
    questions_per_page      INT UNSIGNED NOT NULL DEFAULT 1 COMMENT 'عدد الأسئلة في كل صفحة',
    question_selection      ENUM('all', 'random') NOT NULL DEFAULT 'all',
    random_count            INT UNSIGNED NULL               COMMENT 'عدد الأسئلة العشوائية (إذا selection=random)',
    enable_negative_marking BOOLEAN NOT NULL DEFAULT FALSE  COMMENT 'تفعيل النقاط السالبة',
    created_at              TIMESTAMP NULL,
    updated_at              TIMESTAMP NULL,

    FOREIGN KEY (activity_id) REFERENCES activities(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

### 5.5 quiz_questions (ربط أسئلة بالاختبار)

```sql
CREATE TABLE quiz_questions (
    id                  BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    quiz_id             BIGINT UNSIGNED NOT NULL,
    question_id         BIGINT UNSIGNED NOT NULL,
    sort_order          INT NOT NULL DEFAULT 0,
    points_override     DECIMAL(6,2) NULL              COMMENT 'تجاوز نقاط السؤال (null = استخدم الأصلي)',

    UNIQUE KEY uniq_quiz_question (quiz_id, question_id),
    INDEX idx_quiz_questions_sort (quiz_id, sort_order),
    FOREIGN KEY (quiz_id) REFERENCES quizzes(id) ON DELETE CASCADE,
    FOREIGN KEY (question_id) REFERENCES questions(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

### 5.6 quiz_attempts (محاولات الاختبار)

```sql
CREATE TABLE quiz_attempts (
    id              BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    quiz_id         BIGINT UNSIGNED NOT NULL,
    user_id         BIGINT UNSIGNED NOT NULL,
    attempt_number  INT UNSIGNED NOT NULL DEFAULT 1,
    status          ENUM('in_progress', 'submitted', 'graded', 'abandoned') NOT NULL DEFAULT 'in_progress',
    started_at      TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    submitted_at    TIMESTAMP NULL,
    score           DECIMAL(8,2) NULL                  COMMENT 'الدرجة المحصلة',
    total_points    DECIMAL(8,2) NULL                  COMMENT 'إجمالي النقاط المتاحة',
    percentage      DECIMAL(5,2) NULL                  COMMENT 'النسبة المئوية',
    is_passed       BOOLEAN NULL                       COMMENT 'null = لم يُصحح بعد',
    time_spent      INT UNSIGNED NULL                   COMMENT 'الوقت المستغرق بالثواني',
    ip_address      VARCHAR(45) NULL,
    user_agent      VARCHAR(500) NULL,
    question_order  JSON NULL                          COMMENT 'ترتيب الأسئلة لهذه المحاولة',
    created_at      TIMESTAMP NULL,
    updated_at      TIMESTAMP NULL,

    INDEX idx_attempts_quiz_user (quiz_id, user_id),
    INDEX idx_attempts_user_status (user_id, status),
    INDEX idx_attempts_status (status),
    FOREIGN KEY (quiz_id) REFERENCES quizzes(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

### 5.7 quiz_answers (إجابات الطالب)

```sql
CREATE TABLE quiz_answers (
    id              BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    attempt_id      BIGINT UNSIGNED NOT NULL,
    question_id     BIGINT UNSIGNED NOT NULL,
    selected_options JSON NULL                          COMMENT 'IDs الخيارات المحددة [1,3,5]',
    text_answer     TEXT NULL                          COMMENT 'الإجابة النصية (قصيرة/مقالية)',
    ordering_answer JSON NULL                          COMMENT 'ترتيب الطالب للعناصر [3,1,4,2]',
    matching_answer JSON NULL                          COMMENT 'أزواج المطابقة [{source:1,target:3}]',
    hotspot_answer  JSON NULL                          COMMENT 'إحداثيات النقر {x:120,y:85}',
    is_correct      BOOLEAN NULL                       COMMENT 'null = لم يُصحح (مقالي)',
    points_earned   DECIMAL(6,2) NULL,
    teacher_feedback TEXT NULL                          COMMENT 'ملاحظات المدرس (للمقالي)',
    graded_by       BIGINT UNSIGNED NULL,
    graded_at       TIMESTAMP NULL,
    created_at      TIMESTAMP NULL,
    updated_at      TIMESTAMP NULL,

    INDEX idx_answers_attempt (attempt_id),
    INDEX idx_answers_question (question_id),
    FOREIGN KEY (attempt_id) REFERENCES quiz_attempts(id) ON DELETE CASCADE,
    FOREIGN KEY (question_id) REFERENCES questions(id) ON DELETE CASCADE,
    FOREIGN KEY (graded_by) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

---

## 6. Assignment Module

### 6.1 assignments (إعدادات الواجبات)

```sql
CREATE TABLE assignments (
    id                  BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    activity_id         BIGINT UNSIGNED NOT NULL UNIQUE,
    instructions        LONGTEXT NULL                  COMMENT 'تعليمات الواجب (HTML)',
    submission_type     ENUM('file', 'text', 'url', 'multiple') NOT NULL DEFAULT 'file',
    allowed_file_types  JSON NULL                      COMMENT '["pdf","docx","jpg","png"]',
    max_file_size       INT UNSIGNED NULL               COMMENT 'حد أقصى بالميجابايت لكل ملف',
    max_files           INT UNSIGNED NOT NULL DEFAULT 1 COMMENT 'عدد الملفات المسموح',
    max_attempts        INT UNSIGNED NOT NULL DEFAULT 1 COMMENT 'عدد المحاولات المسموح',
    due_date            TIMESTAMP NULL                 COMMENT 'موعد التسليم',
    cutoff_date         TIMESTAMP NULL                 COMMENT 'آخر موعد مطلق (بعده لا يُقبل)',
    late_penalty        DECIMAL(5,2) NOT NULL DEFAULT 0.00 COMMENT 'نسبة خصم التأخير %',
    allow_late          BOOLEAN NOT NULL DEFAULT FALSE COMMENT 'السماح بالتسليم المتأخر',
    created_at          TIMESTAMP NULL,
    updated_at          TIMESTAMP NULL,

    FOREIGN KEY (activity_id) REFERENCES activities(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

### 6.2 assignment_submissions (تسليمات الواجبات)

```sql
CREATE TABLE assignment_submissions (
    id              BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    assignment_id   BIGINT UNSIGNED NOT NULL,
    user_id         BIGINT UNSIGNED NOT NULL,
    attempt_number  INT UNSIGNED NOT NULL DEFAULT 1,
    status          ENUM('draft', 'submitted', 'graded', 'returned') NOT NULL DEFAULT 'draft',
    text_content    LONGTEXT NULL                      COMMENT 'تسليم نصي',
    url             VARCHAR(2000) NULL                 COMMENT 'رابط خارجي',
    submitted_at    TIMESTAMP NULL,
    is_late         BOOLEAN NOT NULL DEFAULT FALSE     COMMENT 'هل التسليم متأخر',
    score           DECIMAL(8,2) NULL                  COMMENT 'الدرجة',
    feedback        TEXT NULL                          COMMENT 'ملاحظات المدرس',
    feedback_file   VARCHAR(1000) NULL                 COMMENT 'ملف ملاحظات مرفق',
    graded_by       BIGINT UNSIGNED NULL,
    graded_at       TIMESTAMP NULL,
    created_at      TIMESTAMP NULL,
    updated_at      TIMESTAMP NULL,

    INDEX idx_submissions_assignment_user (assignment_id, user_id),
    INDEX idx_submissions_status (status),
    FOREIGN KEY (assignment_id) REFERENCES assignments(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (graded_by) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

### 6.3 submission_files (ملفات التسليم)

```sql
CREATE TABLE submission_files (
    id              BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    submission_id   BIGINT UNSIGNED NOT NULL,
    file_path       VARCHAR(1000) NOT NULL,
    original_name   VARCHAR(500) NOT NULL,
    mime_type       VARCHAR(100) NOT NULL,
    file_size       BIGINT UNSIGNED NOT NULL,
    created_at      TIMESTAMP NULL,

    FOREIGN KEY (submission_id) REFERENCES assignment_submissions(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

---

## 7. Discussion Module

### 7.1 discussion_forums (منتديات النقاش)

```sql
CREATE TABLE discussion_forums (
    id          BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    course_id   BIGINT UNSIGNED NOT NULL,
    activity_id BIGINT UNSIGNED NULL                   COMMENT 'مرتبط بنشاط معين (اختياري)',
    title       VARCHAR(500) NOT NULL,
    description TEXT NULL,
    is_graded   BOOLEAN NOT NULL DEFAULT FALSE,
    max_score   DECIMAL(8,2) NULL                      COMMENT 'درجة المشاركة (إذا مُقيّم)',
    min_posts   INT UNSIGNED NULL                       COMMENT 'الحد الأدنى من المشاركات للإكمال',
    sort_order  INT NOT NULL DEFAULT 0,
    is_locked   BOOLEAN NOT NULL DEFAULT FALSE         COMMENT 'مقفل - لا يقبل مشاركات جديدة',
    created_at  TIMESTAMP NULL,
    updated_at  TIMESTAMP NULL,

    FOREIGN KEY (course_id) REFERENCES courses(id) ON DELETE CASCADE,
    FOREIGN KEY (activity_id) REFERENCES activities(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

### 7.2 discussion_topics (مواضيع النقاش)

```sql
CREATE TABLE discussion_topics (
    id              BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    forum_id        BIGINT UNSIGNED NOT NULL,
    user_id         BIGINT UNSIGNED NOT NULL            COMMENT 'الكاتب',
    title           VARCHAR(500) NOT NULL,
    body            LONGTEXT NOT NULL                   COMMENT 'محتوى الموضوع (HTML)',
    is_pinned       BOOLEAN NOT NULL DEFAULT FALSE      COMMENT 'مثبّت في الأعلى',
    is_locked       BOOLEAN NOT NULL DEFAULT FALSE      COMMENT 'مقفل - لا يقبل ردود',
    views_count     INT UNSIGNED NOT NULL DEFAULT 0,
    replies_count   INT UNSIGNED NOT NULL DEFAULT 0,
    last_reply_at   TIMESTAMP NULL,
    last_reply_by   BIGINT UNSIGNED NULL,
    created_at      TIMESTAMP NULL,
    updated_at      TIMESTAMP NULL,
    deleted_at      TIMESTAMP NULL,

    INDEX idx_topics_forum_pinned (forum_id, is_pinned DESC, last_reply_at DESC),
    FOREIGN KEY (forum_id) REFERENCES discussion_forums(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (last_reply_by) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

### 7.3 discussion_replies (ردود النقاش)

```sql
CREATE TABLE discussion_replies (
    id          BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    topic_id    BIGINT UNSIGNED NOT NULL,
    user_id     BIGINT UNSIGNED NOT NULL,
    parent_id   BIGINT UNSIGNED NULL                   COMMENT 'رد متداخل (رد على رد)',
    body        LONGTEXT NOT NULL                      COMMENT 'محتوى الرد (HTML)',
    created_at  TIMESTAMP NULL,
    updated_at  TIMESTAMP NULL,
    deleted_at  TIMESTAMP NULL,

    INDEX idx_replies_topic (topic_id, created_at),
    FOREIGN KEY (topic_id) REFERENCES discussion_topics(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (parent_id) REFERENCES discussion_replies(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

---

## 8. Chat Module

### 8.1 conversations (المحادثات)

```sql
CREATE TABLE conversations (
    id              BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    uuid            CHAR(36) NOT NULL UNIQUE,
    type            ENUM('private', 'group', 'course') NOT NULL,
    course_id       BIGINT UNSIGNED NULL               COMMENT 'للمحادثات المرتبطة بمقرر',
    name            VARCHAR(255) NULL                  COMMENT 'اسم المجموعة (group/course)',
    avatar          VARCHAR(500) NULL                  COMMENT 'صورة المجموعة',
    created_by      BIGINT UNSIGNED NOT NULL,
    last_message_at TIMESTAMP NULL,
    created_at      TIMESTAMP NULL,
    updated_at      TIMESTAMP NULL,

    INDEX idx_conversations_type (type),
    INDEX idx_conversations_course (course_id),
    INDEX idx_conversations_last_message (last_message_at DESC),
    FOREIGN KEY (course_id) REFERENCES courses(id) ON DELETE CASCADE,
    FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

### 8.2 conversation_participants (أعضاء المحادثة)

```sql
CREATE TABLE conversation_participants (
    id                  BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    conversation_id     BIGINT UNSIGNED NOT NULL,
    user_id             BIGINT UNSIGNED NOT NULL,
    role                ENUM('admin', 'member') NOT NULL DEFAULT 'member',
    last_read_at        TIMESTAMP NULL                 COMMENT 'آخر وقت قرأ فيه الرسائل',
    is_muted            BOOLEAN NOT NULL DEFAULT FALSE COMMENT 'كتم الإشعارات',
    joined_at           TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,

    UNIQUE KEY uniq_conversation_participant (conversation_id, user_id),
    INDEX idx_participants_user (user_id),
    FOREIGN KEY (conversation_id) REFERENCES conversations(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

### 8.3 messages (الرسائل)

```sql
CREATE TABLE messages (
    id                  BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    uuid                CHAR(36) NOT NULL UNIQUE,
    conversation_id     BIGINT UNSIGNED NOT NULL,
    user_id             BIGINT UNSIGNED NOT NULL        COMMENT 'المرسل',
    body                TEXT NULL                       COMMENT 'نص الرسالة',
    type                ENUM('text', 'image', 'file', 'audio', 'system') NOT NULL DEFAULT 'text',
    metadata            JSON NULL                       COMMENT 'بيانات إضافية حسب النوع',
    parent_id           BIGINT UNSIGNED NULL            COMMENT 'رد على رسالة (reply)',
    is_edited           BOOLEAN NOT NULL DEFAULT FALSE,
    created_at          TIMESTAMP NULL,
    updated_at          TIMESTAMP NULL,
    deleted_at          TIMESTAMP NULL,

    INDEX idx_messages_conversation_time (conversation_id, created_at DESC),
    INDEX idx_messages_user (user_id),
    FOREIGN KEY (conversation_id) REFERENCES conversations(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (parent_id) REFERENCES messages(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

### 8.4 message_attachments (مرفقات الرسائل)

```sql
CREATE TABLE message_attachments (
    id              BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    message_id      BIGINT UNSIGNED NOT NULL,
    file_path       VARCHAR(1000) NOT NULL,
    original_name   VARCHAR(500) NOT NULL,
    mime_type       VARCHAR(100) NOT NULL,
    file_size       BIGINT UNSIGNED NOT NULL,
    thumbnail       VARCHAR(500) NULL                  COMMENT 'صورة مصغرة (للصور/الفيديو)',

    FOREIGN KEY (message_id) REFERENCES messages(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

---

## 9. Social Feed Module

### 9.1 posts (المنشورات)

```sql
CREATE TABLE posts (
    id              BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    uuid            CHAR(36) NOT NULL UNIQUE,
    user_id         BIGINT UNSIGNED NOT NULL            COMMENT 'الناشر',
    course_id       BIGINT UNSIGNED NULL                COMMENT 'null = منشور عام على المنصة',
    body            TEXT NULL                           COMMENT 'نص المنشور',
    type            ENUM('text', 'image', 'video', 'document', 'link') NOT NULL DEFAULT 'text',
    status          ENUM('published', 'pending', 'rejected') NOT NULL DEFAULT 'published',
    likes_count     INT UNSIGNED NOT NULL DEFAULT 0     COMMENT 'عدد الإعجابات (cached)',
    comments_count  INT UNSIGNED NOT NULL DEFAULT 0     COMMENT 'عدد التعليقات (cached)',
    is_pinned       BOOLEAN NOT NULL DEFAULT FALSE      COMMENT 'منشور مثبّت',
    created_at      TIMESTAMP NULL,
    updated_at      TIMESTAMP NULL,
    deleted_at      TIMESTAMP NULL,

    INDEX idx_posts_user_time (user_id, created_at DESC),
    INDEX idx_posts_course_time (course_id, created_at DESC),
    INDEX idx_posts_status (status),
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (course_id) REFERENCES courses(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

### 9.2 post_media (وسائط المنشورات)

```sql
CREATE TABLE post_media (
    id              BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    post_id         BIGINT UNSIGNED NOT NULL,
    type            ENUM('image', 'video', 'document') NOT NULL,
    file_path       VARCHAR(1000) NOT NULL,
    thumbnail       VARCHAR(500) NULL,
    original_name   VARCHAR(500) NULL,
    file_size       BIGINT UNSIGNED NULL,
    sort_order      INT NOT NULL DEFAULT 0,

    FOREIGN KEY (post_id) REFERENCES posts(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

### 9.3 post_likes (الإعجابات)

```sql
CREATE TABLE post_likes (
    id          BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    post_id     BIGINT UNSIGNED NOT NULL,
    user_id     BIGINT UNSIGNED NOT NULL,
    created_at  TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,

    UNIQUE KEY uniq_post_like (post_id, user_id),
    FOREIGN KEY (post_id) REFERENCES posts(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

### 9.4 post_comments (التعليقات)

```sql
CREATE TABLE post_comments (
    id          BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    post_id     BIGINT UNSIGNED NOT NULL,
    user_id     BIGINT UNSIGNED NOT NULL,
    parent_id   BIGINT UNSIGNED NULL                   COMMENT 'رد على تعليق (مستوى واحد)',
    body        TEXT NOT NULL,
    created_at  TIMESTAMP NULL,
    updated_at  TIMESTAMP NULL,
    deleted_at  TIMESTAMP NULL,

    INDEX idx_comments_post (post_id, created_at),
    FOREIGN KEY (post_id) REFERENCES posts(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (parent_id) REFERENCES post_comments(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

---

## 10. Notification Module

### 10.1 notifications (الإشعارات)

> **ملاحظة:** يستخدم جدول notifications الافتراضي في Laravel مع تعديلات.

```sql
CREATE TABLE notifications (
    id              CHAR(36) PRIMARY KEY               COMMENT 'UUID (Laravel default)',
    type            VARCHAR(255) NOT NULL               COMMENT 'Notification class name',
    notifiable_type VARCHAR(255) NOT NULL,
    notifiable_id   BIGINT UNSIGNED NOT NULL,
    data            JSON NOT NULL                       COMMENT 'محتوى الإشعار',
    read_at         TIMESTAMP NULL,
    created_at      TIMESTAMP NULL,
    updated_at      TIMESTAMP NULL,

    INDEX idx_notifications_notifiable (notifiable_type, notifiable_id, read_at),
    INDEX idx_notifications_read (notifiable_id, read_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

### 10.2 notification_preferences (تفضيلات الإشعارات)

```sql
CREATE TABLE notification_preferences (
    id              BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id         BIGINT UNSIGNED NOT NULL,
    type            VARCHAR(100) NOT NULL              COMMENT 'نوع الإشعار مثل: new_content, grade_posted',
    channel_email   BOOLEAN NOT NULL DEFAULT TRUE,
    channel_push    BOOLEAN NOT NULL DEFAULT TRUE,
    channel_inapp   BOOLEAN NOT NULL DEFAULT TRUE,

    UNIQUE KEY uniq_notif_pref (user_id, type),
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

### 10.3 push_devices (أجهزة Push Notifications)

```sql
CREATE TABLE push_devices (
    id              BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id         BIGINT UNSIGNED NOT NULL,
    device_token    VARCHAR(500) NOT NULL              COMMENT 'FCM/APNs token',
    platform        ENUM('ios', 'android', 'web') NOT NULL,
    device_name     VARCHAR(255) NULL                  COMMENT 'اسم/نوع الجهاز',
    is_active       BOOLEAN NOT NULL DEFAULT TRUE,
    created_at      TIMESTAMP NULL,
    updated_at      TIMESTAMP NULL,

    INDEX idx_push_devices_user (user_id),
    INDEX idx_push_devices_token (device_token(191)),
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

---

## 11. Completion Module

### 11.1 activity_completions (تتبع إكمال الأنشطة)

```sql
CREATE TABLE activity_completions (
    id              BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    activity_id     BIGINT UNSIGNED NOT NULL,
    user_id         BIGINT UNSIGNED NOT NULL,
    status          ENUM('not_started', 'in_progress', 'complete') NOT NULL DEFAULT 'not_started',
    completed_at    TIMESTAMP NULL,
    completion_data JSON NULL                          COMMENT 'بيانات إضافية: {score, time_spent, attempts}',
    created_at      TIMESTAMP NULL,
    updated_at      TIMESTAMP NULL,

    UNIQUE KEY uniq_activity_completion (activity_id, user_id),
    INDEX idx_completions_user_status (user_id, status),
    INDEX idx_completions_activity (activity_id),
    FOREIGN KEY (activity_id) REFERENCES activities(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

### 11.2 access_restrictions (شروط الوصول / المتطلبات المسبقة)

```sql
CREATE TABLE access_restrictions (
    id                  BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    activity_id         BIGINT UNSIGNED NOT NULL        COMMENT 'النشاط المُقيّد',
    restriction_type    ENUM('completion', 'grade', 'date', 'group', 'enrollment') NOT NULL,
    config              JSON NOT NULL                   COMMENT 'تكوين الشرط',
    sort_order          INT NOT NULL DEFAULT 0,
    operator            ENUM('and', 'or') NOT NULL DEFAULT 'and' COMMENT 'ربط الشروط',

    INDEX idx_restrictions_activity (activity_id, sort_order),
    FOREIGN KEY (activity_id) REFERENCES activities(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

> **أمثلة config JSON:**
> ```json
> // completion: يجب إكمال نشاط معين
> {"required_activity_id": 5, "required_status": "complete"}
>
> // grade: يجب الحصول على درجة معينة
> {"required_activity_id": 3, "min_grade": 60.00}
>
> // date: متاح في فترة زمنية
> {"available_from": "2026-01-01T00:00:00", "available_until": "2026-06-30T23:59:59"}
>
> // group: متاح لمجموعات معينة فقط
> {"group_ids": [1, 3, 5]}
>
> // enrollment: يجب أن يكون التسجيل نشطاً
> {"required_status": "active"}
> ```

### 11.3 certificates (قوالب الشهادات)

```sql
CREATE TABLE certificates (
    id          BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    course_id   BIGINT UNSIGNED NOT NULL,
    template    LONGTEXT NOT NULL                      COMMENT 'قالب HTML للشهادة',
    title       VARCHAR(255) NULL                      COMMENT 'عنوان الشهادة',
    is_active   BOOLEAN NOT NULL DEFAULT TRUE,
    created_at  TIMESTAMP NULL,
    updated_at  TIMESTAMP NULL,

    FOREIGN KEY (course_id) REFERENCES courses(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

### 11.4 issued_certificates (الشهادات الصادرة)

```sql
CREATE TABLE issued_certificates (
    id                  BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    certificate_id      BIGINT UNSIGNED NOT NULL,
    user_id             BIGINT UNSIGNED NOT NULL,
    certificate_number  VARCHAR(100) NOT NULL UNIQUE   COMMENT 'رقم الشهادة الفريد',
    issued_at           TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    pdf_path            VARCHAR(500) NULL              COMMENT 'مسار ملف PDF',
    verification_url    VARCHAR(500) NULL              COMMENT 'رابط التحقق من الشهادة',

    INDEX idx_issued_certs_user (user_id),
    FOREIGN KEY (certificate_id) REFERENCES certificates(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

---

## 12. Competition Module

### 12.1 competitions (المسابقات)

```sql
CREATE TABLE competitions (
    id          BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    course_id   BIGINT UNSIGNED NOT NULL,
    title       VARCHAR(500) NOT NULL,
    description TEXT NULL,
    type        ENUM('quiz_race', 'leaderboard', 'live_quiz') NOT NULL DEFAULT 'leaderboard',
    start_date  TIMESTAMP NULL,
    end_date    TIMESTAMP NULL,
    is_active   BOOLEAN NOT NULL DEFAULT TRUE,
    config      JSON NULL                              COMMENT 'إعدادات حسب النوع',
    created_by  BIGINT UNSIGNED NOT NULL,
    created_at  TIMESTAMP NULL,
    updated_at  TIMESTAMP NULL,

    INDEX idx_competitions_course (course_id),
    FOREIGN KEY (course_id) REFERENCES courses(id) ON DELETE CASCADE,
    FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

### 12.2 leaderboard_entries (لوحة المتصدرين)

```sql
CREATE TABLE leaderboard_entries (
    id              BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    competition_id  BIGINT UNSIGNED NOT NULL,
    user_id         BIGINT UNSIGNED NOT NULL,
    score           DECIMAL(10,2) NOT NULL DEFAULT 0,
    rank            INT UNSIGNED NULL                   COMMENT 'الترتيب (يُحدّث دورياً)',
    entries_count   INT UNSIGNED NOT NULL DEFAULT 0    COMMENT 'عدد المشاركات',
    updated_at      TIMESTAMP NULL,

    UNIQUE KEY uniq_leaderboard_entry (competition_id, user_id),
    INDEX idx_leaderboard_score (competition_id, score DESC),
    FOREIGN KEY (competition_id) REFERENCES competitions(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

### 12.3 badges (الشارات)

```sql
CREATE TABLE badges (
    id              BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name            VARCHAR(255) NOT NULL,
    description     TEXT NULL,
    icon            VARCHAR(500) NOT NULL              COMMENT 'مسار أيقونة الشارة',
    criteria_type   VARCHAR(100) NOT NULL              COMMENT 'نوع المعيار',
    criteria_config JSON NOT NULL                      COMMENT 'تكوين المعيار',
    is_active       BOOLEAN NOT NULL DEFAULT TRUE,
    created_at      TIMESTAMP NULL,
    updated_at      TIMESTAMP NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

> **أمثلة criteria_config:**
> ```json
> // إكمال أول مقرر
> {"type": "course_complete", "count": 1}
>
> // اجتياز 10 اختبارات
> {"type": "quiz_pass", "count": 10}
>
> // 7 أيام دخول متتالية
> {"type": "login_streak", "days": 7}
>
> // الحصول على 500 XP
> {"type": "points_reached", "points": 500}
> ```

### 12.4 user_badges (شارات المستخدمين)

```sql
CREATE TABLE user_badges (
    id          BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id     BIGINT UNSIGNED NOT NULL,
    badge_id    BIGINT UNSIGNED NOT NULL,
    earned_at   TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,

    UNIQUE KEY uniq_user_badge (user_id, badge_id),
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (badge_id) REFERENCES badges(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

### 12.5 user_points (نقاط ومستويات المستخدمين)

```sql
CREATE TABLE user_points (
    id          BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id     BIGINT UNSIGNED NOT NULL UNIQUE,
    points      INT UNSIGNED NOT NULL DEFAULT 0        COMMENT 'إجمالي النقاط',
    level       INT UNSIGNED NOT NULL DEFAULT 1        COMMENT 'المستوى الحالي',
    login_streak INT UNSIGNED NOT NULL DEFAULT 0       COMMENT 'أيام الدخول المتتالية',
    last_login_date DATE NULL                          COMMENT 'آخر تاريخ دخول (للتتالي)',
    updated_at  TIMESTAMP NULL,

    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

### 12.6 point_transactions (سجل معاملات النقاط)

```sql
CREATE TABLE point_transactions (
    id              BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id         BIGINT UNSIGNED NOT NULL,
    points          INT NOT NULL                       COMMENT 'موجب (منح) أو سالب (خصم)',
    reason          VARCHAR(255) NOT NULL              COMMENT 'سبب المعاملة',
    reference_type  VARCHAR(100) NULL                  COMMENT 'نوع المرجع (activity, quiz, course...)',
    reference_id    BIGINT UNSIGNED NULL                COMMENT 'معرف المرجع',
    created_at      TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,

    INDEX idx_point_transactions_user (user_id, created_at DESC),
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

---

## 13. Live Session Module

### 13.1 live_sessions (الحصص المباشرة)

```sql
CREATE TABLE live_sessions (
    id                  BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    activity_id         BIGINT UNSIGNED NOT NULL UNIQUE,
    provider            ENUM('jitsi', 'zoom', 'custom') NOT NULL DEFAULT 'jitsi',
    meeting_url         VARCHAR(2000) NULL,
    meeting_id          VARCHAR(255) NULL,
    meeting_password    VARCHAR(100) NULL,
    scheduled_at        TIMESTAMP NOT NULL              COMMENT 'موعد الحصة',
    duration            INT UNSIGNED NOT NULL            COMMENT 'المدة بالدقائق',
    status              ENUM('scheduled', 'live', 'ended', 'cancelled') NOT NULL DEFAULT 'scheduled',
    recording_url       VARCHAR(2000) NULL              COMMENT 'رابط تسجيل الحصة',
    recording_path      VARCHAR(1000) NULL              COMMENT 'مسار التسجيل في MinIO',
    config              JSON NULL                       COMMENT 'إعدادات المزود',
    created_at          TIMESTAMP NULL,
    updated_at          TIMESTAMP NULL,

    INDEX idx_live_sessions_scheduled (scheduled_at),
    INDEX idx_live_sessions_status (status),
    FOREIGN KEY (activity_id) REFERENCES activities(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

### 13.2 live_session_attendance (حضور الحصص)

```sql
CREATE TABLE live_session_attendance (
    id          BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    session_id  BIGINT UNSIGNED NOT NULL,
    user_id     BIGINT UNSIGNED NOT NULL,
    joined_at   TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    left_at     TIMESTAMP NULL,
    duration    INT UNSIGNED NULL                       COMMENT 'مدة الحضور بالدقائق',

    INDEX idx_attendance_session (session_id),
    INDEX idx_attendance_user (user_id),
    FOREIGN KEY (session_id) REFERENCES live_sessions(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

---

## 14. Payment Module

### 14.1 subscription_plans (خطط الاشتراك)

```sql
CREATE TABLE subscription_plans (
    id              BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name            VARCHAR(255) NOT NULL,
    description     TEXT NULL,
    price           DECIMAL(10,2) NOT NULL,
    currency        VARCHAR(3) NOT NULL DEFAULT 'SAR',
    duration_days   INT UNSIGNED NULL                   COMMENT 'null = مدى الحياة',
    type            ENUM('course', 'bundle', 'platform') NOT NULL DEFAULT 'course',
    course_id       BIGINT UNSIGNED NULL                COMMENT 'للخطط المرتبطة بمقرر واحد',
    features        JSON NULL                          COMMENT 'ميزات الخطة',
    is_active       BOOLEAN NOT NULL DEFAULT TRUE,
    sort_order      INT NOT NULL DEFAULT 0,
    created_at      TIMESTAMP NULL,
    updated_at      TIMESTAMP NULL,

    FOREIGN KEY (course_id) REFERENCES courses(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

### 14.2 payments (المدفوعات)

```sql
CREATE TABLE payments (
    id                      BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    uuid                    CHAR(36) NOT NULL UNIQUE,
    user_id                 BIGINT UNSIGNED NOT NULL,
    plan_id                 BIGINT UNSIGNED NULL,
    course_id               BIGINT UNSIGNED NULL           COMMENT 'المقرر المرتبط بالدفع',
    amount                  DECIMAL(10,2) NOT NULL,
    original_amount         DECIMAL(10,2) NULL             COMMENT 'المبلغ قبل الخصم',
    discount_amount         DECIMAL(10,2) NULL             COMMENT 'قيمة الخصم',
    currency                VARCHAR(3) NOT NULL DEFAULT 'SAR',
    status                  ENUM('pending', 'completed', 'failed', 'refunded', 'cancelled') NOT NULL DEFAULT 'pending',
    payment_method          ENUM('stripe', 'paypal', 'tap', 'moyasar', 'manual', 'free') NOT NULL,
    gateway_transaction_id  VARCHAR(255) NULL              COMMENT 'معرف المعاملة في البوابة',
    gateway_response        JSON NULL                      COMMENT 'استجابة البوابة الكاملة',
    coupon_id               BIGINT UNSIGNED NULL,
    paid_at                 TIMESTAMP NULL,
    expires_at              TIMESTAMP NULL                 COMMENT 'انتهاء صلاحية الاشتراك',
    refunded_at             TIMESTAMP NULL,
    refund_reason           TEXT NULL,
    notes                   TEXT NULL                      COMMENT 'ملاحظات (للدفع اليدوي)',
    processed_by            BIGINT UNSIGNED NULL            COMMENT 'المشرف الذي وافق (manual)',
    invoice_number          VARCHAR(50) NULL UNIQUE        COMMENT 'رقم الفاتورة',
    invoice_path            VARCHAR(500) NULL              COMMENT 'مسار PDF الفاتورة',
    created_at              TIMESTAMP NULL,
    updated_at              TIMESTAMP NULL,

    INDEX idx_payments_user_status (user_id, status),
    INDEX idx_payments_status_date (status, created_at DESC),
    INDEX idx_payments_course (course_id),
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE RESTRICT,
    FOREIGN KEY (plan_id) REFERENCES subscription_plans(id) ON DELETE SET NULL,
    FOREIGN KEY (course_id) REFERENCES courses(id) ON DELETE SET NULL,
    FOREIGN KEY (coupon_id) REFERENCES coupons(id) ON DELETE SET NULL,
    FOREIGN KEY (processed_by) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

### 14.3 coupons (كوبونات الخصم)

```sql
CREATE TABLE coupons (
    id              BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    code            VARCHAR(50) NOT NULL UNIQUE,
    type            ENUM('percentage', 'fixed') NOT NULL DEFAULT 'percentage',
    value           DECIMAL(10,2) NOT NULL             COMMENT 'القيمة (% أو مبلغ ثابت)',
    max_uses        INT UNSIGNED NULL                   COMMENT 'null = غير محدود',
    used_count      INT UNSIGNED NOT NULL DEFAULT 0,
    max_uses_per_user INT UNSIGNED NULL DEFAULT 1      COMMENT 'الحد لكل مستخدم',
    min_amount      DECIMAL(10,2) NULL                 COMMENT 'الحد الأدنى للمبلغ',
    course_id       BIGINT UNSIGNED NULL                COMMENT 'null = عام لكل المقررات',
    valid_from      TIMESTAMP NULL,
    valid_until     TIMESTAMP NULL,
    is_active       BOOLEAN NOT NULL DEFAULT TRUE,
    created_at      TIMESTAMP NULL,
    updated_at      TIMESTAMP NULL,

    INDEX idx_coupons_code (code),
    FOREIGN KEY (course_id) REFERENCES courses(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

### 14.4 coupon_usages (استخدامات الكوبونات)

```sql
CREATE TABLE coupon_usages (
    id          BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    coupon_id   BIGINT UNSIGNED NOT NULL,
    user_id     BIGINT UNSIGNED NOT NULL,
    payment_id  BIGINT UNSIGNED NOT NULL,
    created_at  TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,

    INDEX idx_coupon_usages_coupon (coupon_id),
    INDEX idx_coupon_usages_user (user_id),
    FOREIGN KEY (coupon_id) REFERENCES coupons(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (payment_id) REFERENCES payments(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

---

## 15. Analytics Module

### 15.1 activity_logs (سجل النشاط الشامل)

> **هذا الجدول الأكثر نمواً** — يخزن كل حدث يفعله المستخدم.

```sql
CREATE TABLE activity_logs (
    id              BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id         BIGINT UNSIGNED NOT NULL,
    action          VARCHAR(100) NOT NULL              COMMENT 'view, click, submit, download, login, search...',
    loggable_type   VARCHAR(100) NULL                  COMMENT 'المورد: course, activity, quiz, post...',
    loggable_id     BIGINT UNSIGNED NULL,
    metadata        JSON NULL                          COMMENT 'بيانات إضافية حسب الحدث',
    ip_address      VARCHAR(45) NULL,
    user_agent      VARCHAR(500) NULL,
    session_id      VARCHAR(100) NULL                  COMMENT 'معرف الجلسة',
    created_at      TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,

    INDEX idx_activity_logs_user_time (user_id, created_at DESC),
    INDEX idx_activity_logs_loggable (loggable_type, loggable_id),
    INDEX idx_activity_logs_action (action),
    INDEX idx_activity_logs_created (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

> **ملاحظة أداء:** هذا الجدول ينمو بسرعة. في المراحل المتقدمة:
> - استخدم PARTITION BY RANGE على `created_at` (شهرياً)
> - أنشئ job لأرشفة السجلات الأقدم من 12 شهراً
> - استخدم bulk insert (جمع الأحداث وإدخالها دفعة واحدة)

### 15.2 video_watch_logs (تتبع مشاهدة الفيديو)

```sql
CREATE TABLE video_watch_logs (
    id                  BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    activity_id         BIGINT UNSIGNED NOT NULL,
    user_id             BIGINT UNSIGNED NOT NULL,
    watched_segments    JSON NOT NULL                   COMMENT 'الفترات المشاهدة [[0,30],[45,120]]',
    total_watched       INT UNSIGNED NOT NULL DEFAULT 0 COMMENT 'إجمالي الثواني الفريدة المشاهدة',
    percentage_watched  DECIMAL(5,2) NOT NULL DEFAULT 0.00,
    last_position       INT UNSIGNED NOT NULL DEFAULT 0 COMMENT 'آخر موضع بالثواني',
    views_count         INT UNSIGNED NOT NULL DEFAULT 1 COMMENT 'عدد مرات فتح الفيديو',
    created_at          TIMESTAMP NULL,
    updated_at          TIMESTAMP NULL,

    UNIQUE KEY uniq_video_watch (activity_id, user_id),
    FOREIGN KEY (activity_id) REFERENCES activities(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

### 15.3 document_read_logs (تتبع قراءة المستندات)

```sql
CREATE TABLE document_read_logs (
    id                  BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    activity_id         BIGINT UNSIGNED NOT NULL,
    user_id             BIGINT UNSIGNED NOT NULL,
    pages_viewed        JSON NOT NULL                   COMMENT 'الصفحات المعروضة [1,2,3,5,8]',
    total_pages_viewed  INT UNSIGNED NOT NULL DEFAULT 0,
    percentage_read     DECIMAL(5,2) NOT NULL DEFAULT 0.00,
    time_spent          INT UNSIGNED NOT NULL DEFAULT 0 COMMENT 'إجمالي الوقت بالثواني',
    created_at          TIMESTAMP NULL,
    updated_at          TIMESTAMP NULL,

    UNIQUE KEY uniq_document_read (activity_id, user_id),
    FOREIGN KEY (activity_id) REFERENCES activities(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

### 15.4 scorm_tracking (تتبع SCORM)

```sql
CREATE TABLE scorm_tracking (
    id              BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    activity_id     BIGINT UNSIGNED NOT NULL,
    user_id         BIGINT UNSIGNED NOT NULL,
    cmi_data        JSON NOT NULL                      COMMENT 'بيانات CMI الكاملة من SCORM API',
    lesson_status   VARCHAR(50) NULL                   COMMENT 'حالة الدرس: passed, completed, failed...',
    score_raw       DECIMAL(8,2) NULL,
    score_max       DECIMAL(8,2) NULL,
    score_min       DECIMAL(8,2) NULL,
    total_time      VARCHAR(50) NULL                   COMMENT 'الوقت بصيغة SCORM (HHHH:MM:SS)',
    suspend_data    TEXT NULL                          COMMENT 'بيانات الاستئناف',
    created_at      TIMESTAMP NULL,
    updated_at      TIMESTAMP NULL,

    UNIQUE KEY uniq_scorm_tracking (activity_id, user_id),
    FOREIGN KEY (activity_id) REFERENCES activities(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

### 15.5 session_durations (مدة الجلسات)

```sql
CREATE TABLE session_durations (
    id          BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id     BIGINT UNSIGNED NOT NULL,
    course_id   BIGINT UNSIGNED NULL                   COMMENT 'null = جلسة عامة على المنصة',
    started_at  TIMESTAMP NOT NULL,
    ended_at    TIMESTAMP NULL,
    duration    INT UNSIGNED NULL                       COMMENT 'المدة بالثواني',
    last_heartbeat_at TIMESTAMP NULL                   COMMENT 'آخر heartbeat لكشف الخمول',

    INDEX idx_sessions_user (user_id, started_at DESC),
    INDEX idx_sessions_course (course_id),
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (course_id) REFERENCES courses(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

---

## 16. Setting Module

### 16.1 settings (إعدادات المنصة)

```sql
CREATE TABLE settings (
    id          BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `group`     VARCHAR(100) NOT NULL                  COMMENT 'المجموعة: general, mail, storage, payment...',
    `key`       VARCHAR(255) NOT NULL UNIQUE,
    value       TEXT NULL,
    type        ENUM('string', 'number', 'boolean', 'json', 'file') NOT NULL DEFAULT 'string',
    description VARCHAR(500) NULL                      COMMENT 'وصف الإعداد',
    created_at  TIMESTAMP NULL,
    updated_at  TIMESTAMP NULL,

    INDEX idx_settings_group (`group`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

> **إعدادات أساسية (Seeder):**
> ```
> general.platform_name      = "EduSmartify"
> general.platform_logo      = null
> general.primary_color      = "#4F46E5"
> general.secondary_color    = "#7C3AED"
> general.default_locale     = "ar"
> general.maintenance_mode   = false
> mail.smtp_host             = null
> mail.smtp_port             = 587
> storage.max_upload_size    = 100        (MB)
> storage.max_video_size     = 500        (MB)
> payment.stripe_key         = null
> payment.stripe_secret      = null
> security.max_login_attempts = 10
> security.lockout_duration  = 30         (minutes)
> ```

### 16.2 pages (الصفحات الثابتة)

```sql
CREATE TABLE pages (
    id          BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    slug        VARCHAR(255) NOT NULL UNIQUE,
    title       VARCHAR(500) NOT NULL,
    body        LONGTEXT NOT NULL                      COMMENT 'محتوى الصفحة (HTML)',
    is_published BOOLEAN NOT NULL DEFAULT TRUE,
    sort_order  INT NOT NULL DEFAULT 0,
    created_at  TIMESTAMP NULL,
    updated_at  TIMESTAMP NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

---

## 17. الجداول المساعدة

> هذه الجداول تُنشئها الحزم الخارجية تلقائياً.

### 17.1 spatie/laravel-permission

```
roles                          -- الأدوار
permissions                    -- الصلاحيات
model_has_roles                -- ربط المستخدم بالأدوار
model_has_permissions          -- ربط المستخدم بالصلاحيات
role_has_permissions           -- ربط الدور بالصلاحيات
```

### 17.2 spatie/laravel-activitylog

```
activity_log                   -- سجل الأنشطة (إنشاء، تعديل، حذف)
```

### 17.3 spatie/laravel-medialibrary

```
media                          -- ملفات الوسائط المرفقة
```

### 17.4 Laravel Sanctum

```
personal_access_tokens         -- توكنات API
```

### 17.5 Laravel Queue

```
jobs                           -- وظائف الطابور
job_batches                    -- دفعات الوظائف
failed_jobs                    -- الوظائف الفاشلة
```

### 17.6 Laravel Sessions

```
sessions                       -- جلسات المستخدمين (إذا session driver = database)
```

### 17.7 Laravel Cache

```
cache                          -- التخزين المؤقت (إذا cache driver = database)
cache_locks                    -- أقفال التخزين المؤقت
```

---

## 18. الفهارس (Indexes)

> **ملخص شامل لأهم الفهارس** - معظمها مُعرّف أعلاه، هذا القسم للتأكيد.

### 18.1 فهارس الأداء الحرجة

```sql
-- البحث عن المستخدمين
CREATE INDEX idx_users_email ON users(email);
CREATE INDEX idx_users_active ON users(is_active);
CREATE INDEX idx_users_name ON users(first_name, last_name);

-- تصفح المقررات
CREATE INDEX idx_courses_status_category ON courses(status, category_id);
CREATE INDEX idx_courses_created_by ON courses(created_by);

-- أنشطة المقرر
CREATE INDEX idx_activities_section_sort ON activities(section_id, sort_order);
CREATE INDEX idx_activities_type ON activities(type);

-- التسجيل
CREATE INDEX idx_enrollments_user_status ON enrollments(user_id, status);
CREATE INDEX idx_enrollments_course_status ON enrollments(course_id, status);

-- الاختبارات
CREATE INDEX idx_attempts_quiz_user ON quiz_attempts(quiz_id, user_id);
CREATE INDEX idx_attempts_user_status ON quiz_attempts(user_id, status);

-- المحادثات
CREATE INDEX idx_messages_conv_time ON messages(conversation_id, created_at DESC);
CREATE INDEX idx_conv_last_message ON conversations(last_message_at DESC);

-- المنشورات والأخبار
CREATE INDEX idx_posts_course_time ON posts(course_id, created_at DESC);
CREATE INDEX idx_posts_user_time ON posts(user_id, created_at DESC);

-- سجل النشاط
CREATE INDEX idx_logs_user_time ON activity_logs(user_id, created_at DESC);
CREATE INDEX idx_logs_loggable ON activity_logs(loggable_type, loggable_id);

-- المدفوعات
CREATE INDEX idx_payments_user_status ON payments(user_id, status);
CREATE INDEX idx_payments_status_date ON payments(status, created_at DESC);

-- الإشعارات
CREATE INDEX idx_notif_read ON notifications(notifiable_id, read_at);

-- الإكمال
CREATE INDEX idx_completions_user_status ON activity_completions(user_id, status);
```

### 18.2 فهارس فريدة (Unique Constraints)

```sql
-- لا يمكن تسجيل طالب مرتين في نفس المقرر
UNIQUE (course_id, user_id) ON enrollments;

-- نشاط واحد فقط لكل activity في جداول المحتوى
UNIQUE (activity_id) ON content_text, content_video, content_file, etc.;

-- محادثة واحدة بين نفس المشاركين
UNIQUE (conversation_id, user_id) ON conversation_participants;

-- إعجاب واحد لكل مستخدم على منشور
UNIQUE (post_id, user_id) ON post_likes;

-- إكمال واحد لكل مستخدم لكل نشاط
UNIQUE (activity_id, user_id) ON activity_completions;

-- شارة واحدة لكل مستخدم
UNIQUE (user_id, badge_id) ON user_badges;

-- تفضيل إشعار واحد لكل مستخدم لكل نوع
UNIQUE (user_id, type) ON notification_preferences;
```

---

## 19. مخطط العلاقات (ERD)

### 19.1 العلاقات الرئيسية (نص)

```
users 1──M parent_student M──1 users (ولي أمر ↔ طالب)
users 1──M login_sessions
users 1──M enrollments
users 1──M course_teachers
users 1──M quiz_attempts
users 1──M assignment_submissions
users 1──M discussion_topics
users 1──M discussion_replies
users 1──M conversation_participants
users 1──M messages
users 1──M posts
users 1──M post_comments
users 1──M activity_logs
users 1──M activity_completions
users 1──1 user_points
users 1──M user_badges
users 1──M payments
users 1──M push_devices
users 1──M notification_preferences

categories 1──M categories (self-referencing, هرمي)
categories 1──M courses

courses 1──M course_sections
courses 1──M course_teachers
courses 1──M enrollments
courses 1──M course_groups
courses 1──M discussion_forums
courses 1──M conversations (type=course)
courses 1──M posts
courses 1──M competitions
courses 1──M certificates

course_sections 1──M activities

activities 1──1 content_text       (type=content, content_type=text)
activities 1──1 content_video      (type=content, content_type=video)
activities 1──1 content_file       (type=content, content_type=pdf/document)
activities 1──1 content_audio      (type=content, content_type=audio)
activities 1──1 content_embed      (type=content, content_type=embed)
activities 1──1 content_scorm      (type=scorm)
activities 1──1 content_h5p        (type=h5p)
activities 1──1 quizzes            (type=quiz)
activities 1──1 assignments        (type=assignment)
activities 1──1 live_sessions      (type=live_session)
activities 1──M activity_completions
activities 1──M access_restrictions

quizzes 1──M quiz_questions
quiz_questions M──1 questions
questions M──1 question_banks
questions 1──M question_options
quizzes 1──M quiz_attempts
quiz_attempts 1──M quiz_answers

assignments 1──M assignment_submissions
assignment_submissions 1──M submission_files

discussion_forums 1──M discussion_topics
discussion_topics 1──M discussion_replies

conversations 1──M conversation_participants
conversations 1──M messages
messages 1──M message_attachments

posts 1──M post_media
posts 1──M post_likes
posts 1──M post_comments

competitions 1──M leaderboard_entries
badges 1──M user_badges

subscription_plans 1──M payments
coupons 1──M coupon_usages
payments 1──M coupon_usages

certificates 1──M issued_certificates
```

### 19.2 رسم بياني مبسط

```
                        ┌─────────────┐
                        │   users     │
                        └──────┬──────┘
          ┌────────┬───────┬───┴───┬───────┬─────────┐
          ▼        ▼       ▼       ▼       ▼         ▼
     enrollments  posts  messages payments activity  quiz
                                            _logs    _attempts
          │        │
          ▼        ▼
     ┌─────────┐ ┌─────┐
     │ courses │ │posts│
     └────┬────┘ │media│
          │      └─────┘
     ┌────┴─────┐
     ▼          ▼
  sections  course_
     │      teachers
     ▼
  activities ──────┬──────────┬──────────┬──────────┐
     │             │          │          │          │
     ▼             ▼          ▼          ▼          ▼
  content_*     quizzes   assignments  live_     access_
  (text/video/  │         │          sessions  restrictions
   file/audio/  ▼         ▼
   embed/scorm  quiz_     assignment_
   /h5p)        attempts  submissions
                │
                ▼
                quiz_answers
```

---

## ملاحظات ختامية

### حجم البيانات المتوقع (تقديري لـ 1,000 طالب)

| الجدول | النمو المتوقع | ملاحظة |
|--------|---------------|--------|
| `users` | ~2,000 صف | طلاب + مدرسين + أولياء أمور |
| `courses` | ~100 صف | |
| `activities` | ~2,000 صف | ~20 نشاط لكل مقرر |
| `enrollments` | ~5,000 صف | كل طالب بـ ~5 مقررات |
| `activity_completions` | ~100,000 صف | كل طالب × كل نشاط |
| `quiz_attempts` | ~20,000 صف | |
| `quiz_answers` | ~200,000 صف | |
| `messages` | ~500,000+ صف | الأسرع نمواً بعد logs |
| `activity_logs` | ~1,000,000+ صف | **الأكبر** - يحتاج أرشفة |
| `payments` | ~5,000 صف | |

### استراتيجية الصيانة

1. **نسخ احتياطي يومي:** `mysqldump --single-transaction`
2. **أرشفة activity_logs:** سنوياً → نقل لجدول أرشيف أو حذف
3. **أرشفة messages:** رسائل أقدم من سنة → ضغط أو أرشفة
4. **OPTIMIZE TABLE:** كل أسبوع على الجداول الكبيرة
5. **مراقبة الفهارس:** `EXPLAIN` على الاستعلامات البطيئة
6. **Partitioning (مستقبلي):** `activity_logs` و `messages` شهرياً

---

> **نهاية مخطط قاعدة البيانات** — هذا الملف يُستخدم كمرجع لوكلاء البرمجة عند إنشاء Migrations.
> راجع أيضاً: `PROJECT_SPEC.md` للمواصفات الوظيفية الكاملة.
