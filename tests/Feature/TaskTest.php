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

    public function test_task_can_be_updated(): void
    {
        $task = Task::create([
            'title' => 'Old title',
            'description' => 'Old description',
            'due date' => '2026-07-14',
            'priority' => 'low',
            'category' => 'Personal',
            'state' => 'pending',
        ]);

        $response = $this->put(route('tasks.update', $task), [
            'title' => 'Updated title',
            'description' => 'Updated description',
            'due_date' => '2026-07-15',
            'priority' => 'high',
            'category' => 'Work',
        ]);

        $response->assertRedirect('/dashboard');

        $this->assertDatabaseHas('tasks', [
            'id' => $task->id,
            'title' => 'Updated title',
            'description' => 'Updated description',
            'due date' => '2026-07-15 00:00:00',
            'priority' => 'high',
            'category' => 'Work',
            'state' => 'pending',
        ]);
    }

    public function test_task_can_be_deleted(): void
    {
        $task = Task::create([
            'title' => 'Delete me',
            'description' => 'Remove this task',
            'due date' => '2026-07-16',
            'priority' => 'medium',
            'category' => 'Study',
            'state' => 'pending',
        ]);

        $response = $this->delete(route('tasks.destroy', $task));

        $response->assertRedirect('/dashboard');

        $this->assertDatabaseMissing('tasks', [
            'id' => $task->id,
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

    public function test_dashboard_defaults_to_priority_sort(): void
    {
        $this->seedPendingTasks([
            ['title' => 'Low priority', 'priority' => 'low'],
            ['title' => 'Medium priority', 'priority' => 'medium'],
            ['title' => 'High priority', 'priority' => 'high'],
        ]);

        $response = $this->get(route('dashboard'));

        $response->assertOk();
        $response->assertSeeInOrder(['High priority', 'Medium priority', 'Low priority']);
    }

    public function test_dashboard_can_sort_by_due_date(): void
    {
        $this->seedPendingTasks([
            ['title' => 'Due date 3', 'priority' => 'low', 'due date' => '2026-07-13'],
            ['title' => 'Due date 1', 'priority' => 'low', 'due date' => '2026-07-11'],
            ['title' => 'Due date 2', 'priority' => 'low', 'due date' => '2026-07-12'],
        ]);

        $response = $this->get(route('dashboard', ['sort' => 'due_date']));

        $response->assertOk();
        $response->assertSeeInOrder(['Due date 1', 'Due date 2', 'Due date 3']);
    }

    public function test_dashboard_can_sort_by_title_ascending(): void
    {
        $this->seedPendingTasks([
            ['title' => 'Zulu', 'priority' => 'low'],
            ['title' => 'Alpha', 'priority' => 'low'],
            ['title' => 'Mike', 'priority' => 'low'],
        ]);

        $response = $this->get(route('dashboard', ['sort' => 'title_asc']));

        $response->assertOk();
        $response->assertSeeInOrder(['Alpha', 'Mike', 'Zulu']);
    }

    public function test_dashboard_can_sort_by_title_descending(): void
    {
        $this->seedPendingTasks([
            ['title' => 'Alpha', 'priority' => 'low'],
            ['title' => 'Mike', 'priority' => 'low'],
            ['title' => 'Zulu', 'priority' => 'low'],
        ]);

        $response = $this->get(route('dashboard', ['sort' => 'title_desc']));

        $response->assertOk();
        $response->assertSeeInOrder(['Zulu', 'Mike', 'Alpha']);
    }

    public function test_dashboard_can_sort_by_newest_first(): void
    {
        Task::query()->insert([
            [
                'title' => 'Oldest task',
                'description' => null,
                'due date' => '2026-07-11',
                'priority' => 'low',
                'category' => 'Work',
                'state' => 'pending',
                'created_at' => '2026-07-01 08:00:00',
                'updated_at' => '2026-07-01 08:00:00',
            ],
            [
                'title' => 'Newest task',
                'description' => null,
                'due date' => '2026-07-12',
                'priority' => 'low',
                'category' => 'Work',
                'state' => 'pending',
                'created_at' => '2026-07-03 08:00:00',
                'updated_at' => '2026-07-03 08:00:00',
            ],
            [
                'title' => 'Middle task',
                'description' => null,
                'due date' => '2026-07-13',
                'priority' => 'low',
                'category' => 'Work',
                'state' => 'pending',
                'created_at' => '2026-07-02 08:00:00',
                'updated_at' => '2026-07-02 08:00:00',
            ],
        ]);

        $response = $this->get(route('dashboard', ['sort' => 'newest_first']));

        $response->assertOk();
        $response->assertSeeInOrder(['Newest task', 'Middle task', 'Oldest task']);
    }

    public function test_dashboard_can_sort_by_oldest_first(): void
    {
        Task::query()->insert([
            [
                'title' => 'Oldest task',
                'description' => null,
                'due date' => '2026-07-11',
                'priority' => 'low',
                'category' => 'Work',
                'state' => 'pending',
                'created_at' => '2026-07-01 08:00:00',
                'updated_at' => '2026-07-01 08:00:00',
            ],
            [
                'title' => 'Newest task',
                'description' => null,
                'due date' => '2026-07-12',
                'priority' => 'low',
                'category' => 'Work',
                'state' => 'pending',
                'created_at' => '2026-07-03 08:00:00',
                'updated_at' => '2026-07-03 08:00:00',
            ],
            [
                'title' => 'Middle task',
                'description' => null,
                'due date' => '2026-07-13',
                'priority' => 'low',
                'category' => 'Work',
                'state' => 'pending',
                'created_at' => '2026-07-02 08:00:00',
                'updated_at' => '2026-07-02 08:00:00',
            ],
        ]);

        $response = $this->get(route('dashboard', ['sort' => 'oldest_first']));

        $response->assertOk();
        $response->assertSeeInOrder(['Oldest task', 'Middle task', 'Newest task']);
    }

    private function seedPendingTasks(array $tasks): void
    {
        foreach ($tasks as $index => $task) {
            Task::query()->insert([
                'title' => $task['title'],
                'description' => null,
                'due date' => $task['due date'] ?? sprintf('2026-07-%02d', 10 + $index),
                'priority' => $task['priority'],
                'category' => 'Work',
                'state' => 'pending',
                'created_at' => sprintf('2026-07-%02d 08:00:00', 1 + $index),
                'updated_at' => sprintf('2026-07-%02d 08:00:00', 1 + $index),
            ]);
        }
    }
}