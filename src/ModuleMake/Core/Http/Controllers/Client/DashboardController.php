<?php


namespace Modules\ModuleMake\Core\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Traits\HasClientSidebar;
use Illuminate\View\View;

class DashboardController extends Controller
{
    use HasClientSidebar;

    public function __invoke(): View
    {
        return view('module-make::client.make.index', [
            'clientSidebarRoutes' => $this->clientSidebarRoutes(),
        ]);
    }
}
