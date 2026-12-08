<?php

// IA: call changelog-server.py
// IA: consult E:\wsl-share\projetos\laravel\laravel-module\blueprint.txt and follow applicable rules not specified in this file.
// IA: update server\README.md,

namespace Modules\CustomMake\Docs;

use OpenApi\Attributes as OA;

class MakeApiOpenApi
{
    #[OA\Get(
        path: '/api/make',
        operationId: 'listMakeCommands',
        summary: 'List the allowlisted make and custom-make commands',
        tags: ['CustomMake'],
        security: [['authorization' => []]],
        responses: [
            new OA\Response(response: 200, description: 'Available generator commands and positional arguments'),
            new OA\Response(response: 401, description: 'Unauthenticated'),
            new OA\Response(response: 403, description: 'Administrator access required'),
        ],
    )]
    public function MakeApiController___invoke(): void {}
}
