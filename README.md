# HelpDesk Hub – IT Help Desk Ticket System

**CS301 Server-Side Web Programming – Final Project**
**Author:** Roy Mazumder

## Purpose

HelpDesk Hub is a small IT support website. Students and staff report computer, printer,
network and account problems as **tickets**. Technicians log in to update a ticket's status,
assign it to themselves, or delete it once it's no longer needed. Admins can also add user
accounts and decide who has admin privileges.

## Running it locally with XAMPP

1. Start **Apache** and **MySQL** in the XAMPP Control Panel.
2. Copy the `project` folder into `C:\xampp\htdocs\` and rename it to `Roy_Final_Project`.
   (Any folder name works; the site works out its own base URL. See `view/helpers.php`.)
3. Open phpMyAdmin at <http://localhost/phpmyadmin>, click the **Import** tab, choose
   `database.sql`, and click **Import**. This creates:
   * the `helpdesk_db` database, its 4 tables and the sample records
   * a MySQL account `helpdesk_user` / `pa55word` that the site connects with. It can only
     SELECT, INSERT, UPDATE and DELETE on the help desk tables.
4. Visit <http://localhost/Roy_Final_Project/>.

The import can be run again at any time to reset the database. It drops and recreates the tables.

### Sample logins

| Email | Password | Role |
|---|---|---|
| roymazumder4@gmail.com | password | Admin |
| admin@helpdesk.test | pa55word | Admin |
| mlopez@helpdesk.test | pa55word | Technician |
| jcarter@helpdesk.test | pa55word | Technician |
| pshah@helpdesk.test | pa55word | User |
| kobrien@helpdesk.test | pa55word | User |

## Database: `helpdesk_db`

| Table | Primary key | What it stores |
|---|---|---|
| `users` | `user_id` | People who submit or work on tickets: name, unique email, **password hash**, role (`user`, `technician`, `admin`) |
| `categories` | `category_id` | Types of problem: Hardware, Software, Network, Account |
| `tickets` | `ticket_id` | Support requests: title, description, priority, status, screenshot file name, timestamps |
| `ticket_comments` | `comment_id` | Notes and updates added to a ticket |

### Relationships (foreign keys)

* `tickets.user_id` → `users.user_id`: who submitted the ticket. *One user has many tickets.*
* `tickets.assigned_to` → `users.user_id`: the technician working on it. This can be NULL
  (unassigned). If that user is deleted, it becomes NULL again (`ON DELETE SET NULL`).
* `tickets.category_id` → `categories.category_id`: *one category has many tickets.* A
  category can't be deleted while tickets use it (`ON DELETE RESTRICT`).
* `ticket_comments.ticket_id` → `tickets.ticket_id`: *one ticket has many comments.*
  Deleting a ticket deletes its comments too (`ON DELETE CASCADE`).
* `ticket_comments.user_id` → `users.user_id`: who wrote the comment.

The ticket list and ticket page JOIN `tickets` with `categories` and with `users` (twice:
once for the submitter, once for the assigned technician). This shows names instead of ID
numbers. The Users page uses a LEFT JOIN with `COUNT()` to show how many tickets each person
has submitted.

## Main features

| Feature | Where |
|---|---|
| Home page with ticket counts by status and the 5 newest tickets | `index.php` |
| **View records**: table of all tickets with category, submitter, technician, priority, status | `tickets/` |
| **Search** titles and descriptions, and **filter** by category and status (they combine) | `tickets/` |
| **Add** a ticket (anyone, no login needed) | `tickets/?action=show_add_form` |
| **Screenshot upload**: attach an image to a ticket, then replace or remove it when editing | add / edit forms |
| Ticket detail page with the screenshot and the comment timeline | `tickets/?action=view_ticket&ticket_id=1` |
| **Edit** a ticket, including status and assigned technician (login required) | Edit button on a ticket |
| **Delete** a ticket, with a confirmation prompt (login required) | Delete button on a ticket |
| **Log in / log out** | `account/` |
| **Manage users (admins only)**: list users, add a user, grant or remove admin privileges | `users/` |

### How users add and view records

* **Add:** click **New Ticket** in the menu, fill in the form, optionally choose a screenshot,
  and click **Submit Ticket**. If something is wrong, the form shows again with your typing kept
  and a message next to each problem field. When the ticket saves, you go to its page, which
  shows the details loaded back from the database.
* **View:** click **All Tickets**. Click a ticket's title to see its full description,
  screenshot and activity. Use the search box and the Category / Status chips to narrow the list.
* **Admins add users:** log in as an admin, click **Users** in the menu, then **Add User**.
  Pick a role. Choosing **Admin** gives that person admin privileges. Each user's role can be
  changed later from the list. Admins can't change their own role, so they can't lock themselves out.

## Project organization (MVC)

```
project/
├── index.php            Home page
├── model/               M – database code (PDO connection + one file per table)
│   ├── database.php
│   ├── ticket_db.php
│   ├── category_db.php
│   └── user_db.php
├── tickets/             C + V – index.php is the controller, the rest are views
├── account/             Log in / log out controller + login view
├── users/               Admin user management controller + views
├── view/                Shared header, footer and formatting helpers
├── util/
│   ├── auth.php         Session start + login / admin checks
│   └── upload.php       Screenshot upload validation
├── errors/              Friendly error pages
├── css/main.css
└── uploads/             Uploaded screenshots (+ .htaccess that blocks scripts)
```

Each controller reads an `action` value from POST or GET and decides what to do. It calls
model functions for data, then includes a view to show it.

## Sessions and authentication

* `util/auth.php` starts the session on every page. The cookie is `httponly`, so JavaScript
  can't read it, and `SameSite=Lax`, so it isn't sent with form posts from other sites.
* **Logging in:** the controller looks up the user by email and checks the password with
  `password_verify()`. If they match, it calls `session_regenerate_id(true)` to prevent session
  fixation. It then stores the user's ID, name, email and role in `$_SESSION['user']`. The
  password hash is never put in the session.
* A wrong email and a wrong password show the same message, so the form doesn't reveal which
  emails have accounts.
* `require_login()` protects editing and deleting tickets. It remembers the page you wanted and
  sends you back there after you log in. `require_admin()` protects the whole `users/` section.
  The pages hide links you can't use, but the controllers check permissions too.
* **Logging out** empties `$_SESSION` and regenerates the session ID.
* The session also carries one-time "flash" messages, such as "Ticket #4 was updated."

## Security measures

* **Passwords** are hashed with `password_hash()` when a user is created and checked with
  `password_verify()`. Plain-text passwords are never stored.
* **SQL injection:** every query is a PDO prepared statement using `bindValue()`.
* **XSS:** everything that came from a user or from the database is printed with
  `htmlspecialchars()`. Descriptions use `nl2br(htmlspecialchars(...))`.
* **Server-side validation** on every form: required fields, lengths, valid email, and
  password length and confirmation. IDs such as category, submitter, technician and role must
  be values that exist in the database or the ENUM list.
* **Upload validation** (`util/upload.php`):
  * The file must be 2 MB or smaller.
  * The file's real type is read from its contents with `finfo`, not taken from its name or
    the browser. Only JPG, PNG, GIF and WebP are allowed, and `getimagesize()` must succeed.
  * The file is saved under a new random name. Only the name is stored in the database.
  * `uploads/.htaccess` blocks running any script and stops the folder from being listed.
* **Changes only happen through POST.** Delete and role changes are POST forms, never links.
  After saving, the site redirects (Post/Redirect/Get), so refreshing can't submit twice.
* **Least privilege:** the site connects as `helpdesk_user`, which can't drop or alter tables.
* **Error handling:** database errors are written to the PHP error log, and the visitor sees a
  friendly error page with no SQL or technical details.

## A development challenge I solved

**Leftover image files when an upload failed or was replaced.** The simple approach is to save
the uploaded screenshot into `uploads/` as soon as the form is submitted. But if another field
has an error, such as a description that's too short, the form comes back while the image is
already on disk with no ticket pointing to it. Replacing or deleting a ticket's image has the
same problem: the old file stays in the folder forever.

I fixed it by splitting the upload into two steps in `util/upload.php`:

1. `check_image_upload()` only **validates** the file (size, real type, real image) and adds
   any problem to the same `$errors` array as the other fields.
2. `save_image_upload()` **moves** the file into `uploads/`. It runs only after every field is
   valid, just before the INSERT or UPDATE.

When a ticket's image is replaced or removed, the controller deletes the old file. It does this
only after the database UPDATE succeeds, so the database never points to a missing file.
Deleting a ticket also deletes its file. The form tells the user to choose the image again if
the form is shown with errors, because browsers can't refill a file input.
