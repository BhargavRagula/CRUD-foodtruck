#!/bin/bash
# Start Apache with dynamic port support for Render

# Default to port 8080 if PORT is not set
PORT=${PORT:-8080}

# Update Apache configuration to use the PORT variable
sed -i "s/Listen 8080/Listen $PORT/" /etc/apache2/ports.conf

# Start Apache in foreground
apache2ctl -D FOREGROUND
