CREATE DATABASE avaaz_people;

\c avaaz_people

CREATE TABLE people (
    id SERIAL PRIMARY KEY,
    last_name VARCHAR(60),
    first_name VARCHAR(60),
    country VARCHAR(60),
    city VARCHAR(60),
    address VARCHAR(60),
    email VARCHAR(60)
);
