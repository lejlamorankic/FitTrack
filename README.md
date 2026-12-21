# FitTrack – Fitness Tracking Web Application

**Live Application:** https://ingenious-happiness-production-3cdf7a22.up.railway.app

**Live API Documentation (Swagger):** https://ingenious-happiness-production-3cdf7a22.up.railway.app/api/public/v1/docs/

**GitHub Repository:** https://github.com/lejlamorankic/FitTrack

**Course:** Web Programming  
**University:** International Burch University  
**Project:** Semester Project  
**Current Milestone:** Milestone 5  
**Author:** Lejla Morankic

---

## 1. Project Overview

FitTrack is a fitness tracking web application designed to help users monitor their physical activities, nutrition, hydration, motivation, and personal fitness progress in one centralized platform.

The application allows users to manage workouts, record meals and calories, monitor daily water intake, track body weight, browse exercises, and receive motivational quotes.

FitTrack is developed as a semester project for the Web Programming course at International Burch University.

The project is developed incrementally across five milestones, beginning with a static Single Page Application (SPA) and progressing toward a functional web application with a database, REST API, secure authentication, authorization, frontend integration, and deployment.

---

## 2. Project Objectives

The main objectives of FitTrack are to:

- Provide a centralized fitness tracking platform.
- Allow users to browse exercises.
- Allow administrators to manage the exercise catalog.
- Record workouts, duration, calories burned, and workout dates.
- Track meals and calorie intake.
- Monitor daily hydration and water consumption goals.
- Track body weight and fitness progress over time.
- Provide motivational quotes using an external API.
- Support user registration, login, and profile management.
- Implement secure JWT authentication.
- Implement role-based access control.
- Protect personal fitness records from unauthorized access.
- Connect frontend pages to the REST API.
- Provide a responsive and user-friendly interface.

---

## 3. Technologies

### Frontend

- HTML5
- CSS3
- JavaScript
- Bootstrap 5
- Start Bootstrap SB Admin Template
- Font Awesome Icons
- Fetch API
- Hash-based Single Page Application
- Session Storage
- MVC-inspired frontend architecture

### Backend

- PHP 8.2
- FlightPHP Framework
- PHP Data Objects (PDO)
- PDO prepared statements
- REST API
- Composer
- Firebase PHP-JWT
- Swagger/OpenAPI
- JWT authentication
- Role-Based Access Control (RBAC)
- Authentication and authorization middleware
- Request and error logging

### Database

- MySQL / MariaDB-compatible SQL

### External API

- DummyJSON Quotes API

### Development Tools

- Visual Studio Code
- XAMPP
- phpMyAdmin
- PHP Built-in Web Server
- Swagger UI
- Thunder Client
- Git
- GitHub
- Microsoft Edge Developer Tools

### Deployment

- Docker (PHP 8.2 with Apache)
- Railway

---

## 4. Project Structure

