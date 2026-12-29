# Core PHP PDO Start

A small website in plain PHP, with no framework. It shows how a router, controllers, views and a MySQL database work together. The code has comments that explain each important part.

## What it does

- Opens the Home, About and Contact pages through a simple router
- Shows a 404 page for any other URL
- Connects to MySQL with PDO and lists the posts on the Home page

## What you need

- PHP 8.0 or newer, with the `pdo_mysql` extension
- MySQL, running on your computer
- An internet connection, because the page styles (Tailwind CSS) load online

## Setup

**1. Download the project**

```
git clone https://github.com/waqasaslamk/Core-PHP-PDO-Start.git
cd Core-PHP-PDO-Start
```

**2. Create your config file**

Copy `config.example.php` and name the copy `config.php`:

```
cp config.example.php config.php
```

Open `config.php` and type your MySQL username and password. Git ignores this file, so your password is never uploaded.

**3. Create the database**

```
php setup-database.php
```

This creates the `myapp` database, the `posts` and `users` tables, and two sample posts. Your MySQL user needs permission to create a database. It is safe to run again, because it never deletes existing data.

**4. Start the website**

```
php -S localhost:8000
```

Open http://localhost:8000 in your browser. Press `Ctrl + C` in the terminal to stop the server.

## How a page loads

1. `index.php` receives every request and loads the router.
2. `router.php` matches the URL to a controller.
3. The controller prepares the data. The Home controller reads the posts from MySQL.
4. The view prints the HTML.

## Files

| File or folder | What it is for |
|---|---|
| `index.php` | Entry point for every request |
| `router.php` | List of URLs and the controller for each one |
| `controllers/` | Prepare the data for each page |
| `views/` | HTML for each page |
| `views/partials/` | Shared parts: head, navigation, banner and footer |
| `Database.php` | Connects to MySQL and runs queries |
| `functions.php` | Helper functions |
| `config.example.php` | Example settings to copy to `config.php` |
| `setup-database.php` | Creates the database and tables |

## Database tables

| Table | Columns |
|---|---|
| `posts` | `id`, `title` |
| `users` | `id`, `username`, `admin` (0 = normal user, 1 = admin) |

The `users` table starts empty, and the pages do not use it yet.

## Common problems

| Problem | What to do |
|---|---|
| `Access denied for user` | Check the username and password in `config.php` |
| `Unknown database 'myapp'` | Run `php setup-database.php` |
| `could not find driver` | Turn on the `pdo_mysql` extension in `php.ini` |
| `Address already in use` | Use another port, such as `php -S localhost:8080` |

This project is for learning. PHP's built-in server and the Tailwind CDN script are not meant for a live website.

## Contact

<img src="https://waqasaslamk.com/waqasaslamk.com.png" alt="Waqas Aslam" width="120">

**Waqas Aslam**, web developer working with PHP, WordPress and Laravel

- Website: [waqasaslamk.com](https://waqasaslamk.com)
- GitHub: [@waqasaslamk](https://github.com/waqasaslamk)
- Email: [waqasaslamdev@gmail.com](mailto:waqasaslamdev@gmail.com)
