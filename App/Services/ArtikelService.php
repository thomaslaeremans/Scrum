<?php

declare(strict_types=1);

namespace App\Services;

use App\Data\ArtikelDAO;

class ArtikelService
{
    private ArtikelDAO $artikelDao;

    public function __construct()
    {
        $this->artikelDao = new ArtikelDAO();
    }

    public function getAllArtikels(): array
    {
        return $this->artikelDao->getAll();
    }
}
