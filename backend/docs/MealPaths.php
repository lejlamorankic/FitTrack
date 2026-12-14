<?php

use OpenApi\Attributes as OA;

#[OA\Tag(
    name: 'Meals',
    description: 'Meal management endpoints'
)]
class MealPaths
{
    // GET ALL MEALS

    #[OA\Get(
        path: '/meals',
        summary: 'Get all meals',
        description: 'Admins can view all meals. Users can view only their own meals.',
        tags: ['Meals'],
        security: [['bearerAuth' => []]],
        responses: [
            new OA\Response(
                response: 200,
                description: 'List of accessible meals',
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
    public function getAllMeals() {}


    // GET MEALS BY USER

    #[OA\Get(
        path: '/meals/user/{user_id}',
        summary: 'Get meals by user ID',
        description: 'Admin or record owner only',
        tags: ['Meals'],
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
                description: 'List of meals for the specified user',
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
    public function getMealsByUser() {}


    // GET MEAL BY ID

    #[OA\Get(
        path: '/meals/{id}',
        summary: 'Get meal by ID',
        description: 'Admin or record owner only',
        tags: ['Meals'],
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
                description: 'Meal found',
                content: new OA\JsonContent(
                    type: 'object',
                    properties: [
                        new OA\Property(
                            property: 'meal_id',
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
                            example: 'Chicken and Rice'
                        ),
                        new OA\Property(
                            property: 'calories',
                            type: 'number',
                            example: 550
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
                description: 'Meal not found'
            ),
            new OA\Response(
                response: 500,
                description: 'Internal server error'
            )
        ]
    )]
    public function getMealById() {}


    // POST CREATE MEAL

    #[OA\Post(
        path: '/meals',
        summary: 'Create a new meal',
        description: 'Admins can create meals for any user. Regular users can create meals only for themselves.',
        tags: ['Meals'],
        security: [['bearerAuth' => []]],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                type: 'object',
                required: [
                    'name',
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
                        example: 'Chicken and Rice'
                    ),
                    new OA\Property(
                        property: 'calories',
                        description: 'Calories consumed in kcal',
                        type: 'number',
                        minimum: 0,
                        example: 550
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
                description: 'Meal created successfully',
                content: new OA\JsonContent(
                    type: 'object',
                    properties: [
                        new OA\Property(
                            property: 'message',
                            type: 'string',
                            example: 'Meal created successfully'
                        ),
                        new OA\Property(
                            property: 'meal_id',
                            type: 'integer',
                            example: 1
                        )
                    ]
                )
            ),
            new OA\Response(
                response: 400,
                description: 'Invalid meal data'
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
    public function createMeal() {}


    // PUT UPDATE MEAL

    #[OA\Put(
        path: '/meals/{id}',
        summary: 'Update an existing meal',
        description: 'Admin or record owner only. Meal ownership cannot be changed.',
        tags: ['Meals'],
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
                        example: 'Chicken and Vegetables'
                    ),
                    new OA\Property(
                        property: 'calories',
                        description: 'Calories consumed in kcal',
                        type: 'number',
                        minimum: 0,
                        example: 450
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
                description: 'Meal updated successfully',
                content: new OA\JsonContent(
                    type: 'object',
                    properties: [
                        new OA\Property(
                            property: 'message',
                            type: 'string',
                            example: 'Meal updated successfully'
                        )
                    ]
                )
            ),
            new OA\Response(
                response: 400,
                description: 'Invalid meal data'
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
                description: 'Meal not found'
            ),
            new OA\Response(
                response: 500,
                description: 'Internal server error'
            )
        ]
    )]
    public function updateMeal() {}


    // DELETE MEAL

    #[OA\Delete(
        path: '/meals/{id}',
        summary: 'Delete a meal',
        description: 'Admin or record owner only',
        tags: ['Meals'],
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
                description: 'Meal deleted successfully',
                content: new OA\JsonContent(
                    type: 'object',
                    properties: [
                        new OA\Property(
                            property: 'message',
                            type: 'string',
                            example: 'Meal deleted successfully'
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
                description: 'Meal not found'
            ),
            new OA\Response(
                response: 500,
                description: 'Internal server error'
            )
        ]
    )]
    public function deleteMeal() {}
}