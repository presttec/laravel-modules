<?php


namespace Modules\ModuleMake\Core\Http\Controllers\Admin;

use Illuminate\Http\RedirectResponse;
use Modules\ModuleMake\Core\Http\Requests\Admin\AdminMakeSeederRequest;
use Modules\ModuleMake\Make;

class MakeSeederAdminController extends AbstractMakeCommandAdminController
{
    public function __invoke(AdminMakeSeederRequest $request, Make $module): RedirectResponse
    {
        return $this->queueCommand($request, $module, 'make:seeder');
    }
}
