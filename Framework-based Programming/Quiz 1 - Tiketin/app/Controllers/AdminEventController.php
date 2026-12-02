<?php

namespace App\Controllers;

use App\Models\EventModel;
use App\Models\TicketCategoryModel;

class AdminEventController extends BaseController
{
    public function index()
    {
        return $this->render('admin/events/index', [
            'title' => 'Kelola Acara',
            'events' => (new EventModel())->orderBy('created_at', 'DESC')->findAll(),
        ]);
    }

    public function create()
    {
        $categories = db_connect()->table('event_categories')->orderBy('category_name')->get()->getResultArray();
        return $this->render('admin/events/form', [
            'title' => 'Tambah Acara', 'event' => null, 'categories' => $categories,
        ]);
    }

    public function store()
    {
        $rules = [
            'event_name' => 'required|min_length[3]|max_length[180]',
            'category_id' => 'required|is_not_unique[event_categories.id]',
            'event_date' => 'required|valid_date[Y-m-d]',
            'venue' => 'required|max_length[180]',
            'address' => 'required|max_length[255]',
            'status' => 'required|in_list[draft,published]',
        ];
        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $name = trim((string) $this->request->getPost('event_name'));
        $slug = url_title($name, '-', true) . '-' . random_int(100, 999);
        (new EventModel())->insert([
            'organizer_id' => session('user.id'),
            'category_id' => $this->request->getPost('category_id'),
            'event_name' => $name,
            'slug' => $slug,
            'description' => $this->request->getPost('description'),
            'event_date' => $this->request->getPost('event_date'),
            'start_time' => $this->request->getPost('start_time') ?: null,
            'end_time' => $this->request->getPost('end_time') ?: null,
            'venue' => $this->request->getPost('venue'),
            'address' => $this->request->getPost('address'),
            'status' => $this->request->getPost('status') === 'draft' ? 'draft' : 'published',
        ]);
        return redirect()->to('/admin/events')->with('success', 'Acara berhasil ditambahkan.');
    }

    public function edit(int $id)
    {
        $event = (new EventModel())->find($id);
        if (! $event) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }
        $categories = db_connect()->table('event_categories')->orderBy('category_name')->get()->getResultArray();
        return $this->render('admin/events/form', [
            'title' => 'Edit Acara', 'event' => $event, 'categories' => $categories,
        ]);
    }

    public function update(int $id)
    {
        $event = (new EventModel())->find($id);
        if (! $event) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }
        $rules = [
            'event_name' => 'required|min_length[3]|max_length[180]',
            'category_id' => 'required|is_not_unique[event_categories.id]',
            'event_date' => 'required|valid_date[Y-m-d]',
            'venue' => 'required|max_length[180]',
            'address' => 'required|max_length[255]',
            'status' => 'required|in_list[draft,published]',
        ];
        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $name = trim((string) $this->request->getPost('event_name'));
        (new EventModel())->update($id, [
            'event_name' => $name,
            'category_id' => $this->request->getPost('category_id'),
            'description' => $this->request->getPost('description'),
            'event_date' => $this->request->getPost('event_date'),
            'start_time' => $this->request->getPost('start_time') ?: null,
            'end_time' => $this->request->getPost('end_time') ?: null,
            'venue' => $this->request->getPost('venue'),
            'address' => $this->request->getPost('address'),
            'status' => $this->request->getPost('status') === 'draft' ? 'draft' : 'published',
        ]);
        return redirect()->to('/admin/events')->with('success', 'Acara berhasil diperbarui.');
    }

    public function delete(int $id)
    {
        (new EventModel())->delete($id);
        return redirect()->to('/admin/events')->with('success', 'Acara dihapus.');
    }

    public function tickets(int $id)
    {
        $event = (new EventModel())->find($id);
        if (! $event) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }
        $tickets = (new TicketCategoryModel())->where('event_id', $id)->findAll();
        return $this->render('admin/events/tickets', ['title' => 'Kategori Tiket', 'event' => $event, 'tickets' => $tickets]);
    }

    public function storeTicket(int $id)
    {
        $rules = [
            'ticket_name' => 'required|max_length[100]',
            'price' => 'required|integer|greater_than_equal_to[0]',
            'quota' => 'required|integer|greater_than[0]',
            'max_per_order' => 'required|integer|greater_than[0]',
        ];
        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }
        (new TicketCategoryModel())->insert([
            'event_id' => $id,
            'ticket_name' => $this->request->getPost('ticket_name'),
            'price' => $this->request->getPost('price'),
            'quota' => $this->request->getPost('quota'),
            'reserved_qty' => 0,
            'sold_qty' => 0,
            'max_per_order' => $this->request->getPost('max_per_order'),
            'sale_start' => $this->request->getPost('sale_start') ?: null,
            'sale_end' => $this->request->getPost('sale_end') ?: null,
            'status' => 'active',
        ]);
        return redirect()->to("/admin/events/{$id}/tickets")->with('success', 'Kategori tiket ditambahkan.');
    }
}
