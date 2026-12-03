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

The objective is to ensure that developers with web server access, or attackers who compromise the server, cannot read or delete previously stored backups.

I would implement the following backup strategy:

1. **Configure external backup storage:** Create a dedicated AWS S3 bucket in a separate AWS account managed by the infrastructure or security administrator. Developers with web server access should not have administrative access to this account.

2. **Configure immutable backups:** Enable S3 Versioning and Object Lock in Compliance mode with a defined retention period, such as 30 days. This prevents protected backup versions from being deleted or modified before the retention period expires.

3. **Configure access permissions:** Create a dedicated IAM identity for the application server with upload-only permissions. The identity must not have permission to read, download, or delete existing backups, change retention policies, or modify bucket permissions.

4. **Configure backup encryption:** Generate a public and private encryption key pair. Store only the public key on the application server so it can encrypt backups. Keep the private decryption key in a separate, secure location accessible only to authorized administrators.

5. **Create the backup process:** Use the database engine's native backup tools to generate consistent database backups. Include application files and other data required for recovery. Encrypt the backup archive before uploading it to S3 using a unique, timestamped filename.

6. **Automate backups:** Schedule the backup process using a Linux cron job to run daily. Remove temporary local backup files after confirming a successful upload.

7. **Configure backup monitoring:** Monitor backup operations from outside the application server and notify administrators if a scheduled backup is missing or fails.

8. **Configure recovery procedures:** Use separate, restricted administrative credentials and the private decryption key to restore backups. Securely retain application encryption keys and configuration required for recovery, and perform regular restoration tests.

With this approach, even if a developer has full access to the web server, they cannot use the server's backup credentials to read or delete existing protected backups.

A compromised server could still expose live application data or interfere with future backup operations, but previously stored, immutable backups would remain protected during their retention period.

---
