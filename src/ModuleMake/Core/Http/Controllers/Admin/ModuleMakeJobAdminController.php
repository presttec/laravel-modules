<?php


namespace Modules\ModuleMake\Core\Http\Controllers\Admin;

use Illuminate\Http\RedirectResponse;
use Modules\ModuleMake\Core\Http\Requests\Admin\AdminModuleMakeJobRequest;
use Modules\ModuleMake\Make;

class ModuleMakeJobAdminController extends AbstractMakeCommandAdminController
{
    public function __invoke(AdminModuleMakeJobRequest $request, Make $module): RedirectResponse
    {
        return $this->queueCommand($request, $module, 'module-make:job');
    }
}
