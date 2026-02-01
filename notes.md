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

- cascade on user being removed is questionable, they haven't added this intent in the readme as a requirement. would they want a user that uploads questionable mods to be deleteable then removing all their mods and games as behaviour of the db. even then potentially would be better to just soft delete to retain the data.
- need further indexes?
- soft deletes might be better but requirements not outlined
- named indexes
- add documentation to the codebase where not inferrable by clean code, eg some inferred functionality or complexity.
- Use of throwaway import use `\App\xxx\User` when I may use it multiple times in a file, style convention shows I should `use \App\xxx\User` at the top of a file to import to that scope, then I can reuse and if needed to swap out at a future date is in a single spot

todo before production:
- `APP_DEBUG=false` in `.env`
- `sail artisan optimize`
- `./vendor/bin/pint --test` for formatting


check:

- why are we on psr4 instead of laravel or 12, its making running pint format all the test casings future refactor could set explicit and have it run as part of ci pipeline.