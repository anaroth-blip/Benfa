#!/bin/bash

mkdir -p apache/logs apache/run

PHP_FPM=/nix/store/8xs6a2mh8vhb0r5ds4wh5nm6a59x66z6-php-with-extensions-8.2.23/bin/php-fpm
HTTPD=/nix/store/bigv3q6fiqcf6nd4zhdr8h4jkfjylwmx-apache-httpd-2.4.62/bin/httpd

$PHP_FPM --fpm-config apache/php-fpm.conf &
PHP_FPM_PID=$!

sleep 1

$HTTPD -f /home/runner/workspace/apache/httpd.conf -DFOREGROUND &
HTTPD_PID=$!

trap "kill $PHP_FPM_PID $HTTPD_PID 2>/dev/null; exit 0" SIGTERM SIGINT

wait $HTTPD_PID
