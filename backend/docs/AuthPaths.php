<?php

use OpenApi\Attributes as OA;

class AuthPaths
{
    #[OA\Post(
        path: "/auth/register",
        summary: "Register a new user",
        tags: ["Authentication"],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ["name", "email", "password"],
                properties: [
                    new OA\Property(
                        property: "name",
                        type: "string",
                        example: "Test User"
                    ),
                    new OA\Property(
                        property: "email",
                        type: "string",
                        format: "email",
                        example: "test@fittrack.com"
                    ),
                    new OA\Property(
                        property: "password",
                        type: "string",
                        format: "password",
                        minLength: 8,
                        example: "Test123456"
                    )
                ]
            )
        ),
        responses: [
            new OA\Response(
                response: 201,
                description: "Registration successful"
            ),
            new OA\Response(
                response: 400,
                description: "Invalid data or email already exists"
            ),
            new OA\Response(
                response: 500,
                description: "Internal server error"
            )
        ]
    )]
    public function register() {}


    #[OA\Post(
        path: "/auth/login",
        summary: "Log in and receive JWT token",
        tags: ["Authentication"],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ["email", "password"],
                properties: [
                    new OA\Property(
                        property: "email",
                        type: "string",
                        format: "email",
                        example: "test@fittrack.com"
                    ),
                    new OA\Property(
                        property: "password",
                        type: "string",
                        format: "password",
                        example: "Test123456"
                    )
                ]
            )
        ),
        responses: [
            new OA\Response(
                response: 200,
                description: "Login successful"
            ),
            new OA\Response(
                response: 400,
                description: "Invalid input"
            ),
            new OA\Response(
                response: 401,
                description: "Invalid email or password"
            ),
            new OA\Response(
                response: 500,
                description: "Internal server error"
            )
        ]
    )]
    public function login() {}


    #[OA\Get(
        path: "/auth/me",
        summary: "Get authenticated user profile",
        tags: ["Authentication"],
        security: [["bearerAuth" => []]],
        responses: [
            new OA\Response(
                response: 200,
                description: "User profile retrieved successfully"
            ),
            new OA\Response(
                response: 401,
                description: "Missing, invalid or expired token"
            ),
            new OA\Response(
                response: 404,
                description: "User not found"
            ),
            new OA\Response(
                response: 500,
                description: "Internal server error"
            )
        ]
    )]
    public function me() {}
}