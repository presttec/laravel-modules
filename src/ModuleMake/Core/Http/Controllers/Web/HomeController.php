<?php


namespace Modules\ModuleMake\Core\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __invoke(): View
    {
        return view('module-make::web.make.index');
    }
}
