<?php

namespace Tests\Browser\Tools;

use Laravel\Dusk\Browser;
use Tests\DuskTestCase;

class BcryptToolTest extends DuskTestCase
{
    // ── Group 1: Page / UI rendering ─────────────────────────────────

    public function test_d_d3_1_page_loads_at_bcrypt_url(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/bcrypt')
                ->assertPathIs('/tools/bcrypt');
        });
    }

    public function test_d_d3_2_heading_bcrypt_tools_visible(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/bcrypt')
                ->waitForText('BCrypt Tools', 15)
                ->assertSee('BCrypt Tools');
        });
    }

    public function test_d_d3_3_generate_hash_section_heading_visible(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/bcrypt')
                ->waitForText('Generate Hash', 15)
                ->assertSee('Generate Hash');
        });
    }

    public function test_d_d3_4_verify_hash_section_heading_visible(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/bcrypt')
                ->waitForText('Verify Hash', 15)
                ->assertSee('Verify Hash');
        });
    }

    public function test_d_d3_5_password_input_has_correct_placeholder(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/bcrypt')
                ->waitForText('BCrypt Tools', 15)
                ->assertPresent('input[placeholder="Enter password to hash"]');
        });
    }

    public function test_d_d3_6_verify_hash_input_has_placeholder(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/bcrypt')
                ->waitForText('BCrypt Tools', 15)
                ->assertPresent('input[placeholder="$2y$12$..."]');
        });
    }

    public function test_d_d3_7_verify_password_input_has_placeholder(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/bcrypt')
                ->waitForText('BCrypt Tools', 15)
                ->assertPresent('input[placeholder="Enter password to verify"]');
        });
    }

    public function test_d_d3_8_cost_factor_label_shows_current_value(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/bcrypt')
                ->waitForText('Cost Factor:', 15)
                ->assertSee('Cost Factor:');
        });
    }

    // ── Group 2: Cost factor controls ────────────────────────────────

    public function test_d_d3_9_default_cost_factor_is_12(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/bcrypt')
                ->waitForText('Cost Factor: 12', 15)
                ->assertSee('Cost Factor: 12');
        });
    }

    public function test_d_d3_10_cost_description_for_12_shows_high_security(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/bcrypt')
                ->waitForText('High security', 15)
                ->assertSee('High security');
        });
    }

    public function test_d_d3_11_decrement_button_decreases_cost_by_one(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/bcrypt')
                ->waitForText('Cost Factor: 12', 15);

            $this->clickButtonByText($browser, '-');
            $browser->waitForText('Cost Factor: 11', 10)
                ->assertSee('Cost Factor: 11');
        });
    }

    public function test_d_d3_12_increment_button_increases_cost_by_one(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/bcrypt')
                ->waitForText('Cost Factor: 12', 15);

            $this->clickButtonByText($browser, '+');
            $browser->waitForText('Cost Factor: 13', 10)
                ->assertSee('Cost Factor: 13');
        });
    }

    public function test_d_d3_13_cost_cannot_go_below_minimum_4(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/bcrypt')
                ->waitForText('Cost Factor: 12', 15);

            for ($i = 0; $i < 10; $i++) {
                $this->clickButtonByText($browser, '-');
            }

            $browser->waitForText('Cost Factor: 4', 10)
                ->assertSee('Cost Factor: 4');
        });
    }

    public function test_d_d3_14_cost_cannot_exceed_maximum_15(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/bcrypt')
                ->waitForText('Cost Factor: 12', 15);

            for ($i = 0; $i < 5; $i++) {
                $this->clickButtonByText($browser, '+');
            }

            $browser->waitForText('Cost Factor: 15', 10)
                ->assertSee('Cost Factor: 15');
        });
    }

    public function test_d_d3_15_cost_4_shows_extremely_fast_description(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/bcrypt')
                ->waitForText('Cost Factor: 12', 15);

            for ($i = 0; $i < 9; $i++) {
                $this->clickButtonByText($browser, '-');
            }

            $browser->waitForText('Extremely fast', 10)
                ->assertSee('Extremely fast');
        });
    }

    // ── Group 3: Generate hash – input & button states ────────────────

    public function test_d_d3_16_generate_button_disabled_when_password_empty(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/bcrypt')
                ->waitForText('BCrypt Tools', 15);

            $disabled = $browser->script("
                const btn = Array.from(document.querySelectorAll('button'))
                    .find(b => b.textContent.trim() === 'Generate Hash');
                return btn ? btn.disabled : null;
            ")[0];

            $this->assertTrue((bool) $disabled, 'Generate Hash button should be disabled when password is empty.');
        });
    }

    public function test_d_d3_17_generate_button_enabled_when_password_entered(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/bcrypt')
                ->waitForText('BCrypt Tools', 15);

            $this->setInputByPlaceholder($browser, 'Enter password to hash', 'TestPassword');

            $disabled = $browser->script("
                const btn = Array.from(document.querySelectorAll('button'))
                    .find(b => b.textContent.trim() === 'Generate Hash');
                return btn ? btn.disabled : true;
            ")[0];

            $this->assertFalse((bool) $disabled, 'Generate Hash button should be enabled with a password.');
        });
    }

    public function test_d_d3_18_password_field_accepts_alphanumeric(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/bcrypt')
                ->waitForText('BCrypt Tools', 15);

            $this->setInputByPlaceholder($browser, 'Enter password to hash', 'TestPass123');

            $val = $browser->script("
                return document.querySelector('input[placeholder=\"Enter password to hash\"]')?.value;
            ")[0];

            $this->assertEquals('TestPass123', $val);
        });
    }

    public function test_d_d3_19_password_field_accepts_special_characters(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/bcrypt')
                ->waitForText('BCrypt Tools', 15);

            $this->setInputByPlaceholder($browser, 'Enter password to hash', 'P@ss!#$%');

            $val = $browser->script("
                return document.querySelector('input[placeholder=\"Enter password to hash\"]')?.value;
            ")[0];

            $this->assertEquals('P@ss!#$%', $val);
        });
    }

    // ── Group 4: Generate hash – API result ───────────────────────────

    public function test_d_d3_20_generated_hash_label_appears_after_generation(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/bcrypt')
                ->waitForText('BCrypt Tools', 15);

            $this->setInputByPlaceholder($browser, 'Enter password to hash', 'DuskTestPass');
            $this->clickButtonByText($browser, 'Generate Hash');
            $browser->waitForText('Generated Hash', 20);

            $this->assertTrue(true);
        });
    }

    public function test_d_d3_21_generated_hash_starts_with_dollar_2y(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/bcrypt')
                ->waitForText('BCrypt Tools', 15);

            $this->setInputByPlaceholder($browser, 'Enter password to hash', 'DuskHash21');
            $this->clickButtonByText($browser, 'Generate Hash');
            $browser->waitForText('Generated Hash', 20);

            $hash = $browser->script("
                return document.querySelector('input[readonly][value^=\"\$2\"]')?.value ?? '';
            ")[0];

            $this->assertStringStartsWith('$2', (string) $hash);
        });
    }

    public function test_d_d3_22_generated_hash_has_correct_bcrypt_format(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/bcrypt')
                ->waitForText('BCrypt Tools', 15);

            $this->setInputByPlaceholder($browser, 'Enter password to hash', 'FormatCheck22');
            $this->clickButtonByText($browser, 'Generate Hash');
            $browser->waitForText('Generated Hash', 20);

            $hash = $browser->script("
                return document.querySelector('input[readonly][value^=\"\$2\"]')?.value ?? '';
            ")[0];

            $this->assertMatchesRegularExpression('/^\$2[aby]\$\d{2}\$.{53}$/', (string) $hash);
        });
    }

    public function test_d_d3_23_generated_hash_contains_cost_factor_in_output(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/bcrypt')
                ->waitForText('BCrypt Tools', 15);

            $this->setInputByPlaceholder($browser, 'Enter password to hash', 'CostCheck23');
            $this->clickButtonByText($browser, 'Generate Hash');
            $browser->waitForText('Generated Hash', 20);

            $hash = $browser->script("
                return document.querySelector('input[readonly][value^=\"\$2\"]')?.value ?? '';
            ")[0];

            $this->assertStringContainsString('$12$', (string) $hash);
        });
    }

    public function test_d_d3_24_copy_button_appears_after_hash_generated(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/bcrypt')
                ->waitForText('BCrypt Tools', 15);

            $this->setInputByPlaceholder($browser, 'Enter password to hash', 'CopyCheck24');
            $this->clickButtonByText($browser, 'Generate Hash');
            $browser->waitForText('Generated Hash', 20);

            $copyBtn = $browser->script("
                return Array.from(document.querySelectorAll('button'))
                    .some(b => b.textContent.trim() === 'Copy');
            ")[0];

            $this->assertTrue((bool) $copyBtn);
        });
    }

    // ── Group 5: Hash anatomy ─────────────────────────────────────────

    public function test_d_d3_25_hash_anatomy_section_appears_after_generation(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/bcrypt')
                ->waitForText('BCrypt Tools', 15);

            $this->setInputByPlaceholder($browser, 'Enter password to hash', 'Anatomy25');
            $this->clickButtonByText($browser, 'Generate Hash');
            $browser->waitForText('Hash Anatomy', 20);

            $this->assertTrue(true);
        });
    }

    public function test_d_d3_26_hash_anatomy_shows_version_identifier_section(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/bcrypt')
                ->waitForText('BCrypt Tools', 15);

            $this->setInputByPlaceholder($browser, 'Enter password to hash', 'Version26');
            $this->clickButtonByText($browser, 'Generate Hash');
            $browser->waitForText('Hash Anatomy', 20)
                ->waitForText('VERSION IDENTIFIER', 5)
                ->assertSee('VERSION IDENTIFIER');
        });
    }

    public function test_d_d3_27_hash_anatomy_shows_cost_factor_section(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/bcrypt')
                ->waitForText('BCrypt Tools', 15);

            $this->setInputByPlaceholder($browser, 'Enter password to hash', 'CostAnatomy27');
            $this->clickButtonByText($browser, 'Generate Hash');
            $browser->waitForText('Hash Anatomy', 20)
                ->waitForText('COST FACTOR', 5)
                ->assertSee('COST FACTOR');
        });
    }

    public function test_d_d3_28_hash_anatomy_shows_salt_section(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/bcrypt')
                ->waitForText('BCrypt Tools', 15);

            $this->setInputByPlaceholder($browser, 'Enter password to hash', 'SaltAnatomy28');
            $this->clickButtonByText($browser, 'Generate Hash');
            $browser->waitForText('Hash Anatomy', 20)
                ->waitForText('SALT', 5)
                ->assertSee('SALT');
        });
    }

    public function test_d_d3_29_hash_anatomy_shows_hash_section(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/bcrypt')
                ->waitForText('BCrypt Tools', 15);

            $this->setInputByPlaceholder($browser, 'Enter password to hash', 'HashSection29');
            $this->clickButtonByText($browser, 'Generate Hash');
            $browser->waitForText('Hash Anatomy', 20)
                ->assertSee('Hash');
        });
    }

    // ── Group 6: Verify hash ──────────────────────────────────────────

    public function test_d_d3_30_verify_button_disabled_when_inputs_empty(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/bcrypt')
                ->waitForText('BCrypt Tools', 15);

            $disabled = $browser->script("
                const btn = Array.from(document.querySelectorAll('button'))
                    .find(b => b.textContent.trim() === 'Verify Hash');
                return btn ? btn.disabled : null;
            ")[0];

            $this->assertTrue((bool) $disabled);
        });
    }

    public function test_d_d3_31_verify_correct_password_shows_check_match(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/bcrypt')
                ->waitForText('BCrypt Tools', 15);

            $this->setInputByPlaceholder($browser, 'Enter password to hash', 'VerifyPass31');
            $this->clickButtonByText($browser, 'Generate Hash');
            $browser->waitForText('Generated Hash', 20);

            $hash = $browser->script("
                return document.querySelector('input[readonly][value^=\"\$2\"]')?.value ?? '';
            ")[0];

            $this->setInputByPlaceholder($browser, '$2y$12$...', (string) $hash);
            $this->setInputByPlaceholder($browser, 'Enter password to verify', 'VerifyPass31');
            $this->clickButtonByText($browser, 'Verify Hash');
            $browser->waitForText('✓ Match', 20);

            $this->assertTrue(true);
        });
    }

    public function test_d_d3_32_full_generate_and_verify_roundtrip(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/bcrypt')
                ->assertPathIs('/tools/bcrypt')
                ->waitForText('BCrypt Tools', 15)
                ->assertSee('BCrypt Tools');

            $password = 'RoundtripDusk'.uniqid('', true);

            $this->setInputByPlaceholder($browser, 'Enter password to hash', $password);
            $this->clickButtonByText($browser, 'Generate Hash');
            $browser->waitForText('Generated Hash', 20);

            $hash = $browser->script("
                return document.querySelector('input[readonly][value^=\"\$2\"]')?.value ?? '';
            ")[0];

            $this->assertNotEmpty($hash);

            $this->setInputByPlaceholder($browser, '$2y$12$...', (string) $hash);
            $this->setInputByPlaceholder($browser, 'Enter password to verify', $password);
            $this->clickButtonByText($browser, 'Verify Hash');
            $browser->waitForText('✓ Match', 20);

            $wrongPass = 'WrongPassword999';
            $this->setInputByPlaceholder($browser, 'Enter password to verify', $wrongPass);
            $this->clickButtonByText($browser, 'Verify Hash');
            $browser->waitForText('✗ No Match', 20);

            $this->assertTrue(true);
        });
    }

    // ── Helpers ───────────────────────────────────────────────────────

    private function setInputByPlaceholder(Browser $browser, string $placeholder, string $value): void
    {
        $browser->script("
            const el = Array.from(document.querySelectorAll('input, textarea'))
                .find(e => (e.getAttribute('placeholder') || '').includes(".json_encode($placeholder)."));
            if (!el) throw new Error('Input not found: ' + ".json_encode($placeholder).');
            el.value = '.json_encode($value).";
            el.dispatchEvent(new Event('input', { bubbles: true }));
            el.dispatchEvent(new Event('change', { bubbles: true }));
        ");
    }

    private function clickButtonByText(Browser $browser, string $text): void
    {
        $browser->script("
            const btn = Array.from(document.querySelectorAll('button'))
                .find(b => b.textContent.trim().includes(".json_encode($text)."));
            if (!btn) throw new Error('Button not found: ' + ".json_encode($text).");
            btn.scrollIntoView({ block: 'center' });
            btn.click();
        ");
    }
}
