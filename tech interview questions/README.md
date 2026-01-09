# Bincom Programming Test - Web App By Uzoma Uchenna aka (</>Devstacks👾) (PHP + MySQL)

This small PHP web app implements the three requested page to work with the provided `bincom_test.sql` dataset.

Files added:
- `db.php` — mysqli database connection (edit credentials to match your local MySQL)
- `api.php` — AJAX endpoints for chained selects, results and insertion
- `index.php` — Question 1: display results for one polling unit (chained selects)
- `lga.php` — Question 2: display summed totals for an LGA (selected from a select box)
- `add_polling_unit.php` — Question 3: form to add results for a new polling unit (all parties)
- `styles.css` — minimal styling

Setup
1. Install a local PHP + MySQL environment (XAMPP, WAMP, etc.).
2. Create a database, e.g. `bincom_test` and import the provided `bincom_test.sql` dump:

   For Windows PowerShell (example):

```powershell
mysql -u root -p bincom_test < path\to\bincom_test.sql
```

3. Edit `db.php` and set the DB credentials (host, name, user, pass).
4. Place the files in your webroot (e.g., `C:\xampp\htdocs\bincom_test_app`) and open the pages in a browser:
   - `index.php` — view a polling unit
   - `lga.php` — get summed totals for an LGA
   - `add_polling_unit.php` — add new polling unit + results

Notes and assumptions
- The provided SQL from the task typically contains tables named `polling_unit`, `ward`, `lga`, `announced_pu_results`, `announced_lga_results`.
- This code assumes the commonly-used column names:
  - `polling_unit.uniqueid` (primary key), `polling_unit.polling_unit_name`, `polling_unit.ward_id`, `polling_unit.lga_id`
  - `ward.ward_id`, `ward.ward_name`, `lga.lga_id`, `lga.lga_name`
  - `announced_pu_results.polling_unit_uniqueid`, `announced_pu_results.party_abbreviation`, `announced_pu_results.party_score`
- If your dump uses different column names, edit the SQL queries in `api.php`, `add_polling_unit.php` and `lga.php` accordingly.


Devstacks👾
