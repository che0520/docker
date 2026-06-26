FROM php:8.0-apache
RUN apt-get update && apt-get upgrade -y && \
	rm -rf /var/lib/apt/lists/*
RUN docker-php-ext-install mysqli && docker-php-ext-enable mysqli
