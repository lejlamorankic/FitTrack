# AI Usage Log – FitTrack

## Project Information

**Project:** FitTrack – Fitness Tracking Web Application  
**Course:** Web Programming  
**University:** International Burch University  
**Student:** Lejla Morankic  
**Milestones Covered:** Milestones 1–5  
**Current Milestone:** Milestone 5  
**AI Tools:** ChatGPT (Milestones 1–5), Claude (Milestone 5)  
**Last Updated:** December 21, 2026

---

## 1. Purpose of AI Usage

ChatGPT was used as a development assistant throughout
the development of the FitTrack application.

Claude was additionally used in Milestone 5.

AI assistance supported:

- Project architecture and folder organization.
- Frontend development.
- Single Page Application navigation.
- Database design and ERD creation.
- SQL schema development.
- DAO implementation.
- Service-layer implementation.
- REST API development.
- Input validation.
- Swagger/OpenAPI documentation.
- External API integration.
- Authentication and authorization.
- JWT configuration.
- Middleware implementation.
- Request and error logging.
- Frontend REST API integration.
- Frontend services and controllers.
- Debugging and troubleshooting.
- Git and GitHub guidance.
- Project documentation.

AI-generated suggestions were reviewed and adapted
to the actual project structure.

Implementation and manual testing were performed
in the local development environment by the student.

The prompts listed in this document are representative
summaries of development requests rather than verbatim
copies of every conversation.

---

## 2. Milestone 1 – Project Setup and Static Frontend

### AI Tool Used

ChatGPT was used for project planning, frontend development,
SPA navigation, database planning, and documentation.

### AI-Assisted Implementation

#### SPA Navigation

**Task:** Implement navigation between frontend pages
without full page reloads.

**AI Assistance:** ChatGPT suggested using JavaScript,
URL hashes, and the Fetch API to dynamically load views.

**Implementation:** The `frontend/js/spa.js` file loads
individual HTML templates from `frontend/views/`
into the main application container.

**Verification:** All nine initial application pages
were opened successfully through SPA navigation.

The sidebar and main layout remained in place
while the page content changed.

#### Responsive Frontend

**Task:** Create a responsive fitness tracking interface.

**AI Assistance:** ChatGPT assisted with Bootstrap layouts
and customization of the SB Admin template.

**Implementation:** The following initial pages were created:

- Dashboard
- Exercises
- Workouts
- Meals
- Hydration
- Progress
- Profile
- Login
- Register

**Verification:** All initial pages were tested in the browser.

Mobile sidebar navigation was tested using Microsoft Edge
Developer Tools at a viewport width of 400 pixels.

#### Database Planning

**Task:** Design a relational database containing
at least five related entities.

**AI Assistance:** ChatGPT suggested six initial entities
with primary keys, foreign keys, and relationships.

**Implementation:** A Mermaid ERD was created
in `docs/erd.md`.

**Verification:** The initial diagram was successfully
rendered in VS Code Markdown Preview.

The database structure was expanded during Milestone 2.

### Important AI Prompts

1. "Help me organize the FitTrack project into frontend
   and backend folders according to the project requirements."

2. "Create a JavaScript SPA that loads HTML pages
   without reloading the entire application."

3. "Create responsive Bootstrap pages for FitTrack."

4. "Create an ERD with related database entities,
   primary keys, and foreign keys."

5. "Help me verify the Milestone 1 requirements."

### AI Mistakes and Corrections

#### Issue 1 – Incorrect Live Server URL

**AI Suggestion:** ChatGPT provided a Live Server URL
without considering the actual workspace root.

**Problem:** The suggested URL did not match
the local development environment.

**Detection:** The browser displayed a connection error.

**Correction:** The actual workspace structure and
Live Server configuration were inspected.

The correct application address was identified.

**Result:** The dashboard loaded successfully,
and SPA navigation could be tested.

The frontend server configuration was subsequently
changed during Milestone 4.

#### Issue 2 – Incorrect Git Ignore Rule

**AI Suggestion:** The original `.gitignore` rule ignored
the entire backend logs directory.

**Problem:** The `.gitkeep` file was also ignored.

**Detection:** Git ignore rules were inspected while
preparing the required project folder structure.

**Correction:** The incorrect rule was replaced with:

```gitignore
backend/logs/*
!backend/logs/.gitkeep
*.log
```

**Result:** The logs directory structure could be retained
without committing generated log files.

