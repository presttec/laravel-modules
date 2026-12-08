<?php


namespace Modules\ModuleMake\Core\Http\Controllers\Admin;

use Illuminate\Http\RedirectResponse;
use Modules\ModuleMake\Core\Http\Requests\Admin\AdminMakeCacheTableRequest;
use Modules\ModuleMake\Make;

class MakeCacheTableAdminController extends AbstractMakeCommandAdminController
{
    public function __invoke(AdminMakeCacheTableRequest $request, Make $module): RedirectResponse
    {
        return $this->queueCommand($request, $module, 'make:cache-table');
    }
}
