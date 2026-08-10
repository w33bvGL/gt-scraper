FROM php:8.4-cli-alpine

RUN apk add --no-cache \
        git \
        unzip \
        oniguruma-dev \
        $PHPIZE_DEPS \
    && docker-php-ext-install -j"$(nproc)" mbstring \
    && apk del $PHPIZE_DEPS \
    && rm -rf /var/cache/apk/*

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

ARG USER_ID=1000
ARG GROUP_ID=1000
RUN addgroup -g "$GROUP_ID" app \
    && adduser -D -u "$USER_ID" -G app app

USER app
WORKDIR /data
