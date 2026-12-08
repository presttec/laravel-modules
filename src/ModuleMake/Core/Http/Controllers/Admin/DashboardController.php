<?php


namespace Modules\ModuleMake\Core\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

class DashboardController extends Controller
{
    public function __invoke(): never
    {
        abort(501);
    }
}
