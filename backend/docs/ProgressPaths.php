<?php

use OpenApi\Attributes as OA;

#[OA\Tag(
    name: 'Progress',
    description: 'Progress tracking and management endpoints'
)]
class ProgressPaths
{
    // GET ALL PROGRESS RECORDS

    #[OA\Get(
        path: '/progress',
        summary: 'Get all progress records',
        description: 'Admins can view all progress records. Users can view only their own records.',
        tags: ['Progress'],
        security: [['bearerAuth' => []]],
        responses: [
            new OA\Response(
                response: 200,
                description: 'List of accessible progress records',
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
    public function getAllProgress() {}


    // GET PROGRESS RECORDS BY USER

    #[OA\Get(
        path: '/progress/user/{user_id}',
        summary: 'Get progress records by user ID',
        description: 'Admin or record owner only',
        tags: ['Progress'],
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
                description: 'Progress records for the specified user',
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
    public function getProgressByUser() {}


    // GET PROGRESS RECORD BY ID

    #[OA\Get(
        path: '/progress/{id}',
        summary: 'Get progress record by ID',
        description: 'Admin or record owner only',
        tags: ['Progress'],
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
                description: 'Progress record found',
                content: new OA\JsonContent(
                    type: 'object',
                    properties: [
                        new OA\Property(
                            property: 'progress_id',
                            type: 'integer',
                            example: 1
                        ),
                        new OA\Property(
                            property: 'user_id',
                            type: 'integer',
                            example: 4
                        ),
                        new OA\Property(
                            property: 'weight_kg',
                            type: 'number',
                            example: 65.5
                        ),
                        new OA\Property(
                            property: 'notes',
                            type: 'string',
                            nullable: true,
                            example: 'Feeling stronger this week.'
                        ),
                        new OA\Property(
                            property: 'recorded_at',
                            type: 'string',
                            description: 'Recording date or timestamp',
                            example: '2026-12-11 10:00:00'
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
                description: 'Progress record not found'
            ),
            new OA\Response(
                response: 500,
                description: 'Internal server error'
            )
        ]
    )]
    public function getProgressById() {}


    // POST CREATE PROGRESS RECORD

    #[OA\Post(
        path: '/progress',
        summary: 'Create a progress record',
        description: 'Admins can create records for any user. Regular users can create records only for themselves.',
        tags: ['Progress'],
        security: [['bearerAuth' => []]],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                type: 'object',
                required: [
                    'weight_kg',
                    'recorded_at'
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
                        property: 'weight_kg',
                        description: 'Body weight in kilograms. Must be greater than zero and no more than 500.',
                        type: 'number',
                        maximum: 500,
                        example: 65.5
                    ),
                    new OA\Property(
                        property: 'notes',
                        description: 'Optional progress notes',
                        type: 'string',
                        nullable: true,
                        example: 'Completed all weekly workouts.'
                    ),
                    new OA\Property(
                        property: 'recorded_at',
                        description: 'Accepted formats: YYYY-MM-DD or YYYY-MM-DD HH:MM:SS',
                        type: 'string',
                        example: '2026-12-11'
                    )
                ]
            )
        ),
        responses: [
            new OA\Response(
                response: 201,
                description: 'Progress record created successfully',
                content: new OA\JsonContent(
                    type: 'object',
                    properties: [
                        new OA\Property(
                            property: 'message',
                            type: 'string',
                            example: 'Progress record created successfully'
                        ),
                        new OA\Property(
                            property: 'progress_id',
                            type: 'integer',
                            example: 1
                        )
                    ]
                )
            ),
            new OA\Response(
                response: 400,
                description: 'Invalid progress data'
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
    public function createProgress() {}


    // PUT UPDATE PROGRESS RECORD

    #[OA\Put(
        path: '/progress/{id}',
        summary: 'Update a progress record',
        description: 'Admin or record owner only. Record ownership cannot be changed.',
        tags: ['Progress'],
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
                        property: 'weight_kg',
                        description: 'Body weight in kilograms. Must be greater than zero and no more than 500.',
                        type: 'number',
                        maximum: 500,
                        example: 66.0
                    ),
                    new OA\Property(
                        property: 'notes',
                        description: 'Optional progress notes',
                        type: 'string',
                        nullable: true,
                        example: 'Updated weight measurement.'
                    ),
                    new OA\Property(
                        property: 'recorded_at',
                        description: 'Accepted formats: YYYY-MM-DD or YYYY-MM-DD HH:MM:SS',
                        type: 'string',
                        example: '2026-12-11'
                    )
                ]
            )
        ),
        responses: [
            new OA\Response(
                response: 200,
                description: 'Progress record updated successfully',
                content: new OA\JsonContent(
                    type: 'object',
                    properties: [
                        new OA\Property(
                            property: 'message',
                            type: 'string',
                            example: 'Progress record updated successfully'
                        )
                    ]
                )
            ),
            new OA\Response(
                response: 400,
                description: 'Invalid progress data'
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
                description: 'Progress record not found'
            ),
            new OA\Response(
                response: 500,
                description: 'Internal server error'
            )
        ]
    )]
    public function updateProgress() {}


    // DELETE PROGRESS RECORD

    #[OA\Delete(
        path: '/progress/{id}',
        summary: 'Delete a progress record',
        description: 'Admin or record owner only',
        tags: ['Progress'],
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
                description: 'Progress record deleted successfully',
                content: new OA\JsonContent(
                    type: 'object',
                    properties: [
                        new OA\Property(
                            property: 'message',
                            type: 'string',
                            example: 'Progress record deleted successfully'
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
                description: 'Progress record not found'
            ),
            new OA\Response(
                response: 500,
                description: 'Internal server error'
            )
        ]
    )]
    public function deleteProgress() {}
}