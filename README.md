# Threefold Portfolio

A responsive CodeIgniter 4 portfolio for three City College of Calapan students. It includes individual profiles, a MySQL-backed projects page, a validated contact form, school information, and developer profiles.

## Group Members

- Steve Johnsen M. Montales
- Chartel Mae O. Santero
- Rosa Mae Q. Ignacio

## Module Ownership

Suggested division of work; update this table to match the group's actual assignments and merged work:

| Member | Suggested modules |
| --- | --- |
| Steve Johnsen M. Montales | Home/About page, shared layout, and styling |
| Chartel Mae O. Santero | Projects page, project database, model, and entity |
| Rosa Mae Q. Ignacio | Contact form, Our School page, and Developer Info page |

## Installation and Setup

### Requirements

- PHP 8.2 or newer
- Composer
- MySQL and the PHP `mysqli` extension
- PHP `intl` and `mbstring` extensions

Check PHP extensions with `php -m`. If `mysqli` is missing, enable it in the `php.ini` used by the PHP executable running `spark`, then restart the terminal.

### Install

1. Clone the group repository and enter the project directory:

   ```powershell
   git clone <repository-url> threefold-portfolio
   Set-Location threefold-portfolio
   ```

2. Install PHP dependencies and create the local environment file:

   ```powershell
   composer install
   Copy-Item env .env
   ```

3. Create a MySQL database:

   ```sql
   CREATE DATABASE threefold_portfolio
       CHARACTER SET utf8mb4
       COLLATE utf8mb4_general_ci;
   ```

4. Edit `.env` with your local settings. Do not commit credentials:

   ```ini
   CI_ENVIRONMENT = development
   app.baseURL = 'http://localhost:8080/'
   database.default.hostname = localhost
   database.default.database = threefold_portfolio
   database.default.username = root
   database.default.password = your_local_password
   database.default.DBDriver = MySQLi
   database.default.port = 3306
   ```

5. Create the projects table and insert the clearly labelled sample projects:

   ```powershell
   php spark migrate
   php spark db:seed ProjectsSeeder
   ```

6. Start the development server and open `http://localhost:8080`:

   ```powershell
   php spark serve
   ```

The projects page reads from MySQL. The contact form validates submissions but does not store them or send email.

## Pages

- `/` - Home and About, with a section for each member
- `/people/steve-montales`, `/people/chartel-santero`, `/people/rosa-ignacio` - individual profiles
- `/projects` - projects loaded through `ProjectModel`
- `/contact` - Name, Email, Subject, and Message form with server-side validation
- `/school` - City College of Calapan Vision, Mission, Philosophy, and Core Values
- `/developers` - member profiles, skills, and supplied public contact information

Project examples and profile roles, bios, and skills are editable draft content. Replace them with verified team information before final submission. GitHub usernames and student details are omitted until the members provide the information they want published.

## OOP Concepts Map

Line numbers refer to the current source files.

| Concept | Where it appears |
| --- | --- |
| Encapsulation with public getters and setters | `app/Entities/Project.php`, lines 15-111 |
| Inheritance from a CodeIgniter Entity | `app/Entities/Project.php`, line 9 |
| Inheritance from the CodeIgniter Model | `app/Models/ProjectModel.php`, line 9 |
| Abstraction through an interface | `app/Contracts/PortfolioItemInterface.php`, lines 5-18 |
| Project model's interface contract | `app/Models/ProjectModel.php`, lines 31-37; `app/Entities/Project.php`, line 9 |
| Namespaces and application classes | `app/Controllers/Projects.php`, line 3; `app/Models/MemberDirectory.php`, line 3 |
| MVC routes | `app/Config/Routes.php`, lines 6-12 |
| Validation in a controller | `app/Controllers/Contact.php`, lines 17-28 |

## Git Workflow

Create a feature branch for each member's work, commit meaningful changes on multiple days, and use pull requests for review before merging to `main`. Each member should make at least 10 meaningful commits across at least 3 calendar days, have at least 1 merged pull request, and review at least 1 teammate's pull request. Do not create placeholder commits to meet the count. Enable branch protection on `main` if the group repository supports it.