### Milestone 1 Status

- Project structure implemented.
- Responsive frontend implemented.
- SPA navigation tested.
- Initial ERD created.
- Initial documentation prepared.

---

## 3. Milestone 2 – Database and DAO Layer

### AI Tool Used

ChatGPT was used for database development,
SQL statements, PDO configuration,
and DAO implementation.

### AI-Assisted Implementation

#### Database Schema

**Task:** Implement a relational MySQL database.

**AI Assistance:** ChatGPT assisted with table definitions,
data types, primary keys, foreign keys, relationships,
and sample records.

**Implementation:** Seven database entities were implemented:

1. users
2. exercises
3. workouts
4. meals
5. hydration
6. progress
7. motivation

The database schema is stored in:

`database/fittrack.sql`

**Verification:** The database was imported into the local
MySQL environment and inspected using database management tools.

#### BaseDao Implementation

**Task:** Create reusable database access methods.

**AI Assistance:** ChatGPT suggested a reusable BaseDao
using PDO and prepared statements.

**Implementation:** BaseDao provides reusable methods for:

- `get_all()`
- `get_by_id()`
- `add()`
- `update()`
- `delete()`
- `query()`
- `query_unique()`

Entity-specific DAO classes were implemented
for all seven database entities.

**Verification:** Database connectivity and DAO operations
were tested during development.

#### Database Configuration

**Task:** Protect private database configuration.

**AI Assistance:** ChatGPT assisted with database connection
configuration and Git exclusion rules.

**Implementation:** A public configuration example was provided.

Private database configuration was excluded
from version control.

### Important AI Prompts

1. "Create a MySQL database schema for FitTrack
   with related database entities."

2. "Implement a reusable BaseDao using PDO
   and prepared statements."

3. "Create DAO classes for every database entity."

4. "Explain how CRUD operations work."

5. "Help me test database connectivity and DAO operations."

### AI Mistakes and Corrections

The following issues concern the database and DAO design
introduced during Milestone 2 and were identified or
addressed during subsequent project development.

#### Issue 1 – Generic Primary Key Assumption

**AI Suggestion:** The reusable BaseDao design used
`id` as the default primary key column.

**Problem:** FitTrack tables use entity-specific primary keys,
such as `user_id`, `exercise_id`, and `progress_id`.

Using the generic default without specifying the actual
primary key would result in incorrect SQL queries.

**Detection:** The DAO implementation was compared
with the actual MySQL table structure and service methods.

**Correction:** Entity-specific primary key names were
supplied through DAO overrides or service method calls.

Examples include:

- `user_id`
- `exercise_id`
- `workout_id`
- `meal_id`
- `hydration_id`
- `progress_id`
- `motivation_id`

**Result:** The relevant database operations use
the actual primary key names.

#### Issue 2 – Outdated Database Design Documentation

**AI Suggestion:** The initial ERD described six entities
and included generic primary keys and additional fields
from the original frontend design.

**Problem:** After the Milestone 2 database was implemented,
the initial diagram was no longer consistent with
the seven actual database tables.

The motivation entity was missing.

Some table names and attributes also differed
from the implemented SQL schema.

**Detection:** During the Milestone 4 documentation review,
the original ERD was compared with `database/fittrack.sql`.

**Correction:** The ERD was updated to include all seven
entities, actual database column names, primary keys,
foreign keys, and cardinalities.

**Result:** The corrected Mermaid diagram rendered
successfully and displayed all seven entities
and six relationships.

### Milestone 2 Status

- MySQL database implemented.
- Seven entities implemented.
- Database relationships implemented.
- BaseDao implemented.
- Entity-specific DAO classes implemented.
- PDO prepared statements implemented.
- Database operations tested during development.

---

## 4. Milestone 3 – Business Logic, REST API and OpenAPI

### AI Tool Used

ChatGPT was used for business logic,
service-layer implementation, REST API routes,
Swagger documentation, and external API integration.

### AI-Assisted Implementation

#### Business Logic Layer

**Task:** Implement application logic separately
from database access.

**AI Assistance:** ChatGPT assisted with service classes
and application-specific validation rules.

**Implementation:** Services were implemented
for all seven database entities.

The service layer handles:

- Required field validation.
- Data type validation.
- Numeric constraints.
- Date validation.
- Record existence checks.
- Application-specific business rules.
- Communication with the DAO layer.

**Verification:** Services were tested through
local REST API requests.

#### REST API Routes

