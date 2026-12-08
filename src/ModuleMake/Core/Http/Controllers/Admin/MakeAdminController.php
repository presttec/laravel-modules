<?php


namespace Modules\ModuleMake\Core\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\View\View;
use Modules\ModuleMake\Make;

class MakeAdminController extends Controller
{
    public function __invoke(Make $module): View
    {
        return view('module-make::admin.make.index', ['commands' => $module->makeCommandList()]);
    }
}
