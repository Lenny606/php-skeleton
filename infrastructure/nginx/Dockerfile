# syntax=docker/dockerfile:1
FROM nginx:stable-alpine

# Install minimal tools (optional)
RUN apk add --no-cache bash

# Nginx config
COPY infrastructure/nginx/conf.d/app.conf /etc/nginx/conf.d/default.conf

WORKDIR /var/www/html

EXPOSE 80

HEALTHCHECK CMD wget -qO- http://localhost/ || exit 1
