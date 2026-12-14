<?php

use OpenApi\Attributes as OA;

#[OA\Tag(
    name: 'Hydration',
    description: 'Hydration tracking and management endpoints'
)]
class HydrationPaths
{
    // GET ALL HYDRATION RECORDS

    #[OA\Get(
        path: '/hydration',
        summary: 'Get all hydration records',
        description: 'Admins can view all hydration records. Users can view only their own records.',
        tags: ['Hydration'],
        security: [['bearerAuth' => []]],
        responses: [
            new OA\Response(
                response: 200,
                description: 'List of accessible hydration records',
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
    public function getAllHydration() {}


    // GET HYDRATION RECORDS BY USER

    #[OA\Get(
        path: '/hydration/user/{user_id}',
        summary: 'Get hydration records by user ID',
        description: 'Admin or record owner only',
        tags: ['Hydration'],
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
                description: 'Hydration records for the specified user',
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
    public function getHydrationByUser() {}


    // GET HYDRATION RECORD BY ID

    #[OA\Get(
        path: '/hydration/{id}',
        summary: 'Get hydration record by ID',
        description: 'Admin or record owner only',
        tags: ['Hydration'],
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
                description: 'Hydration record found',
                content: new OA\JsonContent(
                    type: 'object',
                    properties: [
                        new OA\Property(
                            property: 'hydration_id',
                            type: 'integer',
                            example: 1
                        ),
                        new OA\Property(
                            property: 'user_id',
                            type: 'integer',
                            example: 4
                        ),
                        new OA\Property(
                            property: 'amount_ml',
                            type: 'integer',
                            minimum: 1,
                            example: 500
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
                description: 'Hydration record not found'
            ),
            new OA\Response(
                response: 500,
                description: 'Internal server error'
            )
        ]
    )]
    public function getHydrationById() {}


    // POST CREATE HYDRATION RECORD

    #[OA\Post(
        path: '/hydration',
        summary: 'Create a hydration record',
        description: 'Admins can create records for any user. Regular users can create records only for themselves.',
        tags: ['Hydration'],
        security: [['bearerAuth' => []]],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                type: 'object',
                required: [
                    'amount_ml',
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
                        property: 'amount_ml',
                        description: 'Amount of water consumed in milliliters',
                        type: 'integer',
                        minimum: 1,
                        example: 500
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
                description: 'Hydration record created successfully',
                content: new OA\JsonContent(
                    type: 'object',
                    properties: [
                        new OA\Property(
                            property: 'message',
                            type: 'string',
                            example: 'Hydration record created successfully'
                        ),
                        new OA\Property(
                            property: 'hydration_id',
                            type: 'integer',
                            example: 1
                        )
                    ]
                )
            ),
            new OA\Response(
                response: 400,
                description: 'Invalid hydration data'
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
    public function createHydration() {}


    // PUT UPDATE HYDRATION RECORD

    #[OA\Put(
        path: '/hydration/{id}',
        summary: 'Update a hydration record',
        description: 'Admin or record owner only. Record ownership cannot be changed.',
        tags: ['Hydration'],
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
                        property: 'amount_ml',
                        description: 'Amount of water consumed in milliliters',
                        type: 'integer',
                        minimum: 1,
                        example: 750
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
                description: 'Hydration record updated successfully',
                content: new OA\JsonContent(
                    type: 'object',
                    properties: [
                        new OA\Property(
                            property: 'message',
                            type: 'string',
                            example: 'Hydration record updated successfully'
                        )
                    ]
                )
            ),
            new OA\Response(
                response: 400,
                description: 'Invalid hydration data'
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
                description: 'Hydration record not found'
            ),
            new OA\Response(
                response: 500,
                description: 'Internal server error'
            )
        ]
    )]
    public function updateHydration() {}


    // DELETE HYDRATION RECORD

    #[OA\Delete(
        path: '/hydration/{id}',
        summary: 'Delete a hydration record',
        description: 'Admin or record owner only',
        tags: ['Hydration'],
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
                description: 'Hydration record deleted successfully',
                content: new OA\JsonContent(
                    type: 'object',
                    properties: [
                        new OA\Property(
                            property: 'message',
                            type: 'string',
                            example: 'Hydration record deleted successfully'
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
                description: 'Hydration record not found'
            ),
            new OA\Response(
                response: 500,
                description: 'Internal server error'
            )
        ]
    )]
    public function deleteHydration() {}
}