**Task:** Implement CRUD operations using FlightPHP.

**AI Assistance:** ChatGPT assisted with route definitions,
request processing, JSON responses, and HTTP status codes.

**Implementation:** REST API routes were implemented for:

- Users
- Exercises
- Workouts
- Meals
- Hydration
- Progress
- Motivation

The API supports GET, POST, PUT, and DELETE operations.

**Verification:** API requests were executed locally
to verify endpoint functionality and JSON responses.

#### Swagger Documentation

**Task:** Document REST API endpoints using OpenAPI.

**AI Assistance:** ChatGPT assisted with PHP OpenAPI
attributes, endpoint descriptions, parameters,
request bodies, and response definitions.

**Implementation:** Separate documentation files
were created for the application resources.

**Verification:** Swagger UI was opened locally
and used to inspect and test API endpoints.

#### External API Integration

**Task:** Integrate an external motivational quote API.

**AI Assistance:** ChatGPT initially assisted with
the ZenQuotes API integration.

**Implementation:** External API communication
was placed in MotivationService.

Connectivity problems were identified during development.

The integration was subsequently corrected
during Milestone 4 by replacing ZenQuotes with DummyJSON.

### Important AI Prompts

1. "Implement a service class for every database entity."

2. "Add business logic and validation to the service layer."

3. "Create FlightPHP routes for CRUD operations."

4. "Create Swagger documentation using OpenAPI attributes."

5. "Integrate an external motivational quote API."

6. "Help me test the API endpoints and correct errors."

### AI Mistakes and Corrections

#### Issue 1 – External API Connectivity

**AI Suggestion:** ChatGPT initially recommended
using the ZenQuotes API.

**Problem:** The external API integration experienced
connectivity and response problems.

**Detection:** External API requests did not reliably
return the expected data.

**Correction:** ZenQuotes was replaced with DummyJSON.

The MotivationService, API configuration,
and relevant documentation were updated.

The integration now uses:

https://dummyjson.com/quotes/random

**Result:** The updated endpoint returned HTTP 200
with valid motivational quote data during testing.

#### Issue 2 – Generic Swagger Request Bodies

**AI Suggestion:** Earlier OpenAPI documentation
used generic JSON object definitions with
`additionalProperties: true`.

**Problem:** Swagger displayed generic example fields
such as `additionalProp1` instead of actual application data.

**Detection:** Request examples were inspected in Swagger UI.

**Correction:** Generic request definitions were replaced
with concrete properties, data types, required fields,
examples, and validation constraints.

**Result:** Swagger displayed meaningful request examples
that correspond to the backend service fields.

### Milestone 3 Status

- Business logic implemented.
- Service layer implemented.
- FlightPHP REST API routes implemented.
- Backend validation implemented.
- Swagger documentation implemented.
- External API integration implemented
  and subsequently corrected.

---

## 5. Milestone 4 – Authentication, Authorization,
## Middleware, Logging and Connected Frontend

### AI Tool Used

ChatGPT was used for authentication, authorization,
JWT configuration, middleware, logging, frontend
integration, debugging, and documentation.

### AI-Assisted Implementation

#### User Registration

**Task:** Implement secure user registration.

**AI Assistance:** ChatGPT assisted with input validation,
duplicate email checking, password hashing,
and automatic role assignment.

**Implementation:**

- AuthService handles registration logic.
- Passwords are hashed using `password_hash()`.
- Newly registered accounts receive the USER role.
- Authentication routes return JSON responses.

**Verification:** Valid registration returned HTTP 201.
Invalid registration data returned HTTP 400.

Frontend registration was also tested.

#### User Login and JWT Authentication

**Task:** Authenticate users and generate JWT access tokens.

**AI Assistance:** ChatGPT assisted with Firebase PHP-JWT,
password verification, token generation,
expiration, and authentication responses.

**Implementation:**

- Passwords are verified using `password_verify()`.
- Successful login returns user information
  and a JWT access token.
- JWT uses the HS256 signing algorithm.
- Tokens expire after 3600 seconds.
- The signing secret is stored in the private local
  `backend/config/config.php` file.
- `JwtConfig.php` handles JWT configuration.
- The private configuration file is excluded from Git.

**Verification:** ADMIN and USER login were tested successfully.

Invalid login credentials returned HTTP 401.

A stable JWT configuration was also tested by restarting
the backend server.

Complete token expiration testing remains subject
to final regression verification.

