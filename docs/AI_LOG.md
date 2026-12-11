
# AI Usage Log – FitTrack

## Project Information

**Project:** FitTrack – Fitness Tracking Web Application  
**Course:** Web Programming  
**University:** International Burch University  
**Student:** Lejla Morankic  
**Milestones Covered:** Milestones 1–4  
**Current Milestone:** Milestone 4  
**AI Tool:** ChatGPT  
**Last Updated:** December 11, 2026

---

## 1. Purpose of AI Usage

ChatGPT was used as a development assistant throughout the development of the FitTrack application.

AI assistance supported project planning, implementation, debugging, documentation, security configuration, and learning.

The student reviewed the generated suggestions, implemented changes in the local development environment, and performed manual testing.

AI assistance included:

- Project architecture and folder organization.
- Frontend page development.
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

---

## 2. Milestone 1 – Project Setup and Static Frontend

### Example 1 – SPA Navigation

**Task:** Implement navigation between frontend pages without full page reloads.

**AI Assistance:** ChatGPT suggested using JavaScript, URL hashes, and the Fetch API to dynamically load HTML views.

**Implementation:** A `spa.js` file was created to load HTML templates from `frontend/views/` into the main application container.

**Verification:** All nine initial application pages were opened successfully through SPA navigation. The sidebar and main layout remained in place while the page content changed.

### Example 2 – Responsive Frontend

**Task:** Create a static frontend customized for a fitness tracking application.

**AI Assistance:** ChatGPT generated and customized Bootstrap layouts using the SB Admin template.

**Implementation:** Dashboard, Exercises, Workouts, Meals, Hydration, Progress, Profile, Login, and Register pages were created.

**Verification:** All nine pages were tested in the browser. Mobile navigation was tested using Microsoft Edge Developer Tools at a viewport width of 400 pixels.

### Example 3 – Database Planning

**Task:** Design a relational database containing at least five related entities.

**AI Assistance:** ChatGPT suggested an initial database structure containing six entities and their relationships.

**Implementation:** A Mermaid Entity-Relationship Diagram was created in `docs/erd.md`.

**Verification:** The diagram was rendered successfully in VS Code Markdown Preview.

The initial database design was subsequently expanded and refined during Milestone 2.

---

## 3. Milestone 2 – Database and DAO Layer

### Example 1 – Database Schema

**Task:** Implement a relational database for the FitTrack application.

**AI Assistance:** ChatGPT assisted with SQL table definitions, primary keys, foreign keys, data types, and sample records.

**Implementation:** The database was expanded to include seven main entities:

1. Users
2. Exercises
3. Workouts
4. Meals
5. Hydration
6. Motivation
7. Progress

The database schema and sample data were stored in `database/fittrack.sql`.

**Verification:** The database was imported into the local MySQL environment and inspected using database management tools.

### Example 2 – Reusable BaseDao

**Task:** Implement reusable database access methods.

**AI Assistance:** ChatGPT suggested a BaseDao class using PDO and prepared statements.

**Implementation:** The BaseDao class provides reusable methods for retrieving, inserting, updating, and deleting database records.

Entity-specific DAO classes were implemented for all seven database entities.

**Verification:** Database connectivity and DAO operations were tested during development.

### Example 3 – Database Configuration

**Task:** Separate database credentials from public source code.

**AI Assistance:** ChatGPT assisted with database configuration files and Git exclusion rules.

**Implementation:** A configuration example was provided, while the private database configuration was excluded from Git.

**Verification:** Git tracking was inspected to confirm that private configuration files were not included.

---

## 4. Milestone 3 – Business Logic, REST API and OpenAPI

### Example 1 – Service Layer

**Task:** Implement business logic separately from database access.

**AI Assistance:** ChatGPT assisted with service classes and application-specific validation rules.

**Implementation:** Service classes were implemented for all seven database entities.

The service layer handles:

- Required field validation.
- Data type validation.
- Numeric constraints.
- Date validation.
- Application-specific business rules.
- Communication with the DAO layer.

**Verification:** Service functionality was tested through REST API requests.

### Example 2 – REST API Routes

**Task:** Implement CRUD endpoints using FlightPHP.

**AI Assistance:** ChatGPT suggested route definitions, request processing, JSON responses, and HTTP status codes.

**Implementation:** FlightPHP routes were implemented for users, exercises, workouts, meals, hydration, motivation, and progress.

**Verification:** API requests were executed locally to verify endpoint accessibility and JSON responses.

### Example 3 – Swagger Documentation

**Task:** Document REST API endpoints using OpenAPI.

