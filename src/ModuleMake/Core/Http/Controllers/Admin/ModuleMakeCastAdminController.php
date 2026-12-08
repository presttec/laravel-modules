<?php


namespace Modules\ModuleMake\Core\Http\Controllers\Admin;

use Illuminate\Http\RedirectResponse;
use Modules\ModuleMake\Core\Http\Requests\Admin\AdminModuleMakeCastRequest;
use Modules\ModuleMake\Make;

class ModuleMakeCastAdminController extends AbstractMakeCommandAdminController
{
    public function __invoke(AdminModuleMakeCastRequest $request, Make $module): RedirectResponse
    {
        return $this->queueCommand($request, $module, 'module-make:cast');
    }
}
