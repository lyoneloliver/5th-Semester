<?php

namespace App\Controllers;

use App\Models\EventModel;
use App\Models\TicketCategoryModel;

class EventController extends BaseController
{
    public function index()
    {
        $model = new EventModel();
        $keyword = trim((string) $this->request->getGet('q'));
        if ($keyword !== '') {
            $model->groupStart()->like('event_name', $keyword)->orLike('venue', $keyword)->groupEnd();
        }
        $events = $model->where('status', 'published')->orderBy('event_date', 'ASC')->findAll();
        return $this->render('events/index', ['title' => 'Semua Acara', 'events' => $events]);
    }

    public function show(string $slug)
    {
        $event = (new EventModel())->where('slug', $slug)->where('status', 'published')->first();
        if (! $event) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }
        $tickets = (new TicketCategoryModel())->where('event_id', $event['id'])->where('status', 'active')->findAll();
        return $this->render('events/show', ['title' => $event['event_name'], 'event' => $event, 'tickets' => $tickets]);
    }
}