#### Authentication Middleware

**Task:** Protect REST API endpoints.

**AI Assistance:** ChatGPT assisted with extracting bearer
tokens, validating signatures, checking JWT validity,
and handling unauthorized requests.

**Implementation:** AuthMiddleware protects authenticated
API routes.

**Verification:**

- Missing authentication returned HTTP 401.
- Valid authentication allowed protected API access.
- Successful authenticated requests returned HTTP 200.

#### Role-Based Access Control

**Task:** Implement administrator and regular user permissions.

**AI Assistance:** ChatGPT assisted with role constants,
authorization middleware, and permission checks.

**Implementation:** The system supports two roles:

- ADMIN
- USER

Administrators can manage user accounts,
the exercise catalog, and fitness records.

Regular users can view exercises and manage
their own fitness records.

RoleMiddleware is used for restricted endpoints.

**Verification:** A regular user attempting to access
an administrative endpoint received HTTP 403.

An administrator successfully retrieved the user list.

#### Record Ownership

**Task:** Prevent unauthorized access to another user's records.

**AI Assistance:** ChatGPT assisted with ownership checks
and authenticated user ID assignment.

**Implementation:**

- Regular users are restricted to their own records.
- Administrators have broader access.
- Regular user creation requests use the authenticated user ID.
- Record ownership cannot be changed through update requests.

**Verification:** Access to the authenticated user's own
profile succeeded.

Access to another user's profile was rejected with HTTP 403.

Additional cross-user tests for every resource
remain part of final verification.

#### Request Logging Middleware

**Task:** Record backend API requests.

**AI Assistance:** ChatGPT assisted with a reusable Logger
utility and RequestLogMiddleware.

**Implementation:** Request information is stored in:

`backend/logs/info.log`

Logged information includes:

- Timestamp.
- HTTP method.
- API endpoint.
- HTTP status code.
- User ID.
- User role.
- Request execution time.

Successful authentication and external API events
are also logged.

**Verification:** Request logs were inspected after
successful and unsuccessful API requests.

Successful login events were verified in the info log.

#### Error Handling Middleware

**Task:** Handle backend errors consistently.

**AI Assistance:** ChatGPT assisted with centralized error
handling and meaningful HTTP status codes.

**Implementation:** ErrorMiddleware handles application
exceptions and prevents unnecessary internal error
details from being exposed to clients.

Error information is stored in:

`backend/logs/error.log`

The application uses appropriate status codes,
including 400, 401, 403, 404, 409, 500, 502, and 503.

**Verification:** Error logging and selected error
responses were tested during development.

#### External API Integration

**Task:** Provide motivational quotes through the frontend.

**AI Assistance:** ChatGPT assisted with DummyJSON integration,
response validation, timeout configuration, and logging.

**Implementation:** The application retrieves random quotes from:

https://dummyjson.com/quotes/random

The backend exposes:

`GET /motivation/random`

The endpoint returns the quote and author.

The frontend allows users to retrieve motivational quotes
and save selected quotes to the database.

External API calls, successful responses, and failures
are recorded through the Logger utility.

The service handles connection failures and invalid
external responses.

**Verification:** Random quote generation was tested
through the frontend.

An external API connection failure was simulated
during local testing.

The backend returned HTTP 503.

The correct API configuration was restored afterward.

#### Frontend REST Client

**Task:** Centralize communication with the REST API.

**AI Assistance:** ChatGPT assisted with a reusable
JavaScript RestClient.

**Implementation:** RestClient handles:

- GET requests.
- POST requests.
- PUT requests.
- DELETE requests.
- JSON request bodies.
- JWT authorization headers for protected requests.
- HTTP error handling.
- Authentication failure handling.

The backend API URL is stored in a separate
frontend configuration file.

#### Frontend Services and Controllers

**Task:** Separate API communication from page rendering.

**AI Assistance:** ChatGPT assisted with dedicated service
objects and page controllers.

**Implementation:** Frontend services were created for:

- Authentication
- Users
- Profile
- Exercises
- Workouts
- Meals
- Hydration
- Progress
- Motivation

Frontend controllers handle user interactions,
form submissions, dynamic data rendering,
and CRUD operations.

#### Connected Frontend

**Task:** Connect all database entities to the frontend.

Full frontend and backend integration is a requirement
of Milestone 4.

**AI Assistance:** ChatGPT assisted with replacing
static demonstration records with actual API data.

