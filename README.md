# Northstar Week 4

This project extends the Week 1 Northstar learning site into a database-backed resource library. It includes prepared PDO queries, create/read/update/delete pages, validated image uploads, search, category filtering, and pagination.

## Database setup

1. In phpMyAdmin, select the database named after your student username.
2. Open the **Import** tab and import `schema.sql`. It creates the `LearningResource` table and adds the seven starter resources. Run this once.
3. Copy `config.example.php` to `config.php` and enter your username and database password. `config.php` is ignored by Git and must be uploaded to the server for the live site to connect.

On your computer, start the SSH tunnel from the database guide, then run `php -S localhost:8000` from this folder. Open `http://localhost:8000`.

## Upload

From this folder, upload the project to `~/workshops/week4/` using the server guide's `scp -P 50222 -r . username@fullstack.bicnepal.edu.np:~/workshops/week4/` command. The public URL is `https://fullstack-student.bicnepal.edu.np/~username/workshops/week4/`.

## Features

- Resource titles, descriptions, subject areas, and optional images are stored in MySQL.
- Search and category filters work together and remain selected across pagination.
- Add and edit validate required fields. Image uploads are limited to JPG, PNG, or WEBP and 2 MB; the server checks the actual MIME type and assigns a random filename.
- Delete uses a confirmation page and a POST request. Replacing or deleting a resource also removes its old image file.
- User-visible text is escaped, SQL is prepared, and database error details go to the PHP error log.
