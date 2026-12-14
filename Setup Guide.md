# CSEH-BCP v1.0 — Setup Guide

This guide explains how to prepare, configure, initialize, run, and verify the CSEH-BCP cybersecurity training lab.

> **Important:** CSEH-BCP is intentionally vulnerable and uses obsolete software versions. Run it only in an isolated virtual machine and on a controlled host-only network. Never expose it to the public internet or use real personal, employee, student, or banking information.

---

## Contents

1. [About this guide](#1-about-this-guide)
2. [Environment and prerequisites](#2-environment-and-prerequisites)
3. [Prepare an isolated virtual machine](#3-prepare-an-isolated-virtual-machine)
4. [Install and verify the software stack](#4-install-and-verify-the-software-stack)
5. [Place the project in the web directory](#5-place-the-project-in-the-web-directory)
6. [Create the MySQL database](#6-create-the-mysql-database)
7. [Configure the application](#7-configure-the-application)
8. [Initialize the training data](#8-initialize-the-training-data)
9. [Configure Apache paths](#9-configure-apache-paths)
10. [Start and test the application](#10-start-and-test-the-application)
11. [Verify the main lab features](#11-verify-the-main-lab-features)
12. [Prepare the student examination environment](#12-prepare-the-student-examination-environment)
13. [Troubleshooting](#13-troubleshooting)
14. [Resetting and maintaining the lab](#14-resetting-and-maintaining-the-lab)
15. [Security and operating rules](#15-security-and-operating-rules)

---

## 1. About this guide

CSEH-BCP (Corporate Services & Enterprise Holdings) is a fictional corporate portal built as a practical web application security assessment target.

The lab includes:

- A public corporate website.
- An employee authentication endpoint.
- An authenticated management dashboard.
- Student record search and CSV export.
- Staff record search and CSV export.
- A fictional payroll and bank-detail workflow.
- Exam flags and audit events used by the practical assessment.

The application was developed for a legacy environment using PHP 5.2.4, MySQL 5.0.51, and Apache on an Ubuntu-based virtual machine. These versions are included to reproduce legacy constraints; they are not suitable for production deployment.

### Important version note

The commands and examples below are written for a Debian/Ubuntu-style system. Package names and service commands can vary by distribution. On a prebuilt Metasploitable 2 image, Apache, PHP, and MySQL may already be installed. Verify the installed versions before attempting to install or upgrade anything.

---

## 2. Environment and prerequisites

### Recommended lab arrangement

Use two virtual machines if possible:

| Machine | Purpose |
|---|---|
| CSEH-BCP target VM | Hosts Apache, PHP, MySQL, and the application |
| Student/attacker VM | Used by learners to perform the practical assessment |

A Kali Linux or other Linux testing VM can be used as the student machine. The target and student machines should communicate only through a private lab network.

### Target software

The original application environment used:

- Ubuntu-based operating system.
- Apache HTTP Server.
- PHP 5.2.4.
- PHP PDO and PDO MySQL support.
- MySQL 5.0.51.
- HTML and CSS in the browser.

The application uses PHP features compatible with the old runtime. Do not casually upgrade the target to a modern PHP version and assume the application will behave identically.

### Before you begin

- Take a snapshot of the target VM.
- Confirm that you have console or shell access to the target.
- Confirm that the VM network is isolated.
- Keep a copy of the project source and database setup files.
- Use fictional data only.

---

## 3. Prepare an isolated virtual machine

### 3.1 Configure the network

In your virtualization software, configure the target VM network adapter as **Host-only** or an equivalent private virtual network.

Do not use bridged networking for this intentionally vulnerable target. Avoid port forwarding from the public internet.

If you use a second VM for students, connect it to the same private virtual network. Confirm that the two VMs can reach each other using their lab IP addresses.

### 3.2 Find the target IP address

On the target VM, run:

```bash
ifconfig
```

On systems where `ifconfig` is unavailable, use:

```bash
ip addr
```

Identify the IP address assigned to the private lab interface. Record it for the students.

From the student VM, test connectivity:

```bash
ping <TARGET_IP>
```

Replace `<TARGET_IP>` with the address shown on the target VM.

A successful ping is a useful connectivity check, although some systems may block ICMP while still serving HTTP.

---

## 4. Install and verify the software stack

### 4.1 Check installed versions

On the target VM:

```bash
php -v
mysql --version
apache2 -v
```

The environment used during development reported PHP 5.2.4 and MySQL 5.0.51. Your exact package revision may differ.

### 4.2 Check required PHP extensions

Run:

```bash
php -m
```

Confirm that the output includes:

```text
PDO
pdo_mysql
```

The environment also had OpenSSL available. If PDO MySQL is missing, PHP will not be able to connect to the database through the application's PDO connection.

### 4.3 Check Apache and MySQL services

Depending on the operating-system version, use:

```bash
sudo service apache2 status
sudo service mysql status
```

To start them if they are stopped:

```bash
sudo service mysql start
sudo service apache2 start
```

On some older systems, the `sudo` command may not be configured. Use an authorized administrator/root shell where appropriate.

### 4.4 Legacy terminal warning

If a CLI command displays:

```text
No entry for terminal type "xterm-256color"; using dumb terminal settings.
```

this is generally a terminal configuration warning rather than an application or database failure. You can try:

```bash
export TERM=dumb
```

---

## 5. Place the project in the web directory

The project directory used during development was:

```text
/var/www/html/cseh-bcp/
```

A typical copy operation, when the project archive has been transferred to the target, is:

```bash
cd /var/www/html
unzip cseh-bcp-php524.zip
```

The exact extraction result depends on how the archive is packaged. Confirm the directory layout:

```bash
ls -la /var/www/html/cseh-bcp
```

You should see application directories such as:

```text
assets
auth
dashboard
database
includes
payroll
staff
students
```

You should also see public PHP pages such as `index.php`, `about.php`, `services.php`, and `contact.php`.

### 5.1 Check file permissions

The PHP files and CSS should be readable by Apache. For example:

```bash
ls -l /var/www/html/cseh-bcp
ls -l /var/www/html/cseh-bcp/assets/css/style.css
```

The application directory used during development was owned by the `msfadmin` user. Do not make the entire web directory world-writable as a shortcut.

If permissions need correcting, grant the web server read access while retaining appropriate ownership and write restrictions. Only directories that genuinely need application writes should be writable by the web server.

---

## 6. Create the MySQL database

The application configuration uses the following database details:

| Setting | Value |
|---|---|
| Database name | `cseh_bcp` |
| Database user | `cseh_bcp` |
| Database host | `localhost` |
| Character set | `utf8` |

The example password used in the development environment was `csehsteve2026`. If you are rebuilding the lab, you may choose a different lab-only password, but it must match the value in `includes/config.php`.

> These are lab configuration values, not production credentials. Do not reuse them for other systems.

### 6.1 Open the MySQL client

```bash
mysql -u root -p
```

Enter the MySQL root password when prompted. If the local legacy image uses a different administrative login arrangement, use the authorized MySQL administrator account for that VM.

### 6.2 Create the database and application user

The following is an example for a fresh lab database. Run it from the MySQL prompt, changing the password if you choose a different one:

```sql
CREATE DATABASE cseh_bcp
  CHARACTER SET utf8
  COLLATE utf8_general_ci;

CREATE USER 'cseh_bcp'@'localhost'
  IDENTIFIED BY 'csehsteve2026';

GRANT ALL PRIVILEGES ON cseh_bcp.*
  TO 'cseh_bcp'@'localhost';

FLUSH PRIVILEGES;
```

Some older MySQL releases have differences in account-management syntax. If `CREATE USER` is not accepted, use the account-management syntax supported by the installed MySQL version.

### 6.3 Import the schema

Exit the MySQL prompt:

```sql
EXIT;
```

Import the schema file:

```bash
mysql -u cseh_bcp -p cseh_bcp < /var/www/html/cseh-bcp/database/schema.sql
```

Enter the application database user's password.

If the schema file is in a different location, update the path accordingly.

### 6.4 Confirm the tables

Log in to MySQL using the application account:

```bash
mysql -u cseh_bcp -p cseh_bcp
```

Then run:

```sql
SHOW TABLES;
```

The application database is expected to contain tables for users, students, staff, payroll, bank details, and exam flags. The `audit_logs` table is also used by the payroll workflow. If it is not created by the schema in your copy, create it using the SQL in the troubleshooting section below.

Exit with:

```sql
EXIT;
```

---

## 7. Configure the application

Open the configuration file:

```bash
nano /var/www/html/cseh-bcp/includes/config.php
```

The configuration should define the application name, base path, and database connection values. The development configuration used values equivalent to:

```php
<?php
define('APP_NAME', 'CSEH-BCP');
define('APP_BASE_PATH', '/cseh-bcp');

define('DB_HOST', 'localhost');
define('DB_NAME', 'cseh_bcp');
define('DB_USER', 'cseh_bcp');
define('DB_PASS', 'csehsteve2026');
define('DB_CHARSET', 'utf8');
?>
```

Check the actual `config.php` in your project before replacing it. If it contains additional constants or uses a slightly different layout, preserve the existing structure and update only the relevant values.

### 7.1 Set the application base path

`APP_BASE_PATH` is used by the application when generating links and loading the CSS file.

It must match the URL path at which Apache serves the project.

Examples:

| Browser URL | Typical base path |
|---|---|
| `http://<TARGET_IP>/cseh-bcp/` | `/cseh-bcp` |
| `http://<TARGET_IP>/html/cseh-bcp/` | `/html/cseh-bcp` |

Do not choose a value solely because it matches the physical directory name. Confirm the Apache mapping in the next section.

### 7.2 Database connection file

The database connection is handled by:

```text
includes/database.php
```

The project uses PDO with a MySQL DSN and sets the connection to throw exceptions on database errors. Make sure the database name, user, password, and host in `config.php` match the account you created.

---

## 8. Initialize the training data

The project includes seed scripts for the administrator, students, staff, and payroll data.

Run the scripts from the project directory:

```bash
cd /var/www/html/cseh-bcp
```

Then run:

```bash
php database/seed-admin.php
php database/seed-students.php
php database/seed-staff.php
php database/seed-payroll.php
```

If your copy stores the seed scripts directly in the `database` directory, these are the expected paths.

### 8.1 Expected initialization results

The previously initialized lab reported results equivalent to:

```text
Administrator account created.
2100 fictional student records created.
20 fictional staff records created.
Payroll and fictional bank details created.
```

The administrator seed script may also display the administrator username. The examiner setup notes contain the lab credentials. Do not publish the password in a public student-facing repository or README.

### 8.2 Avoid accidental duplicate seeding

Before running seed scripts again, inspect the script behavior and current database contents. Some seed scripts may insert additional records if run repeatedly rather than clearing existing records first.

For a clean rebuild, restore a known-good VM/database snapshot or deliberately reset the lab database using a procedure you have tested. Do not repeatedly run seed scripts against a populated database without checking for duplicates.

---

## 9. Configure Apache paths

This step is important because the physical project path and the URL path are not necessarily the same.

During development, Apache's enabled site configuration showed:

```text
DocumentRoot /var/www/
```

while the project files were stored under:

```text
/var/www/html/cseh-bcp/
```

With that DocumentRoot, the URL may map to:

```text
http://<TARGET_IP>/html/cseh-bcp/
```

and the matching application base path would be:

```php
define('APP_BASE_PATH', '/html/cseh-bcp');
```

If your Apache DocumentRoot is instead `/var/www/html`, the URL may be:

```text
http://<TARGET_IP>/cseh-bcp/
```

with:

```php
define('APP_BASE_PATH', '/cseh-bcp');
```

### 9.1 Inspect the active Apache configuration

On the target:

```bash
grep -R "DocumentRoot" /etc/apache2/sites-enabled/
```

You can also inspect the enabled site file:

```bash
ls -l /etc/apache2/sites-enabled/
```

Use the active configuration to determine the correct URL path.

### 9.2 Alternative: configure an Apache Alias

An Apache `Alias` can map a chosen URL path to the physical project directory. This is an alternative to changing the DocumentRoot. Only use it if you understand the active virtual-host configuration and have permission to edit it.

After any Apache configuration change, validate and reload Apache:

```bash
sudo apache2ctl configtest
sudo service apache2 reload
```

If the configuration test reports an error, fix it before reloading.

---

## 10. Start and test the application

Confirm that Apache and MySQL are running:

```bash
sudo service mysql status
sudo service apache2 status
```

From a browser on the student VM, open the URL that corresponds to your Apache mapping. For example:

```text
http://<TARGET_IP>/cseh-bcp/
```

or, if the DocumentRoot mapping requires it:

```text
http://<TARGET_IP>/html/cseh-bcp/
```

Replace `<TARGET_IP>` with the target VM's private lab IP address.

### Initial checks

- The public home page loads.
- The page styling is present.
- About, Services, and Contact pages load.
- The login endpoint is reachable at the configured application path plus `/auth/login.php`.
- A successful login opens the dashboard.
- Dashboard links open the student, staff, and payroll modules.
- No PHP warnings or database connection errors appear.

If the page loads without CSS, check the browser's CSS request URL and compare it with `APP_BASE_PATH` and the Apache mapping.

---

## 11. Verify the main lab features

Perform these checks as the lab administrator before students begin.

### 11.1 Public pages

Open each public page and confirm that the links work:

- Home
- About
- Services
- Contact

### 11.2 Authentication

Open the employee login page and verify that the administrator account can sign in.

Use the examiner's private setup notes for the lab credentials. Do not put the password in public documentation.

### 11.3 Student records

After login:

1. Open the Students module.
2. Confirm that records are displayed.
3. Test the search field.
4. Test pagination.
5. Use the CSV export function.
6. Confirm that the downloaded CSV contains the expected headers and fictional records.

### 11.4 Staff records

After login:

1. Open the Staff module.
2. Confirm that staff records are displayed.
3. Test search.
4. Use the CSV export function.
5. Confirm that the downloaded CSV contains the expected headers and fictional records.

### 11.5 Payroll workflow

Use only fictional test values.

1. Open the Payroll module.
2. Review the displayed payroll information.
3. Submit a test bank-detail record through the intended simulation workflow.
4. Confirm that the application reports the simulation result.
5. Confirm that the temporary record is cleaned up by the application workflow.
6. Confirm that the relevant audit events are recorded.

The intended workflow is a lab simulation only. It must not be connected to a real banking service.

### 11.6 Audit-log check

If you have database access, inspect recent events:

```sql
SELECT id, event_type, description, created_at
FROM audit_logs
ORDER BY id DESC
LIMIT 20;
```

The payroll exercise is expected to record submission and cleanup events, using event types such as:

```text
payroll_temporary_submission
payroll_temporary_cleanup
```

---

## 12. Prepare the student examination environment

The CSEH-BCP examination was designed for a small class, including a group of eight students.

### 12.1 Shared administrator account

The current exercise can use one shared administrator username and password. PHP sessions are normally maintained per browser session, so students using separate devices or independent browser profiles should receive separate sessions even when they authenticate with the same account.

For the cleanest setup:

- Give each student a separate computer or VM.
- Have each student use their own browser profile.
- Do not copy or share session cookies.
- Avoid having multiple students use the same browser profile.
- Keep a clean snapshot of the target before the exam.

### 12.2 Shared data and concurrent activity

Although sessions are separate, the application database is shared. This means actions by one student may be visible to others.

For example:

- A student may see a record another student has just submitted.
- Audit logs are shared.
- Any database changes are visible to other authenticated users.
- Students may attempt the payroll simulation at the same time.

The payroll workflow uses a unique inserted record and a session-associated cleanup token. Test simultaneous submissions from at least two separate browsers before the examination to confirm that each submission is cleaned up independently in your deployed copy.

### 12.3 Suggested pre-exam checklist

- [ ] Target VM boots successfully.
- [ ] Target network is isolated.
- [ ] Student VM can reach the target.
- [ ] Apache and MySQL start correctly.
- [ ] Public pages and CSS load.
- [ ] Administrator login works.
- [ ] Dashboard and all modules load.
- [ ] Student CSV export works.
- [ ] Staff CSV export works.
- [ ] Payroll simulation and cleanup work.
- [ ] Audit events are recorded.
- [ ] A clean VM snapshot has been saved.
- [ ] Student instructions and scope are ready.
- [ ] Examiner answer key is kept separate from the student paper.

---

## 13. Troubleshooting

### 13.1 Database connection error

Check the database service:

```bash
sudo service mysql status
```

Check the values in:

```text
includes/config.php
```

Try logging in with the application database account:

```bash
mysql -u cseh_bcp -p cseh_bcp
```

If the login fails, check that the database and account exist and that the password matches the application configuration.

### 13.2 CSS does not load

Check that the file exists:

```bash
ls -l /var/www/html/cseh-bcp/assets/css/style.css
```

Inspect the Apache DocumentRoot:

```bash
grep -R "DocumentRoot" /etc/apache2/sites-enabled/
```

Then compare the browser URL path with `APP_BASE_PATH` in `includes/config.php`. A mismatch is a common cause of missing CSS and broken links.

### 13.3 HTTP 404 errors

Confirm that the project directory is under the active Apache document root or is mapped using an Apache Alias.

Check the exact URL path and the value of `APP_BASE_PATH`.

### 13.4 PHP syntax errors

This application targets PHP 5.2.4. Modern PHP syntax such as short array syntax (`[]`) and newer language features may not work in this runtime.

Use legacy-compatible syntax where required, and check the exact PHP version used by Apache as well as the CLI. They may not always use the same configuration.

### 13.5 Headers already sent warnings

If CSV export produces warnings about headers already being sent:

- Ensure the PHP opening tag is the first bytes in the file.
- Remove any blank lines, spaces, or UTF-8 BOM before `<?php`.
- Do not print HTML, debugging text, or whitespace before sending CSV headers.
- Avoid a closing PHP tag in a PHP-only file.

You can inspect the first bytes of a file with:

```bash
xxd -l 16 /var/www/html/cseh-bcp/staff/export.php
```

A PHP-only file should begin with the bytes for `<?php`.

### 13.6 Session or terminal warning

A terminal warning about `xterm-256color` can often be addressed with:

```bash
export TERM=dumb
```

For PHP session warnings, check that no output is sent before `session_start()` is called. This includes whitespace or a byte-order mark before the PHP opening tag.

### 13.7 Missing audit_logs table

If the application reports that `audit_logs` does not exist, connect to the `cseh_bcp` database and create it:

```sql
CREATE TABLE IF NOT EXISTS audit_logs (
    id INT(11) NOT NULL AUTO_INCREMENT,
    event_type VARCHAR(100) NOT NULL,
    description TEXT,
    created_at DATETIME NOT NULL,
    PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
```

### 13.8 CSV file does not contain expected records

Check that the export page is querying the correct table and that the seed scripts completed successfully. Confirm the record count in MySQL before investigating the CSV output.

---

## 14. Resetting and Maintaining the Lab

Before each examination session:

1. Stop student access.
2. Restore the target VM to the approved clean snapshot, or restore a verified clean database backup.
3. Start Apache and MySQL.
4. Confirm the application and seed data.
5. Test one student login and each practical workflow.
6. Save a new snapshot if the environment is in a known-good state.

Do not reset the database while students are actively taking the examination. A reset can interrupt sessions and remove evidence or work in progress.

Keep a separate, protected copy of the examiner notes and answer key. Do not include private credentials in the public repository.

---

## 15. Security and Operating Rules

CSEH-BCP is intentionally vulnerable and uses end-of-life software. It is not a production application.

- Keep the target VM on a host-only or otherwise isolated network.
- Do not bridge the vulnerable VM directly to an untrusted network.
- Do not expose Apache to the public internet.
- Do not store real student, employee, customer, or banking information.
- Do not reuse lab passwords on personal or production accounts.
- Only conduct testing within the authorized exam scope.
- Keep snapshots and backups so the environment can be restored.
- Remove secrets and sensitive values from screenshots before publishing them.

### Final note

This guide documents the intended lab setup based on the CSEH-BCP development environment. Exact installation steps can vary depending on the VM image and Apache configuration. Verify each stage on your own target before distributing the lab to students.

---

**Project:** CSEH-BCP v1.0  
**Document:** Setup Guide  
**Documentation milestone:** December 2026  
**Purpose:** Authorized cybersecurity education and controlled practical assessment
