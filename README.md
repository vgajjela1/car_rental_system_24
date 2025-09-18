# Car Rental System 🚗

A **PHP-based Car Rental System** with CRUD operations.  
This project allows users to book, manage, and return cars through a web interface, with admin and manager dashboards for management.

## ⚙️ Setup Instructions

To get started with the Car Rental System, follow the steps below for setting up the local development environment:

### 1. Install XAMPP
XAMPP is required to set up a local server with Apache and MySQL.  

- [Download XAMPP](https://www.apachefriends.org/download.html)  
- Install XAMPP and launch the **XAMPP Control Panel**  
- Start **Apache** (web server) and **MySQL** (database)  

### 2. Install Notepad++ (Optional, for code editing)
- [Download Notepad++](https://notepad-plus-plus.org/downloads/)  
- Install if you prefer a lightweight text editor for PHP coding  

### 3. Install Visual Studio Code (VS Code)
- [Download VS Code](https://code.visualstudio.com/download)  
- Use VS Code as the main development environment  
- It offers syntax highlighting, debugging, and extensions for PHP, JavaScript, and MySQL  


## 📦 Required Libraries and Dependencies

1. **PHP**  
   - Handles server-side logic such as user authentication, car rental management, and request processing  
   - Included in XAMPP (no extra installation needed)  

2. **MySQL Database**  
   - Used for storing user profiles, rental details, and car inventory  
   - Manage the database via **phpMyAdmin** (bundled with XAMPP)  

3. **HTML, CSS, JavaScript**  
   - **HTML** → Web page structure  
   - **CSS** → Styling and responsiveness  
   - **JavaScript** → Frontend interactions  

---

## 🛠️ Configuration Details

### 1. Database Configuration
- **Database Name:** `car_rental`  
- **Tables:**
  - `users` → Stores user info (id, username, password, role, email, created_at)  
  - `customers` → Customer data (id, user_id, name, phone, address)  
  - `cars` → Car details (id, model, brand, availability, price_per_day)  
  - `rentals` → Rental transactions (id, car_id, customer_id, rental_date, return_date, status)  

📄 The SQL script is available in `car-rental-scripts.txt`.  
Run it in **phpMyAdmin** to create all tables automatically.  

### 2. Setup Database
1. Start XAMPP and open **phpMyAdmin** at:  
   [http://localhost/phpmyadmin/](http://localhost/phpmyadmin/)  
2. Create a database named `car_rental`  
3. Import `car-rental-scripts.txt` into the database  

### 3. File Configuration
- Place the project folder in your XAMPP **htdocs** directory:  


C:\xampp\htdocs\car_rental_system

- Configure the database connection in `config.php`:  

```php
<?php
$servername = "localhost";
$username = "root";  // Default MySQL username for XAMPP
$password = "";      // Default MySQL password for XAMPP (leave empty)
$dbname = "car_rental";  // Your database name

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}
?>

Running the Application

Open XAMPP Control Panel → Start Apache and MySQL
In your browser, go to:
User Interface: http://localhost/car_rental_system/home.php
 (Login page)
Manager Dashboard: After logging in with manager credentials
User Dashboard: After registering or logging in as a user
👉 You can create accounts via the registration form or use the sample admin credentials provided.

🌟 Future Improvements

💳 Payment Integration → Online booking & payment system
📱 Mobile Application → Android/iOS version for accessibility
📊 Dynamic Pricing → Demand & availability-based pricing
🔎 Advanced Search → Filter cars by price, brand, type, availability
⭐ Ratings & Reviews → Allow users to rate and review cars

📜 License
This project is open-source and free to use. Feel free to modify and improve upon the code as needed.
