# Assignment 2 - Venkatesh's Tasks

Project title: **Public Grievances Submission Form**

The frontend is complete. It contains a Bootstrap form, custom CSS, jQuery validation and animations. Your half is to connect the form to PHP and MySQL, retrieve and display the submitted grievance, test the backend locally and push your changes to GitHub. Suyash will handle hosting and assignment submission.

## 1. Database setup

- Create a MySQL database for the application and a `grievances` table.
- Create a `database.sql` file with the table definition so we can import it on another computer or the hosting server.
- Include an auto-incrementing primary key, the form fields below, the saved attachment filename and a submission timestamp.
- Store multiple selected issue types using a JSON or TEXT column, and convert the PHP array when inserting or retrieving records.

## 2. Form integration

Create `submit.php` in the project root, next to `index.html`. The form already sends a `POST` request to this file using `multipart/form-data`.

| Form input name | Expected value |
| --- | --- |
| `full_name` | Required text, up to 100 characters |
| `email` | Required, valid email address, up to 150 characters |
| `mobile` | Required, exactly 10 digits (store as text) |
| `city` | Required text, up to 100 characters |
| `subject` | Required text, up to 120 characters |
| `issue_location` | Required text, up to 200 characters |
| `issue_types[]` | Array with at least one selected issue type |
| `priority` | `Low`, `Medium` or `High` |
| `description` | Required text, 20–1500 characters |
| `attachment` | Optional JPG, JPEG, PNG or PDF file, up to 2 MB |

The valid issue types are `Roads and Infrastructure`, `Water Supply`, `Waste and Sanitation`, `Street Lighting`, `Drainage` and `Other`.

## 3. PHP processing and file uploads

- Use simple procedural PHP with `mysqli` or PDO, following Experiment 8. Put the database connection in a separate `db.php` file.
- Check that the request method is `POST`. Read the text fields from `$_POST` and the attachment from `$_FILES`.
- Validate the required fields, lengths, email, phone, priority and checkbox array again in PHP. Client-side validation can be bypassed.
- For uploaded files, check the upload error code, file size and actual MIME type. Generate a unique server-side filename to avoid collisions. Save accepted uploads using `move_uploaded_file()` and store the filename in the database.
- Keep uploaded files outside public access when possible. Do not allow execution of uploaded files. Do not store database passwords in the GitHub repository.
- Insert the data with a prepared statement. If the insert fails after a file is moved, remove that file to avoid leaving an orphaned upload.

## 4. Retrieve and display the grievance

- After inserting successfully, get the inserted record ID and use a prepared `SELECT` query to retrieve that record from MySQL.
- Display its reference number, applicant details, subject, location, selected issue types, priority, description, attachment status and submission date.
- Use the existing Bootstrap CSS and `style.css` so the confirmation page has the same theme. Escape displayed user input with `htmlspecialchars()` and format the issue types as a list or comma-separated text.
- Show a clear success message and a link back to `index.html`. If validation or insertion fails, show a helpful error message and allow the user to retry.
- Keep individual grievances private. If a separate records list is added for demonstration, restrict access so applicants' contact information and attachments are not visible to the public.

## 5. Test locally

- Test PHP locally using a PHP/MySQL environment such as XAMPP. Place the project in the local `htdocs` folder and import `database.sql`.
- Submit a valid grievance with multiple checkboxes, with and without an attachment. Verify that the database contains the record and that the browser displays the retrieved data.
- Test missing required fields, invalid email and mobile number, invalid checkbox values, and an invalid or oversized attachment. Check that bad data is rejected by PHP.
- Provide sample database configuration or setup instructions with the code so Suyash can configure the production database during hosting.

## 6. Push your work to GitHub

Repository: https://github.com/suyashkumar102/Web-Lab-Assignment-2

Once Suyash has pushed the frontend, clone the repository and work on a backend branch:

```bash
git clone https://github.com/suyashkumar102/Web-Lab-Assignment-2.git
cd Web-Lab-Assignment-2
git switch -c venkatesh-backend
```

After completing and testing the backend, commit and push your source files, SQL schema and setup instructions:

```bash
git add .
git commit -m "Implement grievance submission backend"
git push -u origin venkatesh-backend
```

Suyash will merge the backend branch, configure hosting and submit the finished website link. Leave database credentials and any real uploaded files out of Git.

Do not change the form input names unless you update the HTML and PHP together.