**Implementation:** The following application pages
were connected to the backend:

- Dashboard
- Users
- Exercises
- Workouts
- Meals
- Hydration
- Progress
- Motivation
- Profile
- Login
- Register

Entity pages use REST API requests to retrieve
and manage application records.

**Verification:** Core frontend pages were manually
tested during development.

Additional complete regression testing remains necessary
before final submission.

#### Administrative User Management

**Task:** Provide a connected administrator interface
for managing user accounts.

**AI Assistance:** ChatGPT assisted with the Users page,
user service, user controller, Bootstrap modals,
and role-based navigation.

**Implementation:**

- `frontend/views/users.html`
- `frontend/js/services/user-service.js`
- `frontend/js/controllers/user-controller.js`
- Updated SPA navigation.
- Administrator-only Users navigation link.
- Administrator-only Users page access.

The interface supports listing, creating, updating,
and deleting user accounts according to backend permissions.

Administrators create regular user accounts.

Existing user roles are displayed in the user table.

**Verification:** The Users page displayed actual
database records.

User creation and deletion were tested successfully.

The Users navigation link was hidden for regular users.

A separate final user update test remains planned.

#### Role-Based Frontend Controls

**Task:** Display functionality according to user permissions.

**AI Assistance:** ChatGPT assisted with conditional
interface rendering and protected SPA routes.

**Implementation:**

- ADMIN accounts can access the Users page.
- ADMIN accounts can manage exercises.
- USER accounts have restricted interface controls.
- Unauthenticated users are redirected to login.
- Protected requests include the JWT access token.
- Backend authorization remains responsible
  for enforcing access restrictions.

**Verification:** ADMIN and USER interfaces
were inspected during testing.

#### Dashboard Integration

**Task:** Display statistics based on actual user records.

**AI Assistance:** ChatGPT assisted with retrieving
fitness records and calculating statistics.

**Implementation:** Dashboard information includes:

- Weekly workouts.
- Daily calorie intake.
- Daily water consumption.
- Latest recorded weight.
- Weight change.
- Recent workouts.
- Workout and hydration goal indicators.
- Latest saved motivational quote.

**Verification:** The dashboard loaded successfully
and displayed data retrieved from the backend.

#### Swagger Documentation Update

**Task:** Document authentication, role restrictions,
request schemas, and error responses.

**AI Assistance:** ChatGPT assisted with JWT bearer
authentication and concrete OpenAPI request bodies.

**Implementation:** The documentation includes:

- OpenApi.php
- AuthPaths.php
- UserPaths.php
- ExercisePaths.php
- WorkoutPaths.php
- MealPaths.php
- HydrationPaths.php
- ProgressPaths.php
- MotivationPaths.php

The Exercise documentation was updated to include
HTTP 409 for deletion conflicts.

The Motivation documentation was updated to include
HTTP 502 and HTTP 503 for external API failures.

**Verification:** Swagger UI was previously generated
successfully and used to inspect request schemas.

The latest documentation changes are included
in the final regression verification checklist.

### Important AI Prompts

1. "Implement secure registration and login using JWT."

2. "Add password hashing and password verification."

3. "Implement authentication and role-based authorization."

4. "Protect user records from unauthorized access."

5. "Implement request logging and error handling middleware."

6. "Connect frontend pages to the backend through AJAX."

7. "Create frontend services and controllers."

8. "Replace ZenQuotes with DummyJSON."

9. "Implement an administrator user management page."

10. "Improve authentication and external API logging."

11. "Handle exercise deletion conflicts correctly."

12. "Protect the JWT secret and keep it stable locally."

13. "Review the project against all Milestone 4 requirements."

14. "Correct outdated project documentation."

### AI Mistakes and Corrections

#### Issue 1 – Unexpected Output Before JSON Responses

**Problem:** Unexpected whitespace before PHP opening tags
interfered with API response processing.

**Detection:** JSON response problems were identified
during backend testing.

**Correction:** PHP files were inspected and unnecessary
leading whitespace was removed.

**Result:** API testing continued successfully.

#### Issue 2 – Unsupported Frontend Fields

**AI Suggestion:** Initial frontend layouts included fields
such as workout sets, repetitions, protein intake,
and personalized fitness goals.

**Problem:** Some fields were not supported
by the implemented database and services.

**Detection:** Frontend forms were compared with
the actual SQL schema and service validation rules.

**Correction:** Core fitness tracking forms were adjusted
to use backend-supported fields.

Unsupported profile fields were removed.

**Result:** The main fitness tracking forms were aligned
with the implemented data model.

Persistent remember-me authentication and personalized
fitness goal storage remain unimplemented.

#### Issue 3 – Continuous Frontend Refresh

**AI Suggestion:** Live Server was used during development.

**Problem:** The frontend repeatedly refreshed while
the backend was processing requests.

**Possible Cause:** Changes to backend runtime logs
may have triggered the Live Server file watcher.

**Detection:** Repeated browser reloads interrupted
normal frontend usage.

**Correction:** Live Server was replaced with a separate
PHP development server.

The backend runs on:

http://localhost:8000

The frontend runs on:

http://127.0.0.1:5500

**Result:** The application could be used without
continuous refresh interruptions.

#### Issue 4 – Database Connection Error During Login

**Problem:** A login request returned HTTP 500.

**Detection:** The error log identified a database
connection-related RuntimeException.

**Correction:** The local MySQL environment
and backend configuration were checked.

**Result:** Login subsequently worked successfully.

The exact original cause was not conclusively established.

#### Issue 5 – Unstable JWT Configuration

**AI Suggestion:** The earlier JWT configuration relied
on an environment variable that was configured
before starting the backend.

**Problem:** Generating a different signing secret
could invalidate previously issued tokens.

It also made local configuration less convenient.

**Detection:** JWT configuration was reviewed during
the final Milestone 4 security inspection.

**Correction:** A stable secret was generated locally
and stored in the private configuration file.

JwtConfig was updated to load the configured secret.

Private configuration remains excluded from Git.

**Result:** Authentication worked successfully,
including after restarting the backend server.

#### Issue 6 – Missing User Management Frontend

**AI Suggestion:** The original connected frontend
focused on fitness tracking pages and profile management.

**Problem:** The application had backend user management
endpoints but lacked the complete administrator Users page.

This was a gap in the Milestone 4 connected frontend
requirement.

**Detection:** The frontend pages were compared with
all database entities and REST API endpoints.

**Correction:** A Users view, service, controller,
role-based navigation, and protected SPA route
were implemented.

**Result:** An administrator could retrieve the user list,
create a test user, and delete the test user.

#### Issue 7 – Incorrect Users View Filename

**Problem:** The Users page initially displayed
"This page is not available yet."

**Detection:** The browser console showed HTTP 404
for `views/users.html`.

The local file was incorrectly named `users-html`.

**Correction:** The file was renamed to `users.html`.

**Result:** The SPA successfully loaded the Users page
and displayed actual database records.

#### Issue 8 – Incomplete Authentication Logging

**Problem:** The original request logs did not explicitly
record successful login and registration events.

Some authentication request entries did not contain
the authenticated user ID and role.

**Detection:** Authentication requests were compared
with the contents of the info log.

**Correction:** Explicit authentication event logging
was added to AuthRoutes.

Authenticated user information was provided
to the request logging mechanism after successful
authentication.

**Result:** A successful login produced a LOGIN_SUCCESS
event and a request log containing the user ID and role.

#### Issue 9 – Incomplete External API Error Handling

**AI Suggestion:** The original external API implementation
retrieved and decoded JSON but did not provide complete
external API event logging.

**Problem:** External connection failures and invalid
external responses required clearer handling.

**Detection:** MotivationService and the existing logs
were inspected against project logging requirements.

**Correction:** MotivationService was updated with:

- External API call logging.
- Successful response logging.
- Failure logging.
- Request timeout.
- HTTP status validation.
- JSON response validation.
- HTTP 502 and HTTP 503 error handling.

**Result:** A simulated external API connection failure
returned HTTP 503 and was recorded by the application.

The correct DummyJSON URL was restored after testing.

#### Issue 10 – Exercise Deletion Conflict

**Problem:** Deleting an exercise used by an existing
workout could trigger a database foreign key exception.

**Detection:** The relationship between exercises
and workouts was reviewed and tested.

**Correction:** ExerciseService was updated to handle
the relevant PDO foreign key constraint exception.

The application returns HTTP 409 with a meaningful
message when an exercise cannot be deleted because
it is referenced by existing workouts.

**Result:** The exercise deletion conflict was tested
successfully.

Swagger documentation was updated accordingly.

#### Issue 11 – Sensitive Configuration and Git Tracking

**Problem:** Private database configuration,
JWT secrets, runtime logs, and installed dependencies
must not be committed to GitHub.

