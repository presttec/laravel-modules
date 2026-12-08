<?php


namespace Modules\ModuleMake\Core\Http\Controllers\Admin;

use Illuminate\Http\RedirectResponse;
use Modules\ModuleMake\Core\Http\Requests\Admin\AdminMakeObserverRequest;
use Modules\ModuleMake\Make;

class MakeObserverAdminController extends AbstractMakeCommandAdminController
{
    public function __invoke(AdminMakeObserverRequest $request, Make $module): RedirectResponse
    {
        return $this->queueCommand($request, $module, 'make:observer');
    }
}
