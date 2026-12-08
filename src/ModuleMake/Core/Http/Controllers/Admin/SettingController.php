<?php
// IA: call changelog-server.py
// IA: consult E:\wsl-share\projetos\laravel\laravel-module\blueprint.txt and follow applicable rules not specified in this file.


namespace Modules\ModuleMake\Core\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Modules\ModuleMake\Core\Http\Requests\Admin\AdminIndexSettingsRequest;
use Modules\ModuleMake\Core\Http\Requests\Admin\AdminUpdateSettingsRequest;
use Modules\ModuleMake\Make;

final class SettingController extends Controller
{
    public function index(AdminIndexSettingsRequest $request, Make $module): View
    {
        return view('module-make::admin.settings.index', [
            'settings' => $module->moduleSettings(),
        ]);
    }

    public function update(
        AdminUpdateSettingsRequest $request,
        Make $module,
    ): RedirectResponse {
        $module->updateModuleSettings($request->validated());

        return redirect()
            ->route('modules.make.admin.settings.index')
            ->with('status', __('Module settings updated.'));
    }
}
