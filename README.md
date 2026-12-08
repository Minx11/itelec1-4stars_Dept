# UCLM Campus Canteen Online Canteen Ordering System For UCLM

**Group Name:** 4stars Dept

**Group Members:**
- Liz Jasmin Cabag
- Ray Gabriel Eturma
- Christelle Anne Papelleras
- Joswei Loi Rabaya

**GitHub Repository:** https://github.com/Minx11/itelec1-4stars_Dept

**Project Description**

The UCLM Campus Canteen Ordering System is a web-based application developed using Laravel and MySQL. It allows students and staff to browse available food and drinks, place orders, and check their order status. It also provides an admin section for managing menu items and customer orders.

**Requirements**

Before setting up the project, make sure you have installed:

- PHP 8.2 or higher
- Composer
- Git
- XAMPP (Apache and MySQL)
- Node.js and npm

**Setup Instructions**

**1. Clone the Repository**

```bash
git clone https://github.com/Minx11/itelec1-4stars_Dept.git
cd itelec1-4stars_Dept
```

**2. Install Dependencies**

Install the Laravel packages:

```bash
composer install
```

Install frontend dependencies:

```bash
npm install
```

**3. Configure the Environment**

Create your own `.env` file using the example:

```bash
cp .env.example .env
```

For Windows PowerShell:

```powershell
Copy-Item .env.example .env
```

Generate the application key:

```bash
php artisan key:generate
```

**4. Configure the MySQL Database**

1. Open XAMPP.
2. Start Apache and MySQL.
3. Open phpMyAdmin.
4. Create a database named `canteen_db`.
5. Open the `.env` file and configure the database settings:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=canteen_db
DB_USERNAME=root
DB_PASSWORD=
```

Use your own MySQL password if you have one.

**5. Run Migrations and Seeders**

Create the database tables and insert the sample catalog records:

```bash
php artisan migrate --seed
```

**6. Build Frontend Assets**

```bash
npm run build
```

**7. Start the Laravel Server**

```bash
php artisan serve
```

Open your browser and visit:

http://127.0.0.1:8000

**System Features**

**Public Pages**
- Home page
- About page
- Food and drinks catalog
- Search and category filtering
- Contact Us form
- Online food ordering
- Order status page

**Admin Management**
- Admin dashboard
- Add new catalog items
- View catalog items
- Edit catalog items
- Delete catalog items
- Update customer order statuses

**Web Service**
- JSON endpoint for retrieving catalog data from the database

**Sessions and Security**
- Flash messages after successful operations
- Session-based customer name and order reference storage
- CSRF protection on forms
- Escaped output using Blade syntax
- Protected database queries
- `.env` excluded from Git tracking

**Database**

The project uses MySQL as its database management system.

The database includes categories and menu items, with a one-to-many relationship where one category can have multiple menu items.

Additional tables support the system's other features, including customer orders and contact submissions.

Database tables are created using Laravel migrations, while sample catalog records are inserted using seeders.

**Important Notes**

- Always make sure MySQL is running before starting the application.
- Never commit or upload your `.env` file to GitHub.
- Use `.env.example` as the reference for environment configuration.
- Run migrations and seeders when setting up the project for the first time.
- Run `git pull` before starting new work to get the latest changes.
- Commit and push your changes so other group members can access them.

**Group Repository**

https://github.com/Minx11/itelec1-4stars_Dept