**AI Assistance:** ChatGPT assisted with PHP OpenAPI attributes, endpoint descriptions, request bodies, parameters, and response definitions.

**Implementation:** Separate OpenAPI documentation files were created for application resources.

**Verification:** Swagger UI was opened locally and used to inspect and test API endpoints.

### Example 4 – External API Integration

**Task:** Integrate an external API that provides motivational quotes.

**AI Assistance:** ChatGPT assisted with the initial ZenQuotes integration and response processing.

**Implementation:** The external API request was placed in the MotivationService.

**Verification:** Connectivity problems were identified during development.

The external API integration was corrected during Milestone 4 by replacing ZenQuotes with DummyJSON.

---

## 5. Milestone 4 – Authentication, Authorization and Security

### Example 1 – User Registration

**Task:** Implement secure user registration.

**AI Assistance:** ChatGPT assisted with registration validation, duplicate email checking, password hashing, and automatic role assignment.

**Implementation:** Registration was implemented through the authentication service and authentication routes.

Passwords are hashed using PHP's `password_hash()` function.

Newly registered accounts receive the USER role automatically.

**Verification:** Valid registration returned HTTP 201. Invalid registration data returned HTTP 400.

### Example 2 – Login and JWT Authentication

**Task:** Authenticate users and generate JWT access tokens.

**AI Assistance:** ChatGPT assisted with Firebase PHP-JWT configuration, password verification, token generation, and token expiration.

**Implementation:** Login verifies passwords using `password_verify()`.

Successful authentication returns user information and a JWT access token.

The JWT configuration uses:

- HS256 signing algorithm.
- Environment-based JWT secret.
- Token expiration of 3600 seconds.

**Verification:** USER and ADMIN login requests were tested successfully. Invalid login credentials returned HTTP 401.

Token expiration is configured but has not been separately verified through a complete expiration test.

### Example 3 – Authentication Middleware

**Task:** Protect REST API endpoints from unauthenticated access.

**AI Assistance:** ChatGPT assisted with extracting bearer tokens, validating JWT signatures, and handling authentication errors.

**Implementation:** Authentication middleware was added to protected routes.

**Verification:**

- Requests without authentication returned HTTP 401.
- Requests with valid authentication returned HTTP 200.

### Example 4 – Role-Based Access Control

**Task:** Implement different permissions for administrators and regular users.

**AI Assistance:** ChatGPT assisted with role constants, authorization middleware, and permission checks.

**Implementation:** Two roles were implemented:

- ADMIN
- USER

Administrators can manage the exercise catalog and access fitness records belonging to different users.

Regular users can access and manage their own fitness records.

**Verification:** A regular user attempting to access an administrative endpoint received HTTP 403.

An administrator successfully accessed the user list.

### Example 5 – Record Ownership

**Task:** Prevent users from accessing or modifying records belonging to other users.

**AI Assistance:** ChatGPT assisted with ownership checks and authenticated user ID assignment.

**Implementation:** Protected routes compare record ownership with the authenticated user.

Regular users cannot select another user when creating their own fitness records.

Record ownership cannot be changed through update requests.

**Verification:** Access to the authenticated user's own profile succeeded. Access to another user's profile was rejected with HTTP 403.

Additional ownership tests across every resource remain planned.

### Example 6 – Request and Error Logging

**Task:** Record application requests and security-related errors.

**AI Assistance:** ChatGPT assisted with a reusable Logger utility, request logging middleware, and centralized error handling.

**Implementation:** Request information is stored in:

`backend/logs/info.log`

Error information is stored in:

`backend/logs/error.log`

Logged request information includes HTTP method, endpoint, status code, authenticated user ID, role, and execution time.

**Verification:** Request logs and authentication, authorization, and server error logs were inspected during development.

### Example 7 – JWT Secret Protection

**Task:** Prevent sensitive JWT configuration from being committed to GitHub.

**AI Assistance:** ChatGPT suggested loading the JWT secret from an environment variable.

**Implementation:** `JwtConfig.php` reads the JWT secret from `JWT_SECRET`.

The secret is generated locally before starting the backend server.

**Verification:** The backend was started with the environment variable configured, and authenticated API requests succeeded.

### Example 8 – External API Correction

**Task:** Correct the external motivational quote integration.

**AI Assistance:** ChatGPT suggested replacing ZenQuotes with DummyJSON because of connectivity problems.

**Implementation:** The application now retrieves quotes from:

https://dummyjson.com/quotes/random

The backend exposes:

`GET /motivation/random`

The endpoint returns a quote and its author.

**Verification:** The updated endpoint returned HTTP 200 with a valid JSON response. Random quote generation was also tested through the frontend.

