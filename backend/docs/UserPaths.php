<?php

use OpenApi\Attributes as OA;

#[OA\Tag(
    name: 'Users',
    description: 'User management endpoints'
)]
class UserPaths
{
    #[OA\Get(
        path: '/users',
        summary: 'Get all users',
        description: 'Admin only',
        tags: ['Users'],
        security: [['bearerAuth' => []]],
        responses: [
            new OA\Response(
                response: 200,
                description: 'List of all users',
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
                description: 'Admin access required'
            )
        ]
    )]
    public function getAllUsers() {}

    #[OA\Get(
        path: '/users/{id}',
        summary: 'Get user by ID',
        description: 'Admin or profile owner only',
        tags: ['Users'],
        security: [['bearerAuth' => []]],
        parameters: [
            new OA\Parameter(
                name: 'id',
                in: 'path',
                required: true,
                schema: new OA\Schema(type: 'integer')
            )
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'User found'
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
                description: 'User not found'
            )
        ]
    )]
    public function getUserById() {}

    #[OA\Post(
        path: '/users',
        summary: 'Create a new user',
        description: 'Admin only. Creates a regular user account.',
        tags: ['Users'],
        security: [['bearerAuth' => []]],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                type: 'object',
                required: ['name', 'email', 'password'],
                properties: [
                    new OA\Property(
                        property: 'name',
                        type: 'string',
                        example: 'Test User'
                    ),
                    new OA\Property(
                        property: 'email',
                        type: 'string',
                        format: 'email',
                        example: 'user@fittrack.com'
                    ),
                    new OA\Property(
                        property: 'password',
                        type: 'string',
                        format: 'password',
                        minLength: 8,
                        example: 'Test123456'
                    )
                ]
            )
        ),
        responses: [
            new OA\Response(
                response: 201,
                description: 'User created successfully'
            ),
            new OA\Response(
                response: 400,
                description: 'Invalid user data or duplicate email'
            ),
            new OA\Response(
                response: 401,
                description: 'Missing or invalid token'
            ),
            new OA\Response(
                response: 403,
                description: 'Admin access required'
            )
        ]
    )]
    public function createUser() {}

    #[OA\Put(
        path: '/users/{id}',
        summary: 'Update an existing user',
        description: 'Admin or profile owner only. Only name and email can be updated.',
        tags: ['Users'],
        security: [['bearerAuth' => []]],
        parameters: [
            new OA\Parameter(
                name: 'id',
                in: 'path',
                required: true,
                schema: new OA\Schema(type: 'integer')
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
                        example: 'Updated User'
                    ),
                    new OA\Property(
                        property: 'email',
                        type: 'string',
                        format: 'email',
                        example: 'updated@fittrack.com'
                    )
                ]
            )
        ),
        responses: [
            new OA\Response(
                response: 200,
                description: 'User updated successfully'
            ),
            new OA\Response(
                response: 400,
                description: 'Invalid user data'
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
                description: 'User not found'
            )
        ]
    )]
    public function updateUser() {}

    #[OA\Delete(
        path: '/users/{id}',
        summary: 'Delete a user',
        description: 'Admin only',
        tags: ['Users'],
        security: [['bearerAuth' => []]],
        parameters: [
            new OA\Parameter(
                name: 'id',
                in: 'path',
                required: true,
                schema: new OA\Schema(type: 'integer')
            )
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'User deleted successfully'
            ),
            new OA\Response(
                response: 401,
                description: 'Missing or invalid token'
            ),
            new OA\Response(
                response: 403,
                description: 'Admin access required'
            ),
            new OA\Response(
                response: 404,
                description: 'User not found'
            )
        ]
    )]
    public function deleteUser() {}
}