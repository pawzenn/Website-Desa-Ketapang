<?php

namespace App\Services;

class PortalDataService
{
    private function readJson(string $filename): array
    {
        $path = storage_path("app/data/{$filename}");

        if (!file_exists($path)) {
            return [];
        }

        $raw = file_get_contents($path);
        $data = json_decode($raw, true);

        return is_array($data) ? $data : [];
    }

    public function wisata(): array   { return $this->readJson('wisata.json'); }
    public function homestay(): array { return $this->readJson('homestay.json'); }
    public function umkm(): array     { return $this->readJson('umkm.json'); }
    public function bencana(): array  { return $this->readJson('bencana.json'); }

    public function findBySlug(array $items, string $slug): ?array
    {
        foreach ($items as $it) {
            if (($it['slug'] ?? null) === $slug) return $it;
        }
        return null;
    }
}
