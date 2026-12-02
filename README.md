# Quotecard

Quotecard is a quote number, a client, an amount, and whether they accepted.

![List of Quote Manager records in Quotecard](docs/screenshots/list.svg)

![New Quotes form in Quotecard](docs/screenshots/form.svg)

![Pocket view of Quotecard](docs/screenshots/pocket.svg)

Quotecard is the Quote Manager for a person in Lisbon. The only working list in the admin is **Quotes**. Records live in `quotes`. The public page says what the product is. The admin is where the records are typed.

## Who opens this

Someone reaches for Quotecard when they need number written down before the day moves on. Quotecard is a quote number, a client, an amount, and whether they accepted. The city on the home page is Lisbon because that is the place this build is voiced for. It is not a survey laboratory, not a twelve-department government portal, and not a renamed copy of the app next to it.

You sign in, open Quotes, and add a row. Each row is one quote manager entry. There is no second product hiding in the menu.

## Screens

The three pictures at the top are the Quotecard screens, not a shared mock. The list shows saved rows. The form shows a new quotes entry. The pocket view is the same record on a phone. The words on each picture are this app's own fields: Number, Client, Amount, Accepted.

## Columns on the record

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Number | `number` | string | free value |
| Client | `client` | string | free value |
| Amount | `amount` | decimal | free value |
| Accepted | `accepted` | bool | free value |

- **Number** (`number`) is the string a person fills when they are working in Quotecard. On the Quotes screen it is not optional decoration. Example: Number 1.
- **Client** (`client`) is the string a person fills when they are working in Quotecard. On the Quotes screen it is not optional decoration. Example: Client 1.
- **Amount** (`amount`) is the decimal a person fills when they are working in Quotecard. On the Quotes screen it is not optional decoration. Example: 18.50.
- **Accepted** (`accepted`) is the bool a person fills when they are working in Quotecard. On the Quotes screen it is not optional decoration. Example: yes.

## Sample entries

| Number | Client | Amount | Accepted |
| --- | --- | --- | --- |
| Number 1 | Client 1 | 18.50 | yes |
| Number 2 | Client 2 | 36.50 | no |
| Number 3 | Client 3 | 54.50 | yes |

Read the first row as a real entry a person in Lisbon would save on a Tuesday. The second row is the follow-up. The third row is the one they almost forgot. None of these rows are shared with another app in this set.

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
2. The dashboard counts how many quotes rows exist.
3. Open **Quotes**.
4. Create a row. Start with **Number**.
5. Fill Client, Amount, Accepted.
6. Save. The list shows the new row. Edit it when the fact changes. Delete it when it is finished and you do not need the history.

Search works on the text columns. Dates sort. Toggles show as icons.

## Boundaries

Quotecard does not invoice customers, hire staff, or run a laboratory menu. Those screens from the shared starter are not in the admin. If a task needs a different record, it belongs in a different app. This one stays on quote manager.

## Later

- Export the `quotes` table when a person asks for their own copy.
- Remind Lisbon users the day before a dated **Client** falls due.
- Let two people share one Quotecard login without overwriting each other's last edit.
- Add a quiet weekly email that lists open quotes rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

