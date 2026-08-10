# Deploying this demo for free (Render)

This app is configured to run as a self-contained Docker image using **SQLite**
instead of MySQL, specifically so it needs zero extra services (no separate
database to provision) and fits Render's free web-service tier. See the
comment block at the top of `Dockerfile` for why the data resets on every
restart -- that's intentional for a public demo, not a bug.

## Deploy steps (manual -- most reliable)

1. Go to [dashboard.render.com](https://dashboard.render.com) and sign up/sign in
   (GitHub sign-in is fastest).
2. **New + -> Web Service.**
3. Connect your GitHub account if prompted, then select the
   `Zekimmer/WebSystem-Final-Project` repo.
4. On the configuration screen:
   - **Root Directory:** `laravel-canteen` (important -- the Laravel app lives
     in a subfolder, not the repo root)
   - **Runtime:** `Docker` (Render should auto-detect the `Dockerfile` once
     the root directory is set)
   - **Instance Type:** `Free`
5. Click **Create Web Service**. The first build takes a few minutes (installing
   PHP dependencies via Composer). Watch the deploy log for `php artisan serve`
   starting -- that means it's up.
6. Render gives you a live URL like `https://websystem-canteen-demo.onrender.com`.

There's also a `render.yaml` at the repo root for Render's one-click
**Blueprint** deploy (New + -> Blueprint) if you'd rather not fill in the form
by hand -- but the manual steps above always work regardless of whether the
Blueprint file parses cleanly, so fall back to them if Blueprint gives you
any trouble.

## What to expect on the free tier

- **Spin-down:** a free Render web service goes to sleep after 15 minutes with
  no traffic. The next visitor's first request wakes it back up, which can
  take 30-60 seconds. This is normal -- if you're demoing it live to someone,
  open the link yourself a minute beforehand.
- **Data resets on every restart** (including every spin-down/wake cycle and
  every redeploy): the container re-runs migrations + seeders from scratch
  each boot. Anyone testing the demo (placing orders, etc.) will see their
  changes vanish next time the service restarts. That's by design for a demo
  you don't want to babysit -- there's no way for a visitor to leave it in a
  broken state.

## Demo login credentials (from the seeder)

| Role | Username | Password |
|---|---|---|
| Student | `308100-00001` | `Evangelista308100-00001!` |
| Student | `308100-00002` | `Lanot308100-00002!` |
| Teacher | `TCH-2025-001` | `BarrientosTCH-2025-001!` |
| Staff (canteen employee) | `EMP-001` | `HernandezEMP-001!` |
| SuperAdmin | `superadmin` | `superadmin123!` |

Feel free to display these on your portfolio project card so visitors can
actually click around and try each role, rather than just looking at
screenshots.

## If you ever need this to be the school's real system

Don't use this Docker/SQLite setup for that. Provision a real MySQL/Postgres
database (Render, PlanetScale, Railway, etc. all offer one), set
`DB_CONNECTION` to `mysql` or `pgsql` with real credentials as environment
variables, and drop the `migrate:fresh --seed` from the boot command (fresh
migrations wipe data every time, which is only fine for a demo). At that
point you'd also want persistent storage plus a proper process manager
(php-fpm + nginx) instead of `artisan serve`, which is a development server.
