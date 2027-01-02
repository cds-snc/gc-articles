FROM httpd:2.4.72-alpine@sha256:c9b60c287935f552424a811c12636cb4a4fb909911137a7547a7b6a3a47aa2df

WORKDIR /usr/src/wordpress

RUN apk update \
    && apk upgrade \
    && apk add libcap procps \
    && setcap 'cap_net_bind_service=+ep' /usr/local/apache2/bin/httpd \
    && chown www-data:www-data /usr/local/apache2/logs \
    && install -d -m 700 -o www-data -g www-data /usr/local/apache2/tls

# Copy config
COPY --chmod=755 ./wordpress/docker/apache/docker-entrypoint.sh /usr/local/bin/docker-entrypoint.sh
COPY ./wordpress/docker/apache/httpd.conf /usr/local/apache2/conf/httpd.conf
COPY ./wordpress/docker/apache/conf.d/php-fpm.conf /usr/local/apache2/conf.d/php-fpm.conf
COPY ./wordpress/docker/apache/conf.d/default-site-ssl.conf /usr/local/apache2/conf.d/default-site-ssl.conf

# Configure php-fpm
RUN sed -i -e 's/wordpress/127.0.0.1/g' /usr/local/apache2/conf.d/php-fpm.conf

# Configure SSL
RUN sed -i \
        -e 's/^#\(LoadModule .*mod_ssl.so\)/\1/' \
        -e 's/^#\(LoadModule .*mod_socache_shmcb.so\)/\1/' \
        /usr/local/apache2/conf/httpd.conf

USER www-data

EXPOSE 80 443

ENTRYPOINT ["docker-entrypoint.sh"]
CMD ["httpd-foreground"]
