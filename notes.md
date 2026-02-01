# Notes

## Decisions

- **composer update** to get latest versions of packages instead of downgrading php version — opted to bring dependencies up to date for security and maintainability. For production would consider rolling single-package updates unless a security advisory; larger blast radius needs more testing.
- **sail install** for compose file instead of rolling custom containers — easier to onboard other machines with identical setup.

## Production-readiness callouts (future work)

### Security & config
- `APP_DEBUG=false` in `.env`
- `sail artisan optimize` (config, route, view caching)
- Rate limiting on auth/login and API routes (throttle middleware)

### Database
- Cascade on user deletion — not in readme; consider: deleting users who uploaded questionable mods would remove all their games/mods. Soft deletes may be preferable to retain audit trail.
- Soft deletes for Game/Mod — requirements not outlined but worth considering
- Review indexes — add where query patterns warrant (e.g. `user_id`, `game_id`, `created_at`)
- Named indexes for clarity in migrations

### Code quality
- Add PHPDoc where behaviour isn’t inferrable from clean code
- Run `./vendor/bin/sail bin pint --dirty` before commits; add to CI pipeline
- Pint config: clarify `preset` (psr12 vs laravel) — currently may reformat test casing; set explicit preset and run as part of CI