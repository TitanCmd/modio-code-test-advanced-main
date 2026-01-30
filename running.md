# Running the project

first time setup:

1. cp .env.example .env
2. composer install
3. ./vendor/bin/sail up -d --build
4. ./vendor/bin/sail artisan key:generate
5. ./vendor/bin/sail artisan migrate
   - If you want to seed for testing: ./vendor/bin/sail artisan migrate --seed
6. (optional - tests): ./vendor/bin/sail artisan test
7. (optional - frontend): ./vendor/bin/sail npm install && ./vendor/bin/sail npm run build

running the application:

- Start: ./vendor/bin/sail up -d
- Stop: ./vendor/bin/sail down
