# Datu Emir C. Bahjin III — Burgundy Editorial QA & BSCS Portfolio (ADS 123)

A framework-free **HTML + CSS + Vanilla JS + PHP + MySQL** editorial-style portfolio with burgundy accents in both Light and Dark themes, a native contact dialog modal, normalized relational MySQL schema, and an authenticated Admin CMS.

## Database Architecture (ADS 123 Highlights)
- **Normalized Schema (`database/schema.sql`):**
  - `admin_users` — salted bcrypt credentials (`password_hash` / `password_verify`)
  - `profile` — single-row profile, contact, and social configuration
  - `skill_categories` & `skills` — `1:N` relationship enforced by `FOREIGN KEY (category_id) REFERENCES skill_categories(id)` with composite unique constraints and indexes
  - `projects` — project deployments with `published`/`draft` status and ordering index
  - `experiences` — education, Software Engineering coursework experience, and certifications
  - `messages` — contact form inbox with `is_read` tracking
- **SQL Views:** `v_skills_with_categories` and `v_portfolio_stats`
- **Prepared Statements & Stateless Signed Auth:** All dynamic API queries use `mysqli` prepared statements, and CMS auth uses HMAC-SHA256 signed `HttpOnly` cookies so login works on both local XAMPP and serverless Vercel PHP.

---

## Option 1: Local Setup (XAMPP)
1. Copy `emir-qa-portfolio` into your XAMPP `htdocs/` directory (e.g. `C:\xampp\htdocs\emir-qa-portfolio`).
2. Start **Apache** and **MySQL** in XAMPP Control Panel.
3. Open `http://localhost/phpmyadmin` and import `database/schema.sql`.
4. Open `http://localhost/emir-qa-portfolio/` in your browser.
5. Open `http://localhost/emir-qa-portfolio/admin.php` for Admin CMS (default first-run login: **`admin`** / **`emir1234`** — change immediately under **Security**).

---

## Option 2: Hosting on Vercel (Pure PHP + Cloud MySQL)
Vercel runs PHP via `vercel-php` (`vercel.json` is already configured), and connects to an external MySQL database (since Vercel itself does not host MySQL).

### Step A — Create a Free Cloud MySQL Database
Use any free MySQL/MariaDB cloud provider such as **Aiven for MySQL (Free Tier)**, **TiDB Cloud Serverless**, or **Filess.io**:
1. Create a MySQL database instance and note its **Host**, **Port**, **Database Name** (or create `portfolio_db`), **Username**, and **Password**.
2. Import `database/schema.sql` into that cloud MySQL database (note: if your cloud provider gives you a specific pre-created database name like `defaultdb`, remove or change `CREATE DATABASE / USE portfolio_db;` at the top of `database/schema.sql` to match your database name).

### Step B — Deploy to Vercel
1. Push the `emir-qa-portfolio` folder to a **GitHub** repository.
2. Go to [vercel.com](https://vercel.com), click **Add New → Project**, and import your GitHub repository (leave **Framework Preset** as **Other**).
3. Under **Environment Variables**, add:
   - `DB_HOST` = your cloud MySQL host
   - `DB_PORT` = your cloud MySQL port (e.g. `3306` or provider port)
   - `DB_NAME` = your database name (e.g. `portfolio_db` or `defaultdb`)
   - `DB_USER` = your MySQL username
   - `DB_PASS` = your MySQL password
   - `DB_SSL` = `true` (if your cloud MySQL requires TLS/SSL, such as Aiven or TiDB Cloud)
   - `APP_SECRET` = any long random secret string (used to sign Admin CMS auth cookies)
4. Click **Deploy**. Your site will be live at `https://your-project.vercel.app/` and Admin CMS at `https://your-project.vercel.app/admin`!