```text
FitTrack/
├── frontend/
│   ├── assets/
│   ├── css/
│   │   └── styles.css
│   ├── js/
│   │   ├── config/
│   │   │   └── api.js
│   │   ├── utils/
│   │   │   ├── rest-client.js
│   │   │   └── validators.js
│   │   ├── services/
│   │   │   ├── view-service.js
│   │   │   ├── auth-service.js
│   │   │   ├── user-service.js
│   │   │   ├── profile-service.js
│   │   │   ├── exercise-service.js
│   │   │   ├── workout-service.js
│   │   │   ├── meal-service.js
│   │   │   ├── hydration-service.js
│   │   │   ├── progress-service.js
│   │   │   └── motivation-service.js
│   │   ├── controllers/
│   │   │   ├── auth-controller.js
│   │   │   ├── profile-controller.js
│   │   │   ├── user-controller.js
│   │   │   ├── dashboard-controller.js
│   │   │   ├── exercise-controller.js
│   │   │   ├── workout-controller.js
│   │   │   ├── meal-controller.js
│   │   │   ├── hydration-controller.js
│   │   │   ├── progress-controller.js
│   │   │   └── motivation-controller.js
│   │   ├── scripts.js
│   │   └── spa.js
│   ├── views/
│   │   ├── dashboard.html
│   │   ├── exercises.html
│   │   ├── workouts.html
│   │   ├── meals.html
│   │   ├── hydration.html
│   │   ├── progress.html
│   │   ├── motivation.html
│   │   ├── profile.html
│   │   ├── users.html
│   │   ├── login.html
│   │   └── register.html
│   └── index.html
├── backend/
│   ├── config/
│   │   ├── AppConfig.php
│   │   ├── Database.php
│   │   ├── config.example.php
│   │   ├── config.php
│   │   ├── ApiConfig.php
│   │   └── JwtConfig.php
│   ├── dao/
│   │   ├── BaseDao.php
│   │   ├── UserDao.php
│   │   ├── ExerciseDao.php
│   │   ├── WorkoutDao.php
│   │   ├── MealDao.php
│   │   ├── HydrationDao.php
│   │   ├── MotivationDao.php
│   │   └── ProgressDao.php
│   ├── services/
│   │   ├── AuthService.php
│   │   ├── UserService.php
│   │   ├── ExerciseService.php
│   │   ├── WorkoutService.php
│   │   ├── MealService.php
│   │   ├── HydrationService.php
│   │   ├── MotivationService.php
│   │   └── ProgressService.php
│   ├── routes/
│   │   ├── AuthRoutes.php
│   │   ├── UserRoutes.php
│   │   ├── ExerciseRoutes.php
│   │   ├── WorkoutRoutes.php
│   │   ├── MealRoutes.php
│   │   ├── HydrationRoutes.php
│   │   ├── MotivationRoutes.php
│   │   └── ProgressRoutes.php
│   ├── middleware/
│   │   ├── AuthMiddleware.php
│   │   ├── RoleMiddleware.php
│   │   ├── RequestLogMiddleware.php
│   │   └── ErrorMiddleware.php
│   ├── utils/
│   │   ├── Roles.php
│   │   └── Logger.php
│   ├── docs/
│   │   ├── OpenApi.php
│   │   ├── AuthPaths.php
│   │   ├── UserPaths.php
│   │   ├── ExercisePaths.php
│   │   ├── WorkoutPaths.php
│   │   ├── MealPaths.php
│   │   ├── HydrationPaths.php
│   │   ├── MotivationPaths.php
│   │   └── ProgressPaths.php
│   ├── public/
│   │   └── v1/
│   │       └── docs/
│   │           ├── index.html
│   │           └── swagger.php
│   ├── setup/
│   │   └── init-db.php
│   ├── logs/
│   │   └── .gitkeep
│   ├── vendor/
│   ├── .htaccess
│   ├── composer.json
│   ├── composer.lock
│   ├── index.php
│   └── server.php
├── database/
│   └── fittrack.sql
├── docker/
│   ├── apache.conf
│   └── start.sh
├── docs/
│   ├── erd.md
│   └── AI_LOG.md
├── .dockerignore
├── .gitignore
├── AGENTS.md
├── Dockerfile
└── README.md
```

Private configuration files, runtime logs, and installed Composer dependencies are excluded from Git.

---

## 5. Application Architecture

### 5.1 Backend Architecture

The backend follows a layered architecture.

```text
HTTP Request
      ↓
Authentication Middleware
      ↓
Authorization / Ownership Check
      ↓
Route Handler
      ↓
Service Layer
      ↓
DAO Layer
      ↓
MySQL Database
      ↓
JSON Response
```

Authentication middleware is applied to protected endpoints. Registration and login are public endpoints.

The route layer handles incoming HTTP requests and returns JSON responses.

The service layer contains business logic, validation, and application-specific rules.

The DAO layer communicates with the database using PDO prepared statements.

Request and error logging operate alongside the application request lifecycle.

### 5.2 Frontend Architecture

The frontend uses an MVC-inspired architecture.

```text
HTML View
    ↕
JavaScript Controller
    ↓
Frontend Service
    ↓
RestClient
    ↓
REST API
    ↓
Backend
```

Responsibilities are separated into:

- Views: HTML page templates and forms.
- Controllers: User interactions, page initialization, and rendering.
- Services: Communication with backend API endpoints.
- RestClient: Centralized HTTP requests, JWT headers, and error handling.
- API configuration: Centralized backend URL.
- Validators: Shared account validation functions used by the authentication, profile, and user controllers.
- SPA router: Navigation, authentication guards, and page initialization.

Authentication and profile interactions are handled by `auth-controller.js` and `profile-controller.js`.

Only frontend services communicate with the backend, through the shared RestClient. Views and controllers do not contain direct AJAX calls. HTML templates are loaded by `view-service.js`.

---

## 6. Single Page Application

The main frontend entry point is:

`frontend/index.html`

Individual HTML templates are stored in:

`frontend/views/`

SPA navigation is implemented in:

`frontend/js/spa.js`

The application loads page templates dynamically using the Fetch API without requiring a complete browser refresh.

### Available SPA Routes

| Route | Page | Authentication |
|---|---|---|
| `#dashboard` | Dashboard | Required |
| `#exercises` | Exercises | Required |
| `#workouts` | Workouts | Required |
| `#meals` | Meals | Required |
| `#hydration` | Hydration | Required |
| `#progress` | Progress | Required |
| `#motivation` | Motivation | Required |
| `#profile` | My Profile | Required |
| `#users` | User Management | ADMIN only |
| `#login` | Login | Public |
| `#register` | Registration | Public |

