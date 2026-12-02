<?php

namespace App\Controllers;

use App\Models\EventModel;

class HomeController extends BaseController
{
    public function index()
    {
        $events = (new EventModel())
            ->where('status', 'published')
            ->orderBy('event_date', 'ASC')
            ->findAll(6);

        return $this->render('home', ['title' => 'Temukan Acara', 'events' => $events]);
    }
}
