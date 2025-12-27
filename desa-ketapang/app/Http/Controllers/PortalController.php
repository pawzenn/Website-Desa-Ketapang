<?php

namespace App\Http\Controllers;

use App\Services\PortalDataService;

class PortalController extends Controller
{
    public function __construct(private PortalDataService $data) {}

    public function home()
    {
        $wisata   = array_slice($this->data->wisata(), 0, 6);
        $homestay = array_slice($this->data->homestay(), 0, 6);
        $umkm     = array_slice($this->data->umkm(), 0, 6);
        $bencana  = array_slice($this->data->bencana(), 0, 1);

        return view('pages.home', compact('wisata', 'homestay', 'umkm', 'bencana'));
    }

    // Listing
    public function listWisata()
    {
        return view('pages.listing', [
            'title' => 'Wisata',
            'items' => $this->data->wisata(),
            'showRouteName' => 'wisata.show',
        ]);
    }

    public function listHomestay()
    {
        return view('pages.listing', [
            'title' => 'Homestay',
            'items' => $this->data->homestay(),
            'showRouteName' => 'homestay.show',
        ]);
    }

    public function listUmkm()
    {
        return view('pages.listing', [
            'title' => 'UMKM',
            'items' => $this->data->umkm(),
            'showRouteName' => 'umkm.show',
        ]);
    }

    public function listBencana()
    {
        return view('pages.listing', [
            'title' => 'Bencana',
            'items' => $this->data->bencana(),
            'showRouteName' => 'bencana.show',
        ]);
    }

    // Detail
    private function detail(string $category, string $backRouteName, array $items, string $slug)
    {
        $item = $this->data->findBySlug($items, $slug);
        abort_if(!$item, 404);

        // build google maps directions url (origin = lokasi user)
        $lat = $item['lat'] ?? null;
        $lng = $item['lng'] ?? null;
        $gmaps = ($lat !== null && $lng !== null)
            ? "https://www.google.com/maps/dir/?api=1&destination={$lat},{$lng}"
            : null;

        return view('pages.detail', [
            'category' => $category,
            'backRouteName' => $backRouteName,
            'item' => $item,
            'gmaps' => $gmaps,
        ]);
    }

    public function detailWisata(string $slug)
    {
        return $this->detail('Wisata', 'wisata.index', $this->data->wisata(), $slug);
    }

    public function detailHomestay(string $slug)
    {
        return $this->detail('Homestay', 'homestay.index', $this->data->homestay(), $slug);
    }

    public function detailUmkm(string $slug)
    {
        return $this->detail('UMKM', 'umkm.index', $this->data->umkm(), $slug);
    }

    public function detailBencana(string $slug)
    {
        return $this->detail('Bencana', 'bencana.index', $this->data->bencana(), $slug);
    }
}
