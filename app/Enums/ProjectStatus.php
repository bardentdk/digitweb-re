<?php

namespace App\Enums;

enum ProjectStatus: string
{
    case PENDING = 'pending';
    case IN_PROGRESS = 'in_progress';
    case REVIEW = 'review';
    case COMPLETED = 'completed';
    case MAINTENANCE = 'maintenance';
    case ARCHIVED = 'archived';

    public function label(): string
    {
        return match($this) {
            self::PENDING => 'En attente',
            self::IN_PROGRESS => 'En développement',
            self::REVIEW => 'En révision',
            self::COMPLETED => 'Terminé',
            self::MAINTENANCE => 'Maintenance',
            self::ARCHIVED => 'Archivé',
        };
    }

    public function color(): string
    {
        return match($this) {
            self::PENDING => 'gray',
            self::IN_PROGRESS => 'blue',
            self::REVIEW => 'yellow',
            self::COMPLETED => 'green',
            self::MAINTENANCE => 'purple',
            self::ARCHIVED => 'red',
        };
    }
}