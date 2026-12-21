<?php

use OpenApi\Attributes as OA;

#[OA\Tag(
    name: 'Workouts',
    description: 'Workout management endpoints'
)]
class WorkoutPaths
{
    // GET ALL WORKOUTS

    #[OA\Get(
        path: '/workouts',
        summary: 'Get all workouts',
        description: 'Admins can view all workouts. Users can view only their own workouts.',
        tags: ['Workouts'],
        security: [['bearerAuth' => []]],
        responses: [
            new OA\Response(
                response: 200,
                description: 'List of accessible workouts',
                content: new OA\JsonContent(
                    type: 'array',
                    items: new OA\Items(type: 'object')
                )
            ),
            new OA\Response(
                response: 401,
                description: 'Missing or invalid token'
            ),
            new OA\Response(
                response: 500,
                description: 'Internal server error'
            )
        ]
    )]
    public function getAllWorkouts() {}


    // GET WORKOUTS BY USER

    #[OA\Get(
        path: '/workouts/user/{user_id}',
        summary: 'Get workouts by user ID',
        description: 'Admin or record owner only',
        tags: ['Workouts'],
        security: [['bearerAuth' => []]],
        parameters: [
            new OA\Parameter(
                name: 'user_id',
                in: 'path',
                required: true,
                schema: new OA\Schema(
                    type: 'integer',
                    minimum: 1,
                    example: 4
                )
            )
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'List of workouts for the specified user',
                content: new OA\JsonContent(
                    type: 'array',
                    items: new OA\Items(type: 'object')
                )
            ),
            new OA\Response(
                response: 401,
                description: 'Missing or invalid token'
            ),
            new OA\Response(
                response: 403,
                description: 'Access denied'
            ),
            new OA\Response(
                response: 500,
                description: 'Internal server error'
            )
        ]
    )]
    public function getWorkoutsByUser() {}


    // GET WORKOUT BY ID

    #[OA\Get(
        path: '/workouts/{id}',
        summary: 'Get workout by ID',
        description: 'Admin or record owner only',
        tags: ['Workouts'],
        security: [['bearerAuth' => []]],
        parameters: [
            new OA\Parameter(
                name: 'id',
                in: 'path',
                required: true,
                schema: new OA\Schema(
                    type: 'integer',
                    minimum: 1,
                    example: 1
                )
            )
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Workout found',
                content: new OA\JsonContent(
                    type: 'object',
                    properties: [
                        new OA\Property(
                            property: 'workout_id',
                            type: 'integer',
                            example: 1
                        ),
                        new OA\Property(
                            property: 'user_id',
                            type: 'integer',
                            example: 4
                        ),
                        new OA\Property(
                            property: 'name',
                            type: 'string',
                            example: 'Upper Body Workout'
                        ),
                        new OA\Property(
                            property: 'duration',
                            type: 'number',
                            example: 45
                        ),
                        new OA\Property(
                            property: 'calories',
                            type: 'number',
                            example: 250
                        ),
                        new OA\Property(
                            property: 'date',
                            type: 'string',
                            format: 'date',
                            example: '2026-12-11'
                        ),
                        new OA\Property(
                            property: 'exercise_id',
                            type: 'integer',
                            nullable: true,
                            example: 1
                        )
                    ]
                )
            ),
            new OA\Response(
                response: 401,
                description: 'Missing or invalid token'
            ),
            new OA\Response(
                response: 403,
                description: 'Access denied'
            ),
            new OA\Response(
                response: 404,
                description: 'Workout not found'
            ),
            new OA\Response(
                response: 500,
                description: 'Internal server error'
            )
        ]
    )]
    public function getWorkoutById() {}


    // POST CREATE WORKOUT

    #[OA\Post(
        path: '/workouts',
        summary: 'Create a new workout',
        description: 'Admins can create workouts for any user. Regular users can create workouts only for themselves.',
        tags: ['Workouts'],
        security: [['bearerAuth' => []]],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                type: 'object',
                required: [
                    'name',
                    'duration',
                    'calories',
                    'date'
                ],
                properties: [
                    new OA\Property(
                        property: 'user_id',
                        description: 'Required for ADMIN. Automatically assigned for USER.',
                        type: 'integer',
                        minimum: 1,
                        example: 4
                    ),
                    new OA\Property(
                        property: 'name',
                        type: 'string',
                        minLength: 1,
                        example: 'Upper Body Workout'
                    ),
                    new OA\Property(
                        property: 'duration',
                        description: 'Workout duration in minutes. Must be greater than zero.',
                        type: 'number',
                        example: 45
                    ),
                    new OA\Property(
                        property: 'calories',
                        type: 'number',
                        minimum: 0,
                        example: 250
                    ),
                    new OA\Property(
                        property: 'date',
                        type: 'string',
                        format: 'date',
                        example: '2026-12-11'
                    ),
                    new OA\Property(
                        property: 'exercise_id',
                        type: 'integer',
                        minimum: 1,
                        nullable: true,
                        example: 1
                    )
                ]
            )
        ),
        responses: [
            new OA\Response(
                response: 201,
                description: 'Workout created successfully',
                content: new OA\JsonContent(
                    type: 'object',
                    properties: [
                        new OA\Property(
                            property: 'message',
                            type: 'string',
                            example: 'Workout created successfully'
                        ),
                        new OA\Property(
                            property: 'workout_id',
                            type: 'integer',
                            example: 1
                        )
                    ]
                )
            ),
            new OA\Response(
                response: 400,
                description: 'Invalid workout data'
            ),
            new OA\Response(
                response: 401,
                description: 'Missing or invalid token'
            ),
            new OA\Response(
                response: 500,
                description: 'Internal server error'
            )
        ]
    )]
    public function createWorkout() {}


    // PUT UPDATE WORKOUT

    #[OA\Put(
        path: '/workouts/{id}',
        summary: 'Update an existing workout',
        description: 'Admin or record owner only. Workout ownership cannot be changed.',
        tags: ['Workouts'],
        security: [['bearerAuth' => []]],
        parameters: [
            new OA\Parameter(
                name: 'id',
                in: 'path',
                required: true,
                schema: new OA\Schema(
                    type: 'integer',
                    minimum: 1,
                    example: 1
                )
            )
        ],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                type: 'object',
                properties: [
                    new OA\Property(
                        property: 'name',
                        type: 'string',
                        minLength: 1,
                        example: 'Updated Upper Body Workout'
                    ),
                    new OA\Property(
                        property: 'duration',
                        description: 'Workout duration in minutes. Must be greater than zero.',
                        type: 'number',
                        example: 60
                    ),
                    new OA\Property(
                        property: 'calories',
                        type: 'number',
                        minimum: 0,
                        example: 350
                    ),
                    new OA\Property(
                        property: 'date',
                        type: 'string',
                        format: 'date',
                        example: '2026-12-11'
                    ),
                    new OA\Property(
                        property: 'exercise_id',
                        type: 'integer',
                        minimum: 1,
                        nullable: true,
                        example: 1
                    )
                ]
            )
        ),
        responses: [
            new OA\Response(
                response: 200,
                description: 'Workout updated successfully',
                content: new OA\JsonContent(
                    type: 'object',
                    properties: [
                        new OA\Property(
                            property: 'message',
                            type: 'string',
                            example: 'Workout updated successfully'
                        )
                    ]
                )
            ),
            new OA\Response(
                response: 400,
                description: 'Invalid workout data'
            ),
            new OA\Response(
                response: 401,
                description: 'Missing or invalid token'
            ),
            new OA\Response(
                response: 403,
                description: 'Access denied'
            ),
            new OA\Response(
                response: 404,
                description: 'Workout not found'
            ),
            new OA\Response(
                response: 500,
                description: 'Internal server error'
            )
        ]
    )]
    public function updateWorkout() {}


    // DELETE WORKOUT

    #[OA\Delete(
        path: '/workouts/{id}',
        summary: 'Delete a workout',
        description: 'Admin or record owner only',
        tags: ['Workouts'],
        security: [['bearerAuth' => []]],
        parameters: [
            new OA\Parameter(
                name: 'id',
                in: 'path',
                required: true,
                schema: new OA\Schema(
                    type: 'integer',
                    minimum: 1,
                    example: 1
                )
            )
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Workout deleted successfully',
                content: new OA\JsonContent(
                    type: 'object',
                    properties: [
                        new OA\Property(
                            property: 'message',
                            type: 'string',
                            example: 'Workout deleted successfully'
                        )
                    ]
                )
            ),
            new OA\Response(
                response: 401,
                description: 'Missing or invalid token'
            ),
            new OA\Response(
                response: 403,
                description: 'Access denied'
            ),
            new OA\Response(
                response: 404,
                description: 'Workout not found'
            ),
            new OA\Response(
                response: 500,
                description: 'Internal server error'
            )
        ]
    )]
    public function deleteWorkout() {}
}