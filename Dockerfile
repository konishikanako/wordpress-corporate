# ベースイメージ（Ubuntu 24.04を使う）
FROM ubuntu:24.04

# タイムゾーンの設定（対話なしで自動設定）
ENV DEBIAN_FRONTEND=noninteractive
ENV TZ=Asia/Tokyo

# Apache・PHP・必要なモジュールをインストール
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
    && apt clean

# Apacheを起動
CMD ["apache2ctl", "-D", "FOREGROUND"]
