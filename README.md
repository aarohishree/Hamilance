# Hamilance - Freelancing Platform

A web-based marketplace connecting clients with freelancers for project collaboration and service delivery.

## Overview

Hamilance is a two-sided platform where clients can post jobs and hire freelancers, and freelancers can showcase their services and apply for projects.

## Features

### For Clients
- User registration and authentication
- Post new jobs with detailed descriptions
- Browse and view freelancer applicants
- View service offerings from freelancers
- Process payments for completed work
- Mark jobs as complete
- User dashboard for job management

### For Freelancers
- User registration and authentication
- Create and manage service listings
- View available jobs
- Apply for projects
- Confirm payment details
- Access personal dashboard
- Manage profile with skills and experience

### General Features
- Secure password hashing (bcrypt)
- Session-based authentication
- Responsive Bootstrap UI
- Database-driven architecture

## Tech Stack

- **Backend:** PHP 8.2+
- **Database:** MySQL
- **Frontend:** HTML5, CSS3, Bootstrap 5
- **Styling:** Custom CSS with Font Awesome icons

## Project Structure

```
Hamilance/
├── index.php                 # Landing page
├── Design.css                # Global styling
├── 25123774.sql             # Database schema and initial data
│
├── auth/                     # Authentication
│   ├── client_login.php
│   ├── client_register.php
│   ├── freelancer_login.php
│   └── freelancer_register.php
│
├── client/                   # Client-side features
│   ├── config.php
│   ├── dashboard.php         # Client dashboard
│   ├── post_job.php          # Create job postings
│   ├── view_jobs.php         # Browse freelancer services
│   ├── view_applicants.php   # View job applicants
│   ├── make_payment.php      # Payment processing
│   ├── mark_job_complete.php # Complete jobs
│   └── logout.php
│
├── freelancer/               # Freelancer-side features
│   ├── config.php
│   ├── dashboard.php         # Freelancer dashboard
│   ├── view_jobs.php         # Browse available jobs
│   ├── add_service.php       # Create service listings
│   ├── my_services.php       # Manage services
│   ├── confirm_payment.php   # Payment confirmation
│   └── logout.php
│
└── db/                       # Database configuration
    └── config.php
```

## Database Schema

### Tables
- **client** - Client user accounts
  - ClientID, Username, Email, PasswordHashed

- **freelancer** - Freelancer profiles
  - FreelancerID, Name, Email, Skills, Experience, HourlyRate, PasswordHashed

- **jobrequest** - Job postings by clients

- **jobfreelancers** - Relationship between jobs and freelancer applicants

## Getting Started

### Prerequisites
- PHP 8.2 or higher
- MySQL/MariaDB server
- Web server (Apache or Nginx)

### Installation

1. **Import the database**
   ```bash
   mysql -u root -p < 25123774.sql
   ```
   Or use phpMyAdmin to import `25123774.sql`

2. **Configure database connection**
   Edit `db/config.php` with your database credentials. The default uses localhost with user 'root' and an empty password.

3. **Start your web server**
   ```bash
   php -S localhost:8000
   ```

4. **Access the application**
   Open your browser and navigate to `http://localhost:8000`


## Usage

### For Clients
1. Register or login via the landing page
2. Navigate to dashboard
3. Post a new job with details and requirements
4. View freelancer applicants for your posted jobs
5. Process payments for completed work
6. Mark jobs as complete

### For Freelancers
1. Register or login via the landing page
2. Access your dashboard
3. Add services with skills and hourly rates
4. Browse available jobs
5. Apply for projects that match your skills
6. Confirm payment details when hired

## Security

- Password hashing using bcrypt (`$2y$10$...`)
- Session-based authentication
- Prepared statements for database queries (recommended)
- User role separation (Client vs Freelancer)

## Known Issues

- Database configuration uses plain text credentials (update for production)
- Consider implementing HTTPS/SSL for payment handling
- Add additional input validation and sanitization
- Implement rate limiting for authentication

## Dependencies

- Bootstrap 5.3.0 (CDN)
- Font Awesome 6.0.0 (CDN)

## Workflow

Basic flow of the platform:

- Clients register/login and post jobs
- Freelancers register/login and view posted jobs  
- Freelancers apply for jobs they're interested in
- Clients review applicants and make payments
- Work is completed and marked as done

## Development Notes

- Keep database backups before making schema changes
- Test authentication flow before deployment
- Ensure proper error handling in production
- Monitor database performance with large datasets

## License

This project is created for educational purposes.

## Author

Aarohishree Subedi (25123774)

---

**Last Updated:** January 28, 2026
