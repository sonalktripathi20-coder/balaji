<?php

namespace App\Libraries;

use chillerlan\QRCode\Common\EccLevel;
use chillerlan\QRCode\Output\QRMarkupSVG;
use chillerlan\QRCode\QRCode;
use chillerlan\QRCode\QROptions;

class QrService
{
    public function generateDataUri(string $data): string
    {
        $options = new QROptions([
            'outputType'   => QRMarkupSVG::class,
            'eccLevel'     => EccLevel::M,
            'scale'        => 6,
            'outputBase64' => true,
        ]);

        return (new QRCode($options))->render($data);
    }

    public function generateSvg(string $data): string
    {
        $options = new QROptions([
            'outputType'   => QRMarkupSVG::class,
            'eccLevel'     => EccLevel::M,
            'scale'        => 6,
            'outputBase64' => false,
        ]);

        return (new QRCode($options))->render($data);
    }
}
