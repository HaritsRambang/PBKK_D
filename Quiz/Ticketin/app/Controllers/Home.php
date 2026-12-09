<?php

namespace App\Controllers;

use CodeIgniter\Exceptions\PageNotFoundException;

class Home extends BaseController
{
    public function index(): string
    {
        return view('home', [
            'title'  => 'TIKETIN — temukan ruang untuk cerita berikutnya',
            'events' => $this->publishedEvents(3),
        ]);
    }

    public function events(): string
    {
        $query = db_connect()->table('events e')
            ->select('e.*, c.name AS category_name, inventory.starting_price, inventory.available')
            ->join('event_categories c', 'c.id = e.category_id')
            ->join('(SELECT event_id, MIN(price) AS starting_price, SUM(quota - reserved_qty - sold_qty) AS available FROM ticket_categories WHERE is_active = 1 GROUP BY event_id) inventory', 'inventory.event_id = e.id', 'left', false)
            ->where('e.status', 'published')
            ->orderBy('e.event_date', 'ASC');

        $search = trim((string) $this->request->getGet('q'));
        if ($search !== '') {
            $query->groupStart()
                ->like('e.name', $search)
                ->orLike('e.venue', $search)
                ->orLike('c.name', $search)
                ->groupEnd();
        }

        return view('events/index', [
            'title'  => 'Jelajahi acara — TIKETIN',
            'events' => $query->get()->getResultArray(),
            'search' => $search,
        ]);
    }

    public function event(string $slug): string
    {
        $db = db_connect();
        $event = $db->table('events e')
            ->select('e.*, c.name AS category_name, u.name AS organizer_name')
            ->join('event_categories c', 'c.id = e.category_id')
            ->join('users u', 'u.id = e.organizer_id')
            ->where('e.slug', $slug)
            ->where('e.status', 'published')
            ->get()->getRowArray();

        if ($event === null) {
            throw PageNotFoundException::forPageNotFound();
        }

        return view('events/show', [
            'title'       => $event['name'] . ' — TIKETIN',
            'event'       => $event,
            'ticketTypes' => $db->table('ticket_categories')
                ->where('event_id', $event['id'])
                ->where('is_active', 1)
                ->orderBy('price', 'ASC')
                ->get()->getResultArray(),
        ]);
    }

    private function publishedEvents(int $limit): array
    {
        return db_connect()->table('events e')
            ->select('e.*, c.name AS category_name, inventory.starting_price, inventory.available')
            ->join('event_categories c', 'c.id = e.category_id')
            ->join('(SELECT event_id, MIN(price) AS starting_price, SUM(quota - reserved_qty - sold_qty) AS available FROM ticket_categories WHERE is_active = 1 GROUP BY event_id) inventory', 'inventory.event_id = e.id', 'left', false)
            ->where('e.status', 'published')
            ->orderBy('e.event_date', 'ASC')
            ->limit($limit)
            ->get()->getResultArray();
    }
}
