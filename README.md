# Resourcedesk

Resourcedesk books a person onto a project for a week and a percent of their time.

![List of Resource Planner records in Resourcedesk](docs/screenshots/list.svg)

![New Resources form in Resourcedesk](docs/screenshots/form.svg)

![Pocket view of Resourcedesk](docs/screenshots/pocket.svg)

Resourcedesk is the Resource Planner for a person in Austin. The only working list in the admin is **Resources**. Records live in `resource_slots`. The public page says what the product is. The admin is where the records are typed.

## The job

Someone reaches for Resourcedesk when they need person written down before the day moves on. Resourcedesk books a person onto a project for a week and a percent of their time. The city on the home page is Austin because that is the place this build is voiced for. It is not a survey laboratory, not a twelve-department government portal, and not a renamed copy of the app next to it.

You sign in, open Resources, and add a row. Each row is one resource planner entry. There is no second product hiding in the menu.

## How it looks

The three pictures at the top are the Resourcedesk screens, not a shared mock. The list shows saved rows. The form shows a new resources entry. The pocket view is the same record on a phone. The words on each picture are this app's own fields: Person, Project, Week, Percent.

## The form

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Person | `person` | string | free value |
| Project | `project` | string | free value |
| Week | `week_of` | date | free value |
| Percent | `percent` | int | free value |

- **Person** (`person`) is the string a person fills when they are working in Resourcedesk. On the Resources screen it is not optional decoration. Example: Person 1.
- **Project** (`project`) is the string a person fills when they are working in Resourcedesk. On the Resources screen it is not optional decoration. Example: Project 1.
- **Week** (`week_of`) is the date a person fills when they are working in Resourcedesk. On the Resources screen it is not optional decoration. Example: 2026-12-02.
- **Percent** (`percent`) is the int a person fills when they are working in Resourcedesk. On the Resources screen it is not optional decoration. Example: 3.

## A worked week

| Person | Project | Week | Percent |
| --- | --- | --- | --- |
| Person 1 | Project 1 | 2026-12-02 | 3 |
| Person 2 | Project 2 | 2026-12-03 | 7 |
| Person 3 | Project 3 | 2026-12-04 | 11 |

Read the first row as a real entry a person in Austin would save on a Tuesday. The second row is the follow-up. The third row is the one they almost forgot. None of these rows are shared with another app in this set.

## Bring it up locally

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

The database is MySQL in `.env`. SQLite is fine for a first look if you point `DB_CONNECTION` at sqlite. Queues use the database driver already in the template. Sign-in for the seeded admin is `admin@example.com` / `password`. Change that password before anyone else can open the machine.

## The admin hour

1. Open `/admin` and sign in.
2. The dashboard counts how many resources rows exist.
3. Open **Resources**.
4. Create a row. Start with **Person**.
5. Fill Project, Week, Percent.
6. Save. The list shows the new row. Edit it when the fact changes. Delete it when it is finished and you do not need the history.

Search works on the text columns. Dates sort. Toggles show as icons.

## What you will not find

Resourcedesk does not invoice customers, hire staff, or run a laboratory menu. Those screens from the shared starter are not in the admin. If a task needs a different record, it belongs in a different app. This one stays on resource planner.

## Road ahead

- Export the `resource_slots` table when a person asks for their own copy.
- Remind Austin users the day before a dated **Project** falls due.
- Let two people share one Resourcedesk login without overwriting each other's last edit.
- Add a quiet weekly email that lists open resources rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

