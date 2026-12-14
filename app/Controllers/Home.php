<?php

namespace App\Controllers;

use Config\Website;

class Home extends BaseController
{
    public function index(): string
    {
        return view('landing', [
            'title' => 'JobsLoot | Find work close to home',
            'description' => 'Discover nearby jobs, apply and follow up with JobsLoot. Hiring locally? Post a job and connect with people in your area.',
            'activePage' => '',
        ]);
    }

    public function policy(string $slug): string
    {
        $title = Website::POLICIES[$slug];
        return view('policy', [
            'title' => $title . ' | JobsLoot',
            'description' => 'Read the JobsLoot ' . strtolower($title) . ' page.',
            'activePage' => $slug,
        ]);
    }
}
