#!/bin/sh
set -eu

# Write the ALB→Apache TLS cert and key, injected as ECS task secrets, to disk
umask 077
printf '%s\n' "$APACHE_CERT" > /usr/local/apache2/tls/server.crt
printf '%s\n' "$APACHE_KEY" > /usr/local/apache2/tls/server.key
unset APACHE_CERT APACHE_KEY

exec "$@"
