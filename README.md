<div align = "center">
  
  # 🕋 UmrahBISA

**Company Profile Website & Content Management System (CMS)**  
*Developed for PT. Alzam Mandiri Wisata*

[![PHP](https://img.shields.io/badge/PHP-8.0%2B-777BB4?style=flat-square&logo=php&logoColor=white)](https://www.php.net/)
[![MySQL](https://img.shields.io/badge/Database-MySQL-4479A1?style=flat-square&logo=mysql&logoColor=white)](https://www.mysql.com/)
[![Bootstrap](https://img.shields.io/badge/Bootstrap-5.3.3-7952B3?style=flat-square&logo=bootstrap&logoColor=white)](https://getbootstrap.com/)
[![JavaScript](https://img.shields.io/badge/JavaScript-Vanilla-F7DF1E?style=flat-square&logo=javascript&logoColor=black)]

</div>

---

## 📖 Table of Contents

- [About the Project](#-about-the-project)
- [Key Features](#-key-features)
- [Technology Stack](#-technology-stack)
- [Project Structure](#-project-structure)
- [Database Structure](#-database-structure)
- [Local Installation](#-local-installation)
- [Admin Dashboard](#-admin-dashboard)
- [Search Functionality](#-search-functionality)
- [Security](#-security)
- [Deployment](#-deployment)
- [Troubleshooting](#-troubleshooting)

---

## 🚀 About the Project

**UmrahBISA** is a company profile website and content management system developed for **PT. Alzam Mandiri Wisata**.
The platform provides information about Umrah packages, Hajj programs, travel articles, photo galleries, and official travel agents.
Built with PHP Native and MySQL, UmrahBISA also includes an integrated administrator dashboard that allows authorized users to manage website content dynamically without manually editing the source code.
The project focuses on providing accessible information, responsive user interfaces, and straightforward content management.

---

## 🌟 Key Features

### 👤 Public Website

- **Homepage:** Introduces UmrahBISA, highlights featured Umrah packages, and displays the latest articles.
- **About Us:** Provides company information, business background, and legal documentation.
- **Umrah Packages:** Displays available packages and their information, including prices, facilities, departure schedules, and other details.
- **Hajj Special Program:** Provides information about Hajj programs, requirements, and available services.
- **Article Management:** Displays published articles and individual article detail pages.
- **Photo Gallery:** Displays travel documentation with category filtering and an interactive lightbox.
- **Official Agent Directory:** Provides an agent directory with client-side search functionality.
- **Global Search:** Allows visitors to search available Umrah packages, published articles, and website content.
- **WhatsApp Integration:** Provides direct communication through WhatsApp links.
- **Responsive Design:** Optimized layouts for desktop and mobile devices.

### 🛠 Administrator Dashboard

The administration panel provides content management capabilities through a dedicated interface.

**1. Authentication**
- Administrator login and logout.
- Automatic initial administrator account creation when no admin account exists.
- Password hashing using PHP `password_hash()`.
- Password verification using `password_verify()`.

**2. Umrah Package Management**
- Create, read, update, and delete packages.
- Manage package names, categories, prices, departure dates, hotels, airlines, and facilities.
- Set package publication status (`aktif` / `draft`).
- Mark selected packages as featured.

**3. Article Management**
- Create, read, update, and delete articles.
- Manage article titles, categories, authors, publication dates, and content.
- Set publication status (`terbit` / `draft`).
- Upload article cover images.

**4. Gallery Management**
- Add, update, and delete gallery entries.
- Manage gallery titles and photographs.
- Display gallery content dynamically from the database.

**5. Media Upload**
- Supports JPG, PNG, and WebP image formats.
- Maximum upload size of 2 MB.
- Automatically generated filenames to avoid filename conflicts.
- Supports external image URLs in the administrator interface.

---

## 🛠 Technology Stack

| Category | Technology |
|---|---|
| Backend | PHP Native 8.0+ |
| Database | MySQL |
| Database Connection | PDO (PHP Data Objects) |
| Frontend | HTML5, CSS3 |
| Styling Framework | Bootstrap 5.3.3 |
| Client-side Scripting | Vanilla JavaScript |
| Typography | Google Fonts – Plus Jakarta Sans |
| Icons & Images | Custom image assets |
| Local Development | MAMP / XAMPP / Laragon |
| Production Hosting | PHP & MySQL Hosting |

---

## 📂 Project Structure

```text
FinalProject/
│
├── admin/                         # Administrator dashboard
│   ├── index.php                  # CMS and CRUD operations
│   ├── login.php                  # Administrator authentication
│   └── logout.php                 # Session logout
│
├── assets/
│   ├── bootstrap/                 # Local Bootstrap assets
│   │   ├── css/
│   │   └── js/
│   │
│   └── img/                       # Website images and branding
│       ├── LogoUmrahBisa.png
│       ├── favicon.png
│       ├── hero-image.jpg
│       ├── haji-khusus.png
│       ├── brosur-umrah-musim-baru-2027.png
│       └── umrah-itikaf-akhir-ramadhan-by-hainan.webp
│
├── css/                           # Modular stylesheets
│   ├── base.css                   # Global styles and navbar
│   ├── main.css                   # Homepage styles
│   ├── about.css                  # About page styles
│   ├── artikel.css                # Article page styles
│   ├── paket-umrah.css             # Umrah package styles
│   ├── haji-khusus.css             # Hajj program styles
│   ├── galeri.css                 # Gallery styles
│   ├── daftar-agen.css             # Agent directory styles
│   └── admin.css                  # Administrator dashboard styles
│
├── js/                            # Client-side JavaScript
│   ├── app.js                     # Agent search functionality
│   └── galeri.js                  # Gallery filtering and lightbox
│
├── pages/                         # Public website pages
│   ├── about.php                  # Company profile
│   ├── paket-umrah.php             # Umrah package listing
│   ├── haji-khusus.php             # Special Hajj information
│   ├── artikel.php                # Article listing
│   ├── artikel-detail.php          # Article detail
│   ├── galeri.php                 # Photo gallery
│   ├── daftar-agen.php             # Official agent directory
│   └── search.php                 # Search results
│
├── uploads/                       # Uploaded media files
│   └── .htaccess                  # Restricts PHP execution
│
├── .gitignore                     # Git exclusion rules
├── config.php                     # Database configuration
├── database-hosting.sql           # Database schema and initial data
└── index.php                      # Main homepage
```

---

## 🗄 Database Structure

UmrahBISA uses MySQL to store website content and administrator information.

The database consists of four tables:

| Table | Description |
|---|---|
| `admin` | Stores administrator usernames and hashed passwords |
| `paket` | Stores Umrah package information |
| `artikel` | Stores article content and publication status |
| `galeri` | Stores gallery titles and image references |

### Package Status

- `aktif`: Package is displayed on the public website.
- `draft`: Package is stored but not publicly displayed.

### Article Status

- `terbit`: Article is published and visible to visitors.
- `draft`: Article is saved but not publicly displayed.

**Important:** The current `database-hosting.sql` creates the `admin`, `paket`, and `artikel` tables. The `galeri` table must also be created for the gallery and its admin management features to work.

Use the following SQL:

```sql
CREATE TABLE IF NOT EXISTS galeri (
    id INT AUTO_INCREMENT PRIMARY KEY,
    judul VARCHAR(200) NOT NULL,
    gambar VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
```

---

## ⚙️ Local Installation

### Requirements

Before installing the project, make sure you have:

- PHP 8.0 or newer.
- MySQL or MariaDB.
- Apache web server.
- PHP PDO MySQL extension.
- PHP Fileinfo extension.
- A local development environment such as MAMP, XAMPP, or Laragon.

### 1. Clone the Repository

```bash
git clone https://github.com/USERNAME/REPOSITORY.git
```

Navigate into the project directory:

```bash
cd FinalProject
```

Replace the repository URL with your actual GitHub repository.

### 2. Move the Project

For MAMP, move the project folder into:

```text
/Applications/MAMP/htdocs/FinalProject
```

For XAMPP, use:

```text
/Applications/XAMPP/htdocs/FinalProject
```

### 3. Start the Local Server

Open MAMP or XAMPP and start Apache and MySQL.

### 4. Create the Database

Open phpMyAdmin:

```text
http://localhost:8888/phpMyAdmin/
```

Create a new database:

```text
umrahbisa_db
```

Import the `database-hosting.sql` file into the database.

Then execute the SQL statement provided in the [Database Structure](#-database-structure) section to create the `galeri` table.

### 5. Configure Database Connection

Create or configure `config.php` in the project root directory.

For a typical MAMP setup:

```php
<?php

$pdo = new PDO(
    'mysql:host=localhost;port=8889;dbname=umrahbisa_db;charset=utf8mb4',
    'root',
    'root',
    [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
    ]
);

const WA = '628159888154';

// Add the remaining helper functions
// from your project config.php.
```

Adjust the database host, port, username, and password according to your local environment.

### 6. Access the Website

| Application | URL |
|---|---|
| Public Website | `http://localhost:8888/FinalProject/` |
| Admin Login | `http://localhost:8888/FinalProject/admin/login.php` |

For XAMPP, the default URL is generally:

```text
http://localhost/FinalProject/
```

---

## 🔐 Admin Dashboard

The administrator dashboard is accessible through:

```text
/admin/login.php
```

When the database does not contain an administrator account, the login page automatically provides an initial account registration form.

After the first account is created, subsequent access requires the registered credentials.

### Content Management Workflow

```text
Administrator Login
        |
        v
   Admin Dashboard
        |
        v
  Select Content Type
        |
   +----+----+
   |    |    |
 Paket Artikel Galeri
   |    |    |
   +----+----+
        |
        v
  Create / Update / Delete
        |
        v
    MySQL Database
        |
        v
  Public Website Updated
```

---

## 🔍 Search Functionality

UmrahBISA includes a global search feature accessible through the website navigation bar.

Visitors can search for:

- Active Umrah packages.
- Published articles.
- Website page content.

The search implementation uses PHP and MySQL queries to retrieve matching package and article records.

---

## 🔒 Security

Several security practices are implemented throughout the project:

| Security Feature | Implementation |
|---|---|
| Password Protection | PHP password hashing |
| Database Security | PDO prepared statements |
| Session Management | Session regeneration after login |
| CSRF Protection | Session-based CSRF tokens for admin data operations |
| File Upload Validation | MIME type and file size validation |
| Upload Directory Protection | `.htaccess` blocks PHP execution |
| Git Protection | Sensitive configuration and upload files excluded through `.gitignore` |

### Important Security Notes

**1. Protect Database Credentials**

Never commit production database credentials to a public repository.

The following files are excluded by the current `.gitignore`:

```gitignore
config.php
database-hosting.sql
uploads
```

**2. Protect the Upload Directory**

Keep the `.htaccess` file inside `uploads/` to prevent PHP script execution.

**3. Use Strong Administrator Credentials**

Use a unique username and a strong password when creating the initial administrator account.

**4. Production Configuration**

Use separate database credentials for development and production environments.

---

## 🌐 Deployment

To deploy UmrahBISA to a hosting provider:

1. Upload the project files to the hosting directory.
2. Create a MySQL database through the hosting control panel.
3. Import the database schema and initial data.
4. Create the missing `galeri` table if necessary.
5. Configure the production database connection in `config.php`.
6. Ensure the `uploads/` directory has the required write permissions.
7. Keep the `uploads/.htaccess` protection file.
8. Verify the public website and administrator dashboard.

**Note:** The `config.php` and `database-hosting.sql` files are excluded from Git tracking. They must be configured or supplied separately during deployment.

---

## 🐛 Troubleshooting

| Problem | Possible Solution |
|---|---|
| Database Connection Failed | Check database credentials, hostname, and MySQL port. |
| Page Not Found | Verify the project directory and requested PHP filename. |
| Gallery Table Not Found | Create the `galeri` table using the SQL provided above. |
| Admin Login Failed | Verify administrator credentials and database records. |
| Image Upload Failed | Check folder permissions, image format, and the 2 MB upload limit. |
| Bootstrap Styling Missing | Check internet connectivity because Bootstrap CSS is loaded through a CDN. |
| Images Not Displayed | Verify image paths and uploaded media filenames. |

---

<div align="center">

**Developed with ❤️ for PT. Alzam Mandiri Wisata**

*Making Umrah information more accessible, informative, and manageable.*

</div>
