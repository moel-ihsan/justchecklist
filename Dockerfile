FROM php:8.2-apache

# Install mysqli extension and CA certificates (required for TiDB Cloud TLS)
RUN apt-get update \
    && apt-get install -y --no-install-recommends ca-certificates \
    && docker-php-ext-install mysqli \
    && a2enmod rewrite headers \
    && rm -rf /var/lib/apt/lists/*

WORKDIR /var/www/html

# Configure Apache vhost with AllowOverride All and protect sensitive files
RUN cat <<'EOF' > /etc/apache2/conf-available/justchecklist.conf
<Directory /var/www/html>
    Options -Indexes +FollowSymLinks
    AllowOverride All
    Require all granted
</Directory>

<FilesMatch "^(\.env|\.gitignore|\.editorconfig|composer\.(json|lock)|package(-lock)?\.json|justchecklist\.sql|Dockerfile|render\.yaml|eslint\.config\.mjs|\.prettier.*)$">
    Require all denied
</FilesMatch>
EOF
RUN a2enconf justchecklist

# Copy application source
COPY . /var/www/html/
COPY docker/entrypoint.sh /usr/local/bin/entrypoint.sh

RUN chmod +x /usr/local/bin/entrypoint.sh \
    && mkdir -p /var/www/html/application/logs /var/www/html/application/cache \
    && chown -R www-data:www-data /var/www/html/assets/profil /var/www/html/assets/foto /var/www/html/application/logs /var/www/html/application/cache

ENV CI_ENV=production
ENV PORT=8080

EXPOSE 8080

ENTRYPOINT ["/usr/local/bin/entrypoint.sh"]
