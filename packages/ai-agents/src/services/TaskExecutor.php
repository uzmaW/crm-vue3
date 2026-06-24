<?php

declare(strict_types=1);

namespace packages\ai\src\services;

use Exception;
use packages\ai\src\models\Task;

class TaskExecutor
{
    public function __construct(
        private readonly AiProviderFactory $providerFactory
    ) {}

    /**
     * Execute an AI task.
     */
    public function execute( Task $Task ): Task
    {
        $Task->status = Task::STATUS_RUNNING;
        $Task->save();

        try
        {
            $agent = $Task->agent;
            $provider = $this->providerFactory->create( $agent->provider, [
                'model' => $agent->model,
            ] );

            $input = $Task->input;
            $prompt = $input['prompt'] ?? $input['message'] ?? json_encode( $input );

            // Add system prompt if available
            $messages = [];
            if ( $agent->system_prompt )
            {
                $messages[] = ['role' => 'system', 'content' => $agent->system_prompt];
            }
            $messages[] = ['role' => 'user', 'content' => $prompt];

            $response = $provider->chat( $messages );

            $Task->output = [
                'content' => $response['content'],
                'usage' => $response['usage'] ?? [],
            ];
            $Task->status = Task::STATUS_COMPLETED;
        } catch ( Exception $e )
        {
            $Task->output = ['error' => $e->getMessage()];
            $Task->status = Task::STATUS_FAILED;
        }

        $Task->save();
        return $Task;
    }

    /**
     * Execute a task from scratch.
     */
    public function run( int $tenantId, int $agentId, string $type, array $input ): Task
    {
        $task = new Task();
        $task->tenant_id = $tenantId;
        $task->agent_id = $agentId;
        $task->type = $type;
        $task->input = $input;
        $task->save();

        return $this->execute( $task );
    }
}
