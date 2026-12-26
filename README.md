<p align="center">
  <a href="https://employees.dawidolko.pl/"><img src="docs/readme/share-banner.jpg" alt="Employee Directory: the list of employees with its filters, above a band with the name and employees.dawidolko.pl" width="100%"></a>
</p>

# Employees-List-Project-Laravel

> 🚀 **Enterprise Employee Directory** - An employee directory in Laravel with advanced filtering, salary analysis and data export

![Laravel](https://img.shields.io/badge/Laravel-12-FF2D20?logo=laravel&logoColor=white)
![PHP](https://img.shields.io/badge/PHP-8.2-777BB4?logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-8-4479A1?logo=mysql&logoColor=white)
![dompdf](https://img.shields.io/badge/dompdf-3.1-444444)
![License](https://img.shields.io/badge/License-MIT-green)

**Live demo:** [employees.dawidolko.pl](https://employees.dawidolko.pl) · **Video of version 1:** [youtu.be/IrXowM1RJ0U](https://youtu.be/IrXowM1RJ0U) · **Documentation:** [PDF](docs/Documentation.pdf) · [DOCX](docs/Documentation.docx)

## 📋 Description

Welcome to the **Employee Directory App** repository! This Laravel-based application provides a robust solution for managing and analyzing employee data using the MySQL Employees Sample Database. The system features comprehensive employee listings, advanced filtering options, salary analysis, and powerful data export capabilities.

Built with Laravel's elegant architecture and utilizing a realistic dataset from [datacharmer/test_db](https://github.com/datacharmer/test_db), this project demonstrates best practices in database management, query optimization, and enterprise-grade HR system development. Perfect for learning complex database operations, reporting systems, and data-driven web applications.

## 📁 Repository Structure

```
Employees-List-Project-Laravel/
├── 📁 backend/                       # Laravel backend application
│   ├── 📁 app/
│   │   ├── 🎮 Http/Controllers/      # Application controllers
│   │   │   ├── EmployeeController.php  # list, filters, record, PDF and CSV exports
│   │   │   └── DepartmentController.php
│   │   ├── Support/
│   │   │   ├── Directory.php         # search, filters with their counts, sorting, departments
│   │   │   ├── Timeline.php          # the time axis of the careers
│   │   │   └── Scale.php             # the pay axis
│   │   └── 📦 Models/                # Eloquent ORM models
│   │       ├── Employee.php          # last pay, position and department, the career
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
- The directory is the home page, with a search by name or employee number that answers while you type
- A career line for every person on one time axis: when they came, every position, when they left
- Sorting by name, position, department, day of joining and pay
- Name, position, department and last pay in every row; on a phone the table turns into readable rows
- Light and dark theme

### **🔍 Advanced Filtering System**

- **Status, department, gender**: every choice shows how many people it would leave
- **Pay**: a lowest and a highest value, with a histogram of the people who match the other filters
- **Filters in use** stand above the list and come off one by one or all at once
- When nobody matches, the page says which filter to take away and how many people come back
- Department, position and pay mean the last known value, so people who have left are found where they worked
- Every filter value is checked; the address keeps the filters, the order and the page, so a list can be shared

### **💰 Salary Analysis**

- Display current employee salary
- Calculate total lifetime earnings per employee
- Salary history tracking and analysis
- Salary chart on the employee page, drawn on the server, with the positions and departments under it on the same axis and a reading line for the pointer and the arrow keys
- Where the pay stands among the people who work in the same department
- Last known salary with its end date for former employees
- Salary range selection through the minimum and maximum filters

### **📊 Data Export Capabilities**

- Export employee data to CSV and PDF format
- PDF export of a single employee record
- Comprehensive employee details in exports
- Include total salary sum calculations
- Nobody is ticked at the start: the export takes the whole filtered list, or the ticked people, and says how many
- Filtered data export support: the export uses the same filters as the list
- A check before a list is exported to PDF, which is limited to 1000 records (`EXPORT_PDF_ROWS`)

### **🏢 Department Management**

- All departments on one page: head count now and in every year, pay range and median, the commonest positions
- Department employee count, also shown by the department filter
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
- **CSS and JavaScript** - Written by hand, no framework and no build; the pages also work without JavaScript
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

### **1. Find a person**

Open the home page and type a part of the name or the employee number. The list changes while you type.

### **2. Narrow the list down**

Choose a status, a department, a gender or a range of the pay. The number beside every choice says how many people it leaves. The filters in use stand above the list; click one to take it away.

### **3. Export**

**Export** takes everybody on the list, as a CSV file or, for shorter lists, as a PDF. Tick rows to export only these people; the ticks stay while you go through the pages.

### **4. Open a person**

Click a row to see the pay over the years with every position and department, the raise of every year, the place of the pay in the department, and colleagues in the same position. **Export PDF** saves the record.

### **5. Compare the departments**

**Departments** in the menu shows the head count and the pay of all of them side by side. Click one to see its people.

## 🖼️ Preview

| | |
| --- | --- |
| ![The directory: the search, the filters with their counts and the list with a career line for every person](docs/img/directory.webp) | ![A person: the pay over the years with the positions and the department on the same axis](docs/img/person.webp) |
| ![The departments: head count over the years and the range of the pay](docs/img/departments.webp) | ![The directory in the dark theme with three filters in use](docs/img/directory-dark.webp) |

<p align="center"><img src="docs/img/phone.webp" alt="The list, the filters and a person on a phone" width="80%"></p>

### Lighthouse

Both reports were made for version 1, before the new look.

| Desktop | Mobile |
| ------- | ------ |
| ![Lighthouse report for desktop: performance 98](docs/lighthouse/desktop.png) | ![Lighthouse report for mobile: performance 57](docs/lighthouse/mobile.png) |

## 🎬 Demo

The application runs at [employees.dawidolko.pl](https://employees.dawidolko.pl) with 3000 made-up employees. The video shows version 1, before the new look.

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
