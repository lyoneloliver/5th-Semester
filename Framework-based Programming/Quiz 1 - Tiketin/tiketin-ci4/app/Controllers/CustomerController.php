<?php

namespace App\Controllers;

use App\Models\BookingModel;

class CustomerController extends BaseController
{
    public function dashboard()
    {
        $count = (new BookingModel())->where('user_id', session('user.id'))->countAllResults();
        return $this->render('customer/dashboard', ['title' => 'Dashboard Saya', 'bookingCount' => $count]);
    }
}
