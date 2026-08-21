# Company Internship Portal

A complete PHP-based web application for companies to register, login, and manage internship opportunities.

## Features

### 1. Company Registration & Authentication
- **Register Page**: Companies can create an account with the following details:
  - Company Name
  - Email Address
  - Password (securely hashed)
  - Phone Number (optional)
  - Website URL (optional)
  - Office Address (optional)
- **Login Page**: Secure authentication with session management
- **Logout**: Session destruction and redirect

### 2. Internship Management (Dashboard)
Companies can **ADD, VIEW, MODIFY, and DELETE** internship postings.

#### Internship Form Fields:
| Field | Required | Description |
|-------|----------|-------------|
| Internship Title | Yes | e.g., "Web Development Internship" |
| Location | Yes | e.g., "New Delhi, India" |
| Duration | Yes | e.g., "3 Months" |
| Stipend | Yes | e.g., "Rs. 10,000 / month" |
| Last Date to Apply | Yes | Date picker format |
| Description | No | Role and responsibilities details |
| Requirements | No | Skills and qualifications needed |
| Status | No | Active / Inactive toggle |

#### Dashboard Statistics:
- Total Internships Count
- Active Internships Count
- Inactive Internships Count

## Technology Stack

- **Backend**: PHP 7+ with PDO
- **Database**: SQLite (file-based, no server required)
- **Frontend**: HTML5, CSS3, JavaScript (Vanilla JS)
- **Security**:
  - Password hashing using `password_hash()` / `password_verify()`
  - SQL Injection prevention via Prepared Statements
  - XSS protection using `htmlspecialchars()`
  - Input sanitization with `trim()`, `stripslashes()`
  - Server-side form validation

## Project Structure

```
internship-portal/
├── config.php          # Database config, session setup, helper functions
├── index.php           # Entry point (auto redirect)
├── register.php        # Company Registration page
├── login.php           # Company Login page
├── dashboard.php       # Main dashboard (ADD/VIEW/MODIFY/DELETE internships)
├── logout.php          # Logout handler
├── style.css           # Complete responsive stylesheet
└── database.db         # Auto-created SQLite database file
```

## File Descriptions

### [config.php](file:///C:/Users/as647/Desktop/shikharana%20php/internship-portal/config.php)
- Starts session
- Connects to SQLite database via PDO
- Auto-creates `companies` and `internships` tables if not exists
- Helper functions: `isLoggedIn()`, `redirect()`, `cleanInput()`

### [register.php](file:///C:/Users/as647/Desktop/shikharana%20php/internship-portal/register.php)
- Full server-side validation (empty checks, email format, password strength, password match, duplicate email)
- Inserts company record into database
- Displays inline validation errors and success messages

### [login.php](file:///C:/Users/as647/Desktop/shikharana%20php/internship-portal/login.php)
- Validates user credentials
- Sets session variables (`company_id`, `company_name`, `company_email`)
- Redirects to dashboard on success

### [dashboard.php](file:///C:/Users/as647/Desktop/shikharana%20php/internship-portal/dashboard.php)
- Protected page (redirects to login if not authenticated)
- Stats dashboard with 3 summary cards
- Internship listing in card format with status badges
- **Add Modal**: Popup form to create new internships
- **Edit Modal**: Pre-filled popup form to update existing internships
- **Delete**: Confirmation-based deletion with POST
- Auto-hiding alert messages after 5 seconds
- Responsive design

### [style.css](file:///C:/Users/as647/Desktop/shikharana%20php/internship-portal/style.css)
- Gradient-based modern UI design
- Fully responsive (mobile, tablet, desktop)
- Modal animations and transitions
- Hover effects on buttons and cards
- Form focus states with box-shadow highlights

## How to Run

### Prerequisites
- PHP 7.0 or higher installed (with SQLite extension enabled - enabled by default in PHP 7+)

### Steps

1. **Navigate to project folder**:
   ```bash
   cd "c:\Users\as647\Desktop\shikharana php\internship-portal"
   ```

2. **Start PHP built-in server**:
   ```bash
   php -S localhost:8000
   ```

3. **Open in browser**:
   ```
   http://localhost:8000
   ```

   You will be automatically redirected to the Registration page.

### Alternative (XAMPP/WAMP)
1. Copy the `internship-portal` folder into your web server's root directory:
   - XAMPP: `C:\xampp\htdocs\`
   - WAMP: `C:\wamp64\www\`
2. Start Apache server
3. Browse to: `http://localhost/internship-portal/`

## Workflow / Usage Guide

1. **Register a Company**:
   - Go to the Register page
   - Fill in your company details
   - Submit the form

2. **Login**:
   - Enter your registered email and password
   - Click Login

3. **Add an Internship**:
   - On the Dashboard, click the green **+ Add Internship** button
   - Fill in the internship form (Title, Location, Duration, Stipend, Last Date)
   - Optionally add Description and Requirements
   - Click **Add Internship**

4. **View Internships**:
   - All your internships are displayed as cards on the dashboard
   - Stats at the top show summary counts
   - Status badges indicate Active/Inactive state

5. **Modify an Internship**:
   - Click the **Edit** button on any internship card
   - Update the pre-filled form fields
   - Change Status to Active/Inactive as needed
   - Click **Update Internship**

6. **Delete an Internship**:
   - Click the **Delete** button on any internship card
   - Confirm the action in the dialog box

7. **Logout**:
   - Click the red **Logout** button in the top-right navbar

## Database Schema

### Table: `companies`
| Column | Type | Description |
|--------|------|-------------|
| id | INTEGER PK AI | Auto-incrementing company ID |
| company_name | TEXT NOT NULL | Company name |
| email | TEXT UNIQUE | Registered email (unique constraint) |
| password | TEXT NOT NULL | Bcrypt hashed password |
| phone | TEXT | Phone number |
| address | TEXT | Office address |
| website | TEXT | Company website URL |
| created_at | DATETIME | Auto-set timestamp on creation |

### Table: `internships`
| Column | Type | Description |
|--------|------|-------------|
| id | INTEGER PK AI | Auto-incrementing internship ID |
| company_id | INTEGER FK | References companies(id) |
| title | TEXT NOT NULL | Internship title |
| location | TEXT NOT NULL | Internship location |
| duration | TEXT NOT NULL | Duration (e.g., 3 Months) |
| stipend | TEXT NOT NULL | Stipend amount/description |
| last_date | TEXT NOT NULL | Last application date (YYYY-MM-DD) |
| description | TEXT | Detailed job description |
| requirements | TEXT | Skills/qualifications required |
| status | TEXT | active / inactive (default: active) |
| created_at | DATETIME | Auto-set timestamp on creation |

## Customization & Notes

- **Database**: To switch from SQLite to MySQL, modify the PDO connection line in [config.php](file:///C:/Users/as647/Desktop/shikharana%20php/internship-portal/config.php#L7-L10) and update the CREATE TABLE queries accordingly.
- **Password Strength**: Minimum 6 characters enforced. Adjust length check in [register.php](file:///C:/Users/as647/Desktop/shikharana%20php/internship-portal/register.php#L23-L24) if needed.
- **CSS Styling**: Colors use gradient palettes. Edit the gradient values in [style.css](file:///C:/Users/as647/Desktop/shikharana%20php/internship-portal/style.css) to match your brand.
- **File Permissions**: Ensure the `internship-portal` folder has write permissions so that `database.db` can be created automatically.
