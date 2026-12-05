FROM postgres:15.20-alpine3.23

USER root
RUN apk update && apk upgrade --no-cache && rm -rf /var/cache/apk/*
USER postgres