Unauthenticated users attempting to access protected pages are redirected to the login page.

Authenticated users attempting to access login or registration are redirected to the dashboard.

---

## 7. Application Features

### 7.1 Dashboard

The dashboard displays fitness information retrieved from the backend.

Features include:

- Weekly workout count.
- Daily calorie intake.
- Daily water consumption.
- Latest recorded body weight.
- Weight change.
- Total workout count.
- Recent workouts.
- Weekly workout goal.
- Daily hydration goal.
- Latest saved motivational quote.
- Quick navigation to fitness tracking pages.

Dashboard statistics are calculated using the authenticated user's records.

### 7.2 Exercises

The exercise page provides:

- Exercise catalog.
- Exercise names.
- Muscle groups.
- Difficulty levels.
- Filtering by muscle group.
- Exercise creation, editing, and deletion for administrators.

Regular users can browse and filter exercises but cannot modify the exercise catalog.

### 7.3 Workouts

The workout page supports:

- Viewing workout records.
- Creating workouts.
- Updating workouts.
- Deleting workouts.
- Selecting an exercise.
- Recording workout duration.
- Recording calories burned.
- Recording workout dates.
- Workout statistics.

Regular users manage their own workouts.

Administrators can access records belonging to different users and select a user when creating a workout.

### 7.4 Meals

The meals page supports:

- Viewing meal records.
- Adding meals.
- Editing meals.
- Deleting meals.
- Recording meal names.
- Recording calorie intake.
- Recording meal dates.
- Daily calorie and meal statistics.

Meal information is stored in the database through the REST API.

### 7.5 Hydration

The hydration page supports:

- Recording water consumption in milliliters.
- Viewing hydration history.
- Updating hydration records.
- Deleting hydration records.
- Displaying daily water consumption.
- Displaying remaining water consumption.
- Visual hydration progress bar.

The application uses a fixed daily tracking goal of 2000 ml.

This is an application goal rather than an individualized medical recommendation.

### 7.6 Progress

The progress page supports:

- Recording body weight in kilograms.
- Recording measurement dates.
- Adding optional progress notes.
- Updating progress records.
- Deleting progress records.
- Viewing weight history.
- Displaying starting weight.
- Displaying current weight.
- Calculating weight change.
- Displaying workout and hydration goal summaries.

### 7.7 Motivation

The motivation page supports:

- Generating random motivational quotes.
- Displaying quote authors.
- Saving motivational quotes.
- Creating custom motivational records.
- Editing saved records.
- Deleting saved records.
- Viewing motivational history.

Random quotes are retrieved through the FitTrack backend from the DummyJSON Quotes API.

### 7.8 My Profile

The profile page displays:

- User ID.
- User name.
- Email address.
- Account role.

Authenticated users can update their name and email address.

User ID and account role are displayed as read-only information.

### 7.9 Login

The login page allows registered users to authenticate using their email address and password.

Successful authentication:

1. Returns a JWT access token.
2. Stores the token and user information in sessionStorage.
3. Redirects the user to the dashboard.
4. Enables access to protected pages.

### 7.10 Registration

The registration page allows new users to create accounts.

Registration includes:

- Name validation.
- Email validation.
- Password validation.
- Password confirmation.
- Minimum password length of eight characters.
- Duplicate email checking.
- Secure password hashing.
- Automatic USER role assignment.

Successful registration authenticates the user and redirects them to the dashboard.

### 7.11 Logout

Logout removes the JWT token and stored user information from sessionStorage and redirects the user to the login page.

---

## 8. Database Design

The database is implemented using MySQL-compatible SQL.

FitTrack contains seven main database entities.

| Entity | Description |
|---|---|
| Users | Stores user accounts, password hashes, and roles |
| Exercises | Stores the exercise catalog |
| Workouts | Stores workout records |
| Meals | Stores meal and calorie information |
| Hydration | Stores water consumption records |
| Motivation | Stores motivational records |
| Progress | Stores body weight and progress notes |

### Main Database Fields

| Entity | Main Fields |
|---|---|
| Users | user_id, name, email, password, role |
| Exercises | exercise_id, name, muscle_group, difficulty |
| Workouts | workout_id, user_id, name, duration, calories, date, exercise_id |
| Meals | meal_id, user_id, name, calories, date |
| Hydration | hydration_id, user_id, amount_ml, date |
| Motivation | motivation_id, user_id, quote, date |
| Progress | progress_id, user_id, weight_kg, notes, recorded_at |

### Entity Relationships

