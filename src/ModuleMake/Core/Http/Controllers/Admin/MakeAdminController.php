<?php

// IA: NENHUMA LOGICA FICA NA CONTROLLER; CRIE OU USE UMA SERVICE PARA TODA LOGICA.
// IA: call changelog-server.py
// IA: consult E:\wsl-share\projetos\laravel\laravel-module\blueprint.txt and follow applicable rules not specified in this file.
// IA: DELEGUE AS OPERACOES A FACHADA DA CLASSE RAIZ DO MODULO.
// IA: CRIE E INJETE FORM REQUESTS EXCLUSIVOS PARA CADA METODO DE MUTACAO.
// IA: PARA CONTROLLERS DE MODULO, USE O ALIAS DO MODULO E O CAMINHO area.controller.metodo.
// IA: NAO REMOVER OS COMETARIOS ACIMA
// IA: ADD A ROTA DESTA CONTROLLER EM App\Traits\HasAdminSidebar QUANDO ELA ESTIVER REGISTRADA E PROTEGIDA PARA ADMIN.
// IA: update server\README.md,

namespace Modules\ModuleMake\Core\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\View\View;
use Modules\ModuleMake\Make;

class MakeAdminController extends Controller
{
    public function __invoke(Make $module): View
    {
        return view('module-make::admin.make.index', ['commands' => $module->makeCommandList()]);
    }
}
