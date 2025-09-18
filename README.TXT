Car Rental System - README

Setup Instructions:
To get started with the Car Rental System, follow the steps below for setting up the local development environment:

1. Install XAMPP

XAMPP is required to set up a local server with Apache and MySQL for running the backend of the application.

Download XAMPP from https://www.apachefriends.org/download.html
Install XAMPP and launch the XAMPP Control Panel.
Start Apache (for the web server) and MySQL (for the database).

2. Install Notepad++ (optional, for code editing)

Download Notepad++ from https://notepad-plus-plus.org/downloads/.
Install Notepad++ if you prefer a lightweight text editor for coding.

3. Install Visual Studio Code (VS Code)
Download VS Code from https://code.visualstudio.com/download
Install VS Code to be your main development environment. It offers a rich set of features, including syntax highlighting, extensions for PHP and JavaScript, and debugging support.

Required Libraries and Dependencies:

1. PHP
The application is built using PHP to handle server-side logic such as user authentication, car rental management, and processing user requests.
PHP is included in XAMPP, so no additional installation is necessary if you’ve installed XAMPP.

2. MySQL Database
The application uses MySQL for data storage (user profiles, rental details, car inventory).
The database can be managed through phpMyAdmin, which is bundled with XAMPP.

3. HTML, CSS, and JavaScript
HTML is used to create the structure of the web pages.
CSS is used for styling the pages to make them responsive and visually appealing.
JavaScript is employed to handle dynamic behaviors and interactions on the frontend.

Configuration Details:

1. Database Configuration
Database Name: car_rental
Tables:
users: Stores user information (id, username, password, role, email, created_at).
customers: Stores customer-specific data (id, user_id, name, phone, address).
cars: Stores car details (id, model, brand, availability, price_per_day).
rentals: Stores rental transactions (id, car_id, customer_id, rental_date, return_date, status).

In Zip file sql script are present in car-rental-scripts.txt file just use that and run in sql.

2. Setup Database
After setting up XAMPP, open phpMyAdmin by navigating to http://localhost/phpmyadmin/ in your browser.
Create a new database named car_rental.
Import the provided SQL script (car-rental-scripts.txt) into the newly created database to set up all necessary tables and relationships.
Alternatively, you can manually create tables based on the schema provided in the project.

3. File Configuration
The code files are located in the htdocs folder of your XAMPP installation.
Example: C:\xampp\htdocs\car_rental_system

Place the folder of code in htdocs 

Ensure that the config.php file in the project directory is configured correctly:

Set up the correct database connection settings (host, username, password, and database name).
php code below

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
Open the XAMPP Control Panel and ensure Apache and MySQL are running.

In your web browser, navigate to:

User Interface: http://localhost/car_rental_system/home.php   (takes to login page )
Manager Dashboard: Accessible after logging in with manager credentials.
To view rental history or perform any user-related actions, log in using the User Dashboard.

You can create user accounts via the registration form or use the sample admin credentials for testing.

Future Improvements

Payment Integration: Integrating online payment systems to facilitate bookings directly from the website.
Mobile Application: A mobile app version of the system for improved accessibility.
Dynamic Pricing: Implementing pricing algorithms based on demand and availability.
Advanced Search: Adding advanced filters for cars based on features like price, type, availability, etc.
Rating and Reviews: Enabling users to rate and review cars for better decision-making.

License
This project is open-source and free to use. Feel free to modify and improve upon the code as needed.