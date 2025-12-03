# 🌸 Florado - A Floral & Gardening Web Application

## 🌟 Project Overview

**Florado** is an e-commerce web application dedicated to selling fresh flowers and essential gardening tools. It offers flower enthusiasts a new, curated selection to fuel their passion for gardening and floral arrangement.

---

## 🛠️ Tech Stack & Prerequisites

This project is built using a simple yet robust technology stack for rapid development and ease of deployment on local environments.

### Technologies Used

| Category | Technology | Version / Type |
| :--- | :--- | :--- |
| **Backend** | **PHP** | Vanilla PHP (8.0+) |
| **Styling** | **CSS3** | Vanilla CSS3 |
| **Frontend Logic** | **JavaScript** | Vanilla JS |
| **CSS Framework** | **Tailwind CSS** | Used for utility-first styling |
| **Database** | **MySQL / MariaDB** | Compatible with XAMPP's distribution |

### Prerequisites

Before starting, ensure you have the following software installed on your system:

* **XAMPP (or MAMP/WAMP):** For the Apache Web Server, PHP runtime, and MariaDB/MySQL database.
* **A Web Browser** (Chrome, Firefox, etc.)

---

## 🚀 Installation & Setup

Follow these steps to get the **Florado** project up and running on your local machine using XAMPP.

### 1. Download and Placement

1.  **Clone the Repository:** Download or clone the project files into your local XAMPP web root directory:
    ```bash
    git clone [YOUR_REPO_URL] C:\xampp\htdocs\individual_pj
    ```
    *(Assuming your project folder is named `individual_pj` as seen in your error trace.)*

### 2. Database Setup

1.  **Start Services:** Open the **XAMPP Control Panel** and **Start** the **Apache** and **MySQL** modules.
2.  **Access phpMyAdmin:** Open your web browser and navigate to `http://localhost/phpmyadmin/`.
3.  **Create Database:** Create a new database named **`florado_db`**.
4.  **Import Data:** Select the newly created `florado_db` and go to the **Import** tab. Upload and import the provided **`florado_db.sql`** file (which contains the full schema and seed data).

### 3. Configure Database Connection

The connection details are configured in the file `config/db.php`. You must ensure they match your local XAMPP database setup.

* **File Path:** `C:\xampp\htdocs\individual_pj\config\db.php`
* **Current Settings (as per error trace):**
    ```php
    mysqli_connect('localhost', 'dang', 'Object(SensitiveParameterValue)', 'florado_db')
    ```
    **Update the configuration in `db.php` if your details differ from below:**
    * **Host:** `localhost`
    * **Username:** `dang` (If you used a custom user) or `root` (If using XAMPP default).
    * **Password:** `[PLACEHOLDER: YOUR_PASSWORD_HERE]` (Often an empty string `''` if using the default XAMPP `root` user).
    * **Database Name:** `florado_db`

---

## 💻 Usage & Access

### Accessing the Application

After completing the setup, access the application by navigating to the following URL in your browser:

### Test User Accounts

The database includes seed data for testing purposes:

| Role | Email | Password (Raw/Plain Text) | Notes |
| :--- | :--- | :--- | :--- |
| **Admin** | `tranbaominh@florado.com` | `[PLACEHOLDER: ADMIN PASSWORD]` | Can access admin features. |
| **Customer** | `dang.bui@gmail.com` | `[PLACEHOLDER: CUSTOMER PASSWORD]` | Standard user account. |

***

## 📂 Project Structure

The key directories for the application are:
```bash
Individual_pj/
├── app/
│   ├── models/
│   └── controllers/
├── config/
├── public/
│   ├── assets/
│   ├── image/
│   ├── css/
│   ├── js/
│   └── index.php
├── resources/
│   ├── views/
│   └── layouts/
├── storage/
├── vendor/
└── README.md
```


---

## 🤝 Contact

Developed by: [YOUR NAME / TEAM NAME]
