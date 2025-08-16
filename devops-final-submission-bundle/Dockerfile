# Base PHP+Apache image from the requirement
FROM devopsedu/webapp

# Put your PHP app into Apache docroot
WORKDIR /var/www/html
RUN rm -rf /var/www/html/*
COPY src/ /var/www/html/

# Expose Apache port
EXPOSE 80
