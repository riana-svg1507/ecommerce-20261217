<?php

namespace App\Controllers;

use Flight;

class IndexController
{
    public function showIndex(): void
    {
        Flight::render('index');
    }


}
