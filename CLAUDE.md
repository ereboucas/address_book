# CLAUDE.md

This file provides guidance to Claude Code (claude.ai/code) when working with code in this repository.

## Project Overview

Address Book — a vanilla PHP + jQuery CRUD application (no frameworks). It manages a sortable table of people with fields: first name, last name, country, city, address, email.

## Architecture

- **`address_book/index.php`** — Single-page HTML front-end with a modal form for add/edit
- **`address_book/people.php`** — API endpoint dispatching actions (`list`, `edit`, `add`, `update`, `delete`) via GET params to the DAO layer; returns JSON
- **`address_book/lib/people_dao.php`** — Data access layer with SQL queries for CRUD operations; uses a whitelist (`$PEOPLE_FIELDS`) for sort-field validation
- **`address_book/lib/db.php`** — Generic DB helper (`db_connect`, `db_query`, `db_arr_escape`) using PostgreSQL `pg_*` functions
- **`address_book/lib/conn.php`** — Database connection config (PostgreSQL, database `avaaz_people`)
- **`address_book/js/address.js`** — jQuery-based front-end logic (AJAX calls, modal show/hide, table sorting)
- **`address_book/css/address.css`** — Styles

## Running

Requires a PHP server with the `pgsql` extension and a PostgreSQL database named `avaaz_people` with a `people` table (columns: `id` serial primary key, `last_name`, `first_name`, `country`, `city`, `address`, `email`).

## Key Notes

- Uses PostgreSQL via the `pg_*` PHP extension
- jQuery is bundled locally in `js/jquery.js`
- All API calls go through GET requests to `people.php`
- Input escaping uses `pg_escape_string` via `db_arr_escape`
