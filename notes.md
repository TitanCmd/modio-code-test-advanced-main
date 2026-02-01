# Notes

actions taken:

- composer install showed packages needing a specific php version
- I opted to instead run composer update to get the latest versions of the packages
- noticed sail in the dependencies and used it to run the application in a container instead of rolling my own
- ran sail install for a compose file
- run the containers and what is needed, added steps to running.md

decisions:

- composer update to get latest versions of packages instead of downgrading my php version
  - opted to update to bring the dependencies up to date with latest security patches and improvements for long term maintainability as part of my work. This would have further considerations if a production app such as deployment and if changes where necessary through further testing and with a larger blast radius would consider rolling single package updates to updated versions unless a security advisory was identified.
- sail install for a compose file instead of running my own containers. This makes it easier to get another machine up to speed with the same setup.

notes:

- cascade on user being removed is questionable.
- look into further indexes
- look into soft deletes
- named indexes
- add documentation to the codebase
- Use of throwaway import use `\App\xxx\User` when I may use it multiple times in a file, style convention shows I should `use \App\xxx\User` at the top of a file to import to that scope, then I can reuse and if needed to swap out at a future date is in a single spot

todo before production:
- `APP_DEBUG=false` in `.env`
- `sail artisan optimize`
- `./vendor/bin/pint --test` for formatting
- likely resolve `/up` or `/health` not working


check:

- why are we on psr4 instead of laravel or 12, its making running pint format all the test casings future refactor could set explicit and have it run as part of ci pipeline.
- should the migration table data types be more locked down for production? eg should string use default length, or should we be more strict?
- get health endpoint working
