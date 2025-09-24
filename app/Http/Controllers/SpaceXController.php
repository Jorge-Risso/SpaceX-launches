<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\SpaceXService;

class SpaceXController extends Controller
{
    protected $spaceXService;

    public function __construct(SpaceXService $spaceXService)
    {
        $this->spaceXService = $spaceXService;
    }

     public function index()
    {
        $launches = $this->spaceXService->getAllLaunchesWithCrew(20);
        return view('launches', compact('launches'));
    }


    public function show($id)
    {
        $data = $this->spaceXService->getLaunchWithCrew($id);
        return view('launch', $data);
    }
}
