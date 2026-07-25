# Employee Management System

A web-based Employee Management System developed using Laravel and PHP. This project provides a simple and efficient way to manage employee information through a user-friendly interface.

## Project Description

The Employee Management System is a Laravel-based web application designed to manage employee records efficiently. It allows users to add new employees, view employee information, edit existing records, update employee details, and delete employee records.

The project follows the Laravel MVC (Model-View-Controller) architecture and uses MySQL as the database. Bootstrap is used to create a clean and responsive user interface.

## Features

* Add New Employee
* View Employee List
* Edit Employee Information
* Update Employee Information
* Delete Employee Record
* Form Validation
* MySQL Database Integration
* CRUD Operations
* Laravel MVC Architecture
* Resource Routing
* Responsive User Interface

## Technologies

* PHP
* Laravel
* MySQL
* HTML5
* CSS3
* Bootstrap
* Blade Template Engine
* Composer
* Git
* GitHub

## Installation

Follow the steps below to run this project locally.

### 1. Clone the Repository

```bash
git clone https://github.com/ifan-001/employee-management-laravel.git
```

### 2. Go to the Project Directory

```bash
cd employee-management-laravel
```

### 3. Install PHP Dependencies

```bash
composer install
```

### 4. Configure Environment File

Create a `.env` file in the project root directory.

Configure the database connection in the `.env` file:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=employee_management
DB_USERNAME=root
DB_PASSWORD=
```

Make sure the MySQL database named `employee_management` exists before running the migrations.

### 5. Generate Application Key

```bash
php artisan key:generate
```

### 6. Run Database Migrations

```bash
php artisan migrate
```

### 7. Start the Laravel Development Server

```bash
php artisan serve
```

Open the application in your web browser:

```text
http://127.0.0.1:8000
```

## Screenshots

Screenshots of the application interface are provided below.

### Employee List

![Employee List](screenshots/employee-list.png)

### Add Employee

![Add Employee](screenshots/add-employee.png)

### Edit Employee

![Edit Employee](screenshots/edit-employee.png)

### Employee Management Dashboard

![Employee Management Dashboard](screenshots/dashboard.png)

> Note: Replace the screenshot file paths above with the actual screenshot file names and locations in the project.

## Project Structure

The project follows the Laravel MVC (Model-View-Controller) architecture.

* **Model:** Handles employee data and database interactions.
* **View:** Provides the user interface using Laravel Blade templates.
* **Controller:** Handles application logic and employee operations.
* **Migration:** Defines the database table structure.
* **Routes:** Defines application URLs and resource routes.

## CRUD Operations

The system supports the following CRUD operations:

* **Create:** Add a new employee record.
* **Read:** View employee records.
* **Update:** Edit and update employee information.
* **Delete:** Delete an employee record.

## Author

**Hasnain Al Ifan**

Computer Science & Engineering (CSE) Student

GitHub: https://github.com/ifan-001/employee-management-laravel

## License

This project is developed for educational and internship purposes.
