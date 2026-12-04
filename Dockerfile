FROM node:24-alpine AS assets
WORKDIR /app
COPY package.json package-lock.json ./
RUN npm ci
COPY . .
RUN npm run build

FROM webdevops/php-nginx:8.4-alpine
ENV WEB_DOCUMENT_ROOT=/app/public
WORKDIR /app
COPY . .
COPY --from=assets /app/public/build ./public/build
RUN composer install --no-dev --optimize-autoloader --no-interaction && chown -R application:application storage bootstrap/cache