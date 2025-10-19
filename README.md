# project 1 – library API - Alex Pham

**Stack:** PHP 8+, MySQL, JWT (HS256), PDO, NGINX

## quickstart for local PHP dev server
```bash
mysql -u root -h 127.0.0.1 -e "CREATE DATABASE project1 CHARACTER SET utf8mb4" || true
mysql -u root -h 127.0.0.1 project1 < code/schema.sql

export DB_HOST=127.0.0.1 DB_NAME=project1 DB_USER=root DB_PASS=
export JWT_SECRET=change-me-please
php -S 127.0.0.1:8080 -t code/public

# new terminal tab:
cp code/test.html code/public/test.html
open http://127.0.0.1:8080/test.html
```

## NGINX deployment local
```bash
brew install nginx php
brew services start php
sudo nginx -s stop || true
sudo nginx -c "$(pwd)/nginx.conf"

# Then browse:
open http://127.0.0.1:8081/test.html
```
