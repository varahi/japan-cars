<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController;

class Controller extends BaseController
{
    use AuthorizesRequests;
    use ValidatesRequests;

    public const APPEAL_TYPE_FEEDBACK_CALL = '1';

    public const APPEAL_TYPE_CALCULATE = '2';

    public const APPEAL_TYPE_REQUEST = '3';
}
