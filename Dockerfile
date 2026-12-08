
FROM php:8.2-apache

RUN apt-get update && apt-get install -y \
    python3 python3-pip nodejs npm \
    && docker-php-ext-install mysqli \
    && rm -rf /var/lib/apt/lists/*

WORKDIR /var/www/html

COPY . .

RUN pip3 install --break-system-packages -r rail_madad/ai_service/requirements.txt

RUN cd rail_madad/backend && npm install
RUN a2enmod proxy proxy_http
RUN a2dissite 000-default
COPY apache-render.conf /etc/apache2/sites-available/rail-madad.conf
RUN a2ensite rail-madad

COPY start.sh /start.sh
RUN chmod +x /start.sh

RUN mkdir -p /var/www/html/uploads
RUN chmod -R 755 /var/www/html

EXPOSE 10000

CMD ["/start.sh"]
