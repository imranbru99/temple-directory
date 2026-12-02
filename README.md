# Mandirroll

Mandirroll is the office book of temples: the priest, the city, a phone, and whether the listing is still active.

![List in Mandirroll](docs/screenshots/list.svg)

![Form in Mandirroll](docs/screenshots/form.svg)

![Pocket view of Mandirroll](docs/screenshots/pocket.svg)

Mandirroll is a Hinduism desk for **Temple Directory**. The public site explains the practice. The admin at `/admin` is where the records are kept. Two menus are live: **Directory** and **Families**.

## Why it exists now

Diwali 2026 fell on 8 November. Early December is Margashirsha, after the lamps, with Pausha and Makar Sankranti still ahead in January 2027. A temple office still takes tithi and nakshatra from its local panchang, not from a single national clock.

In Mandirroll, that week is not a banner. You open **Directory** and write **Temple** while the date is still true. Mandirroll is the office book of temples: the priest, the city, a phone, and whether the listing is still active.

## Pictures

The three pictures are this product. The list shows saved directory rows. The form is a new entry. The pocket view is the same record on a narrow screen. Labels on the pictures are the fields below, not a shared mock with the title swapped.

## The form

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Temple | `temple_name` | string | written by the steward |
| Priest | `priest_name` | string | written by the steward |
| City | `city_name` | string | written by the steward |
| Phone | `phone_no` | string | written by the steward |
| Active | `active` | bool | written by the steward |
| Updated | `updated_on` | date | written by the steward |
| Note | `note` | text | written by the steward |

**Temple.** On the Directory form this is the string a steward fills for Mandirroll. A saved example from the seeder looks like: Temple 1.

**Priest.** On the Directory form this is the string a steward fills for Mandirroll. A saved example from the seeder looks like: Priest 1.

**City.** On the Directory form this is the string a steward fills for Mandirroll. A saved example from the seeder looks like: City 1.

**Phone.** On the Directory form this is the string a steward fills for Mandirroll. A saved example from the seeder looks like: Phone 1.

**Active.** On the Directory form this is the bool a steward fills for Mandirroll. A saved example from the seeder looks like: yes.

**Updated.** On the Directory form this is the date a steward fills for Mandirroll. A saved example from the seeder looks like: 2026-12-02.

**Note.** On the Directory form this is the text a steward fills for Mandirroll. A saved example from the seeder looks like: Notes for note on record 1..

Search runs on the text columns. Dates sort. Yes/no fields show as icons. Select fields show as badges.

## Sample entries

| Temple | Priest | City | Phone | Active | Updated | Note |
| --- | --- | --- | --- | --- | --- | --- |
| Temple 1 | Priest 1 | City 1 | Phone 1 | yes | 2026-12-02 | Notes for note on record 1. |
| Temple 2 | Priest 2 | City 2 | Phone 2 | no | 2026-12-03 | Notes for note on record 2. |
| Temple 3 | Priest 3 | City 3 | Phone 3 | yes | 2026-12-04 | Notes for note on record 3. |

The seeder writes these three rows, plus three people on the families desk, so the admin is not an empty shell the first time you sign in.

## The second desk

**Families** keeps the people around the practice: name, role, temple, a way to reach them, whether they are active, and a short note. Roles for this faith are family, priest, volunteer, student, guest. A record in Directory can stand alone. The circle is there when the work belongs to a household, a class, or a rota rather than to one private page.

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
2. Sign in. The dashboard counts directory rows and families.
3. Open **Directory**. Edit a seeded row or create one.
4. Fill Temple, Priest, City, Phone, Active, Updated, Note.
5. Save. Search the list. Sort the date. Delete a row only when the community no longer needs the history.
6. Open **Families** and check that the people on the rota are still marked active.

## What it will not decide

Tithi changes with the panchang used by the temple. This desk stores the observance you are keeping. It does not compute planetary positions.

Mandirroll does not sell a laboratory menu, a generic CRM, or a twelve-department government portal. Those starter screens are not in this admin. It also does not claim to be an official religious authority. Local clergy, imams, granthis, priests, rabbis, and calendar committees remain the people who announce the practice.

## Later

- Export `temple_rows` when a household asks for its own copy.
- Remind stewards the day before a dated **Priest** falls due.
- Let two people edit the same Mandirroll row without overwriting each other’s last note.
- Keep a weekly digest that lists open directory rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

