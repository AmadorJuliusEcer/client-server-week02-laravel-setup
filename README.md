# Client-Server Week 02: Laravel Setup

## 1. Project Title

**Client-Server Week 02: Laravel Installation and Setup**

---

# 2. Introduction

## Brief Overview of Laravel

Laravel is a free and open-source PHP web application framework designed to simplify modern web development. It follows the Model-View-Controller (MVC) architectural pattern and provides built-in features such as routing, authentication, database migrations, templating with Blade, and security tools. Laravel helps developers build secure, scalable, and maintainable web applications efficiently.

## Importance of Client-Server Technologies

Client-server technology is the foundation of modern web applications. The client sends requests to the server, while the server processes those requests and returns the appropriate response. This architecture enables centralized data management, efficient communication, improved security, and better scalability for web applications.

## Purpose of the Project

The purpose of this project is to install and configure the Laravel development environment, create a functional Laravel application, understand the basic project structure, and gain hands-on experience using Git and GitHub for version control.

---

# 3. Objectives

By the end of this activity, the following objectives were achieved:

1. Successfully installed PHP, Composer, Laravel, Git, MySQL, and Visual Studio Code.
2. Created a new Laravel project using Composer.
3. Customized the default Laravel homepage using Blade.
4. Learned the basic Laravel project folder structure.
5. Used Git and GitHub to manage and upload the project repository.

---

# 4. Development Environment

| Software | Version |
|-----------|---------|
| Operating System | Windows 11 Pro |
| PHP | 8.5.9 |
| Laravel | 13.x |
| Composer | 2.10.2 |
| Git | 2.55.0 |
| MySQL | 8.x |
| Visual Studio Code | Latest Version |

---

# 5. Installation Steps

### Step 1: Install and Verify XAMPP
Downloaded and installed XAMPP to set up the local development environment, including Apache, MySQL, and PHP.

### Step 2: Install and Verify PHP
Configured PHP and verified the installation by running:

```bash
php -v
```

### Step 3: Install and Verify Composer
Installed Composer and confirmed the installation using:

```bash
composer --version
```

### Step 4: Install and Verify Laravel
Created a new Laravel 13 project using Composer:

```bash
composer create-project laravel/laravel EcerLaravel "^13.0"
```

Verified the Laravel installation by running:

```bash
php artisan --version
```

### Step 5: Install and Verify Visual Studio Code
Installed Visual Studio Code as the primary code editor and opened the Laravel project for development.

### Step 6: Install and Verify Git
Installed Git for Windows and verified the installation by running:

```bash
git --version
```

### Step 7: Install and Verify MySQL
Installed MySQL through XAMPP and confirmed that the MySQL service was available for local database development.

### Step 8: Create and Run the Laravel Project
Started the Laravel development server using:

```bash
php artisan serve
```

Then verified that the application was accessible at:

```text
http://127.0.0.1:8000
```

### Step 9: Customize the Homepage
Modified the default Laravel homepage (`resources/views/welcome.blade.php`) by adding the required student information and applying a modern beige-themed user interface.

### Step 10: Push the Project to GitHub
Initialized the Git repository, created meaningful commits, connected the project to the GitHub repository, and pushed all changes to GitHub.

**Note:** Screenshots corresponding to each installation step are included in the **Screenshots/** folder of this repository.

# 6. Project Structure

### app/

Contains the application's core logic including controllers, models, middleware, and other business logic.

### routes/

Contains the application's route definitions that determine how requests are handled.

### resources/

Contains Blade templates, CSS, JavaScript, and other frontend resources.

### public/

Contains publicly accessible files including the application's entry point (`index.php`), images, CSS, and JavaScript assets.

### config/

Contains configuration files for the Laravel application such as database, mail, cache, and application settings.

### database/

Contains database migrations, seeders, and factories used for managing the application's database.

---

# 7. Problems Encountered

### Problem 1
Composer could not detect PHP because it was not added to the system PATH.

### Problem 2
The OpenSSL and Zip PHP extensions were not enabled, preventing Composer from downloading Laravel.

### Problem 3
Git authentication failed when pushing the project to GitHub because the wrong GitHub account credentials were being used.

---

# 8. Solutions

### Solution 1
Added the PHP installation directory to the Windows Environment Variables (PATH) and restarted the terminal.

### Solution 2
Configured the `php.ini` file by enabling the required PHP extensions (`openssl` and `zip`) and verified them using the `php -m` command.

### Solution 3
Updated the Git configuration and authenticated using the correct GitHub account before pushing the repository.

---

# 9. Screenshots

| Screenshot | Description |
|------------|-------------|
| step1-xampp.png | XAMPP installation |
| step2-php_version.png | Install and verify PHP |
| step3-composer_version.png | Install and verify Composer |
| step4-laravel_version.png | Install and verify Laravel |
| step5-git_version.png | Install and verify Git |
| step6-mysql_version.png | Install and verify MySQL |
| step7-run_project.png | Running the Laravel application |
| step8-run_laravel.png | Laravel development server running |
| step9-Homepage_modify.png | Customized Laravel homepage |
| github.png | GitHub repository |

---

# 10. Reflection

This activity helped me learn how to set up a complete Laravel development environment. I installed and configured PHP, Composer, Laravel, Git, MySQL, and Visual Studio Code. I also learned how these tools work together to create and run a Laravel application. Creating my first Laravel project and customizing the homepage gave me a better understanding of the basic structure of the framework and how client-server applications work.

During the installation process, I encountered several challenges. One problem was that Composer could not recognize PHP because it was not properly added to the system PATH. I also experienced issues with missing PHP extensions, such as OpenSSL and Zip, which prevented Laravel from being installed successfully. Another challenge was connecting my project to GitHub because of authentication issues. Although these problems were difficult at first, I solved them by checking the documentation, following installation guides, and carefully configuring my development environment. These experiences improved my troubleshooting and problem-solving skills.

Laravel is important in client-server development because it provides a simple and organized way to build web applications. It uses the MVC architecture, making projects easier to understand, maintain, and expand. Laravel also includes useful features such as routing, Blade templates, authentication, and database management, which help developers build applications more efficiently.

Overall, this activity gave me practical experience in using Laravel and other development tools. It also taught me the importance of proper installation, configuration, and version control using Git and GitHub. The knowledge and skills I gained from this activity will help me in future software development projects because I now have a better understanding of how to set up a development environment, manage project files, and build web applications using a modern framework like Laravel.

---

# 11. References

Laravel. (2025). *Laravel Documentation*. https://laravel.com/docs

PHP Documentation Group. (2025). *PHP Manual*. https://www.php.net/docs.php

Composer. (2025). *Composer Documentation*. https://getcomposer.org/doc/

Git. (2025). *Git Documentation*. https://git-scm.com/doc