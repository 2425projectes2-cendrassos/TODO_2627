<?php

use App\Models\Task;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Inertia\Testing\AssertableInertia as Assert;

test('pending task list shows only the users pending tasks with priorities in the existing order', function () {
    $user = User::factory()->create();
    $otherUser = User::factory()->create();

    $earlierTask = Task::create([
        'task' => 'Tasca anterior',
        'priority' => 1,
        'user_id' => $user->id,
        'created_at' => now()->subMinute(),
    ]);
    $laterTask = Task::create([
        'task' => 'Tasca posterior',
        'priority' => 5,
        'user_id' => $user->id,
        'created_at' => now(),
    ]);
    Task::create([
        'task' => 'Tasca feta',
        'done' => true,
        'user_id' => $user->id,
    ]);
    Task::create([
        'task' => 'Tasca d’un altre usuari',
        'priority' => 4,
        'user_id' => $otherUser->id,
    ]);

    $this->actingAs($user)
        ->get(route('tasks.index'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('tasks/index')
            ->has('tasks', 2)
            ->where('tasks.0.id', $earlierTask->id)
            ->where('tasks.0.priority', 1)
            ->where('tasks.1.id', $laterTask->id)
            ->where('tasks.1.priority', 5),
        );
});

test('creating a task without priority assigns the default priority', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->post(route('tasks.store'), ['task' => 'Tasca sense prioritat'])
        ->assertRedirect(route('tasks.index'));

    expect(Task::query()->where('task', 'Tasca sense prioritat')->firstOrFail()->priority)->toBe(3);
});

test('the database defaults omitted task priorities to three', function () {
    $user = User::factory()->create();

    DB::table('tasks')->insert([
        'task' => 'Tasca anterior a la prioritat',
        'done' => false,
        'user_id' => $user->id,
        'created_at' => now(),
        'updated_at' => now(),
    ]);

    expect(Task::query()->where('task', 'Tasca anterior a la prioritat')->firstOrFail()->priority)->toBe(3);
});

test('creating a task accepts boundary priorities', function (int $priority) {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->post(route('tasks.store'), [
            'task' => 'Tasca amb prioritat',
            'priority' => $priority,
        ])
        ->assertSessionHasNoErrors();

    expect(Task::query()->where('task', 'Tasca amb prioritat')->firstOrFail()->priority)->toBe($priority);
})->with([1, 5]);

test('creating a task rejects invalid priorities and keeps the submitted value in old input', function (mixed $priority) {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->from(route('tasks.index'))
        ->post(route('tasks.store'), [
            'task' => 'Tasca invàlida',
            'priority' => $priority,
        ])
        ->assertSessionHasErrors('priority')
        ->assertSessionHas('_old_input', fn (array $input) => array_key_exists('priority', $input)
            && ($priority === '' ? in_array($input['priority'], ['', null], true) : $input['priority'] === $priority));

    expect(Task::query()->where('task', 'Tasca invàlida')->exists())->toBeFalse();
})->with([0, 6, -1, 1.5, 'text', '']);

test('updating a task changes its priority', function () {
    $user = User::factory()->create();
    $task = Task::create([
        'task' => 'Tasca inicial',
        'priority' => 3,
        'user_id' => $user->id,
    ]);

    $this->actingAs($user)
        ->put(route('tasks.update', $task), [
            'task' => 'Tasca editada',
            'priority' => 5,
        ])
        ->assertRedirect(route('tasks.index'));

    expect($task->fresh()->task)->toBe('Tasca editada')
        ->and($task->fresh()->priority)->toBe(5);
});

test('updating a task rejects an invalid priority without changing the saved value', function (mixed $priority) {
    $user = User::factory()->create();
    $task = Task::create([
        'task' => 'Tasca inicial',
        'priority' => 2,
        'user_id' => $user->id,
    ]);

    $this->actingAs($user)
        ->from(route('tasks.index'))
        ->put(route('tasks.update', $task), [
            'task' => 'Tasca editada',
            'priority' => $priority,
        ])
        ->assertSessionHasErrors('priority')
        ->assertSessionHas('_old_input', fn (array $input) => array_key_exists('priority', $input)
            && ($priority === '' ? in_array($input['priority'], ['', null], true) : $input['priority'] === $priority));

    expect($task->fresh()->task)->toBe('Tasca inicial')
        ->and($task->fresh()->priority)->toBe(2);
})->with([0, 6, -1, 1.5, 'text', '']);

test('a user cannot change another users task priority', function () {
    $owner = User::factory()->create();
    $otherUser = User::factory()->create();
    $task = Task::create([
        'task' => 'Tasques aliena',
        'priority' => 3,
        'user_id' => $owner->id,
    ]);

    $this->actingAs($otherUser)
        ->put(route('tasks.update', $task), [
            'task' => 'Canvi no permès',
            'priority' => 5,
        ])
        ->assertForbidden();

    expect($task->fresh()->task)->toBe('Tasques aliena')
        ->and($task->fresh()->priority)->toBe(3);
});
