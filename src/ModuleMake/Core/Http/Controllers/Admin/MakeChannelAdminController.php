<?php


namespace Modules\ModuleMake\Core\Http\Controllers\Admin;

use Illuminate\Http\RedirectResponse;
use Modules\ModuleMake\Core\Http\Requests\Admin\AdminMakeChannelRequest;
use Modules\ModuleMake\Make;

class MakeChannelAdminController extends AbstractMakeCommandAdminController
{
    public function __invoke(AdminMakeChannelRequest $request, Make $module): RedirectResponse
    {
        return $this->queueCommand($request, $module, 'make:channel');
    }
}
