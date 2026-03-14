Address book
============

![Screenshot](screenshot.png)

A simple address book CRUD application built with vanilla PHP and jQuery, backed by PostgreSQL.

## Prerequisites

- PHP 8.x with the `pgsql` extension (`sudo apt install php php-pgsql`)
- PostgreSQL (`sudo apt install postgresql`)

## Setup

1. Create the database and table:

```bash
PGPASSWORD=postgres psql -U postgres -h 127.0.0.1 -f schema.sql
```

2. Update `lib/conn.php` with your database credentials if they differ from the defaults.

## Running

```bash
php -S localhost:8000
```

Then open http://localhost:8000 in your browser.
