# Portfolio-demo deployment image for Render's free web service tier.
#
# Uses SQLite instead of MySQL so the whole app is self-contained in one
# container with no separate database service to provision or pay for.
# Free web services on Render have an EPHEMERAL filesystem -- there is no
# persistent disk on the free tier -- so the database is deliberately
# re-created from migrations + seed data on every container boot (see the
# CMD below). That means demo data resets whenever the service restarts or
# redeploys, which is a deliberate tradeoff for a public portfolio demo:
# nothing a visitor does can leave the demo in a broken or dirty state.
#
# This is NOT the setup to use if this ever needs to run as the school's
# real system with real data -- that needs a proper persistent database
# (MySQL/Postgres) and DB_CONNECTION switched accordingly.

FROM php:8.2-cli

RUN apt-get update && apt-get install -y --no-install-recommends \
        git unzip libsqlite3-dev libzip-dev \
    && docker-php-ext-install pdo pdo_sqlite zip \
    && rm -rf /var/lib/apt/lists/*

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /app
COPY . .

RUN composer install --no-dev --optimize-autoloader --no-interaction \
    && cp .env.example .env \
    && mkdir -p database \
    && touch database/database.sqlite \
    && chmod -R 775 storage bootstrap/cache database

ENV APP_ENV=production
ENV APP_DEBUG=false
ENV DB_CONNECTION=sqlite
ENV LOG_CHANNEL=stderr

EXPOSE 10000

# key:generate writes a fresh APP_KEY into .env at boot (the container's
# .env is ephemeral, so this must happen every start, not just at build
# time). migrate:fresh --seed rebuilds the SQLite file from scratch each
# boot -- see the comment above for why that's intentional here.
CMD php artisan key:generate --force \
    && php artisan migrate:fresh --seed --force \
    && php artisan config:cache \
    && php artisan serve --host=0.0.0.0 --port=${PORT:-10000}
