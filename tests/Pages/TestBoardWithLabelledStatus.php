<?php

namespace Mokhosh\FilamentKanban\Tests\Pages;

use Mokhosh\FilamentKanban\Tests\Enums\LabelledTaskStatus;

class TestBoardWithLabelledStatus extends TestBoard
{
    protected static string $statusEnum = LabelledTaskStatus::class;
}
