# Miner Management System

## Table of Contents

1. [General Information](#general-information)
2. [Technologies Used](#technologies-used)
3. [Technical Notes](#technical-notes)
4. [Installation Guide](#installation-guide)
6. [Production Deployment](#production-deployment)
7. [Secure Backup Strategy](#secure-backup-strategy)

---

## General Information

A Laravel application for managing miners and pool settings, with authenticated profile management, two-factor authentication, pool change audit logging, and private profile pictures.

---

## Technologies Used

- **Laravel 13**
- **Laravel Blade**
- **Laravel Fortify**
- **Tailwind CSS**
- **SQLite**
- **Intervention Image**

---

## Technical Notes

- Laravel Fortify is used for authentication and TOTP-based two-factor authentication.
- Intervention Image is used to decode and re-encode uploaded profile pictures, removing embedded non-image content.
- The Action pattern is used to separate business logic from controllers.
- SQLite is used to simplify project installation and evaluation without requiring an external database server.

---

## Installation Guide

Follow these steps to set up the project locally:

1. Clone the repository:

   ```bash
   git clone <repository-url>
   ```

2. Navigate to the project directory:

   ```bash
   cd <project-directory>
   ```

3. Create the `database/database.sqlite` file if it does not already exist.

4. Set up the project:

   ```bash
   composer run setup
   ```

5. Start the application:

   ```bash
   composer run dev
   ```
6. Run the tests:

   ```bash
   php artisan test
   ```
---

## Production Deployment

To deploy the application on a fresh Ubuntu VPS, I would follow these steps:

1. **Prepare the server:** Update the system packages and install Nginx, PHP-FPM with the required PHP extensions, SQLite, Git, Composer, and Node.js.

2. **Configure repository access:** Generate an SSH key on the server and add the public key to the GitHub repository's deploy keys with read-only access.

3. **Clone the application:** Clone the repository into the `/var/www` directory using a non-root deployment user.

4. **Install dependencies:** Install Composer dependencies without development packages, install frontend dependencies, and build the production assets.

5. **Configure the application:** Create the `.env` file, configure the application URL and SQLite database, set the environment to production, disable debug mode, enable secure session cookies, and generate the application key for the initial deployment.

6. **Prepare the database:** Create the SQLite database file and run the database migrations using `php artisan migrate --force`.

7. **Configure permissions:** Grant the web server the required permissions to write to `storage`, `bootstrap/cache`, and the SQLite database file and its directory. Restrict access to sensitive files such as `.env` and keep uploaded profile pictures outside the public directory.

8. **Configure Nginx:** Create a virtual host configuration inside `/etc/nginx/sites-available` and enable it through `sites-enabled`. Set the document root to Laravel's `public` directory and configure PHP-FPM to execute only the application's `index.php`. Deny access to hidden and sensitive files. Validate the Nginx configuration before reloading the service.

9. **Configure DNS and SSL:** Point the domain's DNS record to the VPS IP address and use Certbot with Let's Encrypt to configure HTTPS, HTTP-to-HTTPS redirection, and automatic certificate renewal.

10. **Secure the server:** Configure UFW to allow only SSH, HTTP, and HTTPS traffic. Use SSH key-based authentication, disable direct root login, and keep system packages updated.

11. **Optimize and verify:** Run `php artisan optimize`, verify that Nginx and PHP-FPM are running, and test the application's authentication, database operations, and file uploads.

---

## Secure Backup Strategy

To prevent developers with server access from reading or deleting backups, I would separate the backup storage from the application server and manage access to each independently.

I would follow these steps:

- Create an S3 bucket in a separate AWS account that developers do not have access to.

- Create IAM credentials for the application server with permission to upload files only, without permission to read or delete them.

- Enable S3 Versioning and Object Lock in Compliance mode to prevent backups from being deleted or overwritten during a defined retention period.

- Create a backup script that generates a database backup using the database's native backup tools and includes any important application files.

- Encrypt the backup before uploading it using public-key encryption. The server would only have the public key, while the private key would be kept separately by the administrator.

- Set up a cron job to run the backup script daily and remove temporary backup files after a successful upload.

Monitor backups from outside the application server and regularly test the restoration process using separate credentials and the private encryption key.

With this setup, even if someone has full access to the application server, they would not be able to read or delete previously stored, protected backups using the server's credentials.

---
