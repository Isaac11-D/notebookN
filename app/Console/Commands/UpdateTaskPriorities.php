<?php
// console / commands / UpdateTaskPriorities.php
namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Task;
use Carbon\Carbon;

class UpdateTaskPriorities extends Command
{
    protected $signature = 'tasks:update-priorities';
    protected $description = 'Actualiza las prioridades de las tareas según la fecha de vencimiento y el estado.';

    public function handle()
    {
        $tasks = Task::where('status', '!=', 'completed')->get();
        $now = Carbon::now();

        foreach ($tasks as $task) {
            $dueAt = Carbon::parse($task->due_at);
            $oldPriority = $task->priority;

            if ($now->greaterThan($dueAt)) {
                $task->priority = 'delayed'; // Tardío
                $task->status = 'delayed';
            } 
            elseif ($now->isToday() && $now->lessThanOrEqualTo($dueAt)) {
                $task->priority = 'urgent'; // Urgente
                $task->status = 'pending';
            } 
            elseif ($now->isTomorrow() && $now->lessThanOrEqualTo($dueAt)) {
                $task->priority = 'important'; // Importante
                $task->status = 'pending';
            } 
            else {
                $task->priority = 'normal'; // Normal
                $task->status = 'pending';
            }

            if ($task->isDirty()) {
                $task->save();
                $this->info("Tarea {$task->id} actualizada: {$oldPriority} → {$task->priority}");
            }
        }
    }
}
