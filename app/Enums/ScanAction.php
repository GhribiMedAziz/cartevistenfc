<?php

namespace App\Enums;

enum ScanAction: string
{
    case VIEW = 'view';
    case SAVE_CONTACT = 'save_contact';
    case CALL = 'call';
    case EMAIL = 'email';
    case WHATSAPP = 'whatsapp';
    case WEBSITE = 'website';
    case DIRECTIONS = 'directions';

    public function label(): string
    {
        return match ($this) {
            self::VIEW => 'Vue du profil',
            self::SAVE_CONTACT => 'Ajout aux contacts (.vcf)',
            self::CALL => 'Appel téléphonique',
            self::EMAIL => 'Envoi d\'email',
            self::WHATSAPP => 'Message WhatsApp',
            self::WEBSITE => 'Visite site web',
            self::DIRECTIONS => 'Itinéraire',
        };
    }
}
