# Animal Bite Center System (PHP MVC)

This project is a simple MVC-structured PHP web application for:

- Patient file management (create, edit, delete, list)
- Patient scheduling and appointment management

## Project Structure

- `public/` - front controller (`index.php`)
- `app/controllers/` - controllers
- `app/models/` - data access logic
- `app/views/` - presentation layer
- `app/core/` - router, base classes, DB connection
- `config/config.php` - app and database configuration
- `sql/schema.sql` - database schema

## Setup

1. Create the database and tables:
   - Run `sql/schema.sql` in MySQL.
2. Update database credentials in `config/config.php`.
3. Start PHP built-in server from project root:
   - `php -S localhost:8000 -t public`
4. Open:
   - `http://localhost:8000`

## Notes

- `document_path` in patient records stores file path references.
- For real file uploads, add upload handling in `PatientController`.
