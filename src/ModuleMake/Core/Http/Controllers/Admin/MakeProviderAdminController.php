<?php


namespace Modules\ModuleMake\Core\Http\Controllers\Admin;

use Illuminate\Http\RedirectResponse;
use Modules\ModuleMake\Core\Http\Requests\Admin\AdminMakeProviderRequest;
use Modules\ModuleMake\Make;

class MakeProviderAdminController extends AbstractMakeCommandAdminController
{
    public function __invoke(AdminMakeProviderRequest $request, Make $module): RedirectResponse
    {
        return $this->queueCommand($request, $module, 'make:provider');
    }
}