**Detection:** Configuration files and Git tracking
were inspected during security review.

**Correction:** Appropriate Git ignore rules were
maintained for private configuration, generated logs,
environment files, and installed dependencies.

A safe configuration example was retained.

**Result:** Sensitive configuration is kept separate
from public project files.

A final staged-file inspection remains necessary.

#### Issue 12 – Outdated Architecture Documentation

**Problem:** AGENTS.md still described the original
Milestone 1 architecture and TheMealDB integration.

The actual application uses DummyJSON and includes
a complete backend architecture, authentication,
authorization, middleware, and frontend integration.

**Detection:** Project documentation was compared
with the implemented files and current architecture.

**Correction:** AGENTS.md, the ERD, and AI usage
documentation were updated.

**Result:** The documentation now reflects
the current FitTrack implementation.

#### Issue 13 – Unused Template Pages

**Problem:** The original SB Admin template included
demonstration pages not required by FitTrack.

These could cause confusion during project review.

**Detection:** The frontend directory was inspected
for unused template files.

**Correction:** Unused demonstration pages
and unnecessary template assets were removed.

The actual FitTrack SPA views were retained.

**Result:** The frontend structure is more focused
on the implemented application functionality.

---

## 6. Milestone 5 – Frontend MVC, Validations and Deployment

### AI Tools Used

ChatGPT was used for extending the frontend
and backend validation.

Claude was used for the final frontend MVC organization,
validation testing, deployment configuration,
and documentation.

### AI-Assisted Implementation

#### Validations

- Maximum lengths, numeric ranges, and date limits
  were added to forms, controllers, and backend services.
- References to records that do not exist return HTTP 400.

#### Frontend MVC

- Login, registration, and logout code was moved
  from spa.js to auth-controller.js.
- Profile code was moved to profile-controller.js.
- Shared validation functions were moved to validators.js.
- HTML templates are loaded through view-service.js.

#### Deployment

- AppConfig.php reads config.php locally
  and environment variables on the server.
- A Dockerfile, Apache configuration, and start script
  were created for Railway.
- init-db.php imports the database on the first start.
- Swagger uses the address of the current server.

### Important AI Prompts

1. "Add and review validation in all forms and services."

2. "Review the project and complete Milestone 5."

3. "Do not change Git or the project directly.
   Work together with me."

4. "Correct spa.js and return the file."

5. "Continue step by step, one file at a time."

### AI Mistakes and Corrections

#### Issue 1 – Configuration Filename Conflict

**AI Suggestion:** Claude created a new class
in a file named Config.php.

**Problem:** Windows does not distinguish Config.php
from config.php. The new file would have replaced
the private file with the database password and JWT secret.

**Detection:** A Git ignore check showed that the new file
matched the rule for config.php. It was found
before the file was added to the project.

**Correction:** The class and the file were renamed
to AppConfig. The rule was added to AGENTS.md.

**Result:** The private configuration is preserved
and both files can exist in the same folder.

#### Issue 2 – Apache Redirect Loop

**AI Suggestion:** The first Apache configuration sent
every backend request to index.php with one rewrite rule.

**Problem:** The rule was also applied to index.php itself,
so every API request returned HTTP 500.

**Detection:** The configuration was tested on Apache
before deployment, and all /api addresses failed.

**Correction:** A rule that excludes index.php was added
before the general rule.

**Result:** API requests work, while logs and configuration
files still cannot be downloaded.

#### Issue 3 – Inconsistent Workout Validation

**Problem:** After the AI-assisted validation changes,
calories were required in the workout form,
but the backend accepted a workout without them.

**Detection:** Requests with one missing field at a time
were sent directly to the API. The request without
calories returned HTTP 201 instead of 400.

**Correction:** Calories were added to the required fields
in WorkoutService.php and in the Swagger documentation.

**Result:** The form and the backend use the same rule.

### Milestone 5 Status

- Frontend MVC completed.
- Client-side and server-side validation completed.
- Deployment configuration completed.
- Application deployed on Railway.
- Documentation updated.

---

## 7. Testing and Verification Summary