- One user can have multiple workout records.
- One user can have multiple meal records.
- One user can have multiple hydration records.
- One user can have multiple motivation records.
- One user can have multiple progress records.
- One exercise can be referenced by multiple workout records.

Each entity has a primary key.

Related entities use foreign keys.

### Entity Relationship Diagram

[View Database ERD](docs/erd.md)

The database schema and sample data are available in:

`database/fittrack.sql`

---

## 9. External API Integration

FitTrack integrates the DummyJSON Quotes API.

**API Website:** https://dummyjson.com/

**External API Endpoint:**

`https://dummyjson.com/quotes/random`

### Backend Implementation

The integration is implemented through:

- `backend/config/ApiConfig.php`
- `backend/services/MotivationService.php`
- `backend/routes/MotivationRoutes.php`
- `backend/docs/MotivationPaths.php`

### Frontend Implementation

- `frontend/js/services/motivation-service.js`
- `frontend/js/controllers/motivation-controller.js`
- `frontend/views/motivation.html`

### FitTrack Endpoint

```http
GET /motivation/random
```

The endpoint requires a valid JWT token.

Both ADMIN and USER roles can retrieve random motivational quotes.

### Example Response

```json
{
  "quote": "Believe in yourself.",
  "author": "Example Author"
}
```

The actual quote and author depend on the external API response.

### External API Correction

The original ZenQuotes integration was replaced with DummyJSON because of external API connectivity issues.

The updated integration was tested during Milestone 4 and successfully returned HTTP 200 with a valid JSON response.

The frontend also supports generating and saving quotes retrieved through the backend.

---

## 10. Installation and Setup

### Requirements

- PHP 8.2 or a compatible version
- Composer
- MySQL or MariaDB
- XAMPP or another local database environment
- Required PHP extensions, including PDO MySQL and mbstring
- Git
- Modern web browser
- Internet connection for external API requests and externally hosted frontend resources

## Test Accounts

The following accounts are available for local
development and project demonstration.

| Role | Email | Password |
|---|---|---|
| ADMIN | admin@example.com | FitTrackDemoAdmin2026! |
| USER | user@example.com | FitTrackDemoUser2026! |

Both accounts are included in database/fittrack.sql
and have been tested successfully.

The same accounts are available on the deployed application.
They are public demonstration accounts and contain only sample data.

### 10.1 Clone the Repository

```bash
git clone https://github.com/lejlamorankic/FitTrack.git
cd FitTrack
```

### 10.2 Database Setup

1. Start MySQL using XAMPP.
2. Start Apache if phpMyAdmin is required.
3. Open phpMyAdmin.
4. Create the `fittrack` database.
5. Import `database/fittrack.sql`.
6. Copy `backend/config/config.example.php` to `backend/config/config.php`.
7. Configure the database connection according to the local environment.

The development environment uses MySQL port 3307.

Other environments may use the default MySQL port 3306.

Private database credentials must not be committed to GitHub.

### 10.3 Install Backend Dependencies

Navigate to the backend directory:

```bash
cd backend
```

Install Composer dependencies:

```bash
composer install
```

For Windows installations where PHP is not available in PATH, configure the appropriate PHP installation directory.

Example:

```powershell
$env:Path = "C:\xampp82\php;" + $env:Path
composer install
```

### 10.4 JWT Secret Configuration

Generate a secure JWT secret once using:

```powershell
& "C:\xampp82\php\php.exe" -r "echo bin2hex(random_bytes(32));"
```

Store the generated secret under the `jwt_secret`
configuration key in the private file:

`backend/config/config.php`

FitTrack uses:

- HS256 signing algorithm.
- Token expiration of 3600 seconds.
- A stable, locally configured JWT secret.

The private configuration file must never be committed
to GitHub.

### 10.5 Start the Backend

Ensure that MySQL is running.

Open a terminal in the backend directory.

```powershell
& "C:\xampp82\php\php.exe" -S localhost:8000 server.php
```

Alternatively, if PHP is available in PATH:

```bash
php -S localhost:8000 server.php
```

Backend URL:

http://localhost:8000

Keep the backend terminal running.

### 10.6 Open Swagger Documentation

Swagger UI:

http://localhost:8000/public/v1/docs/

Generated OpenAPI documentation:

http://localhost:8000/public/v1/docs/swagger.php

Swagger supports endpoint documentation, request examples, response examples, and JWT authorization.

### 10.7 Start the Frontend

Open a second terminal.

Navigate to the frontend directory from the project root:

```bash
cd frontend
```

Start the frontend server:

```bash
php -S 127.0.0.1:5500
```

For the local Windows XAMPP installation:

```powershell
& "C:\xampp82\php\php.exe" -S 127.0.0.1:5500
```

Open:

http://127.0.0.1:5500/index.html

