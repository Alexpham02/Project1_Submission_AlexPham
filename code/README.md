# code/ – implementation notes

## endpoints 10 in total
Public:
- POST /auth/login
- POST /auth/refresh 

Secured (Bearer):
- GET /me
- GET /books
- POST /books
- GET /books/{id}
- PUT /books/{id}
- DELETE /books/{id}
- GET /books/search?q=...
- GET /books/borrowed

## Tests
- test.html      → HTML/JS tester
- test_curl.sh   → cURL smoke tests
