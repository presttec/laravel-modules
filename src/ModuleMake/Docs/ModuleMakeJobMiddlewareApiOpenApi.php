<?php

// IA: call changelog-server.py
// IA: consult E:\wsl-share\projetos\laravel\laravel-module\blueprint.txt and follow applicable rules not specified in this file.
// IA: update server\README.md,

namespace Modules\ModuleMake\Docs;

use OpenApi\Attributes as OA;

class ModuleMakeJobMiddlewareApiOpenApi
{
    #[OA\Post(
        path: '/api/make/commands/module-make-job-middleware',
        operationId: 'queueModuleMakeJobMiddleware',
        summary: 'Queue Artisan command module-make:job-middleware',
        tags: ['ModuleMake'],
        security: [['authorization' => []]],
        requestBody: new OA\RequestBody(
            required: false,
            content: new OA\JsonContent(
                type: 'object',
                properties: [new OA\Property(property: 'arguments', type: 'object', example: [
                    'module' => 'ExampleModule',
                    'name' => 'ExampleName',
                ])],
            ),
        ),
        responses: [
            new OA\Response(
                response: 202,
                description: 'Command queued',
                content: new OA\JsonContent(
                    type: 'object',
                    properties: [
                        new OA\Property(property: 'success', type: 'boolean', example: true),
                        new OA\Property(
                            property: 'data',
                            type: 'object',
                            properties: [new OA\Property(property: 'job_id', type: 'string', format: 'uuid')],
                        ),
                    ],
                ),
            ),
            new OA\Response(response: 401, description: 'Unauthenticated'),
            new OA\Response(response: 403, description: 'Administrator access required'),
            new OA\Response(response: 422, description: 'Invalid or missing command arguments'),
        ],
    )]
    public function ModuleMakeJobMiddlewareApiController___invoke(): void {}
}
