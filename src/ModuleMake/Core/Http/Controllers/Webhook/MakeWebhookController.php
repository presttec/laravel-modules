<?php


namespace Modules\ModuleMake\Core\Http\Controllers\Webhook;

use App\Http\Controllers\Controller;

class MakeWebhookController extends Controller
{
    public function __invoke(): never
    {
        abort(404, 'No webhook integration is configured for this module.');
    }
}
