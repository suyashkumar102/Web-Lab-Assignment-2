# Local setup

1. Install PHP with the `mysqli` and `fileinfo` extensions and MySQL (XAMPP is suitable).
2. Copy the project into the web server's document root, then import `database.sql` in MySQL.
3. Configure the database connection with environment variables. The local defaults are `127.0.0.1`, database `public_grievances`, user `root`, and an empty password:

   - `GRIEVANCE_DB_HOST`
   - `GRIEVANCE_DB_NAME`
   - `GRIEVANCE_DB_USER`
   - `GRIEVANCE_DB_PASSWORD`

4. Ensure PHP can write to `storage/uploads`. Uploaded files are given random names and are denied direct Apache access.
5. Open `index.html` through the PHP server (not as a `file://` URL). For a quick local server, run `php -S localhost:8000` from the project directory.

The form validates data in the browser for convenience, but `submit.php` repeats all validation before saving. No database password or uploaded file belongs in Git.
