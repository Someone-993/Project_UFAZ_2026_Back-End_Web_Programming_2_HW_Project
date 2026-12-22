# Back-End Task Manager (PHP & MySQL)

Task manager with registration and login. Each account has a private task list. Data is stored in MySQL and rendered by PHP. Chart.js is used only to draw statistics.

Demo account: `student` / `student123`

## Local setup (XAMPP)

1. Start Apache and MySQL in XAMPP.
2. Import `www/sql/schema.sql` in phpMyAdmin, or run:

```bat
C:\xampp\mysql\bin\mysql.exe -u root < www\sql\schema.sql
```

3. Check `www/config/config.php`. The password in this archive is `xxx` and must be replaced with the real database password before running the app.
4. Open the app with the PHP built-in server:

```bat
C:\xampp\php\php.exe -S localhost:8080 -t www
```

Then visit `http://localhost:8080`.

## Remote deployment (Alwaysdata)

1. Create a MySQL database and user in the Alwaysdata admin panel.
2. Import `www/sql/schema.sql` (remove or adapt the `CREATE DATABASE` / `USE` lines if the host already created the database).
3. Put the Alwaysdata MySQL host, database name, user, and password in `www/config/config.php`.
4. Upload the contents of `www/` to the site `www/` directory over FTP.
5. Open the public site URL and confirm that the dashboard loads tasks from MySQL.

Public URL: https://ismailabbasli2007.alwaysdata.net/

## Many-to-many relationship

A tag can label many tasks, and a task can have many tags. This is stored in `tasks_tags`.