Both frontend and backend servers must remain running.

The frontend should not be opened directly using a `file://` URL.

### 10.8 API Configuration

The frontend backend URL is configured in:

`frontend/js/config/api.js`

```javascript
const ApiConfig = {
    BASE_URL: window.location.port === "5500"
        ? "http://localhost:8000"
        : "/api"
};
```

The local backend permits frontend requests from:

- http://localhost:5500
- http://127.0.0.1:5500

In production, the frontend and the API are served from the same domain, so the API URL is `/api` and no CORS configuration is required.

### 10.9 Initial Application Access

After starting both servers:

1. Open the frontend URL.
2. Register a new user account.
3. Log in if necessary.
4. Access the dashboard.
5. Create fitness records using the available pages.

Administrator access requires an existing ADMIN account with a valid password hash.

Public registration always creates a regular USER account.

### 10.10 Deployment

The application is deployed on Railway as one Docker container and one MySQL database.

| Path | Content |
|---|---|
| `/` | Frontend |
| `/api` | REST API |
| `/api/public/v1/docs/` | Swagger documentation |

Configuration values are read by `backend/config/AppConfig.php`. Locally they come from `config.php`. On the server they come from environment variables, which override `config.php`.

| Variable | Description |
|---|---|
| `DB_HOST` | Database host |
| `DB_PORT` | Database port |
| `DB_NAME` | Database name |
| `DB_USER` | Database username |
| `DB_PASSWORD` | Database password |
| `JWT_SECRET` | Private JWT key, at least 32 characters |

When the container starts, `backend/setup/init-db.php` imports `database/fittrack.sql` if the database is empty. An existing database is not changed.

Log files inside the container are lost on a new deployment, so in production every entry is also written to the hosting platform's log.

---

## 11. Authentication

### 11.1 Registration

```http
POST /auth/register
```

Example request:

```json
{
  "name": "Example User",
  "email": "user@example.com",
  "password": "ExamplePassword123!"
}
```

Registration includes:

- Required field validation.
- Email validation.
- Duplicate email checking.
- Minimum password length validation.
- Secure password hashing.
- Automatic USER role assignment.
- JWT token generation.

Passwords are hashed using PHP's `password_hash()` function.

### 11.2 Login

```http
POST /auth/login
```

Example request:

```json
{
  "email": "user@example.com",
  "password": "ExamplePassword123!"
}
```

The application verifies submitted passwords using `password_verify()`.

Successful authentication returns user information and a JWT access token.

Passwords are not included in authentication responses.

### 11.3 Authenticated Profile

```http
GET /auth/me
```

Returns information about the authenticated user.

A valid JWT token is required.

### 11.4 JWT Authorization Header

Protected API requests must include:

```http
Authorization: Bearer YOUR_JWT_TOKEN
```

The frontend RestClient automatically includes the stored JWT token in protected requests.

### 11.5 Token Management

The frontend stores authentication information in sessionStorage.

When a protected API request returns HTTP 401, the frontend clears the session and redirects the user to the login page.

HTTP 403 responses are handled as insufficient permission errors.

Logout removes authentication information from sessionStorage.

### 11.6 Swagger Authentication

1. Execute `POST /auth/register` or `POST /auth/login`.
2. Copy the returned JWT token.
3. Click Authorize in Swagger.
4. Paste the JWT token.
5. Click Authorize.
6. Execute protected endpoints.

Do not manually include the `Bearer` prefix in the Swagger bearer authentication field.

---

## 12. Role-Based Access Control

FitTrack implements two user roles.

### ADMIN

Administrators can:

- Access the list of users.
- Manage user accounts through authorized API endpoints.
- Access fitness records belonging to different users.
- Create fitness records for selected users.
- Update and delete fitness records.
- Create, update, and delete exercises.
- Retrieve motivational quotes.

### USER

Regular users can:

- Access and update their own profile.
- Access their own fitness records.
- Create, update, and delete their own fitness records.
- Browse and filter exercises.
- Retrieve motivational quotes.

Regular users cannot access administrative endpoints or manage records belonging to other users.

### Access Control Matrix

| Operation | Public | USER | ADMIN |
|---|---|---|---|
| Register | Yes | Yes | Yes |
| Login | Yes | Yes | Yes |
| Access own profile | No | Yes | Yes |
| Update own profile | No | Yes | Yes |
| List all users | No | No | Yes |
| Create users through admin endpoint | No | No | Yes |
| Delete users | No | No | Yes |
| Access another user's profile | No | No | Yes |
| Manage own fitness records | No | Yes | Yes |
| Manage other users' fitness records | No | No | Yes |
| View exercises | No | Yes | Yes |
| Create exercises | No | No | Yes |
| Update exercises | No | No | Yes |
| Delete exercises | No | No | Yes |
| Access motivational quotes | No | Yes | Yes |

