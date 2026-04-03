# Event Reminder Application

A Laravel-based system to manage events and receive automated email reminders at the exact time of the event.

## Features

- Full CRUD for Events (Title, Description, Date & Time)
- Automated Email Notifications via Queues
- Scheduled Reminder Dispatching
- Deep Linking from Emails to Event Details (with Auth handling)
- Upcoming/Passed Status Indicators

## Setup Instructions

1. **Clone the repository**
    ```bash
    git clone https://github.com/numananwar789/EventReminderApp/
    cd EventReminderApp
    ```
2. **Install Dependencies**
    ```bash
    composer install
    npm install && npm run build
    ```
3. **Environment Configuration**

- Copy .env.example to .env.
- Configure your DB\_\* settings.
- Configure your MAIL\_\* settings (e.g., Mailtrap for testing).
- Set QUEUE_CONNECTION=database (or redis).

4. **Generate Application Key**
    ```bash
    php artisan key:generate
    ```
5. **Database Migrations and Seeders**
    ```bash
    php artisan migrate --seed
    ```

## How to Start the Queue Worker

The application uses Laravel's Notification system with the ShouldQueue interface. To process the reminder emails, start the worker:

```bash
php artisan queue:work
```

## How to Configure the Scheduler

Reminders are dispatched exactly at the event's date and time using the scheduler.

1. **For Local Testing:**

    Run the following command to manually trigger the scheduled tasks:

    ```bash
    php artisan schedule:work
    ```

2. **For Production:**

    Add a single Cron entry to your server:

    ```bash
    * * * * * cd /path-to-your-project && php artisan schedule:run >> /dev/null 2>&1
    ```
