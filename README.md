# Suhail Nights

A booking website for guided desert stargazing sessions in the Eastern Region of Saudi Arabia. Built as the final project for CS361 Web Programming with HTML5, CSS3, JavaScript, PHP, and MySQL. No frameworks or libraries are used.

## Features

- Register, log in, and sign out with PHP sessions
- Calendar of six sky nights and a details page for each night
- Booking form with a live fee summary written by JavaScript
- Form validation that reports all errors in one popup, repeated on the server
- History page where a signed-in account views, edits, and cancels its passes
- One shared stylesheet with a pastel theme

## Pages

| File | Purpose |
|---|---|
| `index.php` | Home page |
| `gate.php` | Register / Login forms |
| `nights.php` | Sky Nights calendar (listing) |
| `night.php` | Details of one night |
| `reserve.php` | Booking form |
| `my_passes.php` | Booking history (Select) |
| `edit_pass.php`, `revise_pass.php` | Edit a pass (Update) |
| `cancel_pass.php` | Cancel a pass (Delete) |
| `enrol.php`, `issue_pass.php` | Create an account, create a pass (Insert) |
| `signin.php`, `leave.php` | Log in, sign out |
| `db_link.php` | Shared database connection |
| `sky_catalogue.php` | Array of nights, fee settings, total calculation |
| `masthead.php`, `footer.php` | Shared header, navigation, and footer |

## Database

Database name: `suhail_nights`. Two tables:

- `stargazers`: one record per account
- `night_passes`: one record per booking, linked to `stargazers` by `stargazer_id`

The script `sql/suhail_nights.sql` creates the database, both tables, and the sample records.

## Run locally with XAMPP

1. Copy this folder into `htdocs` and name it `suhail_nights`.
2. Start Apache and MySQL in the XAMPP Control Panel.
3. Open `http://localhost/phpmyadmin`, choose Import, select `sql/suhail_nights.sql`, and run it.
4. Open `http://localhost/suhail_nights/`.

The connection file uses the XAMPP defaults: host `localhost`, user `root`, empty password.

Sample account: `reem.dossary@example.com`, password `Orion2026`.
