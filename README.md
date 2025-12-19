# Event Ticketing System with Fraud Detection

A robust API-driven Event Ticketing System built with Laravel. This system supports user registration, event management, and ticket purchasing, protected by a modular Fraud Detection Service.

## Features

### Core Modules
*   **Authentication**: Secure User Registration and Login using Laravel Sanctum.
*   **Event Management**: Create, list, and manage events.
*   **Ticket Purchasing**: Transactional ticket buying with concurrency handling.

### Fraud Detection
The system includes a dedicated `FraudDetectionService` that intercepts purchase requests.
*   **Velocity Check**: Limits the number of purchases a user can make within an hour (`max_velocity_per_hour` configurable in DB).
*   **IP Blacklist**: Blocks requests from known malicious IP addresses.
*   **Extensible**: Easily add new checks by implementing the `FraudCheckInterface`.

## Prerequisites
*   [XAMPP](https://www.apachefriends.org/index.html) (PHP >= 8.2, MySQL)
*   [Composer](https://getcomposer.org/) (PHP Dependency Manager)
*   [Git](https://git-scm.com/)

---

## Installation Guide (XAMPP)

### 1. Setup XAMPP & Database
1.  Install and launch **XAMPP Control Panel**.
2.  Start **Apache** and **MySQL**.
3.  Open your browser and verify XAMPP is running: `http://localhost`.
4.  Go to **phpMyAdmin**: `http://localhost/phpmyadmin`.
5.  Click **New** on the sidebar to create a database:
    *   Database Name: `event_ticketing`
    *   Click **Create**.

### 2. Clone & Install Dependencies
Open your terminal (Command Prompt or PowerShell) and run:
```bash
# Clone the repository
git clone <repo_url>
cd event-ticketing-system

# Install PHP dependencies
composer install
```

### 3. Environment Configuration
1.  Duplicate the example environment file:
    ```bash
    copy .env.example .env
    ```
2.  Open `.env` in a text editor (Notepad, VS Code) and update the database settings to match your XAMPP setup:
    ```ini
    DB_CONNECTION=mysql
    DB_HOST=127.0.0.1
    DB_PORT=3306
    DB_DATABASE=event_ticketing
    DB_USERNAME=root
    DB_PASSWORD=       # Leave empty for default XAMPP
    ```
3.  Generate the application key:
    ```bash
    php artisan key:generate
    ```

### 4. Database Migration
Create the necessary tables in your `event_ticketing` database:
```bash
php artisan migrate
```
*(Optional)* Seed initial test data:
```bash
php artisan db:seed
```

### 5. Serve the API
Start the Laravel development server:
```bash
php artisan serve
```
The API is now live at: `http://127.0.0.1:8000/api`

---

## API Reference

### 1. Authentication

#### Register
*   **Endpoint:** `POST /api/register`
*   **Body:**
    ```json
    { "name": "John Doe", "email": "john@example.com", "password": "password" }
    ```
*   **Response (200 OK):**
    ```json
    { "access_token": "1|..." }
    ```

#### Login
*   **Endpoint:** `POST /api/login`
*   **Body:**
    ```json
    { "email": "john@example.com", "password": "password" }
    ```
*   **Response (200 OK):**
    ```json
    { "access_token": "2|..." }
    ```

#### Get User (Auth Required)
*   **Endpoint:** `GET /api/user`
*   **Headers:** `Authorization: Bearer <token>`
*   **Response (200 OK):**
    ```json
    { "id": 1, "name": "John Doe", "email": "john@example.com", ... }
    ```

---

### 2. Events

#### List Events
*   **Endpoint:** `GET /api/events`
*   **Response (200 OK):**
    ```json
    [ { "id": 1, "title": "Concert", "available_tickets": 100, ... } ]
    ```

#### Create Event (Auth Required)
*   **Endpoint:** `POST /api/events`
*   **Headers:** `Authorization: Bearer <token>`
*   **Body:**
    ```json
    {
        "title": "Rock Concert",
        "description": "Live Band",
        "event_date": "2025-12-31 20:00:00",
        "ticket_price": 50,
        "total_tickets": 100
    }
    ```

---

### 3. Ticket Purchase (Detailed Scenarios)

**Endpoint:** `POST /api/events/{id}/purchase`
**Headers:** `Authorization: Bearer <token>`
**Body:** `{ "quantity": 1 }`

#### Scenario A: Successful Purchase (201 Created)
When the user has valid credit, checks pass, and tickets are available.
```json
{
    "message": "Ticket purchased successfully",
    "ticket": {
        "id": 101,
        "event_id": 1,
        "status": "active",
        "reference": "uuid-..."
    }
}
```

#### Scenario B: Fraud Error - Velocity Limit (403 Forbidden)
When a user attempts to buy more than 5 tickets in one hour.
```json
{
    "message": "Fraud check failed: Transaction limit exceeded (Max 5/hr)"
}
```

#### Scenario C: Fraud Error - IP Blacklisted (403 Forbidden)
When the request originates from a blocked IP address.
```json
{
    "message": "Fraud check failed: IP Address is blacklisted (DB)"
}
```

---

## Testing Fraud Detection

### 1. How to Test IP Validation
To verify the blacklisting feature, you must manually add your IP to the database.

**Step 1: Blacklist your IP**
Open your terminal and run:
```bash
php artisan tinker
>>> \App\Models\BlacklistedIp::create(['ip_address' => '127.0.0.1']);
```

**Step 2: Attempt Purchase**
Try to purchase a ticket via API. You will receive the **Scenario C** error above.

**Step 3: Unblock your IP**
Don't forget to remove it afterwards!
```bash
>>> \App\Models\BlacklistedIp::where('ip_address', '127.0.0.1')->delete();
```

### 2. How to Check Anomaly Detection Logs
Every failed fraud check is logged as an anomaly. To view these logs:

**Via Command Line:**
```bash
php artisan tinker --execute="dump(App\Models\FraudAttempt::latest()->take(5)->get()->toArray());"
```

**Via Database:**
Check the `fraud_attempts` table in phpMyAdmin. It records the `ip_address`, `reason`, and `detected_at` timestamp for every blocked request.
