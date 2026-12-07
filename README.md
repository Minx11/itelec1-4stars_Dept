Group Name: 4stars Dept
Group Members:

* Liz Jasmin Cabag
* Ray Gabriel Eturma
* Christelle Anne Papelleras
* Joswei Loi Rabaya

**Setup Steps (Milestone 2)**

Requirements: PHP 8.2 or higher, Composer, Git, and XAMPP (Apache and MySQL).

**For the project lead**

1. Create the Laravel project inside the repository:
   ```bash
   composer create-project laravel/laravel temp-laravel
   ```
   Copy everything from `temp-laravel` into the repository folder, keep this README, then delete `temp-laravel`.
2. Set MySQL in `.env.example` (leave the password blank). Never commit `.env`:
   ```
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=canteen_db
   DB_USERNAME=root
   DB_PASSWORD=
   ```
3. Push the Laravel project so the members can pull it:
   ```bash
   git add .
   git commit -m "Add Laravel project with MySQL .env.example"
   git push
   ```
4. Invite every member as a collaborator (Settings → Collaborators) and ask them to pull the project.
5. Check that every member has pushed at least one commit.
6. Before tagging, pull everyone's work and test it:
   ```bash
   git pull
   php artisan migrate:fresh --seed
   ```
   The command must finish with no errors.
7. Commit and push the README:
   ```bash
   git add README.md
   git commit -m "Add README setup steps"
   git push
   ```
8. Tag the milestone only after everyone's work is pushed, then push the tag:
   ```bash
   git tag m2
   git push origin m2
   ```
9. Check that the tag link opens: https://github.com/Minx11/itelec1-4stars_Dept/tree/m2

**For group members**

1. Accept the GitHub collaborator invitation for this repository. Without it, `git push` fails with a 403 error.
2. Clone the repository and install the packages:
   ```bash
   git clone https://github.com/Minx11/itelec1-4stars_Dept.git
   cd itelec1-4stars_Dept
   composer install
   ```
3. Create your own environment file and app key:
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
4. Start Apache and MySQL in XAMPP. In phpMyAdmin, create an empty database named `canteen_db`. Do not create tables by hand.
5. Open your `.env` and set the database section. Use your own MySQL password if you have one:
   ```
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=canteen_db
   DB_USERNAME=root
   DB_PASSWORD=
   ```
6. Build the tables and load the sample catalog data:
   ```bash
   php artisan migrate:fresh --seed
   ```
7. Set your Git identity so your commits count for you:
   ```bash
   git config --global user.name "Your Full Name"
   git config --global user.email "email-used-on-your-github"
   ```
8. Make your changes, then push them:
   ```bash
   git pull
   git add .
   git commit -m "Describe what you did"
   git push
   ```
   Always run `git pull` before `git push`. Check `git status` first and make sure `.env` is not listed.
9. Confirm your commit appears on GitHub under your name.

**Database**

Tables: `categories` and `menu_items` (one category has many menu items).

Never commit `.env`. It holds your own local passwords.
