FROM forge-registry.iut-larochelle.fr/nginx/nginx-1.23.3@sha256:b3eb4dd6c55e845e65442cb781ef71355132cc517772190175b5e5160d3e99e7

# Copy nginx config
COPY ./build/nginx/conf/default.conf /etc/nginx/conf.d/default.conf

# Create de app directory
RUN mkdir /app
