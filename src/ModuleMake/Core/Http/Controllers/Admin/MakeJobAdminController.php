<?php


namespace Modules\ModuleMake\Core\Http\Controllers\Admin;

use Illuminate\Http\RedirectResponse;
use Modules\ModuleMake\Core\Http\Requests\Admin\AdminMakeJobRequest;
use Modules\ModuleMake\Make;

class MakeJobAdminController extends AbstractMakeCommandAdminController
{
    public function __invoke(AdminMakeJobRequest $request, Make $module): RedirectResponse
    {
        return $this->queueCommand($request, $module, 'make:job');
    }
}
