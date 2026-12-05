# [YMCA-UPGRADE] 2026-12-06 P2 A10 신규: 로컬 웹 서버 (PHP 8.4.27 + Apache 2.4)
# 그누보드 5.6 필요 확장: mysqli, gd(jpeg·freetype·webp), mbstring·curl·openssl(기본 포함), zip, exif
FROM php:8.4.27-apache

RUN apt-get update \
 && apt-get install -y --no-install-recommends libjpeg62-turbo-dev libpng-dev libfreetype6-dev libwebp-dev libzip-dev \
 && docker-php-ext-configure gd --with-jpeg --with-freetype --with-webp \
 && docker-php-ext-install -j"$(nproc)" mysqli gd zip exif \
 && rm -rf /var/lib/apt/lists/*

# Apache: .htaccess 허용, 운영과 같은 Order/Allow(2.2 방식) 지원 모듈 사용
RUN a2enmod rewrite headers access_compat \
 && sed -ri 's#AllowOverride None#AllowOverride All#g' /etc/apache2/apache2.conf

COPY php.ini /usr/local/etc/php/conf.d/zz-ymca.ini

RUN mkdir -p /var/log/php && chown www-data:www-data /var/log/php
