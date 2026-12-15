# Organizador de Links

Save web links and organize them by category.

## Run locally

Use PHP 8.4+ with PDO SQLite. Run `php -S 127.0.0.1:8000 -t public public/index.php`. POST email and password (10–72 bytes) as JSON to /register then /login. Send the returned bearer token in Authorization.

GET or POST /links with fields title url category. Filter with ?q=. Append /ID to GET, PUT or DELETE one record. This is a standalone PHP API without a web framework or UI.

## Project structure

The Bookmark value object validates input. Collection scopes every operation to the logged-in owner. The Records port separates application code from SQLite. Only public/ should be served.

## Verification

Exercise registration, login and the documented collection routes with an isolated local database.
