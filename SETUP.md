# Local setup

1. Install PHP with the `mysqli`, `fileinfo` and `mbstring` extensions and MySQL (XAMPP is suitable).
2. Copy the project into the web server's document root. Create a MySQL database named `public_grievances`, select it, and import `database.sql`.
3. Configure the database connection with environment variables. The local defaults are `127.0.0.1`, database `public_grievances`, user `root`, and an empty password:

   - `GRIEVANCE_DB_HOST`
   - `GRIEVANCE_DB_NAME`
   - `GRIEVANCE_DB_USER`
   - `GRIEVANCE_DB_PASSWORD`

4. Ensure PHP can write to `storage/uploads`. Uploaded files are given random names and are denied direct Apache access.
5. Open `index.html` through the PHP server (not as a `file://` URL). For a quick local server, run `php -S localhost:8000` from the project directory.

The form validates data in the browser for convenience, but `submit.php` repeats all validation before saving. No database password or uploaded file belongs in Git.

## InfinityFree hosting

1. Create a hosting account and free subdomain in the InfinityFree client area.
2. Open **MySQL Databases**, create a database, and copy its full database name, username and hostname. Find the database password under the hosting account's **Account Password**.
3. Open phpMyAdmin for that database, select **Import**, and upload `database.sql`.
4. In File Manager, open the domain's `htdocs` directory. Upload `index.html`, `style.css`, `script.js`, `submit.php`, `db.php`, `vendor/`, and `storage/uploads/.htaccess`, preserving the directory structure. The `.htaccess` file must contain `Require all denied` to prevent direct access to attachments.
5. Edit the hosted copy of `db.php` and replace its local fallback host, database name, username and password with the account's MySQL details. Keep those credentials out of Git.
6. Open the subdomain, submit a test grievance with a small attachment, check the confirmation, and verify the row in phpMyAdmin.
