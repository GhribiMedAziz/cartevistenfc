<?php

namespace App\Enums;

enum ScanSource: string
{
    case NFC = 'nfc';
    case QR = 'qr';
    case LINK = 'link';

    public function label(): string
    {
        return match ($this) {
            self::NFC => 'NFC',
            self::QR => 'QR Code',
            self::LINK => 'Lien direct',
        };
    }
}
