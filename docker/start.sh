#!/bin/sh
set -e

# PHP works only with the prefork module
rm -f /etc/apache2/mods-enabled/mpm_event.* /etc/apache2/mods-enabled/mpm_worker.*
a2enmod -q mpm_prefork

# The hosting platform chooses the port
echo "Listen ${PORT:-80}" > /etc/apache2/ports.conf

php backend/setup/init-db.php

exec apache2-foreground