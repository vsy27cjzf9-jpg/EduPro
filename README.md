
# EduPro 2.0

> Learn smarter. Build skills. Secure your future.

![Status](https://img.shields.io/badge/Status-In%20Development-orange?style=for-the-badge)
![Laravel](https://img.shields.io/badge/Laravel-12-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)
![PHP](https://img.shields.io/badge/PHP-777BB4?style=for-the-badge&logo=php&logoColor=white)
![PostgreSQL](https://img.shields.io/badge/PostgreSQL-4169E1?style=for-the-badge&logo=postgresql&logoColor=white)
![Security](https://img.shields.io/badge/Security-First-22C55E?style=for-the-badge)

---

## About the Project

**EduPro 2.0** is a modern, security-oriented e-learning platform designed to provide an intelligent, interactive, and accessible learning experience.

The project is an improved reconstruction of my previous final-year project, combining full-stack web development, cybersecurity, artificial intelligence, and educational technologies into a unified platform.

EduPro aims to go beyond traditional e-learning platforms by integrating personalized learning tools, interactive programming exercises, AI-powered academic assistance, and secure user management.

The platform is currently under active development.

---

## Project Objectives

- Provide an accessible and modern digital learning environment.
- Integrate artificial intelligence into the learning experience.
- Encourage practical learning through interactive coding exercises.
- Help learners organize their academic activities.
- Implement secure authentication and authorization mechanisms.
- Build a scalable and maintainable application architecture.
- Apply cybersecurity principles throughout the development lifecycle.

---

## Core Features

| Feature | Description | Status |
|---|---|---|
| Responsive Homepage | Modern dark-themed user interface | Completed |
| Authentication | Registration, login and logout | Completed |
| Role-Based Access Control | Role-based authorization | Initial implementation completed |
| Email Verification | Signed email verification links | Local testing completed |
| Password Recovery | Secure password reset workflow | Local testing completed |
| Rate Limiting | Basic protection against excessive authentication requests | Implemented |
| Two-Factor Authentication | TOTP-based authentication | In progress |
| Security Audit Logs | Monitoring security-related activities | Planned |
| User Dashboards | Dedicated role-based interfaces | Planned |
| Course Management | Course creation, publishing and enrollment | Planned |
| AI Learning Assistant | Intelligent academic assistance | Planned |
| PDF Summarization | AI-powered document analysis | Planned |
| Interactive Coding Lab | Practical programming exercises | Planned |
| Study Planner | Academic scheduling and task management | Planned |
| Premium Subscriptions | Monthly subscription system | Planned |

---

## Technology Stack

### Backend

- PHP
- Laravel 12
- Eloquent ORM
- Laravel Authentication
- Laravel Middleware
- Laravel Validation
- Laravel Database Migrations

### Frontend

- HTML5
- CSS3
- JavaScript
- Laravel Blade
- Lucide Icons
- Responsive Web Design

### Database

- PostgreSQL
- Relational database architecture
- Foreign key constraints
- Database transactions
- Database migrations and seeders

### Development Tools

- Visual Studio Code
- Git
- GitHub
- Composer
- Node.js and npm
- pgAdmin
- PostgreSQL CLI
- XAMPP (PHP environment)

---

## Application Architecture

EduPro follows the Model-View-Controller (MVC) architectural pattern provided by Laravel.

```mermaid
flowchart TD
    U[User] --> V[Blade User Interface]
    V --> R[Laravel Routes]
    R --> M[Middleware]
    M --> C[Controllers]
    C --> L[Eloquent Models]
    L --> DB[(PostgreSQL Database)]
    C --> V
    C -. Planned integration .-> AI[AI Services]
    C -. Planned integration .-> CL[Coding Lab Services]
```

### Architectural Principles

- Separation of concerns
- Modular development
- Maintainable code structure
- Secure database access
- Server-side validation
- Centralized authorization
- Scalability and extensibility

---

## Cybersecurity

Security is a core component of EduPro's architecture rather than an additional feature.

The application is designed around security-by-design principles, defense in depth, and least-privilege access.

### Implemented Security Mechanisms

- Secure password hashing
- Role-Based Access Control (RBAC)
- CSRF protection
- Server-side input validation
- Authentication rate limiting
- Session regeneration after authentication
- Session invalidation after logout
- Signed email verification URLs
- Time-limited password reset tokens
- Single-use password reset tokens
- Generic password recovery responses
- Restricted access to protected routes
- Dedicated non-superuser database account in development

### Planned Security Enhancements

- Two-Factor Authentication (2FA)
- Security audit logging
- Suspicious login detection
- Login notifications
- Advanced session management
- Session revocation after password recovery
- Secure file upload validation
- Isolated code execution environment
- Advanced rate limiting
- OWASP-based security testing
- Production security hardening

---

## Role-Based Access Control

EduPro uses a multi-role authorization architecture.

| Role | Description | 2FA Policy (Planned) |
|---|---|---|
| Student | Access learning resources and educational tools | Optional |
| Instructor | Create and manage educational content | Mandatory |
| Administrator | Manage users, content and platform security | Mandatory |

New users are assigned the Student role by default.

Instructor registration will require verification and approval.

```mermaid
flowchart TD
    A[User] --> B[Authentication]
    B --> C[Email Verification]
    C --> D[Role-Based Authorization]
    D --> E[Student]
    D --> F[Instructor]
    D --> G[Administrator]
    E --> H[Student Dashboard]
    F --> I[Instructor Dashboard]
    G --> J[Admin Dashboard]
```

The diagram represents the intended authorization architecture. Dedicated dashboard interfaces are still under development.

---

## Database Architecture

EduPro uses PostgreSQL as its relational database management system.

### Current Core Tables

| Table | Purpose |
|---|---|
| users | User accounts and authentication information |
| roles | Available application roles |
| role_user | User-to-role relationships |
| sessions | User session management |
| password_reset_tokens | Temporary password recovery tokens |

### Identity Database Model

```mermaid
erDiagram
    USERS ||--o{ ROLE_USER : has
    ROLES ||--o{ ROLE_USER : assigned
    USERS ||--o{ SESSIONS : owns

    USERS {
        bigint id PK
        string name
        string email UK
        string password
        timestamp email_verified_at
    }

    ROLES {
        bigint id PK
        string name UK
        string description
    }

    ROLE_USER {
        bigint user_id PK,FK
        bigint role_id PK,FK
    }

    SESSIONS {
        string id PK
        bigint user_id
        string ip_address
        text user_agent
        integer last_activity
    }

    PASSWORD_RESET_TOKENS {
        string email PK
        string token
        timestamp created_at
    }
```

This is a simplified logical model of the identity module. Additional database entities will be introduced as the platform evolves.

---

## Planned AI Integration

EduPro will integrate artificial intelligence to support students throughout their learning journey.

### AI Academic Assistant

- Explain complex academic concepts.
- Answer educational questions.
- Assist with programming exercises.
- Provide personalized learning guidance.
- Generate practice questions and explanations.

### PDF Summarization

- Upload educational PDF documents.
- Extract and analyze document content.
- Generate structured summaries.
- Identify important concepts.
- Support revision and exam preparation.

AI services have not yet been integrated.

---

## Interactive Coding Lab

The planned coding environment will allow students to practice programming directly within the platform.

Potential supported languages include:

- C
- C++
- C#
- Python
- JavaScript
- SQL

The coding lab will prioritize isolated execution, resource limitations, and protection against unauthorized system access.

---

## Project Structure

```text
EduPro/
│
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   └── Auth/
│   │   └── Middleware/
│   └── Models/
│
├── bootstrap/
├── config/
│
├── database/
│   ├── migrations/
│   ├── factories/
│   └── seeders/
│
├── public/
│   ├── css/
│   └── icons/
│
├── resources/
│   └── views/
│       ├── auth/
│       ├── layouts/
│       └── pages/
│
├── routes/
│   └── web.php
│
├── storage/
├── tests/
├── .env.example
├── .gitignore
├── artisan
├── composer.json
├── package.json
└── README.md
```

---

## Installation and Setup

### Prerequisites

Make sure the following tools are installed:

- PHP 8.2 or higher
- Composer
- PostgreSQL
- Node.js and npm
- Git

The PHP PostgreSQL extensions `pdo_pgsql` and `pgsql` should be enabled.

### 1. Clone the Repository

```bash
git clone https://github.com/vsy27cjzf9-jpg/EduPro.git
cd EduPro
```

### 2. Install Dependencies

```bash
composer install
npm install
```

### 3. Configure the Environment

Create a local environment file.

On Windows PowerShell:

```powershell
Copy-Item .env.example .env
```

Generate the Laravel application key:

```bash
php artisan key:generate
```

### 4. Configure PostgreSQL

Create a PostgreSQL database named `edupro_db` and a dedicated database user with the required permissions.

Update the `.env` file:

```env
APP_NAME=EduPro
APP_ENV=local
APP_DEBUG=true
APP_URL=http://127.0.0.1:8002

DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=edupro_db
DB_USERNAME=edupro_user
DB_PASSWORD=your_database_password

MAIL_MAILER=log
MAIL_FROM_ADDRESS=no-reply@edupro.test
MAIL_FROM_NAME=EduPro
```

Never commit the `.env` file or real credentials to GitHub.

The log mailer and debug mode are intended for local development only.

### 5. Initialize the Database

```bash
php artisan migrate
php artisan db:seed --class=RoleSeeder
```

### 6. Prepare Frontend Assets

```bash
npm run build
```

### 7. Start the Application

```bash
php artisan serve --host=127.0.0.1 --port=8002
```

Open the application at:

http://127.0.0.1:8002

---

## Testing and Validation

The following manual functional and security tests have been successfully performed during local development.

| Test Category | Result |
|---|---|
| Authentication | 5/5 Passed |
| Role-Based Access Control | 4/4 Passed |
| Email Verification | 6/6 Passed |
| Password Recovery | 7/7 Passed |
| Password Reset Token Security | 4/4 Passed |
| **Total** | **26/26 Passed** |

### Security Scenarios Tested

- Successful user authentication
- Invalid credentials rejection
- Unauthorized role access rejection
- Unverified account restrictions
- Password recovery requests
- Successful password reset
- Old password rejection
- Used token rejection
- Modified token rejection
- Expired token rejection

These results represent manual development tests, not an independent security audit or comprehensive automated test suite.

---

## Development Roadmap

### Phase 1 — Planning and Architecture

- [x] Project requirements
- [x] Technology selection
- [x] Initial application architecture
- [x] Identity database design

### Phase 2 — Foundation

- [x] Laravel configuration
- [x] PostgreSQL integration
- [x] Database migrations
- [x] Responsive homepage
- [x] Dark-themed interface

### Phase 3 — Authentication and Security

- [x] User registration
- [x] Login and logout
- [x] Role-Based Access Control
- [x] Basic rate limiting
- [x] Local email verification
- [x] Password recovery
- [x] Password reset token testing
- [ ] Two-Factor Authentication
- [ ] Security audit logging
- [ ] Advanced session management
- [ ] Real email delivery

### Phase 4 — Learning Management

- [ ] Student dashboard
- [ ] Instructor dashboard
- [ ] Administrator dashboard
- [ ] Instructor verification
- [ ] Course management
- [ ] Course enrollment
- [ ] Learning progress tracking

### Phase 5 — Intelligent Learning Tools

- [ ] AI academic assistant
- [ ] PDF summarization
- [ ] Interactive coding lab
- [ ] Study planner
- [ ] Personalized recommendations

### Phase 6 — Monetization

- [ ] Free and premium access
- [ ] Monthly subscriptions
- [ ] Payment integration
- [ ] Subscription management

### Phase 7 — Finalization

- [ ] Automated testing
- [ ] Security assessment
- [ ] Performance optimization
- [ ] Technical documentation
- [ ] Production deployment

---

## Security and Privacy Notice

EduPro is currently a development-stage educational project.

Sensitive information such as database credentials, application keys, API keys, authentication tokens, and user data must never be committed to the repository.

The application should not be deployed to a production environment until the remaining security controls, configuration requirements, and testing procedures have been completed.

---

## Author

**Hiba Sabri**

Third-Year IT Engineering Student

Areas of interest:

- Cybersecurity
- Software Engineering
- Full-Stack Development
- Secure Application Architecture
- Artificial Intelligence

EduPro 2.0 is developed as a personal engineering and portfolio project, demonstrating the integration of modern web technologies with cybersecurity principles.

---

## Project Status

**Actively under development.**

New features, security improvements, and technical documentation will be added progressively throughout the development process.

---

<p align="center">
    <strong>EDUPRO 2.0</strong>
    <br>
    Learn smarter. Build skills. Secure your future.
    <br><br>
    Developed by Hiba Sabri
</p>
