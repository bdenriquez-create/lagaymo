# Group 4 - Employee Management System API

A RESTful API built with Laravel 12 and PostgreSQL that manages employees, departments, and projects.

---

## Requirements

- PHP 8.2+
- Composer
- PostgreSQL
- Laravel 12

---

## Installation

1. Clone the repository:
```bash
git clone <your-repo-url>
cd ems-app
```

2. Install dependencies:
```bash
composer install
```

3. Copy the environment file:
```bash
cp .env.example .env
```

4. Configure your `.env` file:
```env
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=ems_app
DB_USERNAME=postgres
DB_PASSWORD=your_password
```

5. Generate app key:
```bash
php artisan key:generate
```

6. Run migrations:
```bash
php artisan migrate
```

7. Start the server:
```bash
php artisan serve
```

---

## Database Tables

- **users** - stores authenticated users
- **departments** - stores department info
- **employees** - stores employee info (linked to departments)
- **projects** - stores project info (linked to departments)

---

## API Endpoints

### Authentication

| Method | Endpoint | Description |
|--------|----------|-------------|
| POST | `/api/register` | Register a new user |
| POST | `/api/login` | Login and get session |
| POST | `/api/logout` | Logout current user |

**Register Example:**
```json
POST /api/register
{
    "name": "Faisal",
    "email": "faisal@example.com",
    "password": "password123"
}
```

**Login Example:**
```json
POST /api/login
{
    "email": "faisal@example.com",
    "password": "password123"
}
```

---

### Departments

| Method | Endpoint | Description |
|--------|----------|-------------|
| GET | `/api/departments` | Get all departments |
| POST | `/api/departments` | Create a department |
| GET | `/api/departments/{id}` | Get a department |
| PUT | `/api/departments/{id}` | Update a department |
| DELETE | `/api/departments/{id}` | Delete a department |

**Create Example:**
```json
POST /api/departments
{
    "name": "Engineering",
    "location": "Manila"
}
```

---

### Employees

| Method | Endpoint | Description |
|--------|----------|-------------|
| GET | `/api/employees` | Get all employees |
| POST | `/api/employees` | Create an employee |
| GET | `/api/employees/{id}` | Get an employee |
| PUT | `/api/employees/{id}` | Update an employee |
| DELETE | `/api/employees/{id}` | Delete an employee |

**Create Example:**
```json
POST /api/employees
{
    "name": "Juan dela Cruz",
    "email": "juan@example.com",
    "position": "Developer",
    "salary": 50000,
    "department_id": 1
}
```

---

### Projects

| Method | Endpoint | Description |
|--------|----------|-------------|
| GET | `/api/projects` | Get all projects |
| POST | `/api/projects` | Create a project |
| GET | `/api/projects/{id}` | Get a project |
| PUT | `/api/projects/{id}` | Update a project |
| DELETE | `/api/projects/{id}` | Delete a project |

**Create Example:**
```json
POST /api/projects
{
    "name": "EMS System",
    "description": "Employee management project",
    "start_date": "2026-01-01",
    "department_id": 1
}
```

---

### Analytics

| Method | Endpoint | Description |
|--------|----------|-------------|
| GET | `/api/analytics/employees-per-department` | Count of employees per department |
| GET | `/api/analytics/avg-salary-per-department` | Average salary per department |
| GET | `/api/analytics/projects-per-department` | Count of projects per department |

---

## Member Roles

| Member | Role |
|--------|------|
| Member 1 | Database Designer |
| Member 2 | Model Developer |
| Member 3 | CRUD API Developer |
| Member 4 | Relationship API Developer |
| Member 5 | Data Analytics API Developer |
| Member 6 | Documentation and Testing |