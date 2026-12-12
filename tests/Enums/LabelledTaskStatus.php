<?php

namespace Mokhosh\FilamentKanban\Tests\Enums;

use Filament\Support\Contracts\HasLabel;

enum LabelledTaskStatus: string implements HasLabel
{
    case Todo = 'Todo';
    case Doing = 'Doing';
    case Done = 'Done';

    public function getLabel(): ?string
    {
        return match ($this) {
            self::Todo => 'To do',
            self::Doing => 'In progress',
            self::Done => 'Completed',
        };
    }
}
