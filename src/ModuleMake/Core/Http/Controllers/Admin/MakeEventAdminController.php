<?php


namespace Modules\ModuleMake\Core\Http\Controllers\Admin;

use Illuminate\Http\RedirectResponse;
use Modules\ModuleMake\Core\Http\Requests\Admin\AdminMakeEventRequest;
use Modules\ModuleMake\Make;

class MakeEventAdminController extends AbstractMakeCommandAdminController
{
    public function __invoke(AdminMakeEventRequest $request, Make $module): RedirectResponse
    {
        return $this->queueCommand($request, $module, 'make:event');
    }
}