### Example 9 – Updated Swagger Documentation

**Task:** Document authenticated endpoints and their actual request structures.

**AI Assistance:** ChatGPT assisted with JWT bearer authentication, role descriptions, HTTP status codes, and concrete request body schemas.

**Implementation:** All nine OpenAPI documentation files were reviewed:

- OpenApi.php
- AuthPaths.php
- UserPaths.php
- ExercisePaths.php
- WorkoutPaths.php
- MealPaths.php
- HydrationPaths.php
- ProgressPaths.php
- MotivationPaths.php

Generic request body definitions were replaced with application-specific properties.

**Verification:** Swagger UI successfully generated and displayed the updated request schema for the Motivation endpoint.

---

## 6. Additional Frontend Integration During Milestone 4

Although final frontend integration is part of Milestone 5, substantial frontend implementation was completed during Milestone 4.

### Example 1 – Centralized REST Client

**Task:** Centralize frontend communication with the backend.

**AI Assistance:** ChatGPT assisted with a reusable JavaScript RestClient.

**Implementation:** The RestClient handles:

- GET requests.
- POST requests.
- PUT requests.
- DELETE requests.
- JSON request bodies.
- JWT authorization headers.
- HTTP error handling.
- Authentication failure handling.

The backend URL is stored in a separate API configuration file.

### Example 2 – Frontend Services

**Task:** Separate API communication from page rendering.

**AI Assistance:** ChatGPT suggested dedicated frontend service objects.

**Implementation:** Frontend services were created for:

- Authentication.
- Users.
- Profiles.
- Exercises.
- Workouts.
- Meals.
- Hydration.
- Progress.
- Motivation.

Business API requests are handled through frontend services and the shared RestClient.

### Example 3 – Frontend Authentication

**Task:** Connect login and registration pages to the backend.

**AI Assistance:** ChatGPT assisted with form submission, JWT storage, authentication guards, and logout functionality.

**Implementation:** Authentication information is stored in sessionStorage.

Unauthenticated users are redirected to the login page when attempting to access protected pages.

**Verification:** Registration and login were tested through the frontend. Successful authentication redirected the user to the dashboard.

### Example 4 – Role-Based Frontend Controls

**Task:** Display appropriate controls according to the authenticated user's role.

**AI Assistance:** ChatGPT assisted with conditional interface rendering.

**Implementation:** Administrative controls are displayed for ADMIN accounts.

Regular users cannot see exercise management buttons.

Administrators can select users when creating fitness records.

**Verification:** Both USER and ADMIN interfaces were inspected. Administrative exercise management was tested.

Backend authorization remains responsible for enforcing security.

### Example 5 – Fitness Tracking Pages

**Task:** Replace static demonstration data with database-connected functionality.

**AI Assistance:** ChatGPT assisted with frontend controllers, forms, Bootstrap modals, data rendering, and CRUD operations.

**Implementation:** The following pages were connected to the backend:

- Exercises.
- Workouts.
- Meals.
- Hydration.
- Progress.
- Motivation.
- Profile.

**Verification:** Core page functionality was manually tested during development.

Not every administrative CRUD operation was separately tested.

### Example 6 – Dashboard Integration

**Task:** Display statistics calculated from actual user records.

**AI Assistance:** ChatGPT assisted with retrieving records and calculating dashboard statistics.

**Implementation:** The dashboard displays:

- Weekly workouts.
- Daily calorie intake.
- Daily water consumption.
- Latest recorded weight.
- Weight change.
- Recent workouts.
- Workout and hydration goals.
- Latest saved motivational quote.

**Verification:** The dashboard loaded successfully and displayed data from the backend.

---

## 7. Representative AI Prompts

The following prompts summarize development requests rather than reproduce every conversation message verbatim.

### Milestone 1

**Prompt 1:**

"Help me organize the FitTrack project into frontend and backend folders according to the Milestone 1 requirements."

**Prompt 2:**

"Create a Single Page Application using JavaScript so that navigation between HTML pages works without reloading the entire application."

**Prompt 3:**

"Create responsive Bootstrap pages for the fitness tracking application."

**Prompt 4:**

"Create an ERD with related database entities, primary keys, and foreign keys."

### Milestone 2

**Prompt 5:**

"Help me create the MySQL database schema and sample data for FitTrack."

**Prompt 6:**

"Implement a reusable BaseDao using PDO prepared statements."

**Prompt 7:**

"Create DAO classes for all database entities and explain how CRUD operations work."

### Milestone 3

**Prompt 8:**

"Implement service classes for each database entity with business logic and validation."

**Prompt 9:**

"Create FlightPHP routes for CRUD operations and return appropriate JSON responses."

