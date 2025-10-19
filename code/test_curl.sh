#!/usr/bin/env bash
set -euo pipefail # stops script for errors
# API address using port 8080
API=${API:-http://127.0.0.1:8080}

echo "== Login =="
# Sends log in info to API
TOKENS=$(curl -s -X POST "$API/auth/login" -H "Content-Type: application/json"   -d '{"email":"phama2@mymail.nku.edu","password":"Library123!"}')
# prints the login response with acess and login tokens
echo "$TOKENS"
#access and refresh tokens from the JSON response
ACCESS=$(echo "$TOKENS"  | php -r '$x=json_decode(stream_get_contents(STDIN),true); echo $x["access_token"];')
REFRESH=$(echo "$TOKENS" | php -r '$x=json_decode(stream_get_contents(STDIN),true); echo $x["refresh_token"];')
# refresh toke
echo "== Refresh =="
# uses the refresh token to get a new access token
curl -s -X POST "$API/auth/refresh" -H "Authorization: Bearer $REFRESH"
# users info
echo "== /me =="
# makes sure login in using access token
curl -s "$API/me" -H "Authorization: Bearer $ACCESS"
#list of books
echo "== Books: list =="
#shows the books in database
curl -s "$API/books" -H "Authorization: Bearer $ACCESS"
