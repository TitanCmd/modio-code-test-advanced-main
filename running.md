# Running the project

## First-time setup (after cloning)

1. Copy environment file and install dependencies:
   ```bash
   cp .env.example .env
   composer install
   ```

2. Start the containers and run migrations:
   ```bash
   ./vendor/bin/sail up -d --build
   ./vendor/bin/sail artisan key:generate
   ./vendor/bin/sail artisan migrate:fresh --seed # also creates a test user and prints an API token use this for API calls
   ```

## Running tests

Tests run inside Sail and use the `testing` database. Ensure Sail is up first.

```bash
./vendor/bin/sail up -d
./vendor/bin/sail artisan test
```

## Application lifecycle

- **Start:** `./vendor/bin/sail up -d`
- **Stop:** `./vendor/bin/sail down`

API is available at `http://localhost` (port 80 by default; override with `APP_PORT` in `.env` if needed).

## Bruno API client

The repo includes a Bruno collection (`.bruno/`) for exploring the API.

### Setup

1. Install [Bruno](https://www.usebruno.com/) (desktop app or CLI).

2. Open the collection:
   - In Bruno: **File → Open Collection** and select the project folder (.bruno)

3. Configure the environment:
   - Edit `.bruno/environments/mod.io - dev.bru`
   - Set `url` to your base URL (e.g. `http://localhost` if using Sail on port 80)
   - Update `token` after logging in — either:
     - Run the **login** request with `test@example.com` / `testpassword` and copy the token from the response into the `token` var, or
     - Use the token printed when you ran `db:seed`

4. Use the collection:
   - **health** — No auth; verifies API is up
   - **login** — Returns a Bearer token (can update env `token` with it)
   - **games/** — CRUD for games
   - **games/{gameId}/mods/** — CRUD for mods

   Update `gameId` and `modId` in the environment as needed when testing specific resources.
