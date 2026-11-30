<?php

use App\Models\Note;

it('detects an overdue deadline', function () {
    expect((new Note(['deadline' => now()->subDays(2)]))->isOverdue())->toBeTrue()
        ->and((new Note(['deadline' => now()]))->isOverdue())->toBeFalse()
        ->and((new Note(['deadline' => null]))->isOverdue())->toBeFalse();
});

it('translates priority labels', function () {
    expect((new Note(['priority' => 'high']))->priorityLabel())->toBe('Високий');
});
