<?php


namespace Modules\ModuleMake\Core\Http\Controllers\Admin;

use Illuminate\Http\RedirectResponse;
use Modules\ModuleMake\Core\Http\Requests\Admin\AdminMakeResourceRequest;
use Modules\ModuleMake\Make;

class MakeResourceAdminController extends AbstractMakeCommandAdminController
{
    public function __invoke(AdminMakeResourceRequest $request, Make $module): RedirectResponse
    {
        return $this->queueCommand($request, $module, 'make:resource');
    }
}
