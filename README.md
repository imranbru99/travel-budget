# Trippurse

Tripurse is the money planned for one trip, split into fare, stay, and food.

![List of Travel Budget records in Trippurse](docs/screenshots/list.svg)

![New Trips form in Trippurse](docs/screenshots/form.svg)

![Pocket view of Trippurse](docs/screenshots/pocket.svg)

Trippurse is the Travel Budget for a person in Osaka. The only working list in the admin is **Trips**. Records live in `trip_budgets`. The public page says what the product is. The admin is where the records are typed.

## Who opens this

Someone reaches for Trippurse when they need trip written down before the day moves on. Tripurse is the money planned for one trip, split into fare, stay, and food. The city on the home page is Osaka because that is the place this build is voiced for. It is not a survey laboratory, not a twelve-department government portal, and not a renamed copy of the app next to it.

You sign in, open Trips, and add a row. Each row is one travel budget entry. There is no second product hiding in the menu.

## Screens

The three pictures at the top are the Trippurse screens, not a shared mock. The list shows saved rows. The form shows a new trips entry. The pocket view is the same record on a phone. The words on each picture are this app's own fields: Trip, Fare, Stay, Food.

## Columns on the record

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Trip | `trip` | string | free value |
| Fare | `fare` | decimal | free value |
| Stay | `stay` | decimal | free value |
| Food | `food` | decimal | free value |
| Note | `note` | text | free value |

- **Trip** (`trip`) is the string a person fills when they are working in Trippurse. On the Trips screen it is not optional decoration. Example: Trip 1.
- **Fare** (`fare`) is the decimal a person fills when they are working in Trippurse. On the Trips screen it is not optional decoration. Example: 18.50.
- **Stay** (`stay`) is the decimal a person fills when they are working in Trippurse. On the Trips screen it is not optional decoration. Example: 18.50.
- **Food** (`food`) is the decimal a person fills when they are working in Trippurse. On the Trips screen it is not optional decoration. Example: 18.50.
- **Note** (`note`) is the text a person fills when they are working in Trippurse. On the Trips screen it is not optional decoration. Example: Notes for note on record 1..

## Sample entries

| Trip | Fare | Stay | Food | Note |
| --- | --- | --- | --- | --- |
| Trip 1 | 18.50 | 18.50 | 18.50 | Notes for note on record 1. |
| Trip 2 | 36.50 | 36.50 | 36.50 | Notes for note on record 2. |
| Trip 3 | 54.50 | 54.50 | 54.50 | Notes for note on record 3. |

Read the first row as a real entry a person in Osaka would save on a Tuesday. The second row is the follow-up. The third row is the one they almost forgot. None of these rows are shared with another app in this set.

## Setup

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

The database is MySQL in `.env`. SQLite is fine for a first look if you point `DB_CONNECTION` at sqlite. Queues use the database driver already in the template. Sign-in for the seeded admin is `admin@example.com` / `password`. Change that password before anyone else can open the machine.

## Daily use

1. Open `/admin` and sign in.
2. The dashboard counts how many trips rows exist.
3. Open **Trips**.
4. Create a row. Start with **Trip**.
5. Fill Fare, Stay, Food, Note.
6. Save. The list shows the new row. Edit it when the fact changes. Delete it when it is finished and you do not need the history.

Search works on the text columns. Dates sort. Toggles show as icons.

## Boundaries

Trippurse does not invoice customers, hire staff, or run a laboratory menu. Those screens from the shared starter are not in the admin. If a task needs a different record, it belongs in a different app. This one stays on travel budget.

## Later

- Export the `trip_budgets` table when a person asks for their own copy.
- Remind Osaka users the day before a dated **Fare** falls due.
- Let two people share one Trippurse login without overwriting each other's last edit.
- Add a quiet weekly email that lists open trips rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

