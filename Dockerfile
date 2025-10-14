ARG ALPINE_VERSION=3.22
ARG PHP_VERSION=8.4.13
ARG VIPS_VERSION=8.17.2

FROM alpine:${ALPINE_VERSION} AS vips

RUN apk add --no-cache \
	build-base meson cmake \
    glib-dev \
    zlib-dev \
    expat-dev \
    \
    gdk-pixbuf-dev \
    libimagequant-dev \
    fftw-dev \
    highway-dev \
    lcms2-dev \
    \
    libjxl-dev \
    libjpeg-turbo-dev \
    tiff-dev \
    libexif-dev \
    cgif-dev \
    libspng-dev \
    librsvg-dev \
    libwebp-dev \
    libheif-dev \
	poppler-dev \
    pango-dev

ARG VIPS_VERSION
RUN wget https://github.com/libvips/libvips/releases/download/v${VIPS_VERSION}/vips-${VIPS_VERSION}.tar.xz
RUN tar xf vips-${VIPS_VERSION}.tar.xz \
	&& cd vips-${VIPS_VERSION} \
	&& meson setup build  \
      --buildtype=release \
      -Ddeprecated=false  \
      -Dexamples=false  \
      -Dcplusplus=false  \
      -Dintrospection=disabled \
      -Dmodules=disabled \
	&& cd build \
	&& meson compile \
	&& meson install

FROM php:${PHP_VERSION}-cli-alpine${ALPINE_VERSION} AS base
COPY --from=mlocati/php-extension-installer /usr/bin/install-php-extensions /usr/local/bin/

ENV LD_LIBRARY_PATH=/usr/local/lib
RUN install-php-extensions ffi pcntl sockets inotify event igbinary memcached sysvsem

RUN apk add --no-cache memcached

RUN apk add --no-cache \
    glib \
    zlib \
    expat \
    \
    gdk-pixbuf \
    libimagequant \
    fftw \
    libhwy \
    lcms2 \
    \
    libjxl \
    libjpeg-turbo \
    tiff \
    libexif \
    cgif \
    libspng \
    librsvg \
    libwebpmux \
    libwebpdemux \
    libheif \
    poppler \
    poppler-glib \
    pango

COPY --from=vips /usr/local /usr/local

COPY .docker/docker-php-entrypoint /usr/local/bin/docker-php-entrypoint
RUN chmod +x /usr/local/bin/docker-php-entrypoint

WORKDIR /app
RUN vips --vips-config

FROM base AS base-with-composer

RUN install-php-extensions @composer

FROM base-with-composer AS dev

RUN mv "$PHP_INI_DIR/php.ini-development" "$PHP_INI_DIR/php.ini"

CMD ["php", "worker-dev/app.php", "start"]

FROM base-with-composer AS prod-builder

COPY --link ./app /app

RUN composer install --no-dev --optimize-autoloader
RUN rm -rf /app/.git* /app/composer.* /app/.rr-dev.yml

FROM base AS prod

RUN mv "$PHP_INI_DIR/php.ini-production" "$PHP_INI_DIR/php.ini"

COPY --link .docker/php/xx.ini "$PHP_INI_DIR/conf.d/"
COPY --link .docker/php/xx-prod.ini "$PHP_INI_DIR/conf.d/"

COPY --link --from=prod-builder ./app /app
COPY --link .docker/fonts /usr/share/fonts

CMD ["php", "worker/app.php", "start"]
