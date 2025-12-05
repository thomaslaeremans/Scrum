<?php
// App/Entities/Bestellijn.php
declare(strict_types=1);

namespace App\Entities;

class Bestellijn
{
    public int $bestellijnId;
    public int $bestelId;
    public int $artikelId;
    public int $aantalBesteld;
    public int $aantalGeannuleerd = 0;

    public function __construct(array $data)
    {
        foreach ($data as $key => $value) {
            $prop = lcfirst($key);
            if (property_exists($this, $prop)) {
                $this->$prop = $value ?? 0;
            }
        }
    }
}
