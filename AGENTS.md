# AGENTS.md – FitTrack

## Project Overview

FitTrack is a fitness tracking web application developed
for the Web Programming course at International Burch University.

The application allows users to track workouts, exercises,
meals, hydration, fitness progress, and motivational quotes.

Administrators can manage user accounts and exercises.

## Technology Stack

### Frontend

- HTML5
- CSS3
- JavaScript
- Bootstrap 5
- SB Admin template
- Single Page Application (SPA)
- AJAX / Fetch API

### Backend

- PHP
- FlightPHP
- REST API
- PDO
- Composer
- Swagger / OpenAPI

### Database

- MySQL

### Authentication and Authorization

- JWT authentication
- Secure password hashing
- Role-based access control (RBAC)
- ADMIN and USER roles

### Deployment

- Docker (PHP 8.2 with Apache)
- Railway

### External API

- DummyJSON Quotes API
- Endpoint: https://dummyjson.com/quotes/random

## Database Entities

The application contains seven database entities:

1. Users
2. Exercises
3. Workouts
4. Meals
5. Hydration
6. Progress
7. Motivation

## Project Architecture

The application follows a layered architecture.

### Frontend Views

Located in frontend/views/.

Contain HTML templates, tables, forms, statistics,
and Bootstrap modals.

### Frontend Controllers

Located in frontend/js/controllers/.

Handle user interactions, form submissions,
dynamic rendering, and communication with services.

Every page has its own controller, including login,
registration, and profile.

### Frontend Services

Located in frontend/js/services/.

Handle communication with backend REST API endpoints
through the shared REST client.

Only frontend services communicate with the backend.
Views and controllers must not call fetch directly.

view-service.js loads the HTML templates.

### Frontend Utilities

Located in frontend/js/utils/.

- rest-client.js: sends HTTP requests with the JWT header.
- validators.js: shared account validation functions.

### SPA Navigation

Located in frontend/js/spa.js.

Handles page navigation, authentication checks,
route protection, and controller initialization.

It must not contain form handling or API requests.

### Backend Routes

Located in backend/routes/.

Define REST API endpoints and HTTP methods.
Routes delegate business logic to services.

### Backend Services

Located in backend/services/.

Contain business logic, input validation,
and application-specific constraints.

Services are responsible for communicating with DAOs.

### DAO Layer

Located in backend/dao/.

Handles database operations using PDO
and prepared statements.

BaseDao provides reusable CRUD operations.

### Middleware

Located in backend/middleware/.

- AuthMiddleware: validates JWT authentication.
- RoleMiddleware: checks user permissions.
- ErrorMiddleware: handles application errors.
- RequestLogMiddleware: records API requests.

### Configuration

Located in backend/config/.

Contains database, JWT, and external API configuration.

AppConfig.php reads config.php during local development.
On the server, environment variables override config.php.

Never create a file named Config.php. Windows does not
distinguish it from the private config.php file.

Sensitive configuration must remain outside version control.

### Deployment Files

- Dockerfile: builds the PHP and Apache image.
- docker/apache.conf: serves the frontend on / and the API on /api.
- docker/start.sh: sets the port, prepares the database, and starts Apache.
- backend/setup/init-db.php: imports fittrack.sql into an empty database.

init-db.php must never change a database that already has tables.

### Utilities

Located in backend/utils/.

Contains reusable utilities, role definitions,
and application logging functionality.

### API Documentation

Located in backend/docs/.

REST API endpoints are documented using OpenAPI
and can be tested through Swagger UI.

## Authentication Rules

- Registration creates a regular USER account.
- Passwords must be stored using secure password hashing.
- Passwords must be verified during login.
- Successful login returns a JWT access token.
- Protected endpoints require a valid JWT.
- JWT secrets must not be committed to GitHub.
- Invalid or expired tokens must be rejected.
- The frontend must handle unauthorized responses.

## Authorization Rules

### ADMIN

- View and manage user accounts.
- Create, update, and delete exercises.
- Access fitness records of all users.
- Manage records according to backend permissions.

### USER

- View available exercises.
- Manage their own workouts.
- Manage their own meals.
- Manage their own hydration records.
- Manage their own progress records.
- Manage their own motivational quotes.
- Access and update their own profile.
- Cannot access administrator-only functionality.
- Cannot access another user's private records.

Authorization must always be enforced on the backend.

Hiding frontend buttons is not a replacement
for backend authorization.

## Logging Rules

Application logs are stored in backend/logs/.

- info.log records API requests and application events.
- error.log records application errors.

Logging should include relevant information such as:

- Timestamp
- HTTP method
- API endpoint
- HTTP status code
- User ID
- User role
- Request execution time
- Authentication events
- External API events and failures

Passwords, JWT tokens, and secrets must never be logged.

Generated log files must not be committed to GitHub.

## HTTP Status Codes

Use appropriate HTTP status codes:

- 200: Successful request
- 201: Resource created
- 400: Invalid request data
- 401: Authentication required or invalid
- 403: Access denied
- 404: Resource not found
- 409: Resource conflict
- 500: Internal server error
- 502: Invalid external API response
- 503: External service unavailable

## AI Development Rules

1. AI-generated code must be reviewed before use.
2. AI suggestions must follow the existing project structure.
3. AI must not introduce unnecessary dependencies.
4. Database queries must use prepared statements.
5. Passwords must be securely hashed.
6. Sensitive information must never be committed to GitHub.
7. Backend API responses must use JSON.
8. Frontend API communication must use JavaScript services.
9. Business logic must remain in backend services.
10. AI-generated code must be tested before submission.
11. Authentication and authorization must not be bypassed.
12. Existing working functionality must be preserved.
13. AI must not modify GitHub branches, commits, or pull
    requests without explicit student authorization.
14. AI mistakes and corrections must be documented
    in docs/AI_LOG.md.
15. At least two AI mistakes and their corrections must
    be documented for each milestone.
16. Testing results must not be reported as successful
    unless they have actually been verified.

## Coding Conventions

- Use descriptive variable and function names.
- Use PascalCase for PHP class names.
- Follow existing PHP method naming conventions.
- Use consistent JavaScript naming conventions.
- Keep code readable and consistently formatted.
- Separate frontend and backend responsibilities.
- Avoid duplicating business logic.
- Validate input on both client and server.
- Use appropriate HTTP status codes.
- Handle errors without exposing sensitive information.
- Keep configuration and secrets outside version control.

## Milestone 1

- Project folder structure
- Responsive static frontend
- SPA navigation
- Database ERD
- Initial project documentation

## Milestone 2

- MySQL database implementation
- Database relationships
- DAO layer
- BaseDao implementation
- CRUD operations
- Prepared statements

## Milestone 3

- Business logic layer
- Backend input validation
- FlightPHP REST API routes
- Swagger / OpenAPI documentation
- DummyJSON external API integration

## Milestone 4

- User registration and login
- Secure password hashing
- JWT authentication
- Role-based access control
- Authentication middleware
- Authorization middleware
- Error handling middleware
- Request and application logging
- Frontend and backend integration
- AJAX-based CRUD operations
- Role-based frontend navigation
- Protected SPA routes
- External API integration with the frontend

## Milestone 5

- Frontend MVC: authentication and profile controllers
- Shared account validators
- Extended client-side and server-side validation
- Environment-based configuration
- Docker and Apache configuration
- Automatic database import
- Swagger documentation for local and production use
- Deployment on Railway

## Testing Rules

Before submission, verify:

- Registration and login
- JWT authentication
- ADMIN permissions
- USER permissions
- Record ownership restrictions
- CRUD operations
- Client-side and server-side validation
- External API integration
- Error handling
- Application logging
- Swagger documentation
- SPA navigation
- Responsive frontend behavior

## Git Workflow

- Perform development and testing locally.
- Use the appropriate milestone branch.
- Review changes before committing.
- Never commit secrets or generated log files.
- Push changes to the appropriate branch.
- Use pull requests for milestone submissions.
- Do not merge submission pull requests without approval.

## AI Usage Documentation

AI assistance, identified mistakes, corrections,
and verified testing results must be documented
in docs/AI_LOG.md.

The student is responsible for reviewing,
testing, understanding, and submitting the code.