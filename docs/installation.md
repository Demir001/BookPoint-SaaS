# Installation Guide

Follow these steps to install BookPoint on your server.

## 1. Server Requirements

Ensure your server meets the following requirements:
-   PHP >= 8.2
-   MySQL >= 8.0
-   BCMath PHP Extension
-   Ctype PHP Extension
-   Fileinfo PHP Extension
-   JSON PHP Extension
-   Mbstring PHP Extension
-   OpenSSL PHP Extension
-   PDO PHP Extension
-   Tokenizer PHP Extension
-   XML PHP Extension

## 2. Upload & Extract

1.  Upload the `bookpoint.zip` file to your server (e.g., `public_html` or `/var/www/bookpoint`).
2.  Extract the contents.

## 3. Set Permissions

Ensure the following directories are writable:
```bash
chmod -R 775 storage
chmod -R 775 bootstrap/cache
```

## 4. Run the Installer

1.  Open your browser and navigate to your domain (e.g., `https://yourdomain.com/install`).
2.  **Step 1**: The system will check your server requirements. If all pass, click **Next**.
3.  **Step 2**: Enter your Database Credentials (Host, Database Name, Username, Password).
4.  **Step 3**: The system will verify the connection and write to the `.env` file.
5.  **Step 4**: Click **Migrate & Seed** to set up the database tables.
6.  **Finish**: You will be redirected to the Admin Panel.

## 5. Post-Installation

-   **Cron Job**: Set up the Laravel scheduler to run every minute:
    ```bash
    * * * * * cd /path-to-your-project && php artisan schedule:run >> /dev/null 2>&1
    ```
-   **Queue Worker**: It is recommended to run a queue worker for email notifications:
    ```bash
    php artisan queue:work
    ```
