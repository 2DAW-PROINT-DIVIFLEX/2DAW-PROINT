
FROM ubuntu:24.04

ARG DEBIAN_FRONTEND=noninteractive

ENV TZ=Europe/Madrid

# Instalar dependencias básicas y configurar la zona horaria
RUN apt-get update && \
    apt-get install -y --no-install-recommends \
        tzdata \
        ca-certificates \
        curl \
        unzip \
        zip \
        git && \
    ln -snf /usr/share/zoneinfo/$TZ /etc/localtime && \
    echo $TZ > /etc/timezone

# Añadir el repositorio de PHP de Sury
RUN curl -fsSLo /tmp/debsuryorg-archive-keyring.deb \
        https://packages.sury.org/debsuryorg-archive-keyring.deb && \
    dpkg -i /tmp/debsuryorg-archive-keyring.deb && \
    printf "Types: deb\nURIs: https://packages.sury.org/php/\nSuites: noble\nComponents: main\nSigned-By: /usr/share/keyrings/debsuryorg-archive-keyring.gpg\n" \
        > /etc/apt/sources.list.d/php.sources && \
    apt-get update

# Instalar PHP 8.5 y sus extensiones
RUN apt-get install -y --no-install-recommends \
    apache2 \
    php8.5 \
    libapache2-mod-php8.5 \
    php8.5-cli \
    php8.5-common \
    php8.5-mysql \
    php8.5-pgsql \
    php8.5-sqlite3 \
    php8.5-gd \
    php8.5-zip \
    php8.5-bcmath \
    php8.5-mbstring \
    php8.5-xml \
    php8.5-curl \
    php8.5-intl \
    && rm -rf /var/lib/apt/lists/*

# Configurar Apache
RUN sed -i 's|/var/www/html|/var/www/html/public|g' /etc/apache2/sites-available/000-default.conf && \
    sed -i '/<Directory \/var\/www\/>/,/<\/Directory>/ s/AllowOverride None/AllowOverride All/' /etc/apache2/apache2.conf && \
    echo "ServerName localhost" > /etc/apache2/conf-available/servername.conf && \
    a2enconf servername && \
    a2enmod rewrite ssl headers

# Instalar Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html

# Configurar sitio web
COPY ./docker/sites-available/diviflex.conf /etc/apache2/sites-available/diviflex.conf

RUN a2dissite 000-default && \
    a2ensite diviflex

EXPOSE 80 443

CMD ["apachectl", "-D", "FOREGROUND"]
