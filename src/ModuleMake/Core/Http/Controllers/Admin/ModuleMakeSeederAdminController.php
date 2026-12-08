<?php


namespace Modules\ModuleMake\Core\Http\Controllers\Admin;

use Illuminate\Http\RedirectResponse;
use Modules\ModuleMake\Core\Http\Requests\Admin\AdminModuleMakeSeederRequest;
use Modules\ModuleMake\Make;

class ModuleMakeSeederAdminController extends AbstractMakeCommandAdminController
{
    public function __invoke(AdminModuleMakeSeederRequest $request, Make $module): RedirectResponse
    {
        return $this->queueCommand($request, $module, 'module-make:seeder');
    }
}
