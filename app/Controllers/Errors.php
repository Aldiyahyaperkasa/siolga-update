<?php

namespace App\Controllers;

use App\Controllers\BaseController;

class Errors extends BaseController
{
    public function notFound()
    {
        return view('errors/custom_404');
    }
}
