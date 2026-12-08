<?php


namespace Modules\ModuleMake\Core\Http\Controllers\Admin;

use Illuminate\Http\RedirectResponse;
use Modules\ModuleMake\Core\Http\Requests\Admin\AdminMakeListenerRequest;
use Modules\ModuleMake\Make;

class MakeListenerAdminController extends AbstractMakeCommandAdminController
{
    public function __invoke(AdminMakeListenerRequest $request, Make $module): RedirectResponse
    {
        return $this->queueCommand($request, $module, 'make:listener');
    }
}
