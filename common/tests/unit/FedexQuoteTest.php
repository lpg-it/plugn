<?php

namespace common\tests;

class FedexQuoteTest extends \Codeception\Test\Unit
{
    public function testFedexQuotePathDoesNotEmitDebugOutputOrHardStop(): void
    {
        $source = file_get_contents(__DIR__ . '/../../models/shipping/Fedex.php');
        $violations = [];

        foreach (token_get_all($source) as $token) {
            if (!is_array($token)) {
                continue;
            }

            [$id, $text, $line] = $token;

            if ($id === T_ECHO) {
                $violations[] = "echo on line {$line}";
            }

            if ($id === T_EXIT) {
                $violations[] = "{$text} on line {$line}";
            }

            if ($id === T_STRING && strtolower($text) === 'print_r') {
                $violations[] = "print_r on line {$line}";
            }
        }

        $this->assertSame([], $violations, 'FedEx quote code must not echo, print_r, die, or exit.');
    }

    public function testFedexQuotePathLogsTransportAndXmlFailures(): void
    {
        $source = file_get_contents(__DIR__ . '/../../models/shipping/Fedex.php');

        $this->assertStringContainsString('Yii::warning', $source);
        $this->assertStringContainsString('curl_error($curl)', $source);
        $this->assertStringContainsString('libxml_get_errors()', $source);
        $this->assertStringContainsString('RateReply', $source);
    }
}
