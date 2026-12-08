<?php


namespace Modules\ModuleMake\Core\Http\Controllers\Admin;

use Illuminate\Http\RedirectResponse;
use Modules\ModuleMake\Core\Http\Requests\Admin\AdminModuleMakeMigrationRequest;
use Modules\ModuleMake\Make;

class ModuleMakeMigrationAdminController extends AbstractMakeCommandAdminController
{
    public function __invoke(AdminModuleMakeMigrationRequest $request, Make $module): RedirectResponse
    {
        return $this->queueCommand($request, $module, 'module-make:migration');
    }
}
