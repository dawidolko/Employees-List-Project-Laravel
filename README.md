<p align="center">
  <a href="https://employees.dawidolko.pl/"><img src="docs/readme/share-banner.jpg" alt="Employee Directory: the list of employees with its filters, above a band with the name and employees.dawidolko.pl" width="100%"></a>
</p>

<p align="center">
  <a href="https://youtu.be/IrXowM1RJ0U"><img src="docs/readme/banner.webp" alt="Employee Directory: the employee list with its filters" width="100%"></a>
</p>

# Employees-List-Project-Laravel

> 🚀 **Enterprise Employee Directory** - An employee directory in Laravel with advanced filtering, salary analysis and data export

![Laravel](https://img.shields.io/badge/Laravel-12-FF2D20?logo=laravel&logoColor=white)
![PHP](https://img.shields.io/badge/PHP-8.2-777BB4?logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-8-4479A1?logo=mysql&logoColor=white)
![Bootstrap](https://img.shields.io/badge/Bootstrap-templates-7952B3?logo=bootstrap&logoColor=white)
![dompdf](https://img.shields.io/badge/dompdf-3.1-444444)
![License](https://img.shields.io/badge/License-MIT-green)

**Video:** [youtu.be/IrXowM1RJ0U](https://youtu.be/IrXowM1RJ0U) · **Documentation:** [PDF](docs/Documentation.pdf) · [DOCX](docs/Documentation.docx)

## 📋 Description

Welcome to the **Employee Directory App** repository! This Laravel-based application provides a robust solution for managing and analyzing employee data using the MySQL Employees Sample Database. The system features comprehensive employee listings, advanced filtering options, salary analysis, and powerful data export capabilities.

Built with Laravel's elegant architecture and utilizing a realistic dataset from [datacharmer/test_db](https://github.com/datacharmer/test_db), this project demonstrates best practices in database management, query optimization, and enterprise-grade HR system development. Perfect for learning complex database operations, reporting systems, and data-driven web applications.

## 📁 Repository Structure

```
Employees-List-Project-Laravel/
├── 📁 backend/                       # Laravel backend application
│   ├── 📁 app/
│   │   ├── 🎮 Http/Controllers/      # Application controllers
│   │   │   └── EmployeeController.php  # list, filters, record, PDF and CSV exports
│   │   └── 📦 Models/                # Eloquent ORM models
│   │       ├── Employee.php          # currentSalary, currentTitle, currentDepartment
│   │       ├── Department.php
│   │       ├── DeptEmp.php
│   │       ├── Salary.php
│   │       └── Title.php
│   ├── 📁 config/                    # Configuration files
│   ├── 📁 database/
│   │   ├── 🌱 seeders/               # Database seeders
│   │   └── 🔄 migrations/            # Database migrations
│   ├── 📁 routes/
│   │   ├── 🌐 web.php                # Web routes
│   │   ├── 🔌 api.php                # API endpoints (prepared, not enabled)
│   │   └── ⚙️ console.php            # Console commands
│   ├── 📁 resources/
│   │   ├── 📄 views/                 # Blade templates
│   │   └── 🎨 css/                   # Stylesheets
│   ├── 📁 public/                    # Public assets
│   ├── 📁 storage/                   # Application storage
│   ├── 📁 tests/                     # Unit and feature tests
│   ├── ⚙️ .env.example               # Environment template
│   ├── 🎯 artisan                    # Laravel CLI
│   ├── 📦 composer.json              # PHP dependencies
│   ├── 🔧 vite.config.js             # Asset compilation
│   ├── start.sh, start.bat           # Setup and start in one step
│   └── 📖 README.md                  # Laravel's own README
├── 📁 database/                      # Sample database
│   ├── 📊 001-employees-complete.sql # Schema
│   ├── 002-load-employees.sh         # Loads the data files below
│   └── load_*.dump                   # Employees, departments, titles, salaries
├── 📁 deploy/                        # The public demo in one container, see deploy/README.md
├── 📁 docs/                          # Project documentation
│   ├── 📚 Documentation.pdf, .docx
│   ├── 🗂️ ERD.png                    # Database schema
│   ├── img/                          # Screenshots
│   └── lighthouse/                   # Lighthouse reports
├── 📁 .tools/docker/                 # Docker setup and its documentation
└── 📖 README.md                      # Main documentation
```

## 🚀 Getting Started

### 🐳 Quick Start with Docker (Recommended)

The easiest and fastest way to run this project is using Docker. Everything is pre-configured and automated!

**Docker Project Name**: `employeeslist-project`  
**MySQL Port**: 3307 (to avoid conflicts with local MySQL)

```bash
# 1. Clone the repository
git clone https://github.com/dawidolko/Employees-List-Project-Laravel.git
cd Employees-List-Project-Laravel/.tools/docker

# 2. Start the application (first run takes 5-10 minutes)
docker compose up -d --build

# 3. Access the application
# Web App: http://localhost:8000
# phpMyAdmin: http://localhost:8080
# MySQL: localhost:3307
```

**That's it!** The Docker setup includes:

- ✅ Laravel application with PHP 8.2
- ✅ MySQL 8.0 database with employee data (~300k employees) on port 3307
- ✅ Nginx web server
- ✅ phpMyAdmin for database management
- ✅ Automatic configuration and database import
- ✅ Named containers: `employeeslist-mysql`, `employeeslist-app`, `employeeslist-phpmyadmin`

📚 **Detailed Docker Documentation**:

- [Complete Installation Guide](.tools/docker/README.md) - Full manual setup instructions
- [Quick Start Guide](.tools/docker/QUICKSTART.md) - Fast reference
- [FAQ](.tools/docker/FAQ.md) - Common questions and troubleshooting
- [Architecture](.tools/docker/ARCHITECTURE.md) - System architecture diagrams

**Management Commands**:

```bash
cd .tools/docker
./manage.sh start    # Start containers
./manage.sh stop     # Stop containers
./manage.sh status   # View status
./manage.sh logs     # View logs
./manage.sh help     # Show all commands
```

---

### 💻 Manual Installation (Without Docker)

If you prefer to install without Docker, follow these steps:

#### 1. Clone the Repository

```bash
git clone https://github.com/dawidolko/Employees-List-Project-Laravel.git
cd Employees-List-Project-Laravel
```

#### 2. Backend Setup (Laravel)

```bash
cd backend

# Install PHP dependencies
composer install

# Create environment file
cp .env.example .env

# Generate application key
php artisan key:generate
```

#### 3. Database Configuration

**Configure Database Connection**

Edit the `.env` file with your MySQL credentials:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=employees
DB_USERNAME=your_username
DB_PASSWORD=your_password
```

**Import Sample Database**

The MySQL Employees Sample Database is already in the `database` directory, split into a schema and data files. Import it from there:

```bash
cd ../database

# Create the database and its tables
mysql -u root -p < 001-employees-complete.sql

# Import the data
cat load_departments.dump load_employees.dump load_dept_emp.dump load_dept_manager.dump \
    load_titles.dump load_salaries1.dump load_salaries2.dump load_salaries3.dump \
    | mysql -u root -p employees
```

You can also download it from [datacharmer/test_db](https://github.com/datacharmer/test_db). Then add the tables Laravel itself needs (cache, sessions, jobs):

```bash
cd ../backend
php artisan migrate
```

**Or start without MySQL**

A small set of 3000 made-up employees runs on SQLite. In `.env` set `DB_CONNECTION=sqlite` and `DB_DATABASE` to the full path of an empty file, then:

```bash
php artisan migrate --seed
```

#### 4. Start the Application

```bash
# Start Laravel development server
php artisan storage:link
php artisan serve
```

- Access the application at [http://localhost:8000](http://localhost:8000)

---

## ⚙️ System Requirements

### **Essential Tools:**

- **PHP** (version 8.2 or higher)
- **Composer** for PHP dependency management
- **MySQL** (version 5.7 or higher, or MariaDB)
- **Git** for version control

### **Development Environment:**

- **Laravel** 12 (installed by Composer)
- **Code Editor** (VS Code, PhpStorm, Sublime Text)
- **Database Management Tool** (phpMyAdmin, MySQL Workbench, DBeaver)
- **Postman** or **Insomnia** for API testing

### **Database Requirements:**

- **MySQL Employees Sample Database** from [datacharmer/test_db](https://github.com/datacharmer/test_db)
- Minimum 200MB storage for database
- Proper MySQL user privileges

### **Recommended Extensions:**

- **Laravel** and **PHP** IntelliSense
- **Laravel Blade Snippets**
- **PHP Debug** for debugging
- **Prettier** for code formatting
- **MySQL** syntax highlighting

### **Laravel Ecosystem:**

- **Eloquent ORM** for database operations
- **Blade Templating Engine** for views
- **laravel-dompdf** for PDF export
- **Laravel Sanctum** for API tokens (prepared, not used by the pages)

## ✨ Key Features

### **👥 Employee Directory**

- Comprehensive employee listing with key information
- Display first name, last name, department, title, and current salary; birth and hire dates come from the same table
- Current department and job title information
- Real-time salary data display
- Employee number and gender information

### **🔍 Advanced Filtering System**

- **Employment Status**: Filter current vs. former employees
- **Gender Filter**: Male, Female, or All employees
- **Salary Range**: Minimum and maximum salary filters
- **Department Filter**: Filter by specific departments
- **Input Validation**: Every filter value is checked before the query runs
- Combined multi-criteria filtering

### **💰 Salary Analysis**

- Display current employee salary
- Calculate total lifetime earnings per employee
- Salary history tracking and analysis
- Salary chart on the employee page, drawn on the server
- Last known salary with its end date for former employees
- Salary range selection through the minimum and maximum filters

### **📊 Data Export Capabilities**

- Export employee data to CSV and PDF format
- PDF export of a single employee record
- Comprehensive employee details in exports
- Include total salary sum calculations
- Selection of single employees or of all of them for the export
- Filtered data export support: the export uses the same filters as the list
- A check before a list is exported to PDF, which is limited to 1000 records (`EXPORT_PDF_ROWS`)

### **🏢 Department Management**

- View department assignments
- Department employee count, shown by the department filter
- Historical department assignments with their dates

### **📈 Reporting Features**

- Ready-made PDF report for the filtered list and for one employee
- Reports per department, gender, salary range and employment status, by combining the filters
- Salary history and total earnings per employee

### **🔐 Data Integrity**

- Proper foreign key relationships
- Read-only access: the application never changes the employee data
- Data validation and constraints
- Historical data preservation

## 🛠️ Technologies Used

- **Laravel** - Robust PHP framework for web applications
- **MySQL** - Relational database management system
- **Eloquent ORM** - Elegant database abstraction layer
- **Blade** - Laravel's powerful templating engine
- **laravel-dompdf** - PDF export functionality
- **Bootstrap** - Responsive frontend framework
- **JavaScript** - Slider and selection of employees for the export
- **Composer** - PHP dependency management

## 📚 Database Schema

The application uses the MySQL Employees Sample Database with the following main tables:

- **employees** - Employee personal information (about 300 000 rows)
- **departments** - Department details (9 rows)
- **dept_emp** - Employee-department assignments (about 330 000 rows)
- **dept_manager** - Department managers (24 rows)
- **titles** - Employee job titles (about 440 000 rows)
- **salaries** - Employee salary history (about 2.8 million rows)

![Entity relationship diagram of the six tables of the employees database](docs/ERD.png)

Salaries, titles and departments are historical: "current" means the row whose validity range has not ended (`to_date` equal to `9999-01-01`).

For detailed schema information, refer to the [MySQL Employees Sample Database Documentation](https://dev.mysql.com/doc/employee/en/employees-preface.html).

## 📖 Usage Guide

### **1. View Employee Directory**

Open **Employees** in the menu (`/employees`) to see a comprehensive list of all employees with their current information including name, department, job title, and current salary.

### **2. Apply Filters**

Use the filtering panel to refine your search:

- Select employment status (current/former)
- Choose gender
- Set salary range (min/max)
- Select a specific department

### **3. Export Data**

Click "Export CSV" to generate a CSV file (or "Export PDF" for a PDF report) containing:

- Employee details (name, department, title)
- Current salary information
- Total lifetime earnings
- Custom filtered data

### **4. View Employee Details**

Click on any employee to view detailed information including:

- Complete employment history
- Salary progression
- Department changes
- Title history
- A button that exports the record to PDF

## 🖼️ Preview

[<img src="docs/img/GUI1.png" width="80%" alt="Home page of the Employee Management System with the slider"/>](docs/img/GUI1.png)

[<img src="docs/img/GUI2.png" width="80%" alt="Employee directory with the filters, the export buttons and the paginated table"/>](docs/img/GUI2.png)

### Lighthouse

| Desktop | Mobile |
| ------- | ------ |
| ![Lighthouse report for desktop: performance 98](docs/lighthouse/desktop.png) | ![Lighthouse report for mobile: performance 57](docs/lighthouse/mobile.png) |

## 🎬 Demo

[![Watch the demo of the employee directory on YouTube](https://img.youtube.com/vi/IrXowM1RJ0U/hqdefault.jpg)](https://youtu.be/IrXowM1RJ0U)

## 📊 Project Status

✅ **Completed** - Fully functional employee directory!

## 🤝 Contributing

Contributions are highly welcomed! Here's how you can help:

- 🐛 **Report bugs** - Found an issue? Let us know!
- 💡 **Suggest improvements** - Have ideas for better features?
- 🔧 **Submit pull requests** - Share your enhancements and solutions
- 📖 **Improve documentation** - Help make the project clearer

Feel free to open issues or reach out through GitHub for any questions or suggestions.

## 👨‍💻 Author

Created by **Dawid Olko** - Part of the Laravel enterprise application series.

## ♿ Accessibility

An accessibility panel in the corner of every page changes text size, contrast, font and motion, and remembers the choice on the device. It sits on top of the markup and does not replace accessible markup.

## ❤️ Support

Like the project? You can support it with [GitHub Sponsors](https://github.com/sponsors/dawidolko) or [Buy Coffee](https://buycoffee.to/dawidolko).

## 📄 License

This project is open source and available under the [MIT License](LICENSE).