### Record Ownership

For regular users, the backend assigns the authenticated user's ID when creating fitness records.

Administrators can specify the user ID when creating records.

Existing record ownership cannot be changed through update requests.

### Frontend Role-Based Controls

The frontend displays administrative controls according to the authenticated user's role.

Examples include:

- Exercise creation buttons.
- Exercise editing and deletion buttons.
- User selection fields.
- Administrative user columns in fitness record tables.

Frontend visibility controls improve usability but do not replace backend authorization.

The backend remains responsible for enforcing access permissions.

### Middleware

Authentication:

`backend/middleware/AuthMiddleware.php`

Role-based authorization:

`backend/middleware/RoleMiddleware.php`

Role constants:

`backend/utils/Roles.php`

Record ownership checks are implemented in protected route handlers.

---

## 13. REST API Endpoints

### Authentication

| Method | Endpoint |
|---|---|
| POST | `/auth/register` |
| POST | `/auth/login` |
| GET | `/auth/me` |

### Users

| Method | Endpoint |
|---|---|
| GET | `/users` |
| GET | `/users/{id}` |
| POST | `/users` |
| PUT | `/users/{id}` |
| DELETE | `/users/{id}` |

### Exercises

| Method | Endpoint |
|---|---|
| GET | `/exercises` |
| GET | `/exercises/{id}` |
| GET | `/exercises/muscle/{muscle_group}` |
| POST | `/exercises` |
| PUT | `/exercises/{id}` |
| DELETE | `/exercises/{id}` |

### Fitness Records

The following resources support CRUD operations:

- `/workouts`
- `/meals`
- `/hydration`
- `/motivation`
- `/progress`

Each resource supports:

| Method | Endpoint Pattern |
|---|---|
| GET | `/{resource}` |
| GET | `/{resource}/{id}` |
| GET | `/{resource}/user/{user_id}` |
| POST | `/{resource}` |
| PUT | `/{resource}/{id}` |
| DELETE | `/{resource}/{id}` |

### External API

| Method | Endpoint |
|---|---|
| GET | `/motivation/random` |

The documented application resources contain 45 API operations, including authentication and external API integration.

---

## 14. Swagger and OpenAPI Documentation

The REST API is documented using Swagger/OpenAPI PHP attributes.

Documentation files include:

- `OpenApi.php`
- `AuthPaths.php`
- `UserPaths.php`
- `ExercisePaths.php`
- `WorkoutPaths.php`
- `MealPaths.php`
- `HydrationPaths.php`
- `ProgressPaths.php`
- `MotivationPaths.php`

The documentation includes:

- API endpoint descriptions.
- HTTP methods.
- Path parameters.
- Request body schemas.
- Required fields.
- Example JSON requests.
- Response descriptions and selected response schemas.
- HTTP status codes.
- JWT bearer authentication.
- Role-based access descriptions.
- Record ownership restrictions.

During Milestone 4, generic request body definitions were replaced with concrete application-specific fields for workouts, meals, hydration, progress, and motivation.

The updated Swagger documentation was successfully generated and displayed locally.

---

## 15. HTTP Status Codes

| Status | Description |
|---|---|
| 200 OK | Successful request |
| 201 Created | Resource successfully created |
| 400 Bad Request | Invalid request or input data |
| 401 Unauthorized | Missing, invalid, or expired authentication |
| 403 Forbidden | Insufficient permissions |
| 404 Not Found | Requested resource does not exist |
| 409 Conflict | Resource is used by other records |
| 500 Internal Server Error | Unexpected server error |
| 502 Bad Gateway | External API returned an invalid response |
| 503 Service Unavailable | External API is unavailable |

Error responses are returned in JSON format.

Example:

```json
{
  "error": "Missing authentication token"
}
```

The frontend RestClient processes unsuccessful HTTP responses and provides error messages to the application.

---

## 16. Input Validation

Validation is implemented in the backend service layer and frontend forms.

### Backend Validation

| Resource | Validation |
|---|---|
| Users | Name and email up to 100 characters, valid and unique email, password from 8 characters to 72 bytes |
| Exercises | Name and muscle group up to 100 characters, allowed difficulty |
| Workouts | Name up to 100 characters, positive whole duration, non-negative whole calories, valid date, existing exercise |
| Meals | Name up to 100 characters, non-negative whole calories, valid date |
| Hydration | Positive whole water amount, valid date |
| Progress | Weight from 0.01 to 500 kg with up to two decimals, notes up to 1000 characters, valid date |
| Motivation | Non-empty quote up to 500 characters, valid date |

Exercise difficulty values:

