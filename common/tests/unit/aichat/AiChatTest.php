<?php

declare(strict_types=1);

namespace tests\unit\aichat;

use Codeception\Test\Unit;
use packages\aichat\src\models\AiChatMessage;
use packages\aichat\src\models\AiChatSession;

class AiChatTest extends Unit
{
    public function testAiChatSessionValidation(): void
    {
        $session = new AiChatSession();
        $this->assertFalse( $session->validate() );
        $this->assertArrayHasKey( 'user_id', $session->errors );
    }

    public function testAiChatMessageRoleConstants(): void
    {
        $this->assertEquals( 'user', AiChatMessage::ROLE_USER );
        $this->assertEquals( 'assistant', AiChatMessage::ROLE_ASSISTANT );
        $this->assertEquals( 'system', AiChatMessage::ROLE_SYSTEM );
    }

    public function testAiChatMessageValidation(): void
    {
        $message = new AiChatMessage();
        $this->assertFalse( $message->validate() );
        $this->assertArrayHasKey( 'role', $message->errors );
        $this->assertArrayHasKey( 'content', $message->errors );
    }

    public function testAiChatMessageRoleValidation(): void
    {
        $message = new AiChatMessage();
        $message->role = 'invalid';
        $this->assertFalse( $message->validate( ['role'] ) );

        $message->role = AiChatMessage::ROLE_USER;
        $this->assertTrue( $message->validate( ['role'] ) );
    }
}
