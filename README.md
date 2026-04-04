# Lavuety 2 — Developer Documentation

An admin starter kit built on **Laravel 10**, **Inertia.js**, **Vue 3**, and **Vuetify 4**, with sidebar navigation loaded from the database, per-permission access control (**Spatie Laravel Permission**), and app settings via **global configuration** (`global_configs` table).

![Lavuety 2 application screenshot](./frame_chrome_mac_dark.png)

## Technology stack

| Layer | Technology |
|--------|-----------|
| Backend | PHP ^8.1, Laravel 10 |
| Frontend | Vue 3, Inertia (`@inertiajs/vue3`), Vite 5 |
| UI | Vuetify 4, Material Design Icons (`@mdi/font`) |
| Auth | Laravel Breeze (Inertia + Vue) |
| RBAC | `spatie/laravel-permission` |
| Frontend routing | Ziggy (`tightenco/ziggy`) |

---

## Feature overview

### Landing (Welcome)

The home page shows the app name, tagline, and metadata from global configuration. **Login** and **Register** only appear when the routes exist; **Register** is hidden when `registration_open` (in global settings) is disabled.

### Authentication (Breeze + Inertia)

- Login, logout  
- New user registration (when registration is enabled) — default role comes from `default_role` (usually `member`)  
- Forgot password / password reset  
- Email verification  
- Password confirmation (for sensitive actions)  
- Newly registered users receive roles according to seed/configuration.

### Dashboard

Summary for users with `menu.dashboard.view`: KPIs, role distribution, recent users, and related stats (total users, menu entries, etc.).

### User profile

- Change name and email (email changes may re-trigger verification)  
- **Avatar** upload (files stored on the `public` disk; run `php artisan storage:link`)  
- **Light/dark** theme: the layout toggle sends `PATCH` to `profile.theme` and stores the preference on the user

### Menu master

Hierarchical navigation CRUD (parent may have no route; child maps to a Laravel **named route**). Each row has a `permission_name` used to filter the sidebar — users only see items they have permission for. Icons use MDI class names (e.g. `mdi-view-dashboard-outline`).

### User management

User list: profile updates, Spatie **role** assignment, and **password** changes (subject to `menu.users.manage`).

### Roles

Role CRUD and **permission** assignment (permissions follow those registered in the app / seeder).

### Global configuration

Grouped forms (app, company, system) for values such as app name, tagline, company data, **maintenance**, **registration open/closed** (`registration_open`), and **default role** for new users (`default_role`).

### Dynamic sidebar

Menu structure is built from the database, filtered by user permissions, and shared with Inertia as `navMenus` (see `HandleInertiaRequests` middleware and `NavMenuItems`).

---

## Permissions and roles (default seed)

Core permissions (defined in `Database\Seeders\LavuetySeeder`):

- Menu groups: `menu.group.dashboard`, `menu.group.management`, `menu.group.settings`  
- Features: `menu.dashboard.view`, `menu.profile.view`, `menu.menus.manage`, `menu.users.manage`, `menu.roles.manage`, `settings.global.manage`

Example roles:

| Role | Typical access |
|--------|------------|
| `super_admin` | All permissions |
| `moderator` | Dashboard, profile (no menu master, users, roles, global settings) |
| `member` | Same as moderator by default |

In the seed, **Power Member** (`power@lavuety.test`) is a `member` with extra `menu.menus.manage` so you can test menu master without being super admin.

---

## Local installation

Typical setup: **Windows** with **Laragon** or **XAMPP**. Both provide PHP and MySQL; for frontend development you also need **Node.js** (LTS recommended) and **Composer** separately if not already in your stack.

### Prerequisites

