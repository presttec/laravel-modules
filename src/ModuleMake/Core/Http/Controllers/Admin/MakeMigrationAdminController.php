<?php


namespace Modules\ModuleMake\Core\Http\Controllers\Admin;

use Illuminate\Http\RedirectResponse;
use Modules\ModuleMake\Core\Http\Requests\Admin\AdminMakeMigrationRequest;
use Modules\ModuleMake\Make;

class MakeMigrationAdminController extends AbstractMakeCommandAdminController
{
    public function __invoke(AdminMakeMigrationRequest $request, Make $module): RedirectResponse
    {
        return $this->queueCommand($request, $module, 'make:migration');
    }
}
