<?php

declare(strict_types=1);

namespace tests\unit\ai;

use Codeception\Test\Unit;
use InvalidArgumentException;
use packages\ai\src\models\Agent;
use packages\ai\src\models\ConversationMessage;
use packages\ai\src\models\Task;
use packages\ai\src\services\AiProviderFactory;

class AiTest extends Unit
{
    public function testAgentProviderConstants(): void
    {
        $this->assertEquals( 'openai', Agent::PROVIDER_OPENAI );
        $this->assertEquals( 'ollama', Agent::PROVIDER_OLLAMA );
    }

    public function testAgentStatusConstants(): void
    {
        $this->assertEquals( 'active', Agent::STATUS_ACTIVE );
        $this->assertEquals( 'inactive', Agent::STATUS_INACTIVE );
    }

    public function testAgentValidation(): void
    {
        $agent = new Agent();
        $this->assertFalse( $agent->validate() );
        $this->assertArrayHasKey( 'name', $agent->errors );
        $this->assertArrayHasKey( 'provider', $agent->errors );
        $this->assertArrayHasKey( 'model', $agent->errors );
    }

    public function testAgentProviderValidation(): void
    {
        $agent = new Agent();
        $agent->provider = 'invalid';
        $this->assertFalse( $agent->validate( ['provider'] ) );

        $agent->provider = Agent::PROVIDER_OPENAI;
        $this->assertTrue( $agent->validate( ['provider'] ) );
    }

    public function testConversationMessageRoleConstants(): void
    {
        $this->assertEquals( 'user', ConversationMessage::ROLE_USER );
        $this->assertEquals( 'assistant', ConversationMessage::ROLE_ASSISTANT );
        $this->assertEquals( 'system', ConversationMessage::ROLE_SYSTEM );
    }

    public function testTaskStatusConstants(): void
    {
        $this->assertEquals( 'pending', Task::STATUS_PENDING );
        $this->assertEquals( 'running', Task::STATUS_RUNNING );
        $this->assertEquals( 'completed', Task::STATUS_COMPLETED );
        $this->assertEquals( 'failed', Task::STATUS_FAILED );
    }

    public function testTaskValidation(): void
    {
        $task = new Task();
        $this->assertFalse( $task->validate() );
        $this->assertArrayHasKey( 'type', $task->errors );
    }

    public function testAiProviderFactoryThrowsOnUnknown(): void
    {
        $this->expectException( InvalidArgumentException::class );
        $factory = new AiProviderFactory();
        $factory->create( 'unknown-provider' );
    }

    public function testAiProviderFactoryCreatesOllama(): void
    {
        $factory = new AiProviderFactory();
        $provider = $factory->create( 'ollama', [
            'base_url' => 'http://localhost:11434',
            'model' => 'llama3',
        ] );

        $this->assertEquals( 'ollama', $provider->getName() );
    }
}
