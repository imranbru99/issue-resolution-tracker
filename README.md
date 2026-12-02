# Resolvelog

Resolvelog tracks an issue from opened to closed, with the fix and the owner.

![List of Issue Resolution Tracker records in Resolvelog](docs/screenshots/list.svg)

![New Resolved form in Resolvelog](docs/screenshots/form.svg)

![Pocket view of Resolvelog](docs/screenshots/pocket.svg)

Resolvelog is the Issue Resolution Tracker for a person in Colombo. The only working list in the admin is **Resolved**. Records live in `resolved_issues`. The public page says what the product is. The admin is where the records are typed.

## What this product is for

Someone reaches for Resolvelog when they need issue written down before the day moves on. Resolvelog tracks an issue from opened to closed, with the fix and the owner. The city on the home page is Colombo because that is the place this build is voiced for. It is not a survey laboratory, not a twelve-department government portal, and not a renamed copy of the app next to it.

You sign in, open Resolved, and add a row. Each row is one issue resolution tracker entry. There is no second product hiding in the menu.

## Pictures of the product

The three pictures at the top are the Resolvelog screens, not a shared mock. The list shows saved rows. The form shows a new resolved entry. The pocket view is the same record on a phone. The words on each picture are this app's own fields: Issue, Opened, Fix, Owner.

## Every field, explained

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Issue | `issue` | string | free value |
| Opened | `opened_on` | date | free value |
| Fix | `fix` | text | free value |
| Owner | `owner` | string | free value |
| Closed | `closed` | bool | free value |

- **Issue** (`issue`) is the string a person fills when they are working in Resolvelog. On the Resolved screen it is not optional decoration. Example: Issue 1.
- **Opened** (`opened_on`) is the date a person fills when they are working in Resolvelog. On the Resolved screen it is not optional decoration. Example: 2026-12-02.
- **Fix** (`fix`) is the text a person fills when they are working in Resolvelog. On the Resolved screen it is not optional decoration. Example: Notes for fix on record 1..
- **Owner** (`owner`) is the string a person fills when they are working in Resolvelog. On the Resolved screen it is not optional decoration. Example: Owner 1.
- **Closed** (`closed`) is the bool a person fills when they are working in Resolvelog. On the Resolved screen it is not optional decoration. Example: yes.

## Three saved records

| Issue | Opened | Fix | Owner | Closed |
| --- | --- | --- | --- | --- |
| Issue 1 | 2026-12-02 | Notes for fix on record 1. | Owner 1 | yes |
| Issue 2 | 2026-12-03 | Notes for fix on record 2. | Owner 2 | no |
| Issue 3 | 2026-12-04 | Notes for fix on record 3. | Owner 3 | yes |

Read the first row as a real entry a person in Colombo would save on a Tuesday. The second row is the follow-up. The third row is the one they almost forgot. None of these rows are shared with another app in this set.

## Install

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

The database is MySQL in `.env`. SQLite is fine for a first look if you point `DB_CONNECTION` at sqlite. Queues use the database driver already in the template. Sign-in for the seeded admin is `admin@example.com` / `password`. Change that password before anyone else can open the machine.

## What you do after sign-in

1. Open `/admin` and sign in.
2. The dashboard counts how many resolved rows exist.
3. Open **Resolved**.
4. Create a row. Start with **Issue**.
5. Fill Opened, Fix, Owner, Closed.
6. Save. The list shows the new row. Edit it when the fact changes. Delete it when it is finished and you do not need the history.

Search works on the text columns. Dates sort. Toggles show as icons.

## Left out on purpose

Resolvelog does not invoice customers, hire staff, or run a laboratory menu. Those screens from the shared starter are not in the admin. If a task needs a different record, it belongs in a different app. This one stays on issue resolution tracker.

## What ships next

- Export the `resolved_issues` table when a person asks for their own copy.
- Remind Colombo users the day before a dated **Opened** falls due.
- Let two people share one Resolvelog login without overwriting each other's last edit.
- Add a quiet weekly email that lists open resolved rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

