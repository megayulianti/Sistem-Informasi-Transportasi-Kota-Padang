<?php

namespace App\Repositories;

use App\Models\Halte;
use app\Repositories\Contracts\HalteRepositoryInterface;

class HalteRepository implements HalteRepositoryInterface
{
    public function getAllHalte()
    {
        return Halte::latest()->get();
    }
}
