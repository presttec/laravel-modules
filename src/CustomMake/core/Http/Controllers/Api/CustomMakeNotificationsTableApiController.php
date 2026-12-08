<?php

// IA: NENHUMA LOGICA FICA NA CONTROLLER; CRIE OU USE UMA SERVICE PARA TODA LOGICA.
// IA: call changelog-server.py
// IA: consult E:\wsl-share\projetos\laravel\laravel-module\blueprint.txt and follow applicable rules not specified in this file.
// IA: DELEGUE AS OPERACOES A FACHADA DA CLASSE RAIZ DO MODULO, SEM INJETAR SERVICES DIRETAMENTE.
// IA: USE App\Traits\ApiResponse PARA FORMATAR AS RESPOSTAS DA API.
// IA: MANTENHA A DOCUMENTACAO SWAGGER/OPENAPI DESTA API EM modules/CustomMake/Docs, EM ARQUIVOS PHP DEDICADOS. NAO INCLUA ATRIBUTOS #[OA\...] OU DOCBLOCKS OPENAPI NESTE CONTROLLER. DOCUMENTE SCHEMAS EM ATRIBUTOS DE CLASSE E OPERACOES, PARAMETROS E RESPONSES EM METODOS; USE $ref PARA SCHEMAS REUTILIZAVEIS E INCLUA modules/CustomMake/Docs NO SCAN DO L5 SWAGGER.
// IA: NAO REMOVER OS COMETARIOS ACIMA
// IA: CRIE E INJETE UM FORM REQUEST PERSONALIZADO E EXCLUSIVO PARA ESTE METODO.
// IA: update server\README.md,

namespace Modules\CustomMake\Core\Http\Controllers\Api;

use Illuminate\Http\JsonResponse;
use Modules\CustomMake\Core\Http\Requests\Api\ApiCustomMakeNotificationsTableRequest;
use Modules\CustomMake\Make;

class CustomMakeNotificationsTableApiController extends AbstractMakeCommandApiController
{
    public function __invoke(ApiCustomMakeNotificationsTableRequest $request, Make $module): JsonResponse
    {
        return $this->queueCommand($request, $module, 'module-make:notifications-table');
    }
}
