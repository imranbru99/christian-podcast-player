# Sanctcast

Sanctcast queues an episode, the speaker, the scripture it leans on, and the minute where you paused the teaching.

![List in Sanctcast](docs/screenshots/list.svg)

![Form in Sanctcast](docs/screenshots/form.svg)

![Pocket view of Sanctcast](docs/screenshots/pocket.svg)

Sanctcast is a Christianity desk for **Christian Podcast Player**. The public site explains the practice. The admin at `/admin` is where the records are kept. Two menus are live: **Episodes** and **Households**.

## December 2026

Thursday 3 December 2026 sits in the first week of Advent. Western churches that use the Revised Common Lectionary began Year B on Advent Sunday, 29 November. The Immaculate Conception is 8 December, and Christmas Day is 25 December. Many Orthodox churches keep the Nativity on 7 January 2027.

In Sanctcast, that week is not a banner. You open **Episodes** and write **Episode** while the date is still true. Sanctcast queues an episode, the speaker, the scripture it leans on, and the minute where you paused the teaching.

## How it looks

The three pictures are this product. The list shows saved episodes rows. The form is a new entry. The pocket view is the same record on a narrow screen. Labels on the pictures are the fields below, not a shared mock with the title swapped.

## Columns

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Episode | `episode_title` | string | written by the steward |
| Speaker | `speaker_name` | string | written by the steward |
| Heard | `heard_on` | date | written by the steward |
| Scripture | `scripture` | string | written by the steward |
| Paused minute | `paused_at` | int | written by the steward |
| Finished | `finished` | bool | written by the steward |
| Takeaway | `takeaway` | text | written by the steward |

**Episode.** On the Episodes form this is the string a steward fills for Sanctcast. A saved example from the seeder looks like: Episode 1.

**Speaker.** On the Episodes form this is the string a steward fills for Sanctcast. A saved example from the seeder looks like: Speaker 1.

**Heard.** On the Episodes form this is the date a steward fills for Sanctcast. A saved example from the seeder looks like: 2026-12-02.

**Scripture.** On the Episodes form this is the string a steward fills for Sanctcast. A saved example from the seeder looks like: Scripture 1.

**Paused minute.** On the Episodes form this is the int a steward fills for Sanctcast. A saved example from the seeder looks like: 3.

**Finished.** On the Episodes form this is the bool a steward fills for Sanctcast. A saved example from the seeder looks like: yes.

**Takeaway.** On the Episodes form this is the text a steward fills for Sanctcast. A saved example from the seeder looks like: Notes for takeaway on record 1..

Search runs on the text columns. Dates sort. Yes/no fields show as icons. Select fields show as badges.

## A worked example

| Episode | Speaker | Heard | Scripture | Paused minute | Finished | Takeaway |
| --- | --- | --- | --- | --- | --- | --- |
| Episode 1 | Speaker 1 | 2026-12-02 | Scripture 1 | 3 | yes | Notes for takeaway on record 1. |
| Episode 2 | Speaker 2 | 2026-12-03 | Scripture 2 | 7 | no | Notes for takeaway on record 2. |
| Episode 3 | Speaker 3 | 2026-12-04 | Scripture 3 | 11 | yes | Notes for takeaway on record 3. |

The seeder writes these three rows, plus three people on the households desk, so the admin is not an empty shell the first time you sign in.

## Households

**Households** keeps the people around the practice: name, role, ministry, a way to reach them, whether they are active, and a short note. Roles for this faith are member, deacon, elder, minister, visitor. A record in Episodes can stand alone. The circle is there when the work belongs to a household, a class, or a rota rather than to one private page.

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
2. Sign in. The dashboard counts episodes rows and households.
3. Open **Episodes**. Edit a seeded row or create one.
4. Fill Episode, Speaker, Heard, Scripture, Paused minute, Finished, Takeaway.
5. Save. Search the list. Sort the date. Delete a row only when the community no longer needs the history.
6. Open **Households** and check that the people on the rota are still marked active.

## Boundaries

Western Advent and many Orthodox dates do not fall on the same day. The record stores the feast you are actually keeping.

Sanctcast does not sell a laboratory menu, a generic CRM, or a twelve-department government portal. Those starter screens are not in this admin. It also does not claim to be an official religious authority. Local clergy, imams, granthis, priests, rabbis, and calendar committees remain the people who announce the practice.

## Next

- Export `cast_episodes` when a household asks for its own copy.
- Remind stewards the day before a dated **Speaker** falls due.
- Let two people edit the same Sanctcast row without overwriting each other’s last note.
- Keep a weekly digest that lists open episodes rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

