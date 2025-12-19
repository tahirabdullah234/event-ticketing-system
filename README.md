# Event Ticketing System

Hey! If you're trying to get this specific Event Ticketing System running on your local machine, here is a quick guide I wrote up to help you out.

It's a standard Laravel build, but here are the exact steps so you don't get stuck.

## Prerequisites
You'll need a standard PHP setup. If you are on Windows, **XAMPP** is the easiest way to go.
- PHP >= 8.2
- Composer
- MySQL

## Getting It Running

1.  **Install Dependencies**
    Pop open your terminal and run:
    ```bash
    composer install
    ```

2.  **Environment Setup**
    - Duplicate the `.env.example` file and name it `.env`.
    - Open it up and set your database credentials. If you're using XAMPP, it's usually just:
    ```ini
    DB_DATABASE=event_ticketing
    DB_USERNAME=root
    DB_PASSWORD=
    ```
    - Then generate your app key:
    ```bash
    php artisan key:generate
    ```

3.  **Database**
    Create a database named `event_ticketing` (or whatever you put in your .env) in phpMyAdmin.
    Then migrate the tables:
    ```bash
    php artisan migrate
    ```
    *Heads up: I wrote the migrations with explicit foreign keys, so they are strict about data integrity.*

    If you want some dummy data to play with, run the seeder:
    ```bash
    php artisan db:seed
    ```

4.  **Launch**
    Start the server:
    ```bash
    php artisan serve
    ```
    The API will be live at `http://127.0.0.1:8000/api`.

## API Reference

Here is the cheatsheet for the endpoints.

> **Pro Tip:** You'll need the `access_token` from the Login/Register response for almost everything else. Stick it in the `Authorization` header as `Bearer <token>`.

### 1. Authentication

**Register**
*   **Endpoint:** `POST /api/register`
*   **Body:** `{"name": "John Doe", "email": "john@example.com", "password": "password"}`
*   **Response:**
    ```json
    {
        "message": "User registered successfully",
        "user": { "id": 1, "name": "John Doe", ... },
        "access_token": "1|...",
        "token_type": "Bearer"
    }
    ```

**Login**
*   **Endpoint:** `POST /api/login`
*   **Body:** `{"email": "john@example.com", "password": "password"}`
*   **Response:**
    ```json
    {
        "access_token": "2|...",
        "token_type": "Bearer"
    }
    ```

**Get User**
*   **Endpoint:** `GET /api/user`
*   **Headers:** `Authorization: Bearer <token>`
*   **Response:** `{"id": 1, ...}`

### 2. Events

**List Events**
*   **Endpoint:** `GET /api/events`
*   **Response:**
    ```json
    {
        "data": [
            { "id": 1, "title": "Concert", ... }
        ]
    }
    ```

**Create Event**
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

### 3. Ticket Purchase

This is where the magic happens (and the fraud checks).

**Endpoint**: `POST /api/events/{id}/purchase`
**Headers**: `Authorization: Bearer <token>`
**Body**: `{ "quantity": 1 }`

*   **Success (201)**: Returns the ticket logic.
    ```json
    {
        "message": "Ticket purchased successfully",
        "ticket": { "id": 101, "status": "active", ... }
    }
    ```
*   **Fraud Error (403)**:
    *   *Velocity Limit*: "Fraud check failed: Transaction limit exceeded (Max 5/hr)"
    *   *Blacklisted IP*: "Fraud check failed: IP Address is blacklisted (DB)"

---

## Testing Fraud Detection

Want to see the blockers in action?

### 4. Admin Management
**Authentication Required**

**Blacklist IP**
*   **Endpoint**: `POST /api/admin/blacklist`
*   **Body**: `{"ip_address": "127.0.0.1"}`

**Unblacklist IP**
*   **Endpoint**: `DELETE /api/admin/blacklist/127.0.0.1`

**View Fraud Logs**
*   **Endpoint**: `GET /api/admin/fraud-logs`

### 5. Manual Fraud Testing (Optional)

If you prefer using the terminal instead of the Admin APIs:

**1. Test IP Blacklisting**
Block your own IP (127.0.0.1) in the DB and try to buy a ticket.
```bash
php artisan tinker
>>> \App\Models\BlacklistedIp::create(['ip_address' => '127.0.0.1']);
```
*Try to buy a ticket now -> You'll get a 403.*

Don't forget to unblock yourself:
```bash
>>> \App\Models\BlacklistedIp::where('ip_address', '127.0.0.1')->delete();
```

**2. Check the Logs**
If you want to see who got blocked, check the database or run:
```bash
php artisan tinker --execute="dump(App\Models\FraudAttempt::latest()->take(5)->get()->toArray());"
```


