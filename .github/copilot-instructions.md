# Project Guidelines

## Build and Test

- Prerequisites: Node.js/npm and XAMPP with Apache, MySQL/MariaDB, and PHP.
- Install frontend dependencies: `npm install`
- Start the Vue development server: `npm run serve`
- Create a production build: `npm run build`
- The repository has no test runner or lint script, and no configured single-test command.
- Run the app at the XAMPP project path, usually `http://localhost/final_68703256/`; import `php_api/final_db.schema.sql` into MySQL database `final_db` before exercising API-backed pages. This schema-only file contains no user records.
- Database connection settings are local to `php_api/condb.php` (`localhost`, `root`, empty password, `final_db`).

## Architecture

- This is a Vue 3 + Vue Router 4 + Vuex 4 application created with Vue CLI.
- `src/main.js` mounts `App.vue` and registers the router, store, and Bootstrap. Bootstrap CSS and JS are both available globally.
- `src/router/index.js` owns page routes and lazy-loads views. `/pro` and `/ey` require `adminLogin === "true"` in `localStorage`; unauthenticated access redirects to `/ln`.
- `src/views/` contains page-level components. `src/components/` contains the shared navbar and footer; `App.vue` renders them around `<router-view>`.
- `php_api/` is a separate PHP JSON API. It uses PDO in `condb.php`, and endpoints are plain PHP files reached under `/final_68703256/php_api/`.
- `php_api/final_db.schema.sql` defines the MariaDB tables for `employees` and `products` without seed data. Local database dumps and uploaded files are excluded from Git.

## API and Data Conventions

- Call PHP endpoints with the browser `fetch` API. Preserve the existing response shape of each endpoint:
  - `login.php` and `employees.php` return success-oriented JSON objects or arrays.
  - `Products.php` GET returns `{ "success": true, "data": [...] }`; mutations use `action` plus `FormData`.
- Product mutations in `Products.php` use POST fields `action=add|update|delete`; uploads use the `image` file field and are stored in `php_api/uploads/`.
- New API endpoints must include `php_api/condb.php` for CORS headers and the shared PDO connection.
- Use PDO prepared statements for SQL and JSON responses with `JSON_UNESCAPED_UNICODE` where Thai text is relevant.
- The frontend currently mixes fixed `http://localhost/...` URLs with hostname-derived URLs. Preserve the existing XAMPP base path unless changing API URL handling across the whole app.

## Frontend Conventions

- Existing pages use both Options API and Composition API: `login.vue`, `employees.vue`, and `add.vue` use Options-style state/methods, while `Products.vue` and `ShopView.vue` use `setup()` plus `ref`.
- Keep route names and paths consistent with `src/router/index.js` (`shop`, `login`, `employee`, `Products`).
- Authentication is client-side for this project: login writes `adminLogin` and `user` to `localStorage`, logout removes them, and route guards read `adminLogin`. Do not imply that these guards provide server-side authorization.
- Bootstrap modals and components use `window.bootstrap`; modal elements can be created or reused with `new window.bootstrap.Modal(modalEl)`.
- Product image URLs point to `php_api/uploads/<filename>` and should URL-encode dynamic filenames.

## Known Codebase Inconsistencies

- `src/views/employees.vue` and `src/views/add.vue` target different employee-add implementations: the route does not currently register `add.vue`, and `/AE` is not a declared router path. Before adding an employee workflow, reconcile routing and the `employees` table schema.
- `php_api/add.php` currently uses table/field names (`employee`, `firstName`, `lastName`) that do not match `employees` (`first_name`, `last_name`) and should not be reused as-is.
- Employee deletion is handled by `php_api/employees.php`; product CRUD remains in `php_api/Products.php`.
