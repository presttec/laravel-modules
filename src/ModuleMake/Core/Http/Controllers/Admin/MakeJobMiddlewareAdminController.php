<?php


namespace Modules\ModuleMake\Core\Http\Controllers\Admin;

use Illuminate\Http\RedirectResponse;
use Modules\ModuleMake\Core\Http\Requests\Admin\AdminMakeJobMiddlewareRequest;
use Modules\ModuleMake\Make;

class MakeJobMiddlewareAdminController extends AbstractMakeCommandAdminController
{
    public function __invoke(AdminMakeJobMiddlewareRequest $request, Make $module): RedirectResponse
    {
        return $this->queueCommand($request, $module, 'make:job-middleware');
    }
}
