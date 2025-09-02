Fullstack Intern Task - Minimal Example (CodeIgniter-style backend + React frontend)
------------------------------------------------------------------------------
Contents:
- backend/      : Minimal CodeIgniter-like scaffold (PHP) with JWT auth example
- frontend/     : React app scaffold (minimal) with Register/Login and two data tables
- database.sql  : SQL to create tables and sample data
- README.md     : This file

NOTE:
- This is a minimal example to help you implement the full task. It is NOT a full CodeIgniter install.
- To run the backend you'll need PHP (>=7.4), and to make the "public" folder the web root.
- For a real CodeIgniter project, replace the backend folder with a proper CodeIgniter 4 app and copy controllers/models.

Backend quick run (development):
1. Install PHP and Composer.
2. Serve backend/public with PHP built-in server:
   cd backend
   php -S localhost:8000 -t public
3. Edit backend/config.php to set DB credentials and JWT secret.

Frontend quick run:
1. cd frontend
2. npm install
3. npm start
(or use yarn)

Database:
- Create a MySQL or PostgreSQL database and run database.sql to create tables.
- Update backend/config.php with DB credentials.
