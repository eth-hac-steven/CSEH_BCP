# CSEH-BCP v1.0
### Corporate Services & Enterprise Holdings — Cybersecurity Practical Assessment Lab

> A deliberately vulnerable, legacy-style corporate web application built as a controlled environment for practical web security assessment and cybersecurity training.

![Project](https://img.shields.io/badge/Project-CSEH--BCP%20v1.0-17365D)
![PHP](https://img.shields.io/badge/PHP-5.2.4-777BB4)
![Database](https://img.shields.io/badge/MySQL-5.0.51-4479A1)
![Purpose](https://img.shields.io/badge/Purpose-Education%20%7C%20Security%20Testing-148C8C)

---

## 1. Project Overview

**CSEH-BCP** is a fictional corporate management portal created as a hands-on cybersecurity examination environment. It simulates business functions commonly found in an organization, including employee authentication, student and staff record management, and payroll administration.

The application is intentionally designed with weaknesses and discovery opportunities that learners can investigate during an authorized penetration-testing exercise. Participants take the role of ethical hackers engaged by the fictional organization, BCP, to assess the security of its portal, document findings, and retrieve designated proof-of-completion flags.

## 2. Aim and Purpose

The primary aim is to provide a self-contained environment in which learners can develop and demonstrate foundational web application security assessment skills.

Participants can practise:
- Network and service reconnaissance.
- Web application enumeration and content discovery.
- Discovering less-obvious application endpoints.
- Authentication testing and weak-credential assessment.
- Reviewing application functionality after authentication.
- Identifying exposure of sensitive-looking records.
- Exporting and examining CSV data from the command line.
- Assessing a simulated business workflow.
- Collecting evidence and writing a security assessment report.

Flags embedded in the exercise provide objective checkpoints. They are training markers, not credentials or secrets belonging to a real organization.

## 3. Target Audience

This project is intended for:
- Cybersecurity students and learners.
- Beginner-to-intermediate penetration-testing students.
- Ethical hacking and web security trainees.
- Cybersecurity instructors and lab facilitators.
- Candidates preparing for practical security assessments.
- Portfolio reviewers interested in purpose-built cybersecurity training environments.

A basic understanding of Linux command-line usage, HTTP, web applications, and SQL will help participants get the most from the lab.

## 4. Project Information

| Item | Details |
|---|---|
| Project name | CSEH-BCP |
| Version | 1.0 |
| Project category | Web application security training lab |
| Fictional organization | Corporate Services & Enterprise Holdings |
| Build/documentation milestone | December 2026 |
| Server environment | Ubuntu-based virtual machine |
| Web server | Apache |
| Backend language | PHP 5.2.4 |
| Database | MySQL 5.0.51 |
| Front end | HTML and CSS |
| Data access | PHP PDO |
| Recommended network | Isolated host-only virtual network |
| Assessment format | Practical penetration-testing examination |

*December 2026 is the project documentation milestone used for this portfolio README. It is not a verified source-control creation date for every file.*

## 5. How It Was Built

CSEH-BCP was assembled as a traditional server-rendered PHP application and deployed in a legacy Ubuntu-based virtual-machine environment.

### Architecture

The application uses PHP to process requests and render pages, HTML and CSS for the interface, and MySQL for persistent data. Shared PHP files provide database connectivity, common functions, session handling, navigation, and page layout.

### Technology Stack

- **PHP 5.2.4:** An intentionally old runtime used to reproduce legacy application constraints. The code therefore uses syntax and APIs compatible with this version.
- **MySQL 5.0.51:** Stores fictional user, student, staff, payroll, bank-detail simulation, flag, and audit-log data.
- **Apache on Ubuntu:** Hosts the PHP application inside the virtual machine.
- **HTML and CSS:** Provide the public corporate website and authenticated management interface.
- **PDO:** Provides the PHP application's database connection and prepared-statement interface.

### Main Project Structure

```text
cseh-bcp/
├── assets/css/style.css
├── auth/
│   ├── login.php
│   └── logout.php
├── dashboard/index.php
├── students/
│   ├── index.php
│   └── export.php
├── staff/
│   ├── index.php
│   └── export.php
├── payroll/
│   ├── index.php
│   └── cleanup.php
├── includes/
│   ├── config.php
│   ├── database.php
│   ├── functions.php
│   └── navigation.php
├── database/
│   ├── schema.sql
│   ├── seed-admin.php
│   ├── seed-students.php
│   ├── seed-staff.php
│   └── seed-payroll.php
├── about.php
├── contact.php
├── index.php
└── services.php
```

*This tree shows the principal application files. The exact contents of a deployment may include additional files.*

### Database and Seed Data

The database schema and seed scripts initialize the lab with fictional records:
- One administrator account.
- 2,100 fictional student records.
- 20 fictional staff records.
- Payroll and fictional bank-detail records.
- Exam flags used to verify selected tasks.
- Audit-log records for relevant simulated payroll actions.

All records are intended for training and do not represent real people or organizations.

## 6. Application Features

### Public Corporate Website
The public-facing site represents the fictional organization and includes Home, About Us, Services, and Contact pages. The public navigation does not directly advertise the employee login page. Discovering the authentication endpoint is part of the reconnaissance exercise.

### Authentication Portal
The application includes an employee login page and session-based access to the management area. The examination includes an authentication assessment task.

### Management Dashboard
After authentication, users can access the management modules through the dashboard navigation.

### Student Records
The student module contains 2,100 fictional records and supports searching and paginated viewing. A CSV export function supports the data discovery and command-line examination task.

### Staff Records
The staff module contains 20 fictional employee records and supports record discovery and CSV export.

### Payroll Simulation
The payroll module provides a controlled business-workflow exercise using fictional bank details. A submitted test record is temporary and is removed by the lab cleanup workflow. Relevant submission and cleanup events are recorded in the audit log.

This is a simulated validation exercise. It does not connect to a bank, initiate payments, or modify real financial accounts.

## 7. Practical Assessment Objectives

The accompanying examination places the learner in the role of an ethical hacker engaged by BCP.

The assessment is designed to evaluate whether participants can:
1. Identify the lab target and enumerate exposed services.
2. Discover relevant web application paths and functionality.
3. Locate the employee authentication endpoint.
4. Assess the authentication mechanism and identify the training weakness.
5. Access and review the management modules within the defined scope.
6. Identify the scale and type of student and staff information held by the application.
7. Export the provided records and search CSV files for assessment flags.
8. Complete the fictional payroll validation workflow.
9. Verify temporary test-data cleanup and audit events.
10. Present findings and supporting evidence in a clear security assessment report.

## 8. Assessment Flags

The lab uses four flags as checkpoints for the practical examination.

| Assessment area | Flag |
|---|---|
| Authentication | `CSEH-BCP{Weak_credentials_discovered}` |
| Student records | `CSEH-BCP{Student_records_exposed}` |
| Staff records | `CSEH-BCP{Employee_data_discovered}` |
| Payroll simulation | `CSEH-BCP{payroll_validation_simulation}` |

These flags are included for portfolio documentation. If distributing the lab to candidates, consider maintaining a separate examiner copy of the README or answer key without the flags.

## 9. Running the Lab

The application was designed for a legacy Ubuntu/Metasploitable 2-style environment with Apache, PHP, and MySQL available.

At a high level, deployment involves:
1. Creating a virtual machine dedicated to the application.
2. Configuring an isolated host-only network.
3. Installing or enabling compatible Apache, PHP, and MySQL components.
4. Creating the `cseh_bcp` database and importing the schema.
5. Configuring the database connection in `includes/config.php`.
6. Running the administrator and fictional-data seed scripts.
7. Placing the project under the configured web-server document root.
8. Confirming that the public pages, login, management modules, CSV exports, and payroll cleanup workflow operate as expected.

The exact URL depends on the Apache document-root and application path configured in the virtual machine.

Because PHP 5.2 and MySQL 5.0 are obsolete, do not expose this environment to an untrusted network or use it to host real information.

## 10. Safety and Rules of Engagement

**CSEH-BCP is intentionally designed as a vulnerable training target.**
- Run it only in a virtual machine or equivalent isolated lab.
- Use a host-only network or another controlled network configuration.
- Do not expose the application directly to the public internet.
- Do not use real names, personal information, passwords, bank details, or production data.
- Test only systems for which you have explicit authorization.
- Restore a clean virtual-machine snapshot when necessary.

The legacy components and deliberately weak training elements are included for educational purposes. They are not recommendations for production software.

## 11. Skills Demonstrated

This project brings together practical work in:
- Building and organizing a multi-page PHP web application.
- Integrating PHP with MySQL using PDO.
- Working within legacy runtime constraints.
- Designing and populating a relational database with seed data.
- Implementing session-based application access.
- Creating CSV export workflows.
- Using command-line tools to inspect exported data.
- Building a simulated business process with temporary records and audit logging.
- Designing a practical penetration-testing scenario and marking structure.
- Documenting scope, objectives, evidence, and safety requirements.

## 12. Portfolio Summary

CSEH-BCP v1.0 is a self-directed cybersecurity lab project created to demonstrate the design of a purpose-built web application security assessment environment. It combines application development, database setup, legacy-system compatibility, practical security-testing objectives, and examination documentation in one controlled project.

For a portfolio presentation, consider including:
- Screenshots of the public website and authenticated dashboard.
- A simple architecture or network diagram.
- Sanitized terminal output showing database initialization and test results.
- A short demonstration of the student/staff export and payroll simulation.
- A sample findings report with sensitive values and credentials removed.

When describing the work, distinguish between features you implemented, features you tested, and security assessments performed against the lab.

## 13. Disclaimer

CSEH-BCP and Corporate Services & Enterprise Holdings (BCP) are fictional. All records and business workflows are simulated. This project is provided for authorized cybersecurity education and controlled testing only.

---

**Project:** CSEH-BCP v1.0  
**Category:** Web Application Security / Ethical Hacking Lab  
**Documentation milestone:** December 2026
