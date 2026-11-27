# FlavorHub — Food & Recipes Dynamic Website

A responsive dynamic web platform for browsing, searching, and managing cooking recipes, built using **PHP**, **MySQL (PDO)**, and **Bootstrap 5**.

## Features
- **Public Homepage (`index.php`):** Browse published recipes with category filtering and live keyword search.
- **Recipe Details Page (`post.php`):** View full ingredients checklist, prep time, and step-by-step cooking instructions.
- **Admin Dashboard (`admin.php`):** Add new food categories (`categories.php`), publish new recipes (`add_post.php`), and delete existing posts with confirmation (`delete_post.php`).

## How to Run Locally (XAMPP)
1. Place all files inside a folder in `C:\xampp\htdocs\food_project\`.
2. Start **Apache** and **MySQL** from XAMPP Control Panel.
3. Open `http://localhost/phpmyadmin` and import `database.sql`.
4. Visit `http://localhost/food_project/index.php` in your browser.
