# PHP Developer Test Task

This is a Laravel 11 project built as a technical assignment. It includes a scheduled console command, an API endpoint, a vanilla JS DOM filter snippet, and a full visitor tracking system with a visualized dashboard.

## Requirements
- PHP 8.2+
- Composer
- SQLite (or any other configured database)
- Node.js & npm

## Setup & Installation

1. **Install Dependencies:**
   ```bash
   composer install
   npm install
   ```

2. **Environment Configuration:**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

3. **Database Setup:**
   Run the migrations to create the SQLite database and necessary tables (`jokes` and `visits`).
   ```bash
   php artisan migrate
   ```

4. **Run the Application:**
   Start the Laravel development server.
   ```bash
   php artisan serve --port=8001
   ```

## Implemented Features

### Task 1: Background Command & JSON Route
- **Console Command:** Created the `app:fetch-joke` command which fetches a random joke from the Official Joke API (`https://official-joke-api.appspot.com/random_joke`) and saves it to the `jokes` database table.
- **Scheduling:** The command is scheduled to run every 5 minutes (see `routes/console.php`). To test it manually, run:
  ```bash
  php artisan app:fetch-joke
  ```
- **JSON Route:** Access `GET /api/data` to retrieve an array of all recorded jokes from the database in JSON format.

### Task 2: JS DOM Filtering
A vanilla JavaScript solution was created to dynamically filter DOM elements based on a selected dropdown value. The goal was to only show elements where the `name` attribute contained the selected value.
- **Location:** The script is located at `public/dom_filter.js`.
- **Implementation Note:** Used pure Vanilla JS instead of external libraries like jQuery to ensure optimal performance $O(N)$ and zero dependencies.

### Task 3: Analytics Tracker & Dashboard
A complete tracking solution to log visitor IP, City, and Device, displayed on a private dashboard.
- **JS Tracker:** `public/tracker.js` is designed to be embedded on any site. It extracts the visitor's device info and silently sends an asynchronous POST request to the backend.
- **Backend API:** `POST /api/track` logs the visits. It leverages `ip-api.com` to resolve the visitor's city if it isn't provided directly by the client.
- **Dashboard:** A protected statistics dashboard is accessible at `/dashboard`. It includes:
  - **Horizontal Bar Chart:** Unique visits mapped per hour.
  - **Pie Chart:** Distribution of all visits partitioned by city.
  - **Raw Data Table:** A detailed tabular view of all logged tracking hits.

#### Accessing the Dashboard
You must log in to view the dashboard. You can register an account at `/register` or create a dummy user via Tinker:
```bash
php artisan tinker
> \App\Models\User::factory()->create(['email' => 'admin@test.com']);
```
Then log in at `http://localhost:8001/login` using the generated credentials (password: `password`).
