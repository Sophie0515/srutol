# srutol – Personal Portfolio with an Admin Dashboard

IT 110 Final Project by **Sophie P. Rutol** (4th Year, BS Information
Systems)
Hosted app: [paste your .laravel.cloud link here]

## Built with

Laravel 13, Laravel Vue Starter Kit (Inertia + Vue 3), FormKit, Laravel Form
Requests, SQLite (local).

## Database - Local: **SQLite** (file: `database/database.sqlite`). No database server

needed. - Hosted: Laravel Cloud Serverless Postgres. - Tables: `users` (starter kit, plus `is_owner`), `projects` (title,
description, category, project_url), `messages` (bonus inbox).

## Setup and run (local, with Laravel Herd)

1. Clone the repo into your Herd folder: `git clone [repo link] srutol`
2. `cd srutol`
3. `composer install`
4. `npm install`
5. Copy the env file: `cp .env.example .env` (Windows: `copy .env.example 
   .env`)
6. `php artisan key:generate`
7. Create the database and demo accounts: `php artisan migrate --seed`
   (answer **yes** to create database.sqlite)
8. `npm run dev`
9. Open http://srutol.test

## Demo owner account

The seeder (`database/seeders/DatabaseSeeder.php`) creates: - Owner: owner@srutol.test / password - Non-owner (for testing): visitor@srutol.test / password

## Screenshots

![Public portfolio](screenshots/portfolio.png)
![Dashboard - Manage Projects](screenshots/dashboard.png)

## Browser checks

| Check                       | Result                                                       |
| --------------------------- | ------------------------------------------------------------ |
| 47 / 53                     |
| Add, edit, delete a project | Passed. Each change shows on the portfolio                   |
| after refresh.              |
| Invalid project (no title)  | Passed. "Please enter a project title." shows                |
| and nothing is saved.       |
| Owner access                | Passed. Signed-out visitors go to Log in; the non-owner gets |

403. |
     | Layout | Passed. Usable at phone (390px) and desktop widths. |

## Bonus - Contact and Inbox: visitors send messages; the owner reads them at /inbox

and marks them as read. - Hosting: deployed on Laravel Cloud (link above)
