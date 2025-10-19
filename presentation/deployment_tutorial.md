---
marp: true
paginate: true
---

# Deployment Tutorial – NGINX + PHP + MySQL
Project 1 – Library API - Alex Pham

---

## Goal
Deploy the Library API locally using:
- NGINX (port 8081)
- PHP-FPM
- MySQL database

---

## Environment
- macOS with Homebrew
- PHP 8.x
- MySQL 9.4
- NGINX 1.29

---

## Database Setup
```bash
brew services start mysql
mysql -u root -h 127.0.0.1 -e "CREATE DATABASE project1 CHARACTER SET utf8mb4"
mysql -u root -h 127.0.0.1 project1 < code/schema.sql
```

Tables being created: users, books, borrows

---

## Screenshot: Database Created

![width:900px](../screenshots/mysql_setup.png)

---

## Environment Variables
```bash
export DB_HOST=127.0.0.1
export DB_NAME=project1
export DB_USER=root
export DB_PASS=
export JWT_SECRET=change-me-please
```

---

## PHP Development Server Test
```bash
php -S 127.0.0.1:8080 -t code/public
```

Visit → http://127.0.0.1:8080/test.html

Check that Login + List Books works.

---

## Screenshot: PHP Server Running

![width:900px](../screenshots/php_server.png)

---

## NGINX Configuration

File: `nginx.conf`
```nginx
server {
    listen 8081;
    root /Users/alexpham/Downloads/Project1_Submission_AlexPham/code/public;
    index index.php index.html;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location ~ \.php$ {
        include /opt/homebrew/etc/nginx/fastcgi_params;
        fastcgi_pass 127.0.0.1:9000;
        fastcgi_index index.php;
        fastcgi_param SCRIPT_FILENAME $document_root$fastcgi_script_name;
    }
}
```

---

## Screenshot: NGINX Config Validated

![width:900px](../screenshots/nginx_ok.png)

---

## Start NGINX and PHP-FPM
```bash
brew services start php
sudo nginx -t -c "$(pwd)/nginx.conf"
sudo nginx -c "$(pwd)/nginx.conf"
```

Make sure there are no syntax errors and it is listening on port 8081.

---

## Screenshot: NGINX Running

![width:900px](../screenshots/nginx_running.png)

---

## Testing Deployed API
Open:
```
http://127.0.0.1:8081/test.html
```

Test:
- Login is successful
- Add books are successful
- List books without errors

---

## Terminal Verification
```bash
curl -i http://127.0.0.1:8081/ping.txt
curl -i -X POST http://127.0.0.1:8081/auth/login \
  -H "Content-Type: application/json" \
  -d '{"email":"phama2@mymail.nku.edu","password":"Library123!"}'
```

Expected output: HTTP 200 OK and JSON response.

---

## Screenshot: API Responding via NGINX

![width:900px](../screenshots/nginx_curl.png)

---

## Logs

NGINX writes to:
- `/opt/homebrew/var/log/nginx/project1_access.log`
- `/opt/homebrew/var/log/nginx/project1_error.log`

Check errors here if gateway fails.

---

## Deployment Summary
1. MySQL database loaded  
2. PHP & NGINX connected  
3. API works on http://127.0.0.1:8081  
4. Screenshots captured for verification

---

## References & Resources

1. **Class Materials:**  
   *ASE 230 – Server-Side Programming*, Modules 1 – 3, and the class GitHub repo.

2. **NGINX Official Documentation:**  
   https://nginx.org/en/docs/

3. **PHP-FPM Configuration on macOS (Homebrew):**  
   https://formulae.brew.sh/formula/php

4. **Homebrew Services Guide:**  
   https://docs.brew.sh/Manpage#services-subcommand

5. **MySQL Workbench & Command-Line Reference:**  
   https://dev.mysql.com/doc/workbench/en/

---

## References & Resources (cont.)

6. **YouTube – Full NGINX Tutorial: Demo Project with Node.js & Docker (TechWorld with Nana):**  
   https://www.youtube.com/watch?v=7VAI73roXaY

7. **YouTube – NGINX Crash Course: Web Server, Reverse Proxy & Load Balancer (NeuralNine):**  
   https://www.youtube.com/watch?v=JKxlsvZXG7c

8. **YouTube – NGINX Linux Server: Common Configurations (Akamai Developer):**  
   https://www.youtube.com/watch?v=Za1-v4Zkq5M

9. **YouTube – NGINX Proxy Manager: Installation & Configuration (Christian Lempa):**  
   https://www.youtube.com/watch?v=R7T5GQh3QfU

---

# End of Deployment Tutorial
