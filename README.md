# BohemiaLang — Bohemia Language School

Semester project for the **ZWA** course (ČVUT FEL, 2026/2027).

BohemiaLang is a website of a fictional language school that prepares foreign students for admission to Czech universities. Visitors can browse the school's programs, create an account, apply for a program and manage their profile. Administrators manage users and their roles.

The site is written in plain **PHP, HTML, CSS and JavaScript** — no frameworks and no third-party libraries. Data is stored in JSON files.

---

## Contents

- [Assignment](#assignment)
- [User roles](#user-roles)
- [Running the project locally](#running-the-project-locally)
- [Administrator account](#administrator-account)
- [Project structure](#project-structure)
- [Data storage](#data-storage)
- [Architecture](#architecture)
- [Security](#security)
- [Roadmap](#roadmap)

---

## Assignment

The goal is a website for a language school with:

- public pages describing the school and its programs (technical, economics, humanitarian, medical and art);
- user registration with an avatar, sign-in and sign-out;
- a profile where a signed-in user can change their login and password;
- an application form for a program, available to signed-in users;
- an administration page where an administrator sees all users, grants or revokes the administrator role and deletes users.

## User roles

| Role | What they can do |
|---|---|
| **Guest** | Browse public pages, register, sign in. |
| **User** | Everything a guest can, plus: change own login and password, apply for a program, sign out. |
| **Administrator** | Everything a user can, plus: open the **Users** page, see all users with their roles, make another user an administrator or remove the role, delete users. An administrator cannot change their own role or delete themselves, so the site always keeps at least one administrator. |

The role is stored in each user's record (`"role": "user"` or `"role": "admin"`) and is read from the file on every request, so a role change takes effect immediately, without signing in again.

## Running the project locally

Requirements: **PHP 8.0+** (no extensions beyond the default ones are needed).

```bash
git clone https://github.com/KekichSergich/BohemiaLang.git
cd BohemiaLang
php -S localhost:8000
```

Then open <http://localhost:8000/pages/index.php>.

The folder `data/uploads/` must be writable by PHP — uploaded avatars are saved there.

## Administrator account

> **TODO:** create the first administrator in `data/users.json` before submission and write the credentials here.

Login: `…`  
Password: `…`

A new account always gets the `user` role. To create an administrator manually, register a user and change their `"role"` to `"admin"` in `data/users.json`; after that the administrator can promote other users from the **Users** page.

## Project structure

```
BohemiaLang/
├── pages/                     pages shown to the visitor
│   ├── index.php              home page
│   ├── programs.php           list of programs
│   ├── cvut_program.php       program detail + application form
│   ├── sign_in.php            sign-in form
│   ├── sign_up.php            registration form
│   ├── users.php              user management (administrators only)
│   └── working.html           placeholder for pages under construction
├── php/                       form handlers and shared code
│   ├── auth.php               session, users storage and role checks (shared module)
│   ├── registration.php       creates a new user
│   ├── sign_in_process.php    signs a user in
│   ├── logout.php             signs a user out
│   ├── edit_login.php         changes the current user's login
│   ├── edit_password.php      changes the current user's password
│   ├── change_role.php        grants / revokes the administrator role
│   ├── delete_user.php        deletes a user and their avatar
│   ├── register_program_form.php   saves an application for a program
│   ├── validation_registration.php AJAX: is this login already taken?
│   └── validation_sign_in.php      AJAX: are this login and password correct?
├── js/                        client-side validation and modal windows
├── css/                       stylesheets (incl. print styles)
├── images/                    static images
└── data/
    ├── users.json             registered users
    ├── applications.json      applications for programs
    └── uploads/               user avatars
```

## Data storage

### `data/users.json`

An array of users:

```json
[
    {
        "login": "alice",
        "password": "$2y$10$…",
        "avatar": "6b1c8df7bf9dd.jpg",
        "id": "6b1c8df7bf9dd",
        "role": "user"
    }
]
```

| Field | Description |
|---|---|
| `id` | Unique id created with `uniqid()` at registration. |
| `login` | 4–20 characters, unique. Stored exactly as the user typed it. |
| `password` | Hash created with `password_hash()`; the plain password is never stored. |
| `avatar` | File name of the avatar in `data/uploads/` (`<id>.<ext>`), or an empty string. |
| `role` | `user` or `admin`. |

### `data/applications.json`

An array of applications: `name`, `surname`, `date` (date of birth, `YYYY-MM-DD`), `phone`, `email`, `programs` and `user_id` — the id of the user who sent the application.

### Session

The session stores **only** `user_id`. The login, avatar and role are always loaded from `users.json` by this id, so the data shown on the page is never out of date.

## Architecture

All pages and handlers include **`php/auth.php`** first. It is the only place that works with the session and with `users.json`; the rest of the code uses its functions:

| Function | Purpose |
|---|---|
| `listUsers()` | Reads all users from `users.json`. |
| `saveUsers($users)` | Writes users back to the file (re-indexed, with a file lock). |
| `findUserIndex($users, $id)` | Returns the position of a user in the array, or `null`. |
| `log_in_user($id)` | Signs a user in: regenerates the session id and stores `user_id`. |
| `current_user()` | Returns the signed-in user, or `null` for a guest (also signs out a user that has been deleted). |
| `is_admin()` | `true` if the current user has the `admin` role. |
| `require_login()` | Lets only signed-in users continue; redirects guests to the sign-in page. |
| `require_admin()` | Lets only administrators continue; redirects others away. |

Every handler that changes data starts with `require_login()` or `require_admin()`, accepts only `POST` requests and finishes with a redirect (**POST → Redirect → GET**), so refreshing the page never repeats an action.

## Security

- Passwords are stored only as hashes (`password_hash` / `password_verify`).
- All user data printed into HTML is escaped with `htmlspecialchars`.
- Access to administrator pages and actions is checked on the server, not only hidden in the menu.
- The session id is regenerated on sign-in (protection against session fixation).
- `users.json` is written with an exclusive lock (`LOCK_EX`).
- Avatars are stored as files in `data/uploads/`, not inside the JSON data.

## Roadmap

- [x] Roles (guest / user / administrator), access checks, promoting users to administrators
- [ ] Store user input exactly as entered (escape only on output)
- [ ] Server-side error messages next to form fields, keep entered values after an error
- [ ] Move the shared header and footer into includes; remove unused code and images
- [ ] "My applications" page with sorting and pagination (Previous / Next)
- [ ] Resize uploaded avatars; one-time tokens in forms
- [ ] Product and developer documentation
