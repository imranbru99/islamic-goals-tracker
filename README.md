# Niyyahgoal

Niyyahgoal writes a niyyah for the month, the proof you will accept, and the Friday you will review it.

![List in Niyyahgoal](docs/screenshots/list.svg)

![Form in Niyyahgoal](docs/screenshots/form.svg)

![Pocket view of Niyyahgoal](docs/screenshots/pocket.svg)

Niyyahgoal is a Islam desk for **Islamic Goals Tracker**. The public site explains the practice. The admin at `/admin` is where the records are kept. Two menus are live: **Goals** and **Households**.

## December 2026

3 December 2026 is 23 Jumada al-Thani 1448 on the Umm al-Qura table published by Islamic Relief, and Rajab begins around 10 December. Ramadan 1447 was kept in February and March 2026. Ramadan 1448 is expected to start on the evening of 7 February 2027, still subject to local moon sighting. Prayer times follow the method a city actually uses: Umm al-Qura, Muslim World League, ISNA, Egyptian, or Karachi.

In Niyyahgoal, that week is not a banner. You open **Goals** and write **Niyyah** while the date is still true. Niyyahgoal writes a niyyah for the month, the proof you will accept, and the Friday you will review it.

## How it looks

The three pictures are this product. The list shows saved goals rows. The form is a new entry. The pocket view is the same record on a narrow screen. Labels on the pictures are the fields below, not a shared mock with the title swapped.

## Columns

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Niyyah | `niyyah_name` | string | written by the steward |
| Review Friday | `review_on` | date | written by the steward |
| Proof you accept | `proof` | string | written by the steward |
| Seen | `seen` | bool | written by the steward |
| Weeks | `weeks` | int | written by the steward |
| Sphere | `sphere` | select | salah, quran, character, family, wealth |
| Review | `review` | text | written by the steward |

**Niyyah.** On the Goals form this is the string a steward fills for Niyyahgoal. A saved example from the seeder looks like: Niyyah 1.

**Review Friday.** On the Goals form this is the date a steward fills for Niyyahgoal. A saved example from the seeder looks like: 2026-12-02.

**Proof you accept.** On the Goals form this is the string a steward fills for Niyyahgoal. A saved example from the seeder looks like: Proof you accept 1.

**Seen.** On the Goals form this is the bool a steward fills for Niyyahgoal. A saved example from the seeder looks like: yes.

**Weeks.** On the Goals form this is the int a steward fills for Niyyahgoal. A saved example from the seeder looks like: 3.

**Sphere.** On the Goals form this is the select a steward fills for Niyyahgoal. A saved example from the seeder looks like: salah.

**Review.** On the Goals form this is the text a steward fills for Niyyahgoal. A saved example from the seeder looks like: Notes for review on record 1..

Search runs on the text columns. Dates sort. Yes/no fields show as icons. Select fields show as badges.

## A worked example

| Niyyah | Review Friday | Proof you accept | Seen | Weeks | Sphere | Review |
| --- | --- | --- | --- | --- | --- | --- |
| Niyyah 1 | 2026-12-02 | Proof you accept 1 | yes | 3 | salah | Notes for review on record 1. |
| Niyyah 2 | 2026-12-03 | Proof you accept 2 | no | 7 | quran | Notes for review on record 2. |
| Niyyah 3 | 2026-12-04 | Proof you accept 3 | yes | 11 | character | Notes for review on record 3. |

The seeder writes these three rows, plus three people on the households desk, so the admin is not an empty shell the first time you sign in.

## Households

**Households** keeps the people around the practice: name, role, masjid, a way to reach them, whether they are active, and a short note. Roles for this faith are household, imam, teacher, student, guest. A record in Goals can stand alone. The circle is there when the work belongs to a household, a class, or a rota rather than to one private page.

## Setup

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

Sign in at `/admin` with `admin@example.com` / `password`. Change that password before anyone else can open the machine. MySQL is the intended database. Point `DB_CONNECTION` at sqlite only for a first look on a laptop.

## Daily use

1. Read the public home so the week’s calendar is in view.
2. Sign in. The dashboard counts goals rows and households.
3. Open **Goals**. Edit a seeded row or create one.
4. Fill Niyyah, Review Friday, Proof you accept, Seen, Weeks, Sphere, Review.
5. Save. Search the list. Sort the date. Delete a row only when the community no longer needs the history.
6. Open **Households** and check that the people on the rota are still marked active.

## Boundaries

Moon sighting can move Ramadan, Shawwal, and Dhul Hijjah by a day. Calculation methods for salah differ by city. This desk stores the method and the time you used. It does not issue a fatwa.

Niyyahgoal does not sell a laboratory menu, a generic CRM, or a twelve-department government portal. Those starter screens are not in this admin. It also does not claim to be an official religious authority. Local clergy, imams, granthis, priests, rabbis, and calendar committees remain the people who announce the practice.

## Next

- Export `niyyah_aims` when a household asks for its own copy.
- Remind stewards the day before a dated **Review Friday** falls due.
- Let two people edit the same Niyyahgoal row without overwriting each other’s last note.
- Keep a weekly digest that lists open goals rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