- beginner
- intermediate
- advanced

### Frontend Validation

Frontend validation includes:

- Required form fields.
- Email input validation.
- Password confirmation.
- Minimum and maximum password length.
- Maximum text lengths.
- Positive numeric values.
- Non-negative calorie values.
- Date inputs.
- User selection for administrative record creation.
- Confirmation before deleting records.

Backend validation remains authoritative because frontend validation can be bypassed.

---

## 17. Request and Error Logging

FitTrack implements centralized request and error logging.

### Request Logging

Implemented in:

`backend/middleware/RequestLogMiddleware.php`

Request logs are stored in:

`backend/logs/info.log`

Recorded information includes:

- Date and time.
- HTTP request method.
- Requested endpoint.
- HTTP response status.
- Authenticated user ID.
- User role.
- Request execution time.

### Error Logging

Implemented in:

`backend/middleware/ErrorMiddleware.php`

Error logs are stored in:

`backend/logs/error.log`

The error logging mechanism records authentication failures, authorization failures, and unexpected server errors.

### Logger Utility

Reusable logging functionality is implemented in:

`backend/utils/Logger.php`

Passwords and JWT tokens are not intentionally recorded in application logs.

Runtime log files are excluded from Git.

The logs directory is retained through `.gitkeep`.

---

## 18. Security and Git Configuration

FitTrack implements the following security measures:

- PDO prepared statements.
- Backend input validation.
- Secure password hashing.
- Secure password verification.
- JWT authentication.
- JWT token expiration.
- Role-based authorization.
- Record ownership protection.
- Password removal from user API responses.
- Centralized error handling.
- Request and error logging.
- Environment-based JWT secret configuration.
- Local CORS configuration.
- Apache configuration that sends every backend request to `index.php`, so logs and configuration files cannot be downloaded.
- Frontend authentication guards.

The `.gitignore` file excludes sensitive and unnecessary files.

The following files and directories must not be committed:

```text
backend/config/config.php
backend/logs/info.log
backend/logs/error.log
backend/vendor/
.env
```

Composer dependency definitions and the lock file are included so that dependencies can be installed after cloning.

Real database credentials, JWT secrets, and private passwords must never be committed to GitHub.

The local PHP built-in server is intended for development only.

In production, HTTPS is provided by the hosting platform and secrets are stored in its environment variables.

---

## 19. Testing

### Milestone 1 Testing

- SPA navigation.
- Dashboard loading.
- Responsive sidebar.
- Mobile viewport testing.
- ERD rendering.

### Milestone 2 Testing

- Database connection.
- DAO methods.
- Database CRUD operations.
- PHP syntax validation.

### Milestone 3 Testing

- REST API endpoints.
- Service-layer functionality.
- JSON responses.
- Swagger documentation.
- External API integration.

### Milestone 4 Backend Testing

The following tests were performed locally during development:

| Test | Expected Result | Status |
|---|---|---|
| User registration | 201 | Passed |
| Invalid registration data | 400 | Passed |
| User login | 200 | Passed |
| Admin login | 200 | Passed |
| Invalid login credentials | 401 | Passed |
| Protected endpoint without token | 401 | Passed |
| Protected endpoint with valid token | 200 | Passed |
| USER accessing admin endpoint | 403 | Passed |
| USER accessing own profile | 200 | Passed |
| USER accessing another user's profile | 403 | Passed |
| ADMIN accessing user list | 200 | Passed |
| GET workouts | 200 | Passed |
| GET meals | 200 | Passed |
| GET hydration | 200 | Passed |
| GET motivation | 200 | Passed |
| GET progress | 200 | Passed |
| GET exercises | 200 | Passed |
| Create exercise | 201 | Passed |
| Update exercise | 200 | Passed |
| Delete exercise | 200 | Passed |
| Retrieve deleted exercise | 404 | Passed |
| Create hydration record | 201 | Passed |
| Retrieve hydration record | 200 | Passed |
| Update hydration record | 200 | Passed |
| Delete hydration record | 200 | Passed |
| External API request | 200 | Passed |
| Request logging | Log generated | Passed |
| Authentication and authorization error logging | Log generated | Passed |
| PHP syntax validation during development | No syntax errors | Passed |
| Updated Swagger request schema generation | Schema displayed | Passed |

### Frontend Integration Testing

| Feature | Status |
|---|---|
| User registration | Passed |
| User login | Passed |
| Admin login | Passed |
| Dashboard data loading | Passed |
| Exercise catalog loading | Passed |
| Exercise filtering | Passed |
| Admin exercise CRUD | Passed |
| Workout management | Passed |
| Meal management | Passed |
| Hydration management | Passed |
| Progress management | Passed |
| Random motivational quote generation | Passed |
| Saving motivational quotes | Passed |
| Motivation page functionality | Passed |
| Administrative page controls | Passed |

