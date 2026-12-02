<?php

namespace App\Controllers;

use App\Models\EventModel;
use App\Models\BookingModel;
use App\Models\UserModel;

class AdminController extends BaseController
{
    public function index()
    {
        return $this->render('admin/dashboard', [
            'title' => 'Dashboard Admin',
            'eventCount' => (new EventModel())->countAll(),
            'bookingCount' => (new BookingModel())->countAll(),
            'userCount' => (new UserModel())->countAll(),
        ]);
    }
}
