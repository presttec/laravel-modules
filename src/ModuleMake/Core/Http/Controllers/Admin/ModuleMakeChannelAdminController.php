<?php


namespace Modules\ModuleMake\Core\Http\Controllers\Admin;

use Illuminate\Http\RedirectResponse;
use Modules\ModuleMake\Core\Http\Requests\Admin\AdminModuleMakeChannelRequest;
use Modules\ModuleMake\Make;

class ModuleMakeChannelAdminController extends AbstractMakeCommandAdminController
{
    public function __invoke(AdminModuleMakeChannelRequest $request, Make $module): RedirectResponse
    {
        return $this->queueCommand($request, $module, 'module-make:channel');
    }
}
