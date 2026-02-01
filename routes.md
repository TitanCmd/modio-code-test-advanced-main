# Public routes (no auth)

### Health check

curl -s -X GET "localhost/api/health"

### Login (returns token; use it for auth routes below)

curl -s -X POST "localhost/api/login" \
 -H "Accept: application/json" \
 -H "Content-Type: application/json" \
 -d '{"email":"<your@email.com>","password":"password","device_name":"curl"}'

### List games

curl -s -X GET "localhost/api/games"

## Get single game (use a real game id, e.g. 1)

curl -s -X GET "localhost/api/games/1"

### List mods for a game

curl -s -X GET "localhost/api/games/1/mods"

### Get single mod (game id and mod id must match)

curl -s -X GET "localhost/api/games/1/mods/1"

## Auth routes (Bearer token required)

First get a token with the login command above, then set it:

TOKEN="your-token-from-login"

### Current user

curl -s -X GET "localhost/api/user" \
 -H "Authorization: Bearer $TOKEN" \
 -H "Accept: application/json"

### Create game

curl -s -X POST "localhost/api/games" \
 -H "Authorization: Bearer $TOKEN" \
 -H "Accept: application/json" \
 -H "Content-Type: application/json" \
 -d '{"name":"My Game"}'

### Update game

curl -s -X PUT "localhost/api/games/1" \
 -H "Authorization: Bearer $TOKEN" \
 -H "Accept: application/json" \
 -H "Content-Type: application/json" \
 -d '{"name":"Updated Game Name"}'

### Delete game

curl -s -X DELETE "localhost/api/games/1" \
 -H "Authorization: Bearer $TOKEN" \
 -H "Accept: application/json"

### Create mod (under game 1)

curl -s -X POST "localhost/api/games/1/mods" \
 -H "Authorization: Bearer $TOKEN" \
 -H "Accept: application/json" \
 -H "Content-Type: application/json" \
 -d '{"name":"My Mod"}'

### Update mod

curl -s -X PUT "localhost/api/games/1/mods/1" \
 -H "Authorization: Bearer $TOKEN" \
 -H "Accept: application/json" \
 -H "Content-Type: application/json" \
 -d '{"name":"Updated Mod Name"}'

### Delete mod

curl -s -X DELETE "localhost/api/games/1/mods/1" \
 -H "Authorization: Bearer $TOKEN" \
 -H "Accept: application/json"
