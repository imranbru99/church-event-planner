# Parishgrid

Parishgrid places a parish gathering on a room, a minister, and a headcount before the Sunday bulletin is sent to print.

![List in Parishgrid](docs/screenshots/list.svg)

![Form in Parishgrid](docs/screenshots/form.svg)

![Pocket view of Parishgrid](docs/screenshots/pocket.svg)

Parishgrid is a Christianity desk for **Church Event Planner**. The public site explains the practice. The admin at `/admin` is where the records are kept. Two menus are live: **Events** and **Households**.

## Why it exists now

Thursday 3 December 2026 sits in the first week of Advent. Western churches that use the Revised Common Lectionary began Year B on Advent Sunday, 29 November. The Immaculate Conception is 8 December, and Christmas Day is 25 December. Many Orthodox churches keep the Nativity on 7 January 2027.

In Parishgrid, that week is not a banner. You open **Events** and write **Event** while the date is still true. Parishgrid places a parish gathering on a room, a minister, and a headcount before the Sunday bulletin is sent to print.

## Pictures

The three pictures are this product. The list shows saved events rows. The form is a new entry. The pocket view is the same record on a narrow screen. Labels on the pictures are the fields below, not a shared mock with the title swapped.

## The form

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Event | `event_name` | string | written by the steward |
| Meets on | `meets_on` | date | written by the steward |
| Room | `room_name` | string | written by the steward |
| Minister | `minister` | string | written by the steward |
| Headcount | `expected` | int | written by the steward |
| Kind | `kind` | select | worship, meeting, meal, concert |
| Bulletin line | `bulletin_note` | text | written by the steward |

**Event.** On the Events form this is the string a steward fills for Parishgrid. A saved example from the seeder looks like: Event 1.

**Meets on.** On the Events form this is the date a steward fills for Parishgrid. A saved example from the seeder looks like: 2026-12-02.

**Room.** On the Events form this is the string a steward fills for Parishgrid. A saved example from the seeder looks like: Room 1.

**Minister.** On the Events form this is the string a steward fills for Parishgrid. A saved example from the seeder looks like: Minister 1.

**Headcount.** On the Events form this is the int a steward fills for Parishgrid. A saved example from the seeder looks like: 3.

**Kind.** On the Events form this is the select a steward fills for Parishgrid. A saved example from the seeder looks like: worship.

**Bulletin line.** On the Events form this is the text a steward fills for Parishgrid. A saved example from the seeder looks like: Notes for bulletin line on record 1..

Search runs on the text columns. Dates sort. Yes/no fields show as icons. Select fields show as badges.

## Sample entries

| Event | Meets on | Room | Minister | Headcount | Kind | Bulletin line |
| --- | --- | --- | --- | --- | --- | --- |
| Event 1 | 2026-12-02 | Room 1 | Minister 1 | 3 | worship | Notes for bulletin line on record 1. |
| Event 2 | 2026-12-03 | Room 2 | Minister 2 | 7 | meeting | Notes for bulletin line on record 2. |
| Event 3 | 2026-12-04 | Room 3 | Minister 3 | 11 | meal | Notes for bulletin line on record 3. |

The seeder writes these three rows, plus three people on the households desk, so the admin is not an empty shell the first time you sign in.

## The second desk

**Households** keeps the people around the practice: name, role, ministry, a way to reach them, whether they are active, and a short note. Roles for this faith are member, deacon, elder, minister, visitor. A record in Events can stand alone. The circle is there when the work belongs to a household, a class, or a rota rather than to one private page.

## Bring it up

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

Sign in at `/admin` with `admin@example.com` / `password`. Change that password before anyone else can open the machine. MySQL is the intended database. Point `DB_CONNECTION` at sqlite only for a first look on a laptop.

## After sign-in

1. Read the public home so the week’s calendar is in view.
2. Sign in. The dashboard counts events rows and households.
3. Open **Events**. Edit a seeded row or create one.
4. Fill Event, Meets on, Room, Minister, Headcount, Kind, Bulletin line.
5. Save. Search the list. Sort the date. Delete a row only when the community no longer needs the history.
6. Open **Households** and check that the people on the rota are still marked active.

## What it will not decide

Western Advent and many Orthodox dates do not fall on the same day. The record stores the feast you are actually keeping.

Parishgrid does not sell a laboratory menu, a generic CRM, or a twelve-department government portal. Those starter screens are not in this admin. It also does not claim to be an official religious authority. Local clergy, imams, granthis, priests, rabbis, and calendar committees remain the people who announce the practice.

## Later

- Export `parish_events` when a household asks for its own copy.
- Remind stewards the day before a dated **Meets on** falls due.
- Let two people edit the same Parishgrid row without overwriting each other’s last note.
- Keep a weekly digest that lists open events rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

