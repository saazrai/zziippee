<?php

declare(strict_types=1);

namespace Tests\Unit\Services;

use App\Services\PbqTextInputValidator;
use PHPUnit\Framework\TestCase;

final class PbqTextInputValidatorTest extends TestCase
{
    public function test_accepts_valid_ipv4_when_rule_is_ipv4(): void
    {
        $components = [
            [
                'id' => 'ip1',
                'type' => 'text_input',
                'input_validation' => 'ipv4',
                'label' => 'IP',
            ],
        ];
        $errors = PbqTextInputValidator::validationErrors(['ip1' => ['192.168.1.1']], $components);
        $this->assertSame([], $errors);
    }

    public function test_rejects_invalid_ipv4(): void
    {
        $components = [
            [
                'id' => 'ip1',
                'type' => 'text_input',
                'input_validation' => 'ipv4',
                'label' => 'IP Address',
            ],
        ];
        $errors = PbqTextInputValidator::validationErrors(['ip1' => ['999.1.1.1']], $components);
        $this->assertNotEmpty($errors);
        $this->assertStringContainsString('IP Address', $errors[0]);
        $this->assertStringContainsString('Invalid IPv4', $errors[0]);
    }

    public function test_skips_validation_when_answer_empty(): void
    {
        $components = [
            [
                'id' => 'ip1',
                'type' => 'text_input',
                'input_validation' => 'ipv4',
            ],
        ];
        $this->assertSame([], PbqTextInputValidator::validationErrors(['ip1' => ['']], $components));
        $this->assertSame([], PbqTextInputValidator::validationErrors([], $components));
    }

    public function test_ipv4_or_ipv6_accepts_either(): void
    {
        $components = [
            [
                'id' => 'a',
                'type' => 'text_input',
                'input_validation' => 'ipv4_or_ipv6',
            ],
        ];
        $this->assertSame([], PbqTextInputValidator::validationErrors(['a' => ['10.0.0.1']], $components));
        $this->assertSame([], PbqTextInputValidator::validationErrors(['a' => ['2001:db8::1']], $components));
    }
}
