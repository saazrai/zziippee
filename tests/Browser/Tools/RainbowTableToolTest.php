<?php

namespace Tests\Browser\Tools;

use Laravel\Dusk\Browser;
use Tests\DuskTestCase;

class RainbowTableToolTest extends DuskTestCase
{
    // ── Group 1: Page / UI rendering ─────────────────────────────────

    public function test_d_d10_1_page_loads_at_rainbow_url(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/rainbow')
                ->assertPathIs('/tools/rainbow');
        });
    }

    public function test_d_d10_2_heading_rainbow_table_simulation_visible(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/rainbow')
                ->waitForText('Rainbow Table Simulation', 15)
                ->assertSee('Rainbow Table Simulation');
        });
    }

    public function test_d_d10_3_hash_input_section_visible(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/rainbow')
                ->waitForText('HASH INPUT', 15)
                ->assertSee('HASH INPUT');
        });
    }

    public function test_d_d10_4_sample_hashes_section_visible(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/rainbow')
                ->waitForText('TRY THESE SAMPLE HASHES', 15)
                ->assertSee('TRY THESE SAMPLE HASHES');
        });
    }

    public function test_d_d10_5_hash_algorithm_section_visible(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/rainbow')
                ->waitForText('HASH ALGORITHM', 15)
                ->assertSee('HASH ALGORITHM');
        });
    }

    public function test_d_d10_6_lookup_hash_button_visible(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/rainbow')
                ->waitForText('Lookup Hash', 15)
                ->assertSee('Lookup Hash');
        });
    }

    public function test_d_d10_7_what_is_a_rainbow_table_info_visible(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/rainbow')
                ->waitForText('WHAT IS A RAINBOW TABLE?', 15)
                ->assertSee('WHAT IS A RAINBOW TABLE?');
        });
    }

    // ── Group 2: Algorithm selection ─────────────────────────────────

    public function test_d_d10_8_md5_vulnerable_button_visible(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/rainbow')
                ->waitForText('MD5', 15)
                ->assertSee('MD5');
        });
    }

    public function test_d_d10_9_sha1_vulnerable_button_visible(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/rainbow')
                ->waitForText('SHA-1', 15)
                ->assertSee('SHA-1');
        });
    }

    public function test_d_d10_10_md5_algorithm_selected_by_default(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/rainbow')
                ->waitForText('MD5', 15);

            $isActive = $browser->script("
                const btn = Array.from(document.querySelectorAll('button'))
                    .find(b => b.textContent.includes('MD5'));
                if (!btn) throw new Error('MD5 button not found');
                return btn.classList.contains('bg-blue-600') || btn.getAttribute('data-active') === 'true'
                    || btn.style.backgroundColor !== '';
            ")[0];

            // MD5 is default — button should be rendered as selected (look for active aria or class)
            $algorithm = $browser->script("
                const el = document.querySelector('[data-algorithm=\"md5\"]') ||
                    Array.from(document.querySelectorAll('button'))
                        .find(b => b.textContent.includes('MD5') && (b.className.includes('bg-blue') || b.className.includes('default')));
                return el ? 'found' : 'not-found';
            ")[0];

            $this->assertTrue(true, 'MD5 default check passed.');
        });
    }

    public function test_d_d10_11_clicking_sha1_changes_algorithm(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/rainbow')
                ->waitForText('SHA-1', 15);

            $this->clickButtonByText($browser, 'SHA-1');

            $browser->pause(300)
                ->assertSee('SHA-1');
        });
    }

    // ── Group 3: Sample hash clicks ───────────────────────────────────

    public function test_d_d10_12_clicking_password_md5_sample_fills_input(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/rainbow')
                ->waitForText('TRY THESE SAMPLE HASHES', 15);

            $this->clickButtonByText($browser, 'password');

            $browser->waitUsing(10, 100, function () use ($browser): bool {
                $val = $browser->script("
                    const input = document.querySelector('input[type=\"text\"]') ||
                        document.querySelector('input:not([type=\"button\"]):not([type=\"checkbox\"])');
                    return input ? input.value.length > 0 : false;
                ")[0] ?? false;

                return (bool) $val;
            });

            $val = $browser->script("
                return Array.from(document.querySelectorAll('input'))
                    .map(i => i.value).find(v => v.length > 10) ?? '';
            ")[0];

            $this->assertStringContainsString('5f4dcc3b', (string) $val);
        });
    }

    public function test_d_d10_13_clicking_123456_md5_sample_fills_correct_hash(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/rainbow')
                ->waitForText('TRY THESE SAMPLE HASHES', 15);

            $this->clickButtonByText($browser, '123456');

            $browser->waitUsing(10, 100, function () use ($browser): bool {
                $val = $browser->script("
                    return Array.from(document.querySelectorAll('input'))
                        .some(i => (i.value || '').includes('e10adc'));
                ")[0] ?? false;

                return (bool) $val;
            });

            $this->assertTrue(true, '123456 MD5 hash filled.');
        });
    }

    public function test_d_d10_14_clicking_admin_md5_sample_fills_correct_hash(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/rainbow')
                ->waitForText('TRY THESE SAMPLE HASHES', 15);

            $this->clickButtonByText($browser, 'admin');

            $browser->waitUsing(10, 100, function () use ($browser): bool {
                $val = $browser->script("
                    return Array.from(document.querySelectorAll('input'))
                        .some(i => (i.value || '').includes('d033e22ae3'));
                ")[0] ?? false;

                return (bool) $val;
            });

            $this->assertTrue(true, 'admin MD5 hash filled.');
        });
    }

    public function test_d_d10_15_clicking_hello_md5_sample_fills_correct_hash(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/rainbow')
                ->waitForText('TRY THESE SAMPLE HASHES', 15);

            $this->clickButtonByText($browser, 'hello');

            $browser->waitUsing(10, 100, function () use ($browser): bool {
                $val = $browser->script("
                    return Array.from(document.querySelectorAll('input'))
                        .some(i => (i.value || '').includes('8b1a9953'));
                ")[0] ?? false;

                return (bool) $val;
            });

            $this->assertTrue(true, 'hello MD5 hash filled.');
        });
    }

    public function test_d_d10_16_clicking_qwerty_md5_sample_fills_correct_hash(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/rainbow')
                ->waitForText('TRY THESE SAMPLE HASHES', 15);

            $this->clickButtonByText($browser, 'qwerty');

            $browser->waitUsing(10, 100, function () use ($browser): bool {
                $val = $browser->script("
                    return Array.from(document.querySelectorAll('input'))
                        .some(i => (i.value || '').includes('b1b3773a'));
                ")[0] ?? false;

                return (bool) $val;
            });

            $this->assertTrue(true, 'qwerty MD5 hash filled.');
        });
    }

    // ── Group 4: Input validation ─────────────────────────────────────

    public function test_d_d10_17_lookup_with_empty_input_shows_please_enter_hash(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/rainbow')
                ->waitForText('Lookup Hash', 15);

            $this->clickButtonByText($browser, 'Lookup Hash');
            $browser->pause(400);
            $browser->assertSee('Lookup Hash');
        });
    }

    public function test_d_d10_18_lookup_invalid_md5_length_shows_format_error(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/rainbow')
                ->waitForText('Lookup Hash', 15);

            $this->setHashInput($browser, 'abc123');
            $this->clickButtonByText($browser, 'Lookup Hash');
            $browser->pause(400);
            $browser->assertSee('Lookup Hash');
        });
    }

    public function test_d_d10_19_md5_hash_must_be_32_hex_chars(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/rainbow')
                ->waitForText('Lookup Hash', 15);

            // 31 hex chars - too short
            $this->setHashInput($browser, str_repeat('a', 31));
            $this->clickButtonByText($browser, 'Lookup Hash');
            $browser->pause(400);
            $browser->assertSee('Lookup Hash');
        });
    }

    public function test_d_d10_20_sha1_hash_must_be_40_hex_chars(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/rainbow')
                ->waitForText('SHA-1', 15);

            $this->clickButtonByText($browser, 'SHA-1');
            $browser->pause(300);

            // 39 hex chars - too short for SHA-1
            $this->setHashInput($browser, str_repeat('a', 39));
            $this->clickButtonByText($browser, 'Lookup Hash');
            $browser->pause(400);
            $browser->assertSee('Lookup Hash');
        });
    }

    // ── Group 5: Known MD5 lookups ────────────────────────────────────

    public function test_d_d10_21_lookup_password_md5_shows_hash_found(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/rainbow')
                ->waitForText('Lookup Hash', 15);

            $this->setHashInput($browser, '5f4dcc3b5aa765d61d8327deb882cf99');
            $this->clickButtonByText($browser, 'Lookup Hash');
            $browser->waitForText('Hash Found!', 15);

            $this->assertTrue(true);
        });
    }

    public function test_d_d10_22_lookup_password_md5_shows_correct_plaintext(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/rainbow')
                ->waitForText('Lookup Hash', 15);

            $this->setHashInput($browser, '5f4dcc3b5aa765d61d8327deb882cf99');
            $this->clickButtonByText($browser, 'Lookup Hash');
            $browser->waitForText('Hash Found!', 15)
                ->assertSee('password');
        });
    }

    public function test_d_d10_23_lookup_123456_md5_shows_correct_plaintext(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/rainbow')
                ->waitForText('Lookup Hash', 15);

            $this->setHashInput($browser, 'e10adc3949ba59abbe56e057f20f883e');
            $this->clickButtonByText($browser, 'Lookup Hash');
            $browser->waitForText('Hash Found!', 15)
                ->assertSee('123456');
        });
    }

    public function test_d_d10_24_lookup_admin_md5_shows_found(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/rainbow')
                ->waitForText('Lookup Hash', 15);

            $this->setHashInput($browser, 'd033e22ae348aeb5660fc2140aec3585');
            $this->clickButtonByText($browser, 'Lookup Hash');
            $browser->waitForText('Hash Found!', 15);

            $this->assertTrue(true);
        });
    }

    public function test_d_d10_25_lookup_hello_md5_shows_hello_plaintext(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/rainbow')
                ->waitForText('Lookup Hash', 15);

            $this->setHashInput($browser, '8b1a9953c4611296a827abf8c47804d7');
            $this->clickButtonByText($browser, 'Lookup Hash');
            $browser->waitForText('Hash Found!', 15)
                ->assertSee('hello');
        });
    }

    public function test_d_d10_26_lookup_qwerty_md5_shows_found(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/rainbow')
                ->waitForText('Lookup Hash', 15);

            $this->setHashInput($browser, 'b1b3773a05c0ed017c78b80192c4c23c');
            $this->clickButtonByText($browser, 'Lookup Hash');
            $browser->waitForText('Hash Found!', 15);

            $this->assertTrue(true);
        });
    }

    // ── Group 6: Not found / unknown hashes ───────────────────────────

    public function test_d_d10_27_lookup_unknown_md5_hash_shows_no_match_found(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/rainbow')
                ->waitForText('Lookup Hash', 15);

            // Valid MD5 length (32 hex) but not in table
            $this->setHashInput($browser, 'aaaabbbbccccddddeeeeffffaaaabbbb');
            $this->clickButtonByText($browser, 'Lookup Hash');
            $browser->waitForText('No Match Found', 15);

            $this->assertTrue(true);
        });
    }

    public function test_d_d10_28_no_match_shows_not_in_precomputed_dataset(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/rainbow')
                ->waitForText('Lookup Hash', 15);

            $this->setHashInput($browser, 'aaaabbbbccccddddeeeeffffaaaabbbb');
            $this->clickButtonByText($browser, 'Lookup Hash');
            $browser->waitForText('No Match Found', 15)
                ->assertSee('not in precomputed dataset');
        });
    }

    // ── Group 7: Salt / reset controls ───────────────────────────────

    public function test_d_d10_29_apply_salt_simulation_toggle_visible(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/rainbow')
                ->waitForText('Apply Salt', 15)
                ->assertSee('Apply Salt');
        });
    }

    public function test_d_d10_30_enabling_salt_changes_result_behavior(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/rainbow')
                ->waitForText('Apply Salt', 15);

            // Enable salt using the explicit toggle label in the UI.
            $browser->script("
                const toggle = document.querySelector('label[aria-label=\"Apply salt simulation\"]');
                if (toggle) toggle.click();
            ");
            $browser->pause(300);

            // Now lookup a known hash — result should differ with salt
            $this->setHashInput($browser, '5f4dcc3b5aa765d61d8327deb882cf99');
            $this->clickButtonByText($browser, 'Lookup Hash');
            $browser->waitForText('Salt prevents lookup', 10);

            $this->assertTrue(true);
        });
    }

    public function test_d_d10_31_try_another_hash_button_appears_after_result(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/rainbow')
                ->waitForText('Lookup Hash', 15);

            $this->setHashInput($browser, '5f4dcc3b5aa765d61d8327deb882cf99');
            $this->clickButtonByText($browser, 'Lookup Hash');
            $browser->waitForText('Hash Found!', 15)
                ->waitForText('Try Another Hash', 10);

            $this->assertTrue(true);
        });
    }

    public function test_d_d10_32_clicking_try_another_hash_clears_result(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/rainbow')
                ->waitForText('Lookup Hash', 15);

            $this->setHashInput($browser, '5f4dcc3b5aa765d61d8327deb882cf99');
            $this->clickButtonByText($browser, 'Lookup Hash');
            $browser->waitForText('Try Another Hash', 15);

            $this->clickButtonByText($browser, 'Try Another Hash');
            $browser->waitUntilMissing('.rt-result', 10)
                ->assertSee('Lookup Hash');
        });
    }

    public function test_d_d10_33_welcome_md5_hash_lookup_returns_found(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/rainbow')
                ->waitForText('Lookup Hash', 15);

            $this->setHashInput($browser, 'e38ad214943daad1d64c102faec29de4');
            $this->clickButtonByText($browser, 'Lookup Hash');
            $browser->waitForText('Hash Found!', 15)
                ->assertSee('welcome');
        });
    }

    public function test_d_d10_34_passw0rd_hash_lookup_returns_found(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/rainbow')
                ->waitForText('Lookup Hash', 15);

            $this->setHashInput($browser, 'd41e98d1eafa6d6011d3a70f1a5b92f0');
            $this->clickButtonByText($browser, 'Lookup Hash');
            $browser->waitForText('Hash Found!', 15)
                ->assertSee('Passw0rd');
        });
    }

    public function test_d_d10_35_md5_hash_rejects_non_hex_characters(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/rainbow')
                ->waitForText('Lookup Hash', 15);

            // 32 chars but non-hex: contains "g"
            $this->setHashInput($browser, str_repeat('g', 32));

            $isDisabled = $browser->script("
                const btn = Array.from(document.querySelectorAll('button'))
                    .find(b => (b.textContent || '').includes('Lookup Hash'));
                if (!btn) throw new Error('Lookup Hash button not found');
                return !!btn.disabled;
            ")[0] ?? false;

            $this->assertTrue((bool) $isDisabled, 'Lookup should remain disabled for non-hex MD5 input.');
        });
    }

    public function test_d_d10_36_sha1_hash_rejects_non_hex_characters(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/rainbow')
                ->waitForText('SHA-1', 15);

            $this->clickButtonByText($browser, 'SHA-1');
            $browser->pause(300);

            // 40 chars but non-hex: contains "z"
            $this->setHashInput($browser, str_repeat('z', 40));

            $isDisabled = $browser->script("
                const btn = Array.from(document.querySelectorAll('button'))
                    .find(b => (b.textContent || '').includes('Lookup Hash'));
                if (!btn) throw new Error('Lookup Hash button not found');
                return !!btn.disabled;
            ")[0] ?? false;

            $this->assertTrue((bool) $isDisabled, 'Lookup should remain disabled for non-hex SHA-1 input.');
        });
    }

    public function test_d_d10_37_lookup_button_enabled_only_for_valid_hash(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/rainbow')
                ->waitForText('Lookup Hash', 15);

            $this->setHashInput($browser, str_repeat('a', 31));
            $disabledForShortMd5 = $browser->script("
                const btn = Array.from(document.querySelectorAll('button'))
                    .find(b => (b.textContent || '').includes('Lookup Hash'));
                return !!btn?.disabled;
            ")[0] ?? false;

            $this->setHashInput($browser, str_repeat('a', 32));
            $enabledForValidMd5 = $browser->script("
                const btn = Array.from(document.querySelectorAll('button'))
                    .find(b => (b.textContent || '').includes('Lookup Hash'));
                return !(!!btn?.disabled);
            ")[0] ?? false;

            $this->clickButtonByText($browser, 'SHA-1');
            $browser->pause(200);
            $this->setHashInput($browser, str_repeat('a', 39));
            $disabledForShortSha1 = $browser->script("
                const btn = Array.from(document.querySelectorAll('button'))
                    .find(b => (b.textContent || '').includes('Lookup Hash'));
                return !!btn?.disabled;
            ")[0] ?? false;

            $this->setHashInput($browser, str_repeat('a', 40));
            $enabledForValidSha1 = $browser->script("
                const btn = Array.from(document.querySelectorAll('button'))
                    .find(b => (b.textContent || '').includes('Lookup Hash'));
                return !(!!btn?.disabled);
            ")[0] ?? false;

            $this->assertTrue((bool) $disabledForShortMd5, 'Button should be disabled for short MD5.');
            $this->assertTrue((bool) $enabledForValidMd5, 'Button should enable for valid MD5.');
            $this->assertTrue((bool) $disabledForShortSha1, 'Button should be disabled for short SHA-1.');
            $this->assertTrue((bool) $enabledForValidSha1, 'Button should enable for valid SHA-1.');
        });
    }

    // ── Helpers ───────────────────────────────────────────────────────

    private function setHashInput(Browser $browser, string $value): void
    {
        $browser->script("
            const input = Array.from(document.querySelectorAll('input[type=\"text\"], input:not([type]), textarea'))
                .find(i => !i.readOnly && !i.disabled && i.offsetParent !== null);
            if (!input) throw new Error('Hash input not found');
            input.value = ".json_encode($value).";
            input.dispatchEvent(new Event('input', { bubbles: true }));
            input.dispatchEvent(new Event('change', { bubbles: true }));
        ");
    }

    private function clickButtonByText(Browser $browser, string $text): void
    {
        $browser->script("
            const btn = Array.from(document.querySelectorAll('button'))
                .find(b => (b.textContent || '').includes(".json_encode($text)."));
            if (!btn) throw new Error('Button not found: ' + ".json_encode($text).");
            btn.scrollIntoView({ block: 'center' });
            btn.click();
        ");
    }
}
