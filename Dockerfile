FROM ubuntu:24.04

ENV DEBIAN_FRONTEND=noninteractive
ENV TZ=Asia/Tokyo

# 必要なパッケージをインストール
RUN apt update && apt install -y \
    apache2 \
    php \
    libapache2-mod-php \
    php-mysql \
    php-curl \
    php-gd \
    php-mbstring \
    php-xml \
    php-zip \
    wget \
    openssl \
    && apt clean

# Apacheモジュール有効化
RUN a2enmod rewrite ssl

# Apache設定ファイルをコピー
COPY apache/000-default.conf /etc/apache2/sites-available/000-default.conf
COPY apache/default-ssl.conf /etc/apache2/sites-available/default-ssl.conf
COPY apache/apache2.conf.append /tmp/apache2.conf.append

# Apache設定を追記
RUN cat /tmp/apache2.conf.append >> /etc/apache2/apache2.conf

# SSLサイトを有効化
RUN a2ensite default-ssl

# SSL証明書を生成
RUN mkdir -p /etc/apache2/ssl && \
    openssl req -x509 -nodes -days 365 -newkey rsa:2048 \
    -keyout /etc/apache2/ssl/server.key \
    -out /etc/apache2/ssl/server.crt \
    -subj "/C=JP/ST=Tokyo/L=Tokyo/O=Test/CN=localhost"

# 子テーマとプラグインをコピー
COPY twentytwentyfour-child /var/www/html/wordpress/wp-content/themes/twentytwentyfour-child
COPY my-custom-plugin /var/www/html/wordpress/wp-content/plugins/my-custom-plugin

# パーミッション設定
RUN chown -R www-data:www-data /var/www/html/wordpress/wp-content/themes/twentytwentyfour-child && \
    chown -R www-data:www-data /var/www/html/wordpress/wp-content/plugins/my-custom-plugin

CMD ["apache2ctl", "-D", "FOREGROUND"]
