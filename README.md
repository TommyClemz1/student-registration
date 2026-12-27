\# Student Registration Module



Register, find and update students. Built with PHP and MySQL (XAMPP).



\## How to run

1\. Put this folder in `C:\\xampp\\htdocs\\student-registration`.

2\. Start Apache and MySQL in XAMPP.

3\. In phpMyAdmin, run the SQL in `schema.sql`.

4\. Open http://localhost/student-registration/public/



\## How to test

Run these in Git Bash from the project folder, with MySQL running:



```

curl -L -o phpunit.phar https://phar.phpunit.de/phpunit-11.phar

/c/xampp/php/php.exe phpunit.phar tests

```



\## Project structure

\- `src/Student.php`: student data and mandatory fields

\- `src/Database.php`: database connection

\- `src/StudentRepository.php`: SQL queries

\- `src/StudentService.php`: business rules

\- `public/index.php`: web page

\- `tests/`: unit and integration tests



\## Assumptions

\- Admission number, first name and surname are mandatory.

\- The administrator types the admission number; the system does not generate it.

\- Admission numbers cannot be changed after registration.

\- Upper and lower case are treated as the same admission number.

\- There is no login. A real system should allow only authorised administrators.

\- The database settings are for local XAMPP use only.

