<?php

namespace Tests\Feature;

use App\Models\Task;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TaskTest extends TestCase
{
    use RefreshDatabase;

    public function test_task_can_be_created(): void
    {
        $response = $this->post(route('tasks.store'), [
            'title' => 'Write report',
            'description' => 'Weekly summary',
            'due_date' => '2026-07-10',
            'priority' => 'high',
            'category' => 'Work',
        ]);

        $response->assertRedirect('/dashboard');

        $this->assertDatabaseHas('tasks', [
            'title' => 'Write report',
            'description' => 'Weekly summary',
            'due date' => '2026-07-10 00:00:00',
            'priority' => 'high',
            'category' => 'Work',
            'state' => 'pending',
        ]);
    }

    public function test_task_state_can_be_toggled(): void
    {
        $task = Task::create([
            'title' => 'Finish draft',
            'description' => 'Initial copy',
            'due date' => '2026-07-11',
            'priority' => 'medium',
            'category' => 'Study',
            'state' => 'pending',
        ]);

        $response = $this->patch(route('tasks.toggle', $task));

        $response->assertRedirect();

        $this->assertDatabaseHas('tasks', [
            'id' => $task->id,
            'state' => 'completed',
        ]);
    }

    public function test_dashboard_groups_tasks_by_state(): void
    {
        Task::create([
            'title' => 'Pending task',
            'description' => null,
            'due date' => '2026-07-12',
            'priority' => 'low',
            'category' => 'Personal',
            'state' => 'pending',
        ]);

        Task::create([
            'title' => 'Completed task',
            'description' => null,
            'due date' => '2026-07-13',
            'priority' => 'high',
            'category' => 'Work',
            'state' => 'completed',
        ]);

        $response = $this->get(route('dashboard'));

        $response->assertOk();
        $response->assertSee('Pending task');
        $response->assertSee('Completed task');
        $response->assertSee('pending');
        $response->assertSee('completed');
    }
}