Testing was performed manually using Swagger UI and the local frontend.

A complete automated regression test suite has not been implemented.

Individual administrative CRUD operations for every resource and token expiration behavior require additional verification before final deployment.

### Milestone 5 Testing

| Test | Expected Result | Status |
|---|---|---|
| Invalid data sent to the API for all entities | 400 | Passed |
| Invalid data entered in the frontend forms | Request not sent | Passed |
| Creating records for all entities through the forms | Record saved | Passed |
| Duplicate email in user management | Error message | Passed |
| Configuration from `config.php` only | Login works | Passed |
| Configuration from environment variables only | Login works | Passed |
| Import into an empty MySQL database | Tables and data created | Passed |
| Second start with an existing database | No changes | Passed |
| Requesting logs and configuration files through `/api` | 404 | Passed |

---

## 20. Milestone Implementation and Roadmap

### Milestone 1 – Project Setup and Static Frontend

Implemented:

- Project folder structure.
- Responsive Bootstrap interface.
- Hash-based SPA navigation.
- Initial application pages.
- Initial database ERD.
- README documentation.
- AGENTS.md development guidelines.
- AI usage documentation.

### Milestone 2 – Database and DAO Layer

Implemented:

- MySQL database.
- Seven database entities.
- Primary and foreign keys.
- Sample database records.
- PDO database connection.
- Reusable BaseDao class.
- Entity-specific DAO classes.
- CRUD operations.
- Prepared SQL statements.
- Database configuration example.
- SQL schema and sample data.

BaseDao provides reusable methods:

- `query()`
- `query_unique()`
- `get_all()`
- `get_by_id()`
- `add()`
- `update()`
- `delete()`

### Milestone 3 – Business Logic, REST API and OpenAPI

Implemented:

- Service classes for all seven entities.
- Application-specific business logic.
- Input validation.
- FlightPHP REST API routes.
- CRUD operations.
- JSON responses.
- HTTP status codes.
- Swagger/OpenAPI documentation.
- External API integration.

### Milestone 4 – Authentication and Authorization

Implemented:

- User registration.
- User login.
- Secure password hashing.
- Password verification.
- JWT token generation.
- JWT token validation.
- Token expiration configuration.
- Authentication middleware.
- Role-based authorization middleware.
- ADMIN and USER roles.
- Record ownership checks.
- Protected REST API endpoints.
- Request logging.
- Error logging.
- JWT environment configuration.
- Updated Swagger security documentation.
- Improved Swagger request body schemas.
- External API correction using DummyJSON.

Additional frontend work completed during Milestone 4:

- Centralized API configuration.
- Shared RestClient.
- Frontend service classes.
- Frontend controllers.
- Login and registration integration.
- JWT session management.
- Protected SPA navigation.
- Role-based interface controls.
- Database-connected fitness pages.
- Dashboard statistics.
- Profile integration.
- Motivational quote integration.
- Frontend form validation.

### Milestone 5 – Finalization and Deployment

- Authentication and profile code moved from `spa.js` to controllers.
- Shared account validators.
- HTML templates loaded through a frontend service.
- Extended client-side and server-side validation.
- Configuration through environment variables.
- Docker and Apache configuration.
- Automatic import of the database on the first start.
- Swagger documentation that works locally and in production.
- Deployment on Railway.

---

## 21. Current Limitations

Automated regression tests are not implemented. Testing is performed manually.

The application currently uses fixed workout and hydration goals.

Workout sets, repetitions, meal protein tracking, and personalized fitness goals are not implemented as database-backed features.

Persistent remember-me authentication is not implemented.

The external API requires an active internet connection.

---

## 22. AI Usage

ChatGPT and Claude were used as development assistants during the project.

AI assistance included:

- Project structure planning.
- SPA navigation.
- Database design.
- DAO implementation assistance.
- Service and route implementation assistance.
- Authentication and authorization assistance.
- JWT configuration.
- Middleware implementation.
- Role-based access control.
- Swagger documentation.
- External API troubleshooting.
- Frontend REST API integration.
- Frontend services and controllers.
- Form validation.
- Dashboard calculations.
- Debugging and troubleshooting.
- Security configuration.
- Documentation improvements.

AI-generated suggestions were reviewed and manually tested during development.

AI usage documentation is available here:

[AI Usage Log](docs/AI_LOG.md)

Development guidelines are available here:

[AGENTS.md](AGENTS.md)

---

## 23. Author

**Lejla Morankic**

International Burch University

Web Programming – Semester Project

---

**Project Status:** Milestones 1–5 are implemented and the application is deployed.