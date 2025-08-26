<?php
use PHPUnit\Framework\TestCase;

    /**
     * @covers SaveEventCommand
     */

class SaveEventCommandTest extends TestCase
{
    /**
     * @dataProvider isNeedHelpDataProvider
     */
    public function testIsNeedHelp(array $options, bool $isNeedHelp)
    {
        $saveEventCommand = new \App\Commands\SaveEventCommand(
            new \App\Application(dirname(__DIR__))
        );
        $result = $saveEventCommand->isNeedHelp($options);
        self::assertEquals($result, $isNeedHelp);
    }

    public function isNeedHelpDataProvider()
    {
        return [
            [
                [
                    'name' => "some-name",
                    'text' => "some-text",
                    'receiver' => "some-receiver",
                    'cron' => "some-cron",
                    // 'help',
                    // 'h'
                ],
                false
            ]
        ];
    }
}