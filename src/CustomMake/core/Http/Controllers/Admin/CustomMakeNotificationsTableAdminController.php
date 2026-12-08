<?php

// IA: NENHUMA LOGICA FICA NA CONTROLLER; CRIE OU USE UMA SERVICE PARA TODA LOGICA.
// IA: call changelog-server.py
// IA: consult E:\wsl-share\projetos\laravel\laravel-module\blueprint.txt and follow applicable rules not specified in this file.
// IA: DELEGUE AS OPERACOES A FACHADA DA CLASSE RAIZ DO MODULO.
// IA: CRIE E INJETE UM FORM REQUEST PERSONALIZADO E EXCLUSIVO PARA ESTE METODO.
// IA: PARA CONTROLLERS DE MODULO, USE O ALIAS DO MODULO E O CAMINHO area.controller.metodo.
// IA: NAO REMOVER OS COMETARIOS ACIMA
// IA: ADD A ROTA DESTA CONTROLLER EM App\Traits\HasAdminSidebar QUANDO ELA ESTIVER REGISTRADA E PROTEGIDA PARA ADMIN.
// IA: update server\README.md,

namespace Modules\CustomMake\Core\Http\Controllers\Admin;

use Illuminate\Http\RedirectResponse;
use Modules\CustomMake\Core\Http\Requests\Admin\AdminCustomMakeNotificationsTableRequest;
use Modules\CustomMake\Make;

class CustomMakeNotificationsTableAdminController extends AbstractMakeCommandAdminController
{
    public function __invoke(AdminCustomMakeNotificationsTableRequest $request, Make $module): RedirectResponse
    {
        return $this->queueCommand($request, $module, 'module-make:notifications-table');
    }
}
