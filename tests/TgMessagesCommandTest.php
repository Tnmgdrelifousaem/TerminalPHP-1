<?php

namespace Tests\Commands;

use App\Application;
use App\Commands\TgMessagesCommand;
use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\MockObject\MockObject;

/**
 * @covers \App\Commands\TgMessagesCommand
 */
class TgMessagesCommandTest extends TestCase
{
    private TgMessagesCommand $command;
    private MockObject $appMock;

    protected function setUp(): void
    {
        parent::setUp();
        
        $this->appMock = $this->createMock(Application::class);
        $this->command = new TgMessagesCommand($this->appMock);
    }

    /**
     * @covers \App\Commands\TgMessagesCommand::run
     */
    public function testRunOutputsValidJson(): void
    {
        $testToken = 'test-telegram-token';
        
        $this->appMock->expects($this->once())
            ->method('env')
            ->with('TELEGRAM_TOKEN')
            ->willReturn($testToken);
        
        ob_start();
        $this->command->run();
        $output = ob_get_clean();
        
        $this->assertJson($output);
        
        $decoded = json_decode($output, true);
        $this->assertNotNull($decoded, 'JSON should decode without errors');
        $this->assertIsArray($decoded);
    }

    /**
     * @covers \App\Commands\TgMessagesCommand::run
     */
    public function testRunCallsEnvWithCorrectParameter(): void
    {
        $testToken = 'test-token-123';
        
        $this->appMock->expects($this->once())
            ->method('env')
            ->with('TELEGRAM_TOKEN')
            ->willReturn($testToken);
        
        ob_start();
        $this->command->run();
        ob_end_clean();
        
        // Если дошли сюда без исключений - тест пройден
        $this->assertTrue(true);
    }

    /**
     * @covers \App\Commands\TgMessagesCommand::run
     */
    public function testRunWithEmptyToken(): void
    {
        $this->appMock->expects($this->once())
            ->method('env')
            ->with('TELEGRAM_TOKEN')
            ->willReturn(null);
        
        ob_start();
        $this->command->run();
        $output = ob_get_clean();
        
        $this->assertJson($output);
        
        $decoded = json_decode($output, true);
        $this->assertArrayHasKey('error', $decoded);
        $this->assertEquals('TELEGRAM_TOKEN not set', $decoded['error']);
    }
}