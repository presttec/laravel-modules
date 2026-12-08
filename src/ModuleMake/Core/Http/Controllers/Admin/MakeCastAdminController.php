<?php


namespace Modules\ModuleMake\Core\Http\Controllers\Admin;

use Illuminate\Http\RedirectResponse;
use Modules\ModuleMake\Core\Http\Requests\Admin\AdminMakeCastRequest;
use Modules\ModuleMake\Make;

class MakeCastAdminController extends AbstractMakeCommandAdminController
{
    public function __invoke(AdminMakeCastRequest $request, Make $module): RedirectResponse
    {
        return $this->queueCommand($request, $module, 'make:cast');
    }
}
