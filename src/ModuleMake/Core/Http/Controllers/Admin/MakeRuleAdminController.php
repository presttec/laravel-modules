<?php


namespace Modules\ModuleMake\Core\Http\Controllers\Admin;

use Illuminate\Http\RedirectResponse;
use Modules\ModuleMake\Core\Http\Requests\Admin\AdminMakeRuleRequest;
use Modules\ModuleMake\Make;

class MakeRuleAdminController extends AbstractMakeCommandAdminController
{
    public function __invoke(AdminMakeRuleRequest $request, Make $module): RedirectResponse
    {
        return $this->queueCommand($request, $module, 'make:rule');
    }
}