- PHP **8.1+** with common Laravel extensions: `openssl`, `pdo_mysql`, `mbstring`, `tokenizer`, `xml`, `ctype`, `json`, `fileinfo` (and `gd` if required by other packages)  
- [Composer](https://getcomposer.org/)  
- [Node.js](https://nodejs.org/) (LTS) + npm  
- MySQL or MariaDB  
- Git (optional, for cloning the repository)

### Create a database

Create an empty database, e.g. `lavuety2`, via phpMyAdmin, HeidiSQL, or the MySQL CLI. Then set `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD` in `.env`.

### General steps (Laragon or XAMPP)

1. Place the project folder where your PHP stack serves files (see Laragon/XAMPP below).  
2. From the project root:

   ```bash
   composer install
   ```

3. Copy the environment file:

   ```bash
   copy .env.example .env
   ```

   On Git Bash/Linux: `cp .env.example .env`

4. Edit **`.env`**:
   - `APP_URL` — match the URL you use (e.g. `http://lavuety2.test` for a virtual host, or `http://127.0.0.1:8000` with `php artisan serve`)
   - `DB_CONNECTION=mysql`
   - `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`

5. Generate the application key:

   ```bash
   php artisan key:generate
   ```

6. Migrate and seed:

   ```bash
   php artisan migrate
   php artisan db:seed
   ```

   `DatabaseSeeder` runs `LavuetySeeder` (permissions, roles, menu, global config, demo users).

7. Storage link for profile avatars:

   ```bash
   php artisan storage:link
   ```

8. Frontend dependencies and Vite (development):

   ```bash
   npm install
   npm run dev
   ```

   Without a running Vite process (`npm run dev`) or a built asset bundle (`npm run build`), the Inertia UI will not be complete in dev.

9. Run the backend:
   - **Option A:** `php artisan serve` then open the matching `APP_URL` (e.g. `http://127.0.0.1:8000`)  
   - **Option B:** Apache virtual host pointing to the project **`public`** folder (not the repo root)

### Laragon

- Put the project under Laragon’s `www` folder (e.g. `C:\laragon\www\lavuety2`).  
- Start **Apache** and **MySQL** from Laragon.  
- Create a **virtual host** via Laragon’s menu (or manually) so a domain like `lavuety2.test` points to `public`.  
- Ensure `php` and `composer` in your terminal come from Laragon (often via Laragon **Terminal** or a configured PATH).  
- Set `APP_URL` in `.env` to your virtual host URL.

### XAMPP

- Put the project under `C:\xampp\htdocs\lavuety2` (or equivalent).  
- Start **Apache** and **MySQL** from the XAMPP Control Panel.  
- If Apache uses port **8080** (not 80), use `http://localhost:8080/...` and set `APP_URL` accordingly (including port).  
- Optionally configure an Apache virtual host so the document root is `...\lavuety2\public`.  
- Ensure `php` on PATH points to XAMPP’s PHP when running Artisan from an external terminal.

### Windows path notes

Use consistent absolute paths; avoid problematic spaces in paths when possible. If the project lives in a folder with spaces, always run commands from the correct project root.

---

## Test accounts (after `db:seed`)

| Email | Password | Notes |
|--------|----------|------------|
| `admin@lavuety.test` | `password` | Role `super_admin` |
| `mod@lavuety.test` | `password` | Role `moderator` |
| `member@lavuety.test` | `password` | Role `member` |
| `power@lavuety.test` | `password` | Role `member` + menu master permission |

**Warning:** Change passwords and disable demo accounts in production.

---

## Walkthrough by menu

The default sidebar structure from the seed (`MenuSeeder`) groups menus as follows.

### Dashboard → Overview

1. Log in with an account that has `menu.dashboard.view`.  
2. Open the **Dashboard** group in the sidebar → **Overview**.  
3. The page shows summary statistics and your role information.

### Management → Profile

1. Open **Management** → **Profile** (`menu.profile.view`).  
2. Change name/email, upload avatar, save.  
3. Theme from the toolbar icon: changes are saved on the user via `profile.theme`.

### Management → Menu master

1. Requires `menu.menus.manage`.  
2. Add / edit / delete items. Parent may omit `route_name`; child sets `route_name` to a Laravel **route name** (Ziggy) and `permission_name` that exists in Spatie for consistent access.

### Management → User management

1. Requires `menu.users.manage`.  
2. Pick a user in the list → update profile, roles, or password via the page forms.

### Management → Roles

1. Requires `menu.roles.manage`.  
2. Create or edit roles, select permissions, save.

### Settings → Global configuration

1. Requires `settings.global.manage`.  
2. Change configuration values per group and save.  
3. **`registration_open`** controls whether registration links on the Welcome page appear. **`default_role`** controls the role assigned to new users when registration is enabled.

---

## Authentication flow (brief)

```mermaid
flowchart LR
  welcome[Welcome] --> login[Login]
  welcome --> register[Register if enabled]
  login --> dashboard[Dashboard]
  register --> verify[Email verification]
  verify --> dashboard
```

---

## License

Lavuety 2 is licensed under the MIT License. The full text is in the LICENSE file in the repository root.

The Laravel framework and other third-party libraries remain under their respective licenses (e.g. Laravel, Spatie, Vue, Vuetify).
