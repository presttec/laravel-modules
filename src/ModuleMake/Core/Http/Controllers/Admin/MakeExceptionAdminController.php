<?php


namespace Modules\ModuleMake\Core\Http\Controllers\Admin;

use Illuminate\Http\RedirectResponse;
use Modules\ModuleMake\Core\Http\Requests\Admin\AdminMakeExceptionRequest;
use Modules\ModuleMake\Make;

class MakeExceptionAdminController extends AbstractMakeCommandAdminController
{
    public function __invoke(AdminMakeExceptionRequest $request, Make $module): RedirectResponse
    {
        return $this->queueCommand($request, $module, 'make:exception');
    }
}
