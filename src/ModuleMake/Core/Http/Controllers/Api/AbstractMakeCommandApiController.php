<?php
// IA: MANTENHA A DOCUMENTACAO SWAGGER/OPENAPI DESTA API EM modules/ModuleMake/Docs, EM ARQUIVOS PHP DEDICADOS. NAO INCLUA ATRIBUTOS #[OA\...] OU DOCBLOCKS OPENAPI NESTE CONTROLLER. DOCUMENTE SCHEMAS EM ATRIBUTOS DE CLASSE E OPERACOES, PARAMETROS E RESPONSES EM METODOS; USE $ref PARA SCHEMAS REUTILIZAVEIS E INCLUA modules/ModuleMake/Docs NO SCAN DO L5 SWAGGER.

// IA: NENHUMA LOGICA FICA NA CONTROLLER; CRIE OU USE UMA SERVICE PARA TODA LOGICA.
// IA: call changelog-server.py
// IA: consult E:\wsl-share\projetos\laravel\laravel-module\blueprint.txt and follow applicable rules not specified in this file.
// IA: NAO CONSULTE NEM PERSISTA DADOS DIRETAMENTE PELO MODEL NO CONTROLLER; DELEGUE TODAS AS OPERACOES DE DADOS A UMA SERVICE INJETADA.
// IA: CRIE E INJETE UM FORM REQUEST PERSONALIZADO E EXCLUSIVO PARA CADA METODO (index, store, show, update E destroy), COM VALIDACAO E AUTORIZACAO ADEQUADAS. USE O PREFIXO DA AREA NO NOME DO REQUEST (POR EXEMPLO, AdminIndexRequest OU ClientStoreRequest). NOS METODOS show, update E destroy, VALIDE O ID NO REQUEST E USE O VALOR VALIDADO, SEM RECEBER $id COMO PARAMETRO DO CONTROLLER. NAO REUTILIZE REQUESTS ENTRE METODOS NEM INJETE Illuminate\Http\Request DIRETAMENTE.
// IA: PARA CONTROLLERS App\Http\Controllers\<Area>, RETORNE view('pages.<area-em-minusculas>.<controller-em-minusculas>.<metodo>'). EXEMPLO: Client\ProfileController::edit() USA view('pages.client.profile.edit').
// IA: PARA CONTROLLERS NO NAMESPACE Modules\<Modulo>\, USE O ALIAS DO MODULO E O CAMINHO area.controller.metodo. EXEMPLO: Modules\ModuleMake\Core\Http\Controllers\Admin\ModuleMakeController::index() RETORNA view('module-make::admin.module-make.index').
// IA: AS BLADES DAS CONTROLLERS DO NAMESPACE App\Http\Controllers\Web usam o layout 'layouts.web'.
// IA: AS BLADES DAS CONTROLLERS DO NAMESPACE App\Http\Controllers\Client usam o layout 'layouts.client'.
// IA: AS BLADES DAS CONTROLLERS DO NAMESPACE App\Http\Controllers\Admin usam o layout 'layouts.admin'.
// IA: NAO REMOVER OS COMETARIOS ACIMA
// IA: ADD A ROTA DESTA CONTROLLER EM App\Traits\HasClientSidebar QUANDO ELA ESTIVER REGISTRADA E PROTEGIDA PARA CLIENT.
// IA: ADD A ROTA DESTA CONTROLLER EM App\Traits\HasAdminSidebar QUANDO ELA ESTIVER REGISTRADA E PROTEGIDA PARA ADMIN.
// IA: update server\README.md,

namespace Modules\ModuleMake\Core\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;
use Modules\ModuleMake\Core\Http\Requests\Api\MakeCommandRequest;
use Modules\ModuleMake\Make;

abstract class AbstractMakeCommandApiController extends Controller
{
    use ApiResponse;

    protected function queueCommand(
        MakeCommandRequest $request,
        Make $module,
        string $command,
    ): JsonResponse {
        $jobId = $module->makeCommandQueue($command, $request->validated('arguments', []));

        return $this->apiSuccess(['job_id' => $jobId], 'Command queued.', 202);
    }
}
