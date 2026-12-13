# FitTrack – Entity Relationship Diagram

## Database Overview

FitTrack uses a relational MySQL database consisting
of seven related entities:

1. users
2. exercises
3. workouts
4. meals
5. hydration
6. progress
7. motivation

The database supports user management, authentication,
fitness activity tracking, and motivational content.

## ER Diagram

```mermaid
erDiagram
    USERS ||--o{ WORKOUTS : logs
    USERS ||--o{ MEALS : records
    USERS ||--o{ HYDRATION : tracks
    USERS ||--o{ PROGRESS : records
    USERS ||--o{ MOTIVATION : saves
    EXERCISES |o--o{ WORKOUTS : used_in

    USERS {
        int user_id PK
        varchar name
        varchar email UK
        varchar password
        enum role
        timestamp created_at
    }

    EXERCISES {
        int exercise_id PK
        varchar name
        varchar muscle_group
        varchar difficulty
    }

    WORKOUTS {
        int workout_id PK
        int user_id FK
        varchar name
        int duration
        int calories
        date date
        int exercise_id FK
    }

    MEALS {
        int meal_id PK
        int user_id FK
        varchar name
        int calories
        date date
    }

    HYDRATION {
        int hydration_id PK
        int user_id FK
        int amount_ml
        date date
    }

    PROGRESS {
        int progress_id PK
        int user_id FK
        decimal weight_kg
        text notes
        datetime recorded_at
    }

    MOTIVATION {
        int motivation_id PK
        int user_id FK
        text quote
        date date
    }
```

## Relationships

1. One user can log multiple workouts.
2. One user can record multiple meals.
3. One user can create multiple hydration records.
4. One user can create multiple progress records.
5. One user can save multiple motivational quotes.
6. One exercise can appear in multiple workout records.
   A workout may optionally reference an exercise.

## Primary Keys

| Table | Primary Key |
|---|---|
| users | user_id |
| exercises | exercise_id |
| workouts | workout_id |
| meals | meal_id |
| hydration | hydration_id |
| progress | progress_id |
| motivation | motivation_id |

All primary keys are auto-incrementing integers.

## Foreign Keys

| Foreign Key | Referenced Key |
|---|---|
| workouts.user_id | users.user_id |
| workouts.exercise_id | exercises.exercise_id |
| meals.user_id | users.user_id |
| hydration.user_id | users.user_id |
| progress.user_id | users.user_id |
| motivation.user_id | users.user_id |

## Database Constraints

- User email addresses must be unique.
- User roles are ADMIN and USER.
- The default user role is USER.
- Passwords are stored as secure password hashes.
- Foreign keys maintain referential integrity.
- Each personal fitness record belongs to a user.
- Workout exercise references are optional.
- Progress weight values use DECIMAL(5,2).

## Referential Integrity

User-related foreign keys use ON DELETE CASCADE.

When a user is deleted, their associated workouts,
meals, hydration, progress, and motivation records
are automatically deleted.

An exercise referenced by an existing workout
cannot be deleted until the dependency is removed.

The backend handles this conflict with HTTP status 409.

## External API

The application integrates the DummyJSON Quotes API
to retrieve motivational quotes.

Users can save selected quotes in the motivation table.

## Implementation Status

This diagram reflects the database structure
implemented in database/fittrack.sql.

It has been updated to match the database used
during Milestone 4.