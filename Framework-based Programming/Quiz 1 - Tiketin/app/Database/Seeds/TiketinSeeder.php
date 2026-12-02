<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class TiketinSeeder extends Seeder
{
    public function run()
    {
        $db = $this->db;

        $roles = [
            ['role_name' => 'admin', 'description' => 'Super administrator'],
            ['role_name' => 'organizer', 'description' => 'Pengelola acara'],
            ['role_name' => 'officer', 'description' => 'Petugas check-in'],
            ['role_name' => 'customer', 'description' => 'Pelanggan'],
        ];
        foreach ($roles as $role) {
            if (! $db->table('roles')->where('role_name', $role['role_name'])->countAllResults()) {
                $db->table('roles')->insert($role);
            }
        }

        $adminRole = $db->table('roles')->where('role_name', 'admin')->get()->getRowArray();
        if (! $db->table('users')->where('email', 'admin@tiketin.test')->countAllResults()) {
            $db->table('users')->insert([
                'role_id' => $adminRole['id'],
                'name' => 'TIKETIN Administrator',
                'email' => 'admin@tiketin.test',
                'password' => password_hash('password', PASSWORD_DEFAULT),
                'status' => 'active',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ]);
        }

        if (! $db->table('event_categories')->countAllResults()) {
            $db->table('event_categories')->insertBatch([
                ['category_name' => 'Seminar & Workshop', 'description' => 'Seminar dan workshop'],
                ['category_name' => 'Konser & Pertunjukan', 'description' => 'Konser dan pertunjukan'],
                ['category_name' => 'Pendidikan', 'description' => 'Kegiatan pendidikan'],
                ['category_name' => 'Festival & Pameran', 'description' => 'Festival dan pameran'],
                ['category_name' => 'Komunitas', 'description' => 'Kegiatan komunitas'],
            ]);
        }

        $admin = $db->table('users')->where('email', 'admin@tiketin.test')->get()->getRowArray();
        $category = $db->table('event_categories')->get()->getRowArray();
        if (! $db->table('events')->where('slug', 'workshop-web-development-demo')->countAllResults()) {
            $db->table('events')->insert([
                'organizer_id' => $admin['id'],
                'category_id' => $category['id'],
                'event_name' => 'Workshop Web Development',
                'slug' => 'workshop-web-development-demo',
                'description' => 'Contoh acara untuk mencoba alur pemesanan tiket TIKETIN.',
                'event_date' => date('Y-m-d', strtotime('+30 days')),
                'start_time' => '09:00:00',
                'end_time' => '15:00:00',
                'venue' => 'Auditorium Demo',
                'address' => 'Surabaya, Indonesia',
                'status' => 'published',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ]);
            $eventId = $db->insertID();
            $db->table('ticket_categories')->insert([
                'event_id' => $eventId,
                'ticket_name' => 'Regular',
                'price' => 50000,
                'quota' => 100,
                'reserved_qty' => 0,
                'sold_qty' => 0,
                'max_per_order' => 5,
                'status' => 'active',
            ]);
        }
    }
}
