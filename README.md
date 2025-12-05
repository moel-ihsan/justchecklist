# justchecklist

**justchecklist** is a simple and minimalistic web-based checklist application, built with [CodeIgniter 3 (CI3)](https://codeigniter.com/) as its core framework. It allows users to create, manage, and track everyday checklists easily.

## Features

- Create and manage multiple checklists
- Add, edit, and delete checklist items
- Mark items as complete or incomplete
- Responsive design for desktop and mobile
- Simple and clean user interface

## Technology Stack

- **CodeIgniter 3** (PHP Framework)
- **HTML**, **CSS/SCSS**
- **JavaScript**
- **MySQL** (or compatible database)

Language composition (est.):  
HTML 78.2% &mdash; PHP 17.4% &mdash; CSS 1.9% &mdash; SCSS 1.4% &mdash; JavaScript 1.1%

---

## Setup Instructions

Follow these steps to set up **justchecklist** on your local machine or server:

### 1. Clone the Repository

```bash
git clone https://github.com/moel-ihsan/justchecklist.git
```

### 2. Move Files to Your Web Server

Transfer the project files into your web server’s public directory (e.g., `htdocs`, `public_html`, etc.).

### 3. Import the Database

Create a new database for the application (e.g., `justchecklist`), then import the provided migration file:

- Using phpMyAdmin: Use the **Import** feature and select `justchecklist.sql`.
- Using MySQL CLI:
    ```bash
    mysql -u your_username -p justchecklist < justchecklist.sql
    ```

### 4. Configure the Database Connection

Edit `application/config/database.php` and set your database credentials:
```php
'hostname' => 'localhost',
'username' => 'your_username',
'password' => 'your_password',
'database' => 'justchecklist',
```

### 5. Set the Base URL

Update `application/config/config.php` with your actual base URL:
```php
$config['base_url'] = 'http://localhost/justchecklist/';
```

### 6. Ensure Core Files Are Present

- `system` folder (CodeIgniter core)
- `application` folder (Controllers, Models, Views, Libraries, Helpers)
- `index.php` (project root)
- All custom files and `justchecklist.sql` are in the repository

### 7. Run the Application

Navigate to your base URL (e.g., `http://localhost/justchecklist/`) in your browser and get started!

---

## Troubleshooting

- Ensure your web server runs a compatible PHP version (7.x or later recommended).
- Check file and directory permissions if you encounter access issues.
- Verify database credentials and imported tables.
- For production use, secure the `system` and `application` directories according to [CodeIgniter’s best practices](https://codeigniter.com/userguide3/general/security.html).

---

## Contributing

Contributions and suggestions are welcome!  
Fork the repository, create a branch, and submit a pull request.

## License

This project is licensed under the MIT License. See the [LICENSE](LICENSE) file for details.

## Author

Developed by [moel-ihsan](https://github.com/moel-ihsan)

---

**Enjoy using justchecklist to organize your tasks!**