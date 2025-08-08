## What was done

- Models and migrations: `Task`, `TaskShare`, `TaskVersion` (+ indexes)
- Validation: `TaskStoreRequest`, `TaskUpdateRequest`
- Controllers: `TaskController` (CRUD, filtering, versions), `TaskShareController` (public links), `PublicTaskController` (public view), `GoogleCalendarController` (attach/detach)
- Blade views: list, create, edit, show, versions, shares, public
- E-mail notifications: `TaskDueTomorrowNotification`
- Queues & Scheduler: `QueueDueTomorrowRemindersJob`, `SendTaskDueReminderJob`, schedule entry in `routes/console.php`
- Routes: resource for tasks, versions, shares, public link, Google Calendar actions
- Navigation: added link to the “Tasks” section
- Dependency: `spatie/laravel-google-calendar`
- Docker: `Dockerfile`, `docker-compose.yml`, `docker/nginx/default.conf`
- Docs: `README.md`, `TODO.md`, `DONE.md`

## Thoughts

- Versioning: snapshot after every change – simple and reliable, with some storage overhead.
- E-mail & scheduler: scheduled job in `routes/console.php`, worker provided by compose.
- Filtering: based on `whereIn` and date ranges; could be extended with sorting and full-text search.
- Authorization: simple owner check; can be extended with Policies.
- Google Calendar: requires credentials configured in `.env` and available in the container.
- Production: recommend caching config/routes, using secrets, and separate persistent DB.

## Next steps (optional)

- Feature/unit tests, Policies, soft deletes, sorting & search, CSV/ICS export.
- Team-sharing/permissions, token link revocation by cron.


