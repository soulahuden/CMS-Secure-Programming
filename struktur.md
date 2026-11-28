# Struktur Folder

```
CMS-Secure-Programming/
├── public/
│   ├── .htaccess
│   ├── index.php
│   ├── dashboard.php
│   ├── assets/
│   │   ├── css/
│   │   │   ├── pico.classless.min.css
│   │   │   └── style.css
│   │   ├── js/
│   │   │   └── app.js
│   │   └── img/
│   │       ├── logo.png
│   │       └── default-avatar.png
│   ├── errors/
│   │   ├── 403.php
│   │   └── 404.php
│   ├── auth/
│   │   ├── login.php
│   │   ├── register.php
│   │   ├── logout.php
│   │   ├── forgot_password.php
│   │   └── reset_password.php
│   ├── admin/
│   │   ├── users.php
│   │   ├── user_edit.php
│   │   └── user_delete.php
│   ├── courses/
│   │   ├── index.php
│   │   ├── view.php
│   │   ├── create.php
│   │   ├── edit.php
│   │   ├── delete.php
│   │   ├── enroll.php
│   │   ├── unenroll.php
│   │   └── students.php
│   ├── materials/
│   │   ├── view.php
│   │   ├── create.php
│   │   ├── edit.php
│   │   ├── delete.php
│   │   └── download.php
│   └── profile/
│       ├── index.php
│       ├── edit.php
│       ├── photo.php
│       └── avatar.php
├── includes/
│   ├── .htaccess
│   ├── init.php
│   ├── config.php
│   ├── db.php
│   ├── auth.php
│   ├── security.php
│   ├── upload.php
│   ├── mailer.php
│   ├── header.php
│   ├── footer.php
│   └── queries/
│       ├── users.php
│       ├── password_resets.php
│       ├── login_attempts.php
│       ├── courses.php
│       ├── enrollments.php
│       └── materials.php
├── uploads/
│   ├── .htaccess
│   ├── avatars/
│   │   └── .gitkeep
│   └── materials/
│       └── .gitkeep
├── database/
│   ├── schema.sql
│   └── seed.sql
├── .env.example
├── .gitignore
└── README.md
```

## Catatan `includes/queries/`

Satu file per tabel. Semua SQL ditulis di sini, halaman di `public/` cukup memanggil fungsinya.

| File | Tabel | Contoh fungsi |
|---|---|---|
| `users.php` | `users` | `user_find_by_email()`, `user_create()`, `user_update_profile()` |
| `password_resets.php` | `password_resets` | `password_reset_create()`, `password_reset_find_valid()`, `password_reset_delete_for_user()` |
| `login_attempts.php` | `login_attempts` | `login_attempt_record()`, `login_attempt_count_recent()`, `login_attempt_clear()` |
| `courses.php` | `courses` | `course_find_by_id()`, `course_list_by_lecturer()`, `course_create()` |
| `enrollments.php` | `enrollments` | `enrollment_exists()`, `enrollment_create()`, `enrollment_delete()` |
| `materials.php` | `materials` | `material_find_by_id()`, `material_list_by_course()`, `material_create()` |