**Prompt 10:**

"Create Swagger documentation for the REST API endpoints."

**Prompt 11:**

"Help me integrate an external motivational quote API."

### Milestone 4

**Prompt 12:**

"Implement secure registration and login using password hashing and JWT authentication."

**Prompt 13:**

"Implement authentication middleware and role-based access control for ADMIN and USER."

**Prompt 14:**

"Protect user records so regular users cannot access another user's data."

**Prompt 15:**

"Implement request logging and centralized error handling."

**Prompt 16:**

"Replace the external quote API with DummyJSON and test the updated endpoint."

**Prompt 17:**

"Connect the frontend to the backend using centralized services and a reusable RestClient."

**Prompt 18:**

"Connect each fitness tracking page to the database through the REST API."

**Prompt 19:**

"Update Swagger request schemas to match the actual database fields and backend validation."

**Prompt 20:**

"Review the Milestone 4 implementation and update the project documentation."

---

## 8. AI Mistakes, Development Issues and Corrections

### Issue 1 – Incorrect Live Server URL Assumption

**Milestone:** 1

**AI Suggestion:** ChatGPT initially provided a Live Server URL without accounting for the actual workspace root.

**Problem:** The suggested URL did not match the local server configuration.

**Detection:** The browser displayed a connection error.

**Correction:** The actual workspace structure and Live Server URL were checked.

**Result:** The dashboard loaded successfully, and SPA navigation was tested.

The frontend server configuration was subsequently changed during Milestone 4.

### Issue 2 – Incomplete Git Ignore Rule

**Milestone:** 1

**AI Suggestion:** An earlier `.gitignore` configuration ignored the entire logs directory.

**Problem:** The `.gitkeep` file was also ignored.

**Correction:** The rule was replaced with:

```gitignore
backend/logs/*
!backend/logs/.gitkeep
*.log
```

**Verification:** Git ignore rules were inspected, and `.gitkeep` was retained in the repository.

### Issue 3 – External API Connectivity

**Milestones:** 3–4

**Problem:** The original ZenQuotes integration experienced connectivity problems.

**Detection:** External API requests did not reliably return the expected response.

**Correction:** ZenQuotes was replaced with the DummyJSON Quotes API.

The MotivationService, API configuration, route documentation, and frontend integration were updated.

**Result:** The updated external API endpoint returned HTTP 200 with valid quote data.

### Issue 4 – Generic Swagger Request Bodies

**Milestones:** 3–4

**AI Suggestion:** Earlier OpenAPI documentation used generic object definitions with `additionalProperties: true`.

**Problem:** Swagger displayed generic properties such as `additionalProp1` instead of the actual application fields.

**Detection:** The issue was identified while inspecting request examples in Swagger UI.

**Correction:** Generic definitions were replaced with concrete request properties, required fields, data types, examples, and validation constraints.

**Result:** Swagger displayed meaningful request examples containing actual application fields.

### Issue 5 – Unexpected Output Before JSON Responses

**Milestone:** 4

**Problem:** Unexpected whitespace before PHP opening tags interfered with API response processing.

**Detection:** JSON response processing problems were investigated during backend testing.

**Correction:** PHP files were inspected, and unnecessary leading whitespace was removed.

**Result:** API testing continued successfully after the correction.

### Issue 6 – Frontend Features Not Supported by the Database

**Milestone:** 4

**AI Suggestion:** Some initial frontend layouts included fields such as workout sets, repetitions, protein intake, and personalized fitness goals.

**Problem:** These fields were not supported by the current database schema or backend services.

**Detection:** Frontend forms were compared with the implemented database and service-layer fields.

**Correction:** Core tracking pages were adjusted to use actual backend-supported fields.

Unsupported profile fields were removed, and remaining limitations were documented.

**Result:** The main fitness tracking forms were aligned with the backend data model.

Persistent remember-me authentication and personalized fitness goal storage remain unimplemented.

### Issue 7 – Continuous Frontend Refresh

**Milestone:** 4

**Problem:** The Live Server extension repeatedly refreshed the frontend during development.

**Possible Cause:** Changes to backend runtime log files may have triggered the file watcher.

**Detection:** The frontend repeatedly reloaded while the backend was processing requests.

**Correction:** Live Server was replaced with a separate PHP development server.

The backend runs on:

http://localhost:8000

The frontend runs on:

http://127.0.0.1:5500

**Result:** The application could be used without continuous refresh interruptions.

### Issue 8 – Database Connection Error During Login

**Milestone:** 4

**Problem:** A login request returned HTTP 500.

**Detection:** The error log identified a RuntimeException originating from the database connection component.

