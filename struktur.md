# Folder structure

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
│   ├── auth/
│   │   ├── dologin.php
│   │   ├── doregister.php
│   │   ├── doforgot_password.php
│   │   └── doreset_password.php
│   ├── admin/
│   │   └── douser_edit.php
│   ├── courses/
│   │   ├── docreate.php
│   │   └── doedit.php
│   ├── materials/
│   │   ├── docreate.php
│   │   └── doedit.php
│   ├── profile/
│   │   └── doedit.php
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

## What each folder is for

The browser only opens files in `public/`. Everything else is code or data that a page pulls in. It is not a URL.

| Folder | What it is | Example |
|---|---|---|
| `public/` | The page the user sees. HTML, and a few lines that call `includes/` on submit. | `public/auth/login.php` |
| `includes/` | Shared code. Not a page. | `includes/auth.php` |
| `includes/<feature>/` | The action for one form submit. Runs once, then redirects. | `includes/auth/dologin.php` |
| `includes/queries/` | SQL only. One file per table. | `includes/queries/users.php` |
| `database/` | The tables themselves (`schema.sql`) and sample rows (`seed.sql`). Not called by a page. | |
| `uploads/` | Saved files (avatars, materials). Not code. | |

## How a form submit works

The address in the browser does not change to a `do*` file. The page receives the submit, then runs the action script.

1. User opens `/auth/login.php`. That is a GET, so `public/auth/login.php` only prints the form.
2. User presses Login. The form POSTs back to `login.php` (`action="login.php"`).
3. The top of `login.php` sees POST and runs `includes/auth/dologin.php`.
4. `dologin.php` does the work (check password, start session) by calling `includes/auth.php` and `includes/queries/users.php`, then redirects.

Same pattern for register, forgot password, course create, and the other forms. The matching pairs:

| Page in `public/` | Action it runs on POST |
|---|---|
| `auth/login.php` | `includes/auth/dologin.php` |
| `auth/register.php` | `includes/auth/doregister.php` |
| `auth/forgot_password.php` | `includes/auth/doforgot_password.php` |
| `auth/reset_password.php` | `includes/auth/doreset_password.php` |
| `courses/create.php` | `includes/courses/docreate.php` |
| `courses/edit.php` | `includes/courses/doedit.php` |
| `materials/create.php` | `includes/materials/docreate.php` |
| `materials/edit.php` | `includes/materials/doedit.php` |
| `admin/user_edit.php` | `includes/admin/douser_edit.php` |
| `profile/edit.php` | `includes/profile/doedit.php` |

`logout.php`, `delete.php`, `enroll.php`, `unenroll.php`, `download.php`, and `user_delete.php` are already actions. They stay in `public/` because the browser opens them directly (a link or a button), not a form that needs a separate `do*` file.

## Why `includes/auth.php` and `includes/auth/` both exist

They are not two copies of login.

- `includes/auth/dologin.php` runs only when the Login button is pressed.
- `includes/auth.php` is the shared check other pages call: "is someone logged in?", "who is the current user?", "is this an admin?". Dashboard, courses, and profile all need that. They do not submit the login form, so they do not run `dologin.php`.

`dologin.php` calls `auth.php`. A normal page also calls `auth.php`. Only the login form calls `dologin.php`.

## Files directly in `includes/`

| File | Use |
|---|---|
| `init.php` | Starts the app (session, config, db). Other scripts load this first. |
| `config.php` | Settings. |
| `db.php` | Database connection. |
| `auth.php` | Shared login/role checks. Not a form action. |
| `security.php` | Shared request checks (CSRF, and similar). |
| `upload.php` | Saving an uploaded file. |
| `mailer.php` | Sending email. |
| `header.php` / `footer.php` | HTML shell included by pages. |

## `includes/queries/`

One file per table. All SQL goes here. A page in `public/` only calls these functions.

| File | Table | Example functions |
|---|---|---|
| `users.php` | `users` | `user_find_by_email()`, `user_create()`, `user_update_profile()` |
| `password_resets.php` | `password_resets` | `password_reset_create()`, `password_reset_find_valid()`, `password_reset_delete_for_user()` |
| `login_attempts.php` | `login_attempts` | `login_attempt_record()`, `login_attempt_count_recent()`, `login_attempt_clear()` |
| `courses.php` | `courses` | `course_find_by_id()`, `course_list_by_lecturer()`, `course_create()` |
| `enrollments.php` | `enrollments` | `enrollment_exists()`, `enrollment_create()`, `enrollment_delete()` |
| `materials.php` | `materials` | `material_find_by_id()`, `material_list_by_course()`, `material_create()` |
