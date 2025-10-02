<?php

namespace App\Services;

use App\Repositories\Contracts\HalteRepositoryInterface;
use App\Repositories\Contracts\RuteRepositoryInterface;

class FrontService
{
    protected $halteRepository;
    protected $ruteRepository;

    public funtion __construct(RuteRepositoryInterface $ruteRepository,
    HalteRepositoryInterface $halteRepository)
    {
        $this->HalteRepository = $halteRepository;
        $this->RuteRepository = $ruteRepository;
    }
}
