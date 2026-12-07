Group Name: 4stars Dept
Group Members:

* Liz Jasmin Cabag
* Ray Gabriel Eturma
* Christelle Anne Papelleras
* Joswei Loi Rabaya




\## Setup Steps (Milestone 2)



Requirements: PHP 8.2 or higher, Composer, Git, and XAMPP (Apache and MySQL).



\### For the project lead



1\. Create the Laravel project inside the repository:

&#x20;  ```bash

&#x20;  composer create-project laravel/laravel temp-laravel

&#x20;  ```

&#x20;  Copy everything from `temp-laravel` into the repository folder, keep this README, then delete `temp-laravel`.

2\. Set MySQL in `.env.example` (leave the password blank). Never commit `.env`:

&#x20;  ```

&#x20;  DB\_CONNECTION=mysql

&#x20;  DB\_HOST=127.0.0.1

&#x20;  DB\_PORT=3306

&#x20;  DB\_DATABASE=canteen\_db

&#x20;  DB\_USERNAME=root

&#x20;  DB\_PASSWORD=

&#x20;  ```

3\. Push the Laravel project so the members can pull it:

&#x20;  ```bash

&#x20;  git add .

&#x20;  git commit -m "Add Laravel project with MySQL .env.example"

&#x20;  git push

&#x20;  ```

4\. Invite every member as a collaborator (Settings → Collaborators) and ask them to pull the project.

5\. Check that every member has pushed at least one commit.

6\. Before tagging, pull everyone's work and test it:

&#x20;  ```bash

&#x20;  git pull

&#x20;  php artisan migrate:fresh --seed

&#x20;  ```

&#x20;  The command must finish with no errors.

7\. Commit and push the README:

&#x20;  ```bash

&#x20;  git add README.md

&#x20;  git commit -m "Add README setup steps"

&#x20;  git push

&#x20;  ```

8\. Tag the milestone only after everyone's work is pushed, then push the tag:

&#x20;  ```bash

&#x20;  git tag m2

&#x20;  git push origin m2

&#x20;  ```

9\. Check that the tag link opens: https://github.com/Minx11/itelec1-4stars\_Dept/tree/m2



\### For group members



1\. Accept the GitHub collaborator invitation for this repository. Without it, `git push` fails with a 403 error.

2\. Clone the repository and install the packages:

&#x20;  ```bash

&#x20;  git clone https://github.com/Minx11/itelec1-4stars\_Dept.git

&#x20;  cd itelec1-4stars\_Dept

&#x20;  composer install

&#x20;  ```

3\. Create your own environment file and app key:

&#x20;  ```bash

&#x20;  cp .env.example .env

&#x20;  php artisan key:generate

&#x20;  ```

4\. Start Apache and MySQL in XAMPP. In phpMyAdmin, create an empty database named `canteen\_db`. Do not create tables by hand.

5\. Open your `.env` and set the database section. Use your own MySQL password if you have one:

&#x20;  ```

&#x20;  DB\_CONNECTION=mysql

&#x20;  DB\_HOST=127.0.0.1

&#x20;  DB\_PORT=3306

&#x20;  DB\_DATABASE=canteen\_db

&#x20;  DB\_USERNAME=root

&#x20;  DB\_PASSWORD=

&#x20;  ```

6\. Build the tables and load the sample catalog data:

&#x20;  ```bash

&#x20;  php artisan migrate:fresh --seed

&#x20;  ```

7\. Set your Git identity so your commits count for you:

&#x20;  ```bash

&#x20;  git config --global user.name "Your Full Name"

&#x20;  git config --global user.email "email-used-on-your-github"

&#x20;  ```

8\. Make your changes, then push them:

&#x20;  ```bash

&#x20;  git pull

&#x20;  git add .

&#x20;  git commit -m "Describe what you did"

&#x20;  git push

&#x20;  ```

&#x20;  Always run `git pull` before `git push`. Check `git status` first and make sure `.env` is not listed.

9\. Confirm your commit appears on GitHub under your name.



\### Database



Tables: `categories` and `menu\_items` (one category has many menu items).



Never commit `.env`. It holds your own local passwords.

