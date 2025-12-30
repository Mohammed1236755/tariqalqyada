<?php

namespace App\Services;

use Milon\Barcode\DNS2D;

class QR
{
    /**
     * Generate QR code as html.
     *
     * @param  string  $data
     * @return string
     */
    public static function generate($data)
    {
        return (new DNS2D)->getBarcodePNG($data, 'QRCODE', 40, 40);
    }
}
