<?php


namespace Modules\ModuleMake\Core\Http\Controllers\Admin;

use Illuminate\Http\RedirectResponse;
use Modules\ModuleMake\Core\Http\Requests\Admin\AdminMakeTraitRequest;
use Modules\ModuleMake\Make;

class MakeTraitAdminController extends AbstractMakeCommandAdminController
{
    public function __invoke(AdminMakeTraitRequest $request, Make $module): RedirectResponse
    {
        return $this->queueCommand($request, $module, 'make:trait');
    }
}
