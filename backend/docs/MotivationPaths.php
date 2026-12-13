<?php

use OpenApi\Attributes as OA;

#[OA\Tag(
    name: 'Motivation',
    description: 'Motivation tracking and management endpoints'
)]
class MotivationPaths
{
    // GET ALL MOTIVATION RECORDS

    #[OA\Get(
        path: '/motivation',
        summary: 'Get all motivation records',
        description: 'Admins can view all motivation records. Users can view only their own records.',
        tags: ['Motivation'],
        security: [['bearerAuth' => []]],
        responses: [
            new OA\Response(
                response: 200,
                description: 'List of accessible motivation records',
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
    public function getAllMotivation() {}


    // GET MOTIVATION RECORDS BY USER

    #[OA\Get(
        path: '/motivation/user/{user_id}',
        summary: 'Get motivation records by user ID',
        description: 'Admin or record owner only',
        tags: ['Motivation'],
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
                description: 'Motivation records for the specified user',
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
    public function getMotivationByUser() {}


    // GET RANDOM QUOTE FROM EXTERNAL API

    #[OA\Get(
        path: '/motivation/random',
        summary: 'Get random motivational quote',
        description: 'Fetches a random motivational quote from the DummyJSON Quotes API (https://dummyjson.com/quotes/random). Available to authenticated users and admins.',
        tags: ['Motivation'],
        security: [['bearerAuth' => []]],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Random motivational quote retrieved successfully',
                content: new OA\JsonContent(
                    type: 'object',
                    properties: [
                        new OA\Property(
                            property: 'quote',
                            type: 'string',
                            example: 'Small steps lead to great results.'
                        ),
                        new OA\Property(
                            property: 'author',
                            type: 'string',
                            example: 'Unknown'
                        )
                    ]
                )
            ),
            new OA\Response(
                response: 401,
                description: 'Missing or invalid token'
            ),
            new OA\Response(
                response: 502,
                description: 'Invalid response from external API'
            ),
            new OA\Response(
                response: 503,
                description: 'External API temporarily unavailable'
            ),
            new OA\Response(
                response: 500,
                description: 'Internal server error'
            )
        ]
    )]
    public function getRandomQuote() {}


    // GET MOTIVATION RECORD BY ID

    #[OA\Get(
        path: '/motivation/{id}',
        summary: 'Get motivation record by ID',
        description: 'Admin or record owner only',
        tags: ['Motivation'],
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
                description: 'Motivation record found',
                content: new OA\JsonContent(
                    type: 'object',
                    properties: [
                        new OA\Property(
                            property: 'motivation_id',
                            type: 'integer',
                            example: 1
                        ),
                        new OA\Property(
                            property: 'user_id',
                            type: 'integer',
                            example: 4
                        ),
                        new OA\Property(
                            property: 'quote',
                            type: 'string',
                            example: 'Consistency is the key to progress.'
                        ),
                        new OA\Property(
                            property: 'date',
                            type: 'string',
                            format: 'date',
                            example: '2026-12-11'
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
                description: 'Motivation record not found'
            ),
            new OA\Response(
                response: 500,
                description: 'Internal server error'
            )
        ]
    )]
    public function getMotivationById() {}


    // POST CREATE MOTIVATION RECORD

    #[OA\Post(
        path: '/motivation',
        summary: 'Create a motivation record',
        description: 'Admins can create records for any user. Regular users can create records only for themselves.',
        tags: ['Motivation'],
        security: [['bearerAuth' => []]],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                type: 'object',
                required: [
                    'quote',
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
                        property: 'quote',
                        description: 'Motivational quote containing up to 500 characters',
                        type: 'string',
                        minLength: 1,
                        maxLength: 500,
                        example: 'Consistency is the key to progress.'
                    ),
                    new OA\Property(
                        property: 'date',
                        type: 'string',
                        format: 'date',
                        example: '2026-12-11'
                    )
                ]
            )
        ),
        responses: [
            new OA\Response(
                response: 201,
                description: 'Motivation record created successfully',
                content: new OA\JsonContent(
                    type: 'object',
                    properties: [
                        new OA\Property(
                            property: 'message',
                            type: 'string',
                            example: 'Motivation record created successfully'
                        ),
                        new OA\Property(
                            property: 'motivation_id',
                            type: 'integer',
                            example: 1
                        )
                    ]
                )
            ),
            new OA\Response(
                response: 400,
                description: 'Invalid motivation data'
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
    public function createMotivation() {}


    // PUT UPDATE MOTIVATION RECORD

    #[OA\Put(
        path: '/motivation/{id}',
        summary: 'Update a motivation record',
        description: 'Admin or record owner only. Record ownership cannot be changed.',
        tags: ['Motivation'],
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
                        property: 'quote',
                        description: 'Motivational quote containing up to 500 characters',
                        type: 'string',
                        minLength: 1,
                        maxLength: 500,
                        example: 'Every workout is a step forward.'
                    ),
                    new OA\Property(
                        property: 'date',
                        type: 'string',
                        format: 'date',
                        example: '2026-12-11'
                    )
                ]
            )
        ),
        responses: [
            new OA\Response(
                response: 200,
                description: 'Motivation record updated successfully',
                content: new OA\JsonContent(
                    type: 'object',
                    properties: [
                        new OA\Property(
                            property: 'message',
                            type: 'string',
                            example: 'Motivation record updated successfully'
                        )
                    ]
                )
            ),
            new OA\Response(
                response: 400,
                description: 'Invalid motivation data'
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
                description: 'Motivation record not found'
            ),
            new OA\Response(
                response: 500,
                description: 'Internal server error'
            )
        ]
    )]
    public function updateMotivation() {}


    // DELETE MOTIVATION RECORD

    #[OA\Delete(
        path: '/motivation/{id}',
        summary: 'Delete a motivation record',
        description: 'Admin or record owner only',
        tags: ['Motivation'],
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
                description: 'Motivation record deleted successfully',
                content: new OA\JsonContent(
                    type: 'object',
                    properties: [
                        new OA\Property(
                            property: 'message',
                            type: 'string',
                            example: 'Motivation record deleted successfully'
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
                description: 'Motivation record not found'
            ),
            new OA\Response(
                response: 500,
                description: 'Internal server error'
            )
        ]
    )]
    public function deleteMotivation() {}
}