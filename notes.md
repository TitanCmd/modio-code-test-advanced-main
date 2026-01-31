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
