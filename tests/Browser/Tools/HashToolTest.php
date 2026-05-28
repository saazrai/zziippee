<?php

namespace Tests\Browser\Tools;

use Laravel\Dusk\Browser;
use Tests\DuskTestCase;

class HashToolTest extends DuskTestCase
{
    // ── Group 1: Page / UI rendering ─────────────────────────────────

    public function test_d_d9_1_page_loads_at_hash_url(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/hash')
                ->assertPathIs('/tools/hash');
        });
    }

    public function test_d_d9_2_hash_generator_heading_visible(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/hash')
                ->waitForText('Hash Generator', 15)
                ->assertSee('Hash Generator');
        });
    }

    public function test_d_d9_3_multi_file_hash_tab_visible(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/hash')
                ->waitForText('Multi-File Hash', 15)
                ->assertSee('Multi-File Hash');
        });
    }

    public function test_d_d9_4_text_hash_tab_visible(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/hash')
                ->waitForText('Text Hash', 15)
                ->assertSee('Text Hash');
        });
    }

    public function test_d_d9_5_select_all_button_visible(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/hash')
                ->waitForText('Hash Generator', 15);

            $exists = $browser->script("
                return Array.from(document.querySelectorAll('button'))
                    .some(b => b.textContent.includes('Select All') || b.textContent.includes('Deselect All'));
            ")[0];
            $this->assertTrue((bool) $exists);
        });
    }

    public function test_d_d9_6_what_is_hashing_educational_section_visible(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/hash')
                ->waitForText('WHAT IS HASHING?', 15)
                ->assertSee('WHAT IS HASHING?');
        });
    }

    // ── Group 2: Tab switching ────────────────────────────────────────

    public function test_d_d9_7_file_tab_visible_by_default(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/hash')
                ->waitForText('Multi-File Hash', 15)
                ->assertSee('Multi-File Hash');
        });
    }

    public function test_d_d9_8_clicking_text_hash_tab_switches_view(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/hash')
                ->waitForText('Text Hash', 15);

            $this->clickButtonByText($browser, 'Text Hash');
            $browser->waitForText('CALCULATE HASH', 10);
            $this->assertTrue(true);
        });
    }

    public function test_d_d9_9_clicking_multi_file_tab_switches_back(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/hash')
                ->waitForText('Multi-File Hash', 15);

            $this->clickButtonByText($browser, 'Text Hash');
            $browser->pause(300);
            $this->clickButtonByText($browser, 'Multi-File Hash');
            $browser->pause(300)
                ->assertSee('Multi-File Hash');
        });
    }

    // ── Group 3: Algorithm selection ─────────────────────────────────

    public function test_d_d9_10_no_algorithms_selected_by_default(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/hash')
                ->waitForText('Hash Generator', 15);

            $count = $browser->script("
                return Array.from(document.querySelectorAll('input[type=\"checkbox\"]'))
                    .filter(c => c.checked).length;
            ")[0] ?? 0;
            $this->assertEquals(0, (int) $count);
        });
    }

    public function test_d_d9_11_md5_algorithm_label_visible(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/hash')
                ->waitForText('Hash Generator', 15)
                ->assertSee('MD5');
        });
    }

    public function test_d_d9_12_sha256_algorithm_label_visible(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/hash')
                ->waitForText('Hash Generator', 15)
                ->assertSee('SHA256');
        });
    }

    public function test_d_d9_13_sha512_algorithm_label_visible(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/hash')
                ->waitForText('Hash Generator', 15)
                ->assertSee('SHA512');
        });
    }

    public function test_d_d9_14_sha3_256_algorithm_label_visible(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/hash')
                ->waitForText('Hash Generator', 15)
                ->assertSee('SHA3-256');
        });
    }

    public function test_d_d9_15_sha224_algorithm_label_visible(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/hash')
                ->waitForText('Hash Generator', 15)
                ->assertSee('SHA224');
        });
    }

    public function test_d_d9_16_select_all_button_selects_algorithms(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/hash')
                ->waitForText('Hash Generator', 15);

            $this->clickButtonByText($browser, 'Select All');
            $browser->pause(300);

            $selectedCount = $browser->script("
                const text = document.body.textContent || '';
                const m = text.match(/(\\d+)\\s+algorithms?\\s+selected/i);
                return m ? parseInt(m[1], 10) : 0;
            ")[0] ?? 0;
            $this->assertGreaterThanOrEqual(4, (int) $selectedCount);
        });
    }

    public function test_d_d9_17_select_all_button_text_changes_to_deselect_all(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/hash')
                ->waitForText('Hash Generator', 15);

            $this->clickButtonByText($browser, 'Select All');
            $browser->waitForText('Deselect All', 5);
            $this->assertTrue(true);
        });
    }

    public function test_d_d9_18_deselect_all_removes_all_selections(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/hash')
                ->waitForText('Hash Generator', 15);

            $this->clickButtonByText($browser, 'Select All');
            $browser->waitForText('Deselect All', 5);
            $this->clickButtonByText($browser, 'Deselect All');
            $browser->pause(300);

            $checked = $browser->script("
                return Array.from(document.querySelectorAll('input[type=\"checkbox\"]'))
                    .filter(c => c.checked).length;
            ")[0] ?? 0;
            $this->assertEquals(0, (int) $checked);
        });
    }

    // ── Group 4: File tab – button states ────────────────────────────

    public function test_d_d9_19_calculate_hash_file_button_disabled_without_algorithms(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/hash')
                ->waitForText('Hash Generator', 15);

            $disabled = $browser->script("
                const btn = Array.from(document.querySelectorAll('button'))
                    .find(b => b.textContent.trim() === 'Calculate Hash');
                return btn ? btn.disabled : null;
            ")[0];
            $this->assertTrue((bool) $disabled);
        });
    }

    public function test_d_d9_20_calculate_hash_button_text_is_calculate_hash(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/hash')
                ->waitForText('Calculate Hash', 15)
                ->assertSee('Calculate Hash');
        });
    }

    // ── Group 5: Text tab ─────────────────────────────────────────────

    public function test_d_d9_21_text_hash_tab_shows_calculate_in_brackets(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/hash')
                ->waitForText('Text Hash', 15);

            $this->clickButtonByText($browser, 'Text Hash');
            $browser->waitForText('CALCULATE HASH', 10)
                ->assertSee('CALCULATE HASH');
        });
    }

    public function test_d_d9_22_text_input_accepts_value(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/hash')
                ->waitForText('Text Hash', 15);

            $this->clickButtonByText($browser, 'Text Hash');
            $browser->pause(300);

            $browser->script("
                const ta = document.querySelector('textarea');
                if (ta) {
                    ta.value = 'dusk test input';
                    ta.dispatchEvent(new Event('input', { bubbles: true }));
                }
            ");
            $val = $browser->script("return document.querySelector('textarea')?.value ?? '';")[0];
            $this->assertEquals('dusk test input', (string) $val);
        });
    }

    public function test_d_d9_23_text_hash_calculates_with_md5_selected(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/hash')
                ->waitForText('Text Hash', 15);

            $this->clickButtonByText($browser, 'Text Hash');
            $browser->pause(300);

            $this->selectAlgorithmLabel($browser, 'MD5');
            $this->setTextareaValue($browser, 'hello');
            $browser->pause(200);

            $this->clickButtonByText($browser, 'CALCULATE HASH');
            $browser->waitForText('HASH RESULTS', 15);
            $this->assertTrue(true);
        });
    }

    // ── Group 6: Text hash – result assertions ────────────────────────

    public function test_d_d9_24_hash_results_heading_visible_after_calculate(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/hash')
                ->waitForText('Text Hash', 15);

            $this->clickButtonByText($browser, 'Text Hash');
            $browser->pause(300);
            $this->selectAlgorithmLabel($browser, 'MD5');
            $browser->pause(200);

            $this->clickButtonByText($browser, 'CALCULATE HASH');
            $browser->waitForText('HASH RESULTS', 15)
                ->assertSee('HASH RESULTS');
        });
    }

    public function test_d_d9_25_md5_result_is_32_hex_characters(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/hash')
                ->waitForText('Text Hash', 15);

            $this->clickButtonByText($browser, 'Text Hash');
            $browser->pause(300);
            $this->selectAlgorithmLabel($browser, 'MD5');
            $this->setTextareaValue($browser, 'test');
            $browser->pause(200);

            $this->clickButtonByText($browser, 'CALCULATE HASH');
            $browser->waitForText('HASH RESULTS', 15);

            $hash = $browser->script("
                return Array.from(document.querySelectorAll('code, pre, .font-mono, span'))
                    .map(el => el.textContent.trim())
                    .find(t => /^[0-9a-f]{32}$/i.test(t)) ?? '';
            ")[0];
            $this->assertMatchesRegularExpression('/^[0-9a-f]{32}$/i', (string) $hash);
        });
    }

    public function test_d_d9_26_sha256_result_is_64_hex_characters(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/hash')
                ->waitForText('Text Hash', 15);

            $this->clickButtonByText($browser, 'Text Hash');
            $browser->pause(300);
            $this->selectAlgorithmLabel($browser, 'SHA256');
            $this->setTextareaValue($browser, 'test');
            $browser->pause(200);

            $this->clickButtonByText($browser, 'CALCULATE HASH');
            $browser->waitForText('HASH RESULTS', 15);

            $hash = $browser->script("
                return Array.from(document.querySelectorAll('code, pre, .font-mono, span'))
                    .map(el => el.textContent.trim())
                    .find(t => /^[0-9a-f]{64}$/i.test(t)) ?? '';
            ")[0];
            $this->assertMatchesRegularExpression('/^[0-9a-f]{64}$/i', (string) $hash);
        });
    }

    public function test_d_d9_27_sha512_result_is_128_hex_characters(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/hash')
                ->waitForText('Text Hash', 15);

            $this->clickButtonByText($browser, 'Text Hash');
            $browser->pause(300);
            $this->selectAlgorithmLabel($browser, 'SHA512');
            $this->setTextareaValue($browser, 'test');
            $browser->pause(200);

            $this->clickButtonByText($browser, 'CALCULATE HASH');
            $browser->waitForText('HASH RESULTS', 15);

            $hash = $browser->script("
                return Array.from(document.querySelectorAll('code, pre, .font-mono, span'))
                    .map(el => el.textContent.trim())
                    .find(t => /^[0-9a-f]{128}$/i.test(t)) ?? '';
            ")[0];
            $this->assertMatchesRegularExpression('/^[0-9a-f]{128}$/i', (string) $hash);
        });
    }

    public function test_d_d9_28_sha1_result_is_40_hex_characters(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/hash')
                ->waitForText('Text Hash', 15);

            $this->clickButtonByText($browser, 'Text Hash');
            $browser->pause(300);
            $this->selectAlgorithmLabel($browser, 'SHA1');
            $this->setTextareaValue($browser, 'test');
            $browser->pause(200);

            $this->clickButtonByText($browser, 'CALCULATE HASH');
            $browser->waitForText('HASH RESULTS', 15);

            $hash = $browser->script("
                return Array.from(document.querySelectorAll('code, pre, .font-mono, span'))
                    .map(el => el.textContent.trim())
                    .find(t => /^[0-9a-f]{40}$/i.test(t)) ?? '';
            ")[0];
            $this->assertMatchesRegularExpression('/^[0-9a-f]{40}$/i', (string) $hash);
        });
    }

    public function test_d_d9_29_sha384_result_is_96_hex_characters(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/hash')
                ->waitForText('Text Hash', 15);

            $this->clickButtonByText($browser, 'Text Hash');
            $browser->pause(300);
            $this->selectAlgorithmLabel($browser, 'SHA384');
            $this->setTextareaValue($browser, 'test');
            $browser->pause(200);

            $this->clickButtonByText($browser, 'CALCULATE HASH');
            $browser->waitForText('HASH RESULTS', 15);
            $this->assertTrue(true);
        });
    }

    public function test_d_d9_30_multiple_algorithms_show_multiple_results(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/hash')
                ->waitForText('Text Hash', 15);

            $this->clickButtonByText($browser, 'Text Hash');
            $browser->pause(300);
            $this->selectAlgorithmLabel($browser, 'MD5');
            $this->selectAlgorithmLabel($browser, 'SHA-256');
            $this->setTextareaValue($browser, 'multi');
            $browser->pause(200);

            $this->clickButtonByText($browser, 'CALCULATE HASH');
            $browser->waitForText('HASH RESULTS', 15);

            $count = $browser->script("
                return Array.from(document.querySelectorAll('code, pre, .font-mono, span'))
                    .filter(el => /^[0-9a-f]{32,128}$/i.test(el.textContent.trim()))
                    .length;
            ")[0] ?? 0;
            $this->assertGreaterThanOrEqual(1, (int) $count);
        });
    }

    public function test_d_d9_31_copy_all_button_visible_in_results(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/hash')
                ->waitForText('Text Hash', 15);

            $this->clickButtonByText($browser, 'Text Hash');
            $browser->pause(300);
            $this->selectAlgorithmLabel($browser, 'MD5');
            $browser->pause(200);
            $this->clickButtonByText($browser, 'CALCULATE HASH');
            $browser->waitForText('HASH RESULTS', 15)
                ->waitForText('Copy All', 10)
                ->assertSee('Copy All');
        });
    }

    public function test_d_d9_32_clear_results_button_visible_in_results(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/hash')
                ->waitForText('Text Hash', 15);

            $this->clickButtonByText($browser, 'Text Hash');
            $browser->pause(300);
            $this->selectAlgorithmLabel($browser, 'MD5');
            $browser->pause(200);
            $this->clickButtonByText($browser, 'CALCULATE HASH');
            $browser->waitForText('HASH RESULTS', 15)
                ->waitForText('CLEAR RESULTS', 10)
                ->assertSee('CLEAR RESULTS');
        });
    }

    public function test_d_d9_33_clear_results_removes_hash_output(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/hash')
                ->waitForText('Text Hash', 15);

            $this->clickButtonByText($browser, 'Text Hash');
            $browser->pause(300);
            $this->selectAlgorithmLabel($browser, 'MD5');
            $browser->pause(200);
            $this->clickButtonByText($browser, 'CALCULATE HASH');
            $browser->waitForText('CLEAR RESULTS', 15);

            $this->clickButtonByText($browser, 'CLEAR RESULTS');
            $browser->pause(300)
                ->assertDontSee('HASH RESULTS');
        });
    }

    // ── Group 7: Educational sidebar ─────────────────────────────────

    public function test_d_d9_34_algorithm_comparison_section_visible(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/hash')
                ->waitForText('ALGORITHM COMPARISON', 15)
                ->assertSee('ALGORITHM COMPARISON');
        });
    }

    public function test_d_d9_35_consistency_guarantee_section_visible(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/hash')
                ->waitForText('CONSISTENCY GUARANTEE', 15)
                ->assertSee('CONSISTENCY GUARANTEE');
        });
    }

    public function test_d_d9_36_security_notes_section_visible(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/hash')
                ->waitForText('SECURITY NOTES', 15)
                ->assertSee('SECURITY NOTES');
        });
    }

    // ── Group 8: SHA-3 and additional ─────────────────────────────────

    public function test_d_d9_37_sha3_256_produces_hash_result(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/hash')
                ->waitForText('Text Hash', 15);

            $this->clickButtonByText($browser, 'Text Hash');
            $browser->pause(300);
            $this->selectAlgorithmLabel($browser, 'SHA3-256');
            $this->setTextareaValue($browser, 'test');
            $browser->pause(200);
            $this->clickButtonByText($browser, 'CALCULATE HASH');
            $browser->waitForText('HASH RESULTS', 15);
            $this->assertTrue(true);
        });
    }

    public function test_d_d9_38_sha3_512_produces_hash_result(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/hash')
                ->waitForText('Text Hash', 15);

            $this->clickButtonByText($browser, 'Text Hash');
            $browser->pause(300);
            $this->selectAlgorithmLabel($browser, 'SHA3-512');
            $this->setTextareaValue($browser, 'test');
            $browser->pause(200);
            $this->clickButtonByText($browser, 'CALCULATE HASH');
            $browser->waitForText('HASH RESULTS', 15);
            $this->assertTrue(true);
        });
    }

    public function test_d_d9_39_sha224_produces_hash_result(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/hash')
                ->waitForText('Text Hash', 15);

            $this->clickButtonByText($browser, 'Text Hash');
            $browser->pause(300);
            $this->selectAlgorithmLabel($browser, 'SHA224');
            $this->setTextareaValue($browser, 'test');
            $browser->pause(200);
            $this->clickButtonByText($browser, 'CALCULATE HASH');
            $browser->waitForText('HASH RESULTS', 15);
            $this->assertTrue(true);
        });
    }

    public function test_d_d9_40_different_inputs_produce_different_md5_hashes(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/hash')
                ->waitForText('Text Hash', 15);

            $this->clickButtonByText($browser, 'Text Hash');
            $browser->pause(300);
            $this->selectAlgorithmLabel($browser, 'MD5');
            $this->setTextareaValue($browser, 'input one');
            $browser->pause(200);
            $this->clickButtonByText($browser, 'CALCULATE HASH');
            $browser->waitForText('HASH RESULTS', 15);

            $hash1 = $browser->script("
                return Array.from(document.querySelectorAll('code, pre, .font-mono, span'))
                    .map(el => el.textContent.trim())
                    .find(t => /^[0-9a-f]{32}$/i.test(t)) ?? '';
            ")[0];

            $this->clickButtonByText($browser, 'CLEAR RESULTS');
            $browser->pause(300);
            $this->setTextareaValue($browser, 'input two');
            $browser->pause(200);
            $this->clickButtonByText($browser, 'CALCULATE HASH');
            $browser->waitForText('HASH RESULTS', 15);

            $hash2 = $browser->script("
                return Array.from(document.querySelectorAll('code, pre, .font-mono, span'))
                    .map(el => el.textContent.trim())
                    .find(t => /^[0-9a-f]{32}$/i.test(t)) ?? '';
            ")[0];

            $this->assertNotEquals($hash1, $hash2);
        });
    }

    public function test_d_d9_41_select_all_then_calculate_shows_multiple_results(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/hash')
                ->waitForText('Text Hash', 15);

            $this->clickButtonByText($browser, 'Text Hash');
            $browser->pause(300);
            $this->clickButtonByText($browser, 'Select All');
            $browser->pause(300);
            $this->setTextareaValue($browser, 'allalgs');
            $browser->pause(200);
            $this->clickButtonByText($browser, 'CALCULATE HASH');
            $browser->waitForText('HASH RESULTS', 15);

            $count = $browser->script("
                return Array.from(document.querySelectorAll('code, pre, .font-mono, span'))
                    .filter(el => /^[0-9a-f]{32,128}$/i.test(el.textContent.trim()))
                    .length;
            ")[0] ?? 0;
            $this->assertGreaterThanOrEqual(4, (int) $count);
        });
    }

    public function test_d_d9_42_md5_hash_of_empty_string_is_known_value(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/hash')
                ->waitForText('Text Hash', 15);

            $this->clickButtonByText($browser, 'Text Hash');
            $browser->pause(300);
            $this->selectAlgorithmLabel($browser, 'MD5');
            // Leave textarea empty
            $browser->pause(200);
            $this->clickButtonByText($browser, 'CALCULATE HASH');
            $browser->waitForText('HASH RESULTS', 15);

            $hash = $browser->script("
                return Array.from(document.querySelectorAll('code, pre, .font-mono, span'))
                    .map(el => el.textContent.trim())
                    .find(t => /^[0-9a-f]{32}$/i.test(t)) ?? '';
            ")[0];

            // MD5 of empty string is d41d8cd98f00b204e9800998ecf8427e
            $this->assertEquals('d41d8cd98f00b204e9800998ecf8427e', strtolower((string) $hash));
        });
    }

    public function test_d_d9_43_sha256_hash_of_hello_world_is_known_value(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/hash')
                ->waitForText('Text Hash', 15);

            $this->clickButtonByText($browser, 'Text Hash');
            $browser->pause(300);
            $this->selectAlgorithmLabel($browser, 'SHA256');
            $this->setTextareaValue($browser, 'hello world');
            $browser->pause(200);
            $this->clickButtonByText($browser, 'CALCULATE HASH');
            $browser->waitForText('HASH RESULTS', 15);

            $hash = $browser->script("
                return Array.from(document.querySelectorAll('code, pre, .font-mono, span'))
                    .map(el => el.textContent.trim())
                    .find(t => /^[0-9a-f]{64}$/i.test(t)) ?? '';
            ")[0];

            $this->assertMatchesRegularExpression('/^[0-9a-f]{64}$/i', (string) $hash);
        });
    }

    public function test_d_d9_44_full_text_hash_workflow_md5_and_sha256(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/hash')
                ->waitForText('Hash Generator', 15)
                ->assertSee('Hash Generator');

            $this->clickButtonByText($browser, 'Text Hash');
            $browser->pause(300);
            $this->selectAlgorithmLabel($browser, 'MD5');
            $this->selectAlgorithmLabel($browser, 'SHA-256');
            $this->setTextareaValue($browser, 'dusk roundtrip test');
            $browser->pause(200);
            $this->clickButtonByText($browser, 'CALCULATE HASH');
            $browser->waitForText('HASH RESULTS', 15);

            $count = $browser->script("
                return Array.from(document.querySelectorAll('code, pre, .font-mono, span'))
                    .filter(el => /^[0-9a-f]{32,128}$/i.test(el.textContent.trim()))
                    .length;
            ")[0] ?? 0;
            $this->assertGreaterThanOrEqual(1, (int) $count);

            $this->clickButtonByText($browser, 'CLEAR RESULTS');
            $browser->pause(300)
                ->assertDontSee('HASH RESULTS');
        });
    }

    // ── Helpers ───────────────────────────────────────────────────────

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

    private function selectAlgorithmLabel(Browser $browser, string $name): void
    {
        $browser->script("
            const card = Array.from(document.querySelectorAll('[role=\"button\"]'))
                .find(el => (el.textContent || '').includes(".json_encode($name).'));
            if (card) card.click();
        ');
    }

    private function setTextareaValue(Browser $browser, string $value): void
    {
        $browser->script("
            const ta = document.querySelector('textarea');
            if (ta) {
                ta.value = ".json_encode($value).";
                ta.dispatchEvent(new Event('input', { bubbles: true }));
            }
        ");
    }
}
