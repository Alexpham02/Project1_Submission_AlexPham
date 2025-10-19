---
marp: true
paginate: true
---

# Project 1 – Library API - Alex Pham

Building a secure PHP + MySQL REST API for managing library books, users, and borrow records.

---

## Overview
- Stack: PHP 8+, MySQL 9.4, JWT (HS256), NGINX  
- Authenticated CRUD for books  
- JWT login / refresh system  
- Tested via curl & browser page  

---

## Database Design
Tables:
1. `users`
2. `books`
3. `borrows`

Each table uses auto-increment IDs and timestamp fields.

---

## users table
| Column | Type | Purpose |
|--------|------|----------|
| id | INT PK | unique user ID |
| email | VARCHAR | login email |
| pass_hash | VARCHAR | hashed password |
| created_at | DATETIME | account creation time |

---

### Notes
This table stores user login information securely using password hashes.

---

## books table
| Column | Type | Description |
|--------|------|-------------|
| id | INT PK | unique book ID |
| title | VARCHAR | book title |
| author | VARCHAR | author name |
| category | VARCHAR | genre |
| price | DECIMAL | book price |

---

### Example Entry
| id | title | author | category | price |
|----|--------|---------|-----------|--------|
| 1 | Harry Potter | J.K. Rowling | Fantasy | 9.99 |

---

## borrows table
Connects users → books they borrowed.  
Includes timestamps and FK constraints to maintain integrity.

---

### Foreign Keys
- `user_id` references `users(id)`  
- `book_id` references `books(id)`  

---

## Authentication Flow
1. User logs in with email + password  
2. Server verifies hash and issues access + refresh tokens  
3. Subsequent requests must include  
   `Authorization: Bearer <token>`

---

### Token Lifetime
- Access Token: 1 hour  
- Refresh Token: 14 days  

---

## Endpoints Overview
| Method | Endpoint | Purpose |
|--------|-----------|---------|
| POST | `/auth/login` | login & get tokens |
| POST | `/auth/refresh` | refresh access token |
| GET | `/books` | list books |
| POST | `/books` | add book |
| PUT | `/books/{id}` | update book |
| DELETE | `/books/{id}` | delete book |
| GET | `/books/search?title=` | search books |
| GET | `/users` | list users (admin) |

---

## POST /auth/login
**Input:**  
```json
{ "email": "phama2@mymail.nku.edu", "password": "Library123!" }
```

---

**Output:**
```json
{
  "access_token": "...",
  "refresh_token": "..."
}
```

---

## Screenshot: Login Success

![width:900px](../screenshots/login_success.png)

---

## POST /auth/refresh

Uses a valid refresh token to issue a new access token.  
Prevents users from re-logging in every hour.

---

### Example Response
```json
{ "access_token": "new_access_token" }
```

---

## GET /books

Returns a list of all books in the library.  
Requires Bearer token.  

---

### Example Response
```json
[{ "id":1, "title":"Harry Potter", "author":"J.K. Rowling" }]
```

---

## Screenshot: Books List

![width:900px](../screenshots/list_books.png)

---

## POST /books

Adds a new book.  
**Body:**
```json
{ "title":"Dune","author":"Frank Herbert","category":"Sci-Fi","price":14.99 }
```

---

### Authorization Required
This endpoint requires a valid bearer token to add a book.

---

## Screenshot: Book Added

![width:900px](../screenshots/add_book.png)

---

## PUT /books/{id}

Updates a book entry.  
Used by authorized users only.  

---

### Example
```json
{ "price": 11.99 }
```

---

## DELETE /books/{id}

Removes a book from the system (using ID).

---

### Example Request
```bash
curl -X DELETE http://127.0.0.1:8081/books/1 \
  -H "Authorization: Bearer <token>"
```

---

## GET /books/search

Query by title or author:  
```
/books/search?title=Harry
```

---

### Example Output
```json
[{ "id": 1, "title": "Harry Potter", "author": "J.K. Rowling" }]
```

---

## GET /users

Lists registered users (admin endpoint).  
Requires valid token.

---

## Testing with Browser

Open: http://127.0.0.1:8081/test.html  

- Login with demo account using the provided credentials  
- Add book  
- List books  

---

## Screenshot: Browser Test Page

![width:900px](../screenshots/browser_test.png)

---

## Testing with cURL

Run:
```bash
bash code/test_curl.sh
```

Shows all API responses in terminal.

---

## Screenshot: cURL Tests

![width:900px](../screenshots/curl_test.png)

---

## Database Presets

`schema.sql` adds demo user + 3 books:
- Harry Potter and the Sorcerer's Stone  
- To Kill a Mockingbird  
- The Great Gatsby  

---

## Example Query in MySQL
```sql
SELECT * FROM books;
```

---

## Project Structure
```
code/
 ├─ api/
 ├─ config/
 ├─ public/
 ├─ src/
 └─ test_curl.sh
```

---

## Summary

8 APIs + 2 Bearer token endpoints  
Full MySQL CRUD  
cURL + HTML tests working  
Prepared for NGINX deployment  

---

## References & Resources

1. **Class Materials:**  
   *ASE 230 – Server-Side Programming*, Modules 1–3, and the class GitHub repo.

2. **PHP Documentation (Manual):**  
   https://www.php.net/manual/en/

3. **MySQL Reference Guide:**  
   https://dev.mysql.com/doc/

4. **W3Schools – PHP & MySQL Tutorials:**  
   https://www.w3schools.com/

---

## References & Resources (cont.)

5. **JWT (JSON Web Token) Standard:**  
   https://jwt.io/introduction

6. **YouTube – PHP Course for Beginners by Dani Krossing:**  
   https://youtu.be/vohsuhwWvpw?si=-iDZTCBKEbeMGDdd

7. **YouTube – SQL Crash Course: CRUD Operations (Dave Gray):**  
   https://www.youtube.com/watch?v=HXV3zeQKqGY

8. **YouTube – Really Simple CRUD Operations with PHP and MySQL (Tony Teaches Tech):**  
   https://www.youtube.com/watch?v=3xRMUDC74Cw

---

# End of API Tutorial