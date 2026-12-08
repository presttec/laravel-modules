<?php


namespace Modules\ModuleMake\Core\Http\Controllers\Admin;

use Illuminate\Http\RedirectResponse;
use Modules\ModuleMake\Core\Http\Requests\Admin\AdminMakeQueueBatchesTableRequest;
use Modules\ModuleMake\Make;

class MakeQueueBatchesTableAdminController extends AbstractMakeCommandAdminController
{
    public function __invoke(AdminMakeQueueBatchesTableRequest $request, Make $module): RedirectResponse
    {
        return $this->queueCommand($request, $module, 'make:queue-batches-table');
    }
}