**Correction:** The local database environment and backend configuration were checked.

**Result:** Login subsequently worked successfully.

The exact original cause was not conclusively established.

### Issue 9 – Sensitive Configuration and Git Tracking

**Milestone:** 4

**Problem:** Private database configuration, JWT secrets, runtime logs, and installed dependencies must not be committed.

**AI Assistance:** ChatGPT suggested environment-based configuration and appropriate `.gitignore` rules.

**Correction:** Sensitive and generated files were excluded from Git.

**Verification:** Git tracking was inspected for the private configuration file, runtime logs, environment files, and vendor directory.

A final staged-file review remains necessary before submission.

---

## 9. Testing and Verification Summary

| Area | Verification Status |
|---|---|
| Initial SPA navigation | Tested |
| Responsive sidebar | Tested |
| Database connection | Tested |
| DAO operations | Tested during development |
| REST API requests | Tested |
| User registration | Tested successfully |
| USER login | Tested successfully |
| ADMIN login | Tested successfully |
| Invalid authentication | Tested |
| Role-based authorization | Tested |
| Selected ownership checks | Tested |
| Exercise CRUD | Tested |
| Hydration CRUD | Tested |
| Request logging | Tested |
| Error logging | Tested |
| DummyJSON integration | Tested successfully |
| Frontend authentication | Tested |
| Frontend fitness pages | Manually tested |
| Dashboard integration | Tested |
| Administrative interface controls | Tested |
| Updated Swagger generation | Verified |
| Complete administrative CRUD coverage | Additional verification required |
| JWT expiration behavior | Additional verification required |
| Production deployment | Planned for Milestone 5 |

Testing was primarily performed manually using Swagger UI, the local development environment, and the frontend application.

The table does not represent a complete automated regression test suite.

---

## 10. Student Responsibilities

The student is responsible for:

- Reviewing AI-generated suggestions.
- Understanding the implemented application architecture.
- Understanding the purpose of each application layer.
- Reviewing database relationships and SQL statements.
- Understanding authentication and authorization mechanisms.
- Testing application functionality.
- Identifying unsuitable AI suggestions.
- Correcting implementation problems.
- Verifying project requirements.
- Maintaining accurate project documentation.
- Preventing sensitive information from being committed.
- Preparing the project for defense.
- Submitting the project through the required GitHub workflow.

AI assistance does not replace student responsibility for the submitted implementation.

---

## 11. Current Project Status

### Milestone 1

- Project structure implemented.
- Static frontend implemented.
- SPA navigation implemented.
- Initial ERD created.
- Initial documentation prepared.

### Milestone 2

- Database schema implemented.
- Seven database entities implemented.
- BaseDao implemented.
- Entity-specific DAO classes implemented.
- Prepared statements implemented.

### Milestone 3

- Service layer implemented.
- REST API routes implemented.
- Business logic and validation implemented.
- Swagger documentation implemented.
- External API integration implemented and subsequently corrected.

### Milestone 4

- User registration implemented.
- User login implemented.
- Password hashing implemented.
- JWT authentication implemented.
- Authentication middleware implemented.
- Role-based authorization implemented.
- Record ownership checks implemented.
- Request logging implemented.
- Error logging implemented.
- External API correction completed.
- Swagger documentation updated.
- Core frontend integration implemented.
- Frontend services and controllers implemented.
- Role-based frontend controls implemented.
- Local manual testing performed.
- README updated.
- AI usage documentation updated.

### Remaining Submission Activities

- Final Milestone 4 requirement review.
- Final PHP syntax verification.
- Final Git tracking and sensitive-file inspection.
- Milestone 4 branch preparation.
- Git commit and push.
- Pull Request submission.

### Planned Milestone 5 Activities

- Final frontend MVC review.
- Additional validation review.
- Additional integration and security testing.
- Review remaining interface limitations.
- Production database configuration.
- Production environment configuration.
- Application deployment.
- Public application URL.
- Final project documentation.

---

## 12. Conclusion

ChatGPT supported the development of FitTrack across Milestones 1–4.

AI assistance contributed to frontend development, database design, DAO implementation, business logic, REST API development, authentication, authorization, security configuration, debugging, and documentation.

The development process included reviewing AI-generated suggestions, identifying mismatches between the frontend and backend, correcting configuration problems, and manually testing implemented functionality.

The identified issues demonstrate why AI-generated code and instructions require review, verification, and adaptation to the actual development environment.

Milestone 4 functionality has been implemented locally, including substantial frontend integration work planned for Milestone 5.

Final submission requires completing the remaining verification activities and following the required GitHub submission workflow.
