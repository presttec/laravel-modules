<?php


namespace Modules\ModuleMake\Core\Http\Controllers\Admin;

use Illuminate\Http\RedirectResponse;
use Modules\ModuleMake\Core\Http\Requests\Admin\AdminModuleMakeRuleRequest;
use Modules\ModuleMake\Make;

class ModuleMakeRuleAdminController extends AbstractMakeCommandAdminController
{
    public function __invoke(AdminModuleMakeRuleRequest $request, Make $module): RedirectResponse
    {
        return $this->queueCommand($request, $module, 'module-make:rule');
    }
}
