<?php

namespace App\Repositories;

use App\Models\Rute;
use app\Repositories\Contracts\RuteRepositoryInterface;

class RuteRepository implements RuteRepositoryInterface
{
    public function getAllRute()
    {
        return Rute::latest()->get();
    }
}
