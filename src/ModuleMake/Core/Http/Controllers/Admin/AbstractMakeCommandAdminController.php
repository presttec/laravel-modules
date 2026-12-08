<?php


namespace Modules\ModuleMake\Core\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Modules\ModuleMake\Core\Http\Requests\Admin\MakeCommandRequest;
use Modules\ModuleMake\Make;

abstract class AbstractMakeCommandAdminController extends Controller
{
    protected function queueCommand(
        MakeCommandRequest $request,
        Make $module,
        string $command,
    ): RedirectResponse {
        $jobId = $module->makeCommandQueue($command, $request->validated('arguments', []));

        return redirect()
            ->route('modules.make.admin.index')
            ->with('status', "Command queued. Job ID: {$jobId}");
    }
}