| Area | Verification Status |
|---|---|
| SPA navigation | Tested |
| Responsive sidebar | Tested |
| Database connectivity | Tested |
| DAO operations | Tested during development |
| REST API requests | Tested |
| User registration | Tested |
| ADMIN login | Tested |
| USER login | Tested |
| Invalid login | Tested |
| Missing authentication – HTTP 401 | Tested |
| Restricted access – HTTP 403 | Tested |
| Selected ownership restrictions | Tested |
| Exercise CRUD | Tested |
| Exercise deletion conflict – HTTP 409 | Tested |
| Workouts frontend | Manually tested |
| Meals frontend | Manually tested |
| Hydration CRUD | Tested |
| Progress frontend | Manually tested |
| Motivation frontend | Manually tested |
| DummyJSON integration | Tested |
| External API connection failure – HTTP 503 | Tested |
| Info logging | Tested |
| Error logging | Tested |
| Successful login event logging | Tested |
| Dashboard integration | Tested |
| Administrator user listing | Tested |
| Administrator user creation | Tested |
| Administrator user deletion | Tested |
| Role-based navigation | Tested |
| Stable JWT configuration | Tested |
| Updated ERD rendering | Verified |
| Swagger UI generation | Previously verified |
| Latest Swagger changes | Final verification required |
| Administrator user update | Final verification required |
| Full cross-user ownership regression | Final verification required |
| JWT expiration behavior | Additional verification required |
| Frontend and backend validation | Tested |
| Configuration through environment variables | Tested |
| Import into an empty database | Tested |
| Production deployment | Deployed on Railway |

Testing was primarily performed manually using
Swagger UI, the local development environment,
the browser frontend, and application logs.

This table does not represent a complete automated
regression test suite.

---

## 8. Current Project Status

### Milestone 1

- Project structure implemented.
- Responsive static frontend implemented.
- SPA navigation implemented.
- Initial database design completed.
- Initial documentation prepared.

### Milestone 2

- MySQL database implemented.
- Seven database entities implemented.
- Database relationships implemented.
- BaseDao implemented.
- Entity-specific DAO classes implemented.
- Prepared statements implemented.

### Milestone 3

- Business logic implemented.
- Service layer implemented.
- REST API routes implemented.
- Backend validation implemented.
- Swagger documentation implemented.
- External API integration implemented.

### Milestone 4

- User registration implemented.
- User login implemented.
- Secure password hashing implemented.
- JWT authentication implemented.
- Authentication middleware implemented.
- Role-based authorization implemented.
- Record ownership restrictions implemented.
- Request logging middleware implemented.
- Error handling middleware implemented.
- Info and error logging implemented.
- Authentication event logging implemented.
- External API event logging implemented.
- Connected frontend implemented.
- Frontend services and controllers implemented.
- Administrator user management implemented.
- Role-based SPA navigation implemented.
- Dynamic dashboard implemented.
- Motivation API integrated into the frontend.
- Exercise deletion conflict handling implemented.
- Stable private JWT configuration implemented.
- Swagger documentation updated.
- ERD updated.
- AGENTS.md updated.
- AI_LOG.md updated.

### Milestone 5

- Authentication and profile controllers implemented.
- Shared validators implemented.
- Frontend and backend validation extended.
- Environment-based configuration implemented.
- Docker and Apache configuration implemented.
- Automatic database import implemented.
- Application deployed on Railway.
- README.md, AGENTS.md, and AI_LOG.md updated.

---

## 9. Student Responsibilities

The student is responsible for:

- Reviewing AI-generated suggestions.
- Understanding the implemented code.
- Understanding the application architecture.
- Understanding database relationships and SQL statements.
- Understanding authentication and authorization.
- Testing application functionality.
- Identifying unsuitable AI suggestions.
- Correcting development problems.
- Verifying official project requirements.
- Maintaining accurate documentation.
- Preventing sensitive information from being committed.
- Preparing for the project defense.
- Following the required GitHub submission workflow.

AI assistance does not replace the student's responsibility
for the submitted implementation.

---

## 10. Conclusion

ChatGPT supported the development of FitTrack
throughout Milestones 1–5, and Claude supported
Milestone 5.

AI assistance contributed to project architecture,
frontend development, database implementation,
business logic, REST API development, authentication,
authorization, middleware, logging, and documentation.

The development process included reviewing generated
suggestions, identifying incorrect assumptions,
correcting implementation problems,
and manually testing application functionality.

The identified mistakes demonstrate why AI-generated
code and instructions require review and verification.

Milestone 4 includes authentication, authorization,
middleware, logging, and full frontend integration
with the REST backend.

Milestone 5 includes the final frontend MVC structure,
extended validation, and the deployed application.