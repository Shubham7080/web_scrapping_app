# SERP Search Tool

A Laravel application that allows users to search multiple keywords at once, view aggregated results in an interactive DataTable, and export them as a CSV file.

---

## Screenshots

**Search Page**

![Search Page](public/frontend.png)

**Results Page**

![Results Page](public/result_ui.png)

---

## Prerequisites

Make sure you have the following installed on your machine before starting:

| Tool | Version | Required | Download |
|---|---|---|---|
| PHP | 8.3+ | Yes | https://www.php.net/downloads |
| Composer | Latest | Yes | https://getcomposer.org/download |
| Git | Latest | Yes | https://git-scm.com |
| Node.js & NPM | 18+ | Optional | https://nodejs.org |

> Node.js is only needed if you want to modify or rebuild frontend assets. The application works without it.

> **Verify your required installations** by running:
> ```bash
> php -v
> composer -v
> ```

---

## Get an API Key

This application uses the **ValueSERP API** to fetch search results.

1. Go to [https://www.valueserp.com](https://www.valueserp.com)
2. Sign up for a free account
3. Copy your API key from the dashboard
4. You will need this key in **Step 4** below

---

## Installation & Setup

### Step 1 — Clone the Repository

```bash
git clone https://github.com/Shubham7080/serp-search-tool.git
cd serp-search-tool
```

### Step 2 — Install PHP Dependencies

```bash
composer install
```

### Step 3 — Create Environment File

```bash
cp .env.example .env
php artisan key:generate
```

### Step 4 — Add Your API Key

Open the `.env` file in any text editor and find this line:

```
VALUESERP_API_KEY=your_api_key_here
```

Replace `your_api_key_here` with the API key you copied from the ValueSERP dashboard:

```
VALUESERP_API_KEY=paste_your_key_here
```

Save the file.

### Step 5 — Start the Application

```bash
php artisan serve
```

Open your browser and visit:

```
http://127.0.0.1:8000
```

---

## How to Use

**Search:**
1. Enter between 1 and 5 search keywords in the form
2. Click the **Search All Queries** button
3. Wait for results to load

**Results:**
- All results from every query are displayed in one DataTable
- You can sort by any column
- Use the search box to filter results

**Export:**
- Click the **Export CSV** button on the results page
- A CSV file will be downloaded containing all results with columns: Query, Position, Title, URL, Snippet

---

## Features

- Search up to 5 keywords simultaneously
- Results displayed in a sortable and searchable DataTable
- Export all results to CSV with one click
- User-friendly error messages for API failures, invalid input, and no results
- No database required — session based

---

## Project Structure

```
app/
├── Constants/Messages.php               — all user-facing messages
├── Http/Controllers/SerpController.php  — main controller
config/
├── serp.php                             — max/min query settings
├── services.php                         — API key config
public/
├── css/serp.css                         — all styles
├── js/serp-search.js                    — search form logic
├── js/serp-results.js                   — DataTable logic
resources/views/
├── layouts/app.blade.php                — master layout
├── serp/index.blade.php                 — search form page
├── serp/results.blade.php               — results page
routes/
└── web.php                              — application routes
```

---

## Important — After Changing `.env` or Config Files

If you make any changes to the `.env` file or any file inside the `config/` folder, run this command to clear and rebuild the cache:

```bash
php artisan optimize:clear
```

This clears config cache, route cache, and view cache. Without running this, your changes may not take effect.

---

## Troubleshooting

**"Search service is currently unavailable"**
→ Your `VALUESERP_API_KEY` is missing or empty in the `.env` file. After adding it run `php artisan optimize:clear`.

**"Search service could not authenticate"**
→ Your API key is incorrect. Double check it in the ValueSERP dashboard. After fixing run `php artisan optimize:clear`.

**"Too many requests"**
→ You have exceeded your API plan limit. Wait a moment and try again.

**"Unable to reach the search service"**
→ Check your internet connection and try again.

**Blank page or Laravel error**
→ Make sure you ran `php artisan key:generate` and `composer install`.
