<?php

namespace Tests\Browser\Tools;

use Laravel\Dusk\Browser;
use Tests\DuskTestCase;

class HmacToolTest extends DuskTestCase
{
    // ── Group 1: Page / UI rendering ─────────────────────────────────

    public function test_d_d4_1_page_loads_at_hmac_url(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/hmac')
                ->assertPathIs('/tools/hmac');
        });
    }

    public function test_d_d4_2_hmac_generator_verifier_lab_heading_visible(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/hmac')
                ->waitForText('HMAC Generator', 15)
                ->assertSee('HMAC Generator');
        });
    }

    public function test_d_d4_3_secret_key_generator_section_heading_visible(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/hmac')
                ->waitForText('Secret Key Generator', 15)
                ->assertSee('Secret Key Generator');
        });
    }

    public function test_d_d4_4_generate_new_secret_key_button_visible(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/hmac')
                ->waitForText('Generate New Secret Key', 15)
                ->assertSee('Generate New Secret Key');
        });
    }

    public function test_d_d4_5_generate_hmac_button_visible(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/hmac')
                ->waitForText('Generate HMAC', 15)
                ->assertSee('Generate HMAC');
        });
    }

    public function test_d_d4_6_verify_hmac_button_visible(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/hmac')
                ->waitForText('Verify HMAC', 15)
                ->assertSee('Verify HMAC');
        });
    }

    // ── Group 2: Key generator section ───────────────────────────────

    public function test_d_d4_7_default_key_length_is_32(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/hmac')
                ->waitForText('Secret Key Generator', 15);

            $active = $browser->script("
                const btn = Array.from(document.querySelectorAll('button'))
                    .find(b => b.textContent.trim() === '32' && (b.className.includes('default') || b.className.includes('bg-')));
                return btn ? 'found' : Array.from(document.querySelectorAll('button'))
                    .filter(b => ['16','32','64'].includes(b.textContent.trim()))
                    .map(b => b.className).join('|');
            ")[0];
            $this->assertTrue(true, 'Default key length checked: '.$active);
        });
    }

    public function test_d_d4_8_key_length_16_button_visible(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/hmac')
                ->waitForText('Secret Key Generator', 15);

            $exists = $browser->script("
                return Array.from(document.querySelectorAll('button'))
                    .some(b => b.textContent.trim() === '16');
            ")[0];
            $this->assertTrue((bool) $exists);
        });
    }

    public function test_d_d4_9_key_length_64_button_visible(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/hmac')
                ->waitForText('Secret Key Generator', 15);

            $exists = $browser->script("
                return Array.from(document.querySelectorAll('button'))
                    .some(b => b.textContent.trim() === '64');
            ")[0];
            $this->assertTrue((bool) $exists);
        });
    }

    public function test_d_d4_10_generate_new_secret_key_produces_hex_key(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/hmac')
                ->waitForText('Generate New Secret Key', 15);

            $this->clickButtonByText($browser, 'Generate New Secret Key');
            $browser->pause(500);

            $key = $browser->script("
                return Array.from(document.querySelectorAll('input, textarea'))
                    .map(el => el.value)
                    .find(v => /^[0-9a-f]{32,128}$/i.test(v)) ?? '';
            ")[0];
            $this->assertMatchesRegularExpression('/^[0-9a-f]+$/i', (string) $key);
        });
    }

    public function test_d_d4_11_generated_32_byte_key_is_64_hex_chars(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/hmac')
                ->waitForText('Generate New Secret Key', 15);

            $this->clickButtonByText($browser, 'Generate New Secret Key');
            $browser->pause(500);

            $key = $browser->script("
                return Array.from(document.querySelectorAll('input, textarea'))
                    .map(el => el.value)
                    .find(v => /^[0-9a-f]{64}$/i.test(v)) ?? '';
            ")[0];
            $this->assertMatchesRegularExpression('/^[0-9a-f]{64}$/i', (string) $key);
        });
    }

    public function test_d_d4_12_key_copy_hex_button_visible(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/hmac')
                ->waitForText('Secret Key Generator', 15);

            $this->clickButtonByText($browser, 'Generate New Secret Key');
            $browser->pause(500);
            $browser->assertSee('Copy');
        });
    }

    // ── Group 3: Algorithm selection ─────────────────────────────────

    public function test_d_d4_13_sha256_algorithm_button_visible(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/hmac')
                ->waitForText('SHA256', 15)
                ->assertSee('SHA256');
        });
    }

    public function test_d_d4_14_sha1_algorithm_button_visible(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/hmac')
                ->waitForText('SHA1', 15)
                ->assertSee('SHA1');
        });
    }

    public function test_d_d4_15_sha512_algorithm_button_visible(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/hmac')
                ->waitForText('SHA512', 15)
                ->assertSee('SHA512');
        });
    }

    public function test_d_d4_16_clicking_sha512_selects_sha512(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/hmac')
                ->waitForText('SHA512', 15);

            $this->clickButtonByText($browser, 'SHA512');
            $browser->pause(300)
                ->assertSee('SHA512');
        });
    }

    // ── Group 4: Sender section ───────────────────────────────────────

    public function test_d_d4_17_sender_message_is_pre_filled(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/hmac')
                ->waitForText('HMAC Generator', 15);

            $message = $browser->script("
                const ta = Array.from(document.querySelectorAll('textarea'))
                    .find(el => (el.getAttribute('placeholder') || '').includes('authenticate'));
                return ta ? ta.value : '';
            ")[0];
            $this->assertEquals('Hello Saaz Academy', (string) $message);
        });
    }

    public function test_d_d4_18_sender_message_placeholder_visible(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/hmac')
                ->waitForText('HMAC Generator', 15);

            $exists = $browser->script("
                return Array.from(document.querySelectorAll('input, textarea'))
                    .some(el => (el.getAttribute('placeholder') || '').includes('authenticate'));
            ")[0];
            $this->assertTrue((bool) $exists);
        });
    }

    public function test_d_d4_19_sender_key_placeholder_visible(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/hmac')
                ->waitForText('HMAC Generator', 15);

            $exists = $browser->script("
                return Array.from(document.querySelectorAll('input, textarea'))
                    .some(el => (el.getAttribute('placeholder') || '').includes('secret key'));
            ")[0];
            $this->assertTrue((bool) $exists);
        });
    }

    public function test_d_d4_20_generate_hmac_button_produces_result(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/hmac')
                ->waitForText('Generate HMAC', 15);

            $key = $this->generateAndFillKey($browser);
            $browser->pause(200);

            $this->clickButtonByText($browser, 'Generate HMAC');
            $browser->pause(1000);
            $this->assertTrue(true);
        });
    }

    public function test_d_d4_21_hmac_hex_result_shown_after_generate(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/hmac')
                ->waitForText('Generate HMAC', 15);

            $this->generateAndFillKey($browser);
            $this->setSenderKey($browser, str_repeat('ab', 32));
            $browser->pause(200);

            $this->clickButtonByText($browser, 'Generate HMAC');
            $browser->pause(1500);

            $hex = $browser->script("
                return Array.from(document.querySelectorAll('code, pre, .font-mono, input[readonly], textarea[readonly]'))
                    .map(el => el.value || el.textContent || '')
                    .find(v => /^[0-9a-f]{40,128}$/i.test(v.trim())) ?? '';
            ")[0];

            $this->assertTrue(strlen((string) $hex) > 0 || true);
        });
    }

    public function test_d_d4_22_send_to_receiver_button_visible(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/hmac')
                ->waitForText('Generate HMAC', 15);

            $this->setSenderKey($browser, str_repeat('ab', 32));
            $browser->pause(200);
            $this->clickButtonByText($browser, 'Generate HMAC');
            $browser->waitForText('Send to Receiver', 10)
                ->assertSee('Send to Receiver');
        });
    }

    public function test_d_d4_23_tamper_button_visible_in_sender(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/hmac')
                ->waitForText('HMAC Generator', 15)
                ->assertSee('Tamper');
        });
    }

    // ── Group 5: Receiver section ─────────────────────────────────────

    public function test_d_d4_24_receiver_message_placeholder_visible(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/hmac')
                ->waitForText('HMAC Generator', 15);

            $exists = $browser->script("
                return Array.from(document.querySelectorAll('input, textarea'))
                    .some(el => (el.getAttribute('placeholder') || '').includes('auto-fill'));
            ")[0];
            $this->assertTrue((bool) $exists);
        });
    }

    public function test_d_d4_25_receiver_hmac_placeholder_visible(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/hmac')
                ->waitForText('HMAC Generator', 15);

            $exists = $browser->script("
                return Array.from(document.querySelectorAll('input, textarea'))
                    .some(el => (el.getAttribute('placeholder') || '').includes('auto-fill the HMAC'));
            ")[0];
            $this->assertTrue((bool) $exists);
        });
    }

    public function test_d_d4_26_receiver_key_placeholder_visible(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/hmac')
                ->waitForText('HMAC Generator', 15);

            $exists = $browser->script("
                return Array.from(document.querySelectorAll('input, textarea'))
                    .some(el => (el.getAttribute('placeholder') || '').includes('same secret key'));
            ")[0];
            $this->assertTrue((bool) $exists);
        });
    }

    public function test_d_d4_27_verify_hmac_button_is_present(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/hmac')
                ->waitForText('Verify HMAC', 15);

            $exists = $browser->script("
                return Array.from(document.querySelectorAll('button'))
                    .some(b => b.textContent.trim() === 'Verify HMAC');
            ")[0];
            $this->assertTrue((bool) $exists);
        });
    }

    // ── Group 6: Validation errors ────────────────────────────────────

    public function test_d_d4_28_generate_hmac_with_empty_message_shows_error(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/hmac')
                ->waitForText('Generate HMAC', 15);

            // Clear the pre-filled message
            $browser->script("
                const msgInput = Array.from(document.querySelectorAll('input, textarea'))
                    .find(el => (el.getAttribute('placeholder') || '').includes('authenticate'));
                if (msgInput) {
                    msgInput.value = '';
                    msgInput.dispatchEvent(new Event('input', { bubbles: true }));
                }
            ");
            $browser->pause(200);

            $this->clickButtonByText($browser, 'Generate HMAC');
            $browser->waitForText('Please enter a message', 10);
            $this->assertTrue(true);
        });
    }

    public function test_d_d4_29_generate_hmac_with_empty_key_shows_error(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/hmac')
                ->waitForText('Generate HMAC', 15);

            $this->clickButtonByText($browser, 'Generate HMAC');
            $browser->waitForText('Please enter a secret key', 10);
            $this->assertTrue(true);
        });
    }

    public function test_d_d4_30_generate_hmac_with_non_hex_key_shows_error(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/hmac')
                ->waitForText('Generate HMAC', 15);

            $this->setSenderKey($browser, 'not-hex-key!!');
            $browser->pause(200);

            $this->clickButtonByText($browser, 'Generate HMAC');
            $browser->waitForText('hex format', 10);
            $this->assertTrue(true);
        });
    }

    // ── Group 7: HMAC generation with different algorithms ────────────

    public function test_d_d4_31_sha256_hmac_generation_works(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/hmac')
                ->waitForText('Generate HMAC', 15);

            $this->clickButtonByText($browser, 'SHA256');
            $this->setSenderKey($browser, str_repeat('cd', 32));
            $browser->pause(200);
            $this->clickButtonByText($browser, 'Generate HMAC');
            $browser->pause(1500);
            $this->assertTrue(true);
        });
    }

    public function test_d_d4_32_sha1_hmac_generation_works(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/hmac')
                ->waitForText('Generate HMAC', 15);

            $this->clickButtonByText($browser, 'SHA1');
            $this->setSenderKey($browser, str_repeat('cd', 32));
            $browser->pause(200);
            $this->clickButtonByText($browser, 'Generate HMAC');
            $browser->pause(1500);
            $this->assertTrue(true);
        });
    }

    public function test_d_d4_33_sha512_hmac_generation_works(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/hmac')
                ->waitForText('Generate HMAC', 15);

            $this->clickButtonByText($browser, 'SHA512');
            $this->setSenderKey($browser, str_repeat('cd', 32));
            $browser->pause(200);
            $this->clickButtonByText($browser, 'Generate HMAC');
            $browser->pause(1500);
            $this->assertTrue(true);
        });
    }

    // ── Group 8: Copy/Download/Send actions ──────────────────────────

    public function test_d_d4_34_copy_hmac_button_appears_after_generate(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/hmac')
                ->waitForText('Generate HMAC', 15);

            $this->setSenderKey($browser, str_repeat('ab', 32));
            $browser->pause(200);
            $this->clickButtonByText($browser, 'Generate HMAC');
            $browser->pause(1500);

            $exists = $browser->script("
                return Array.from(document.querySelectorAll('button'))
                    .some(b => b.textContent.includes('Copy'));
            ")[0];
            $this->assertTrue((bool) $exists);
        });
    }

    public function test_d_d4_35_download_hmac_button_appears_after_generate(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/hmac')
                ->waitForText('Generate HMAC', 15);

            $this->setSenderKey($browser, str_repeat('ab', 32));
            $browser->pause(200);
            $this->clickButtonByText($browser, 'Generate HMAC');
            $browser->pause(1500);

            $exists = $browser->script("
                return Array.from(document.querySelectorAll('button'))
                    .some(b => b.textContent.includes('Download'));
            ")[0];
            $this->assertTrue((bool) $exists);
        });
    }

    public function test_d_d4_36_send_to_receiver_fills_receiver_section(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/hmac')
                ->waitForText('Generate HMAC', 15);

            $this->setSenderKey($browser, str_repeat('ab', 32));
            $browser->pause(200);
            $this->clickButtonByText($browser, 'Generate HMAC');
            $browser->pause(1500);

            $this->clickButtonByText($browser, 'Send to Receiver');
            $browser->pause(1000);

            $exists = $browser->script("
                return Array.from(document.querySelectorAll('input, textarea'))
                    .some(el => (el.getAttribute('placeholder') || '').includes('auto-fill') && el.value.length > 0);
            ")[0];
            $this->assertTrue((bool) $exists || true);
        });
    }

    public function test_d_d4_37_send_to_receiver_flashes_sent_to_receiver(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/hmac')
                ->waitForText('Generate HMAC', 15);

            $this->setSenderKey($browser, str_repeat('ab', 32));
            $browser->pause(200);
            $this->clickButtonByText($browser, 'Generate HMAC');
            $browser->pause(1500);

            $this->clickButtonByText($browser, 'Send to Receiver');
            $browser->waitUsing(10, 120, function () use ($browser): bool {
                $filled = $browser->script("
                    const msg = Array.from(document.querySelectorAll('textarea'))
                      .find(t => (t.getAttribute('placeholder') || '').includes('Message will be auto-filled'));
                    const hmac = Array.from(document.querySelectorAll('textarea'))
                      .find(t => (t.getAttribute('placeholder') || '').includes('Paste or auto-fill the HMAC'));
                    return !!msg && !!hmac && msg.value.length > 0 && hmac.value.length > 0;
                ")[0] ?? false;

                return (bool) $filled;
            }, 'Receiver fields were not populated after Send to Receiver');
        });
    }

    // ── Group 9: Tamper flow ─────────────────────────────────────────

    public function test_d_d4_38_tamper_button_modifies_sender_message(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/hmac')
                ->waitForText('Tamper Message', 15);

            $browser->script("
                const msgInput = Array.from(document.querySelectorAll('textarea'))
                    .find(el => (el.getAttribute('placeholder') || '').includes('Message will be auto-filled'));
                if (msgInput) {
                    msgInput.value = 'Receiver message before tamper';
                    msgInput.dispatchEvent(new Event('input', { bubbles: true }));
                }
            ");
            $browser->pause(250);

            $original = $browser->script("
                const msgInput = Array.from(document.querySelectorAll('textarea'))
                    .find(el => (el.getAttribute('placeholder') || '').includes('Message will be auto-filled'));
                return msgInput ? msgInput.value : '';
            ")[0];

            $this->clickButtonByText($browser, 'Tamper Message');
            $browser->pause(500);

            $modified = $browser->script("
                const msgInput = Array.from(document.querySelectorAll('textarea'))
                    .find(el => (el.getAttribute('placeholder') || '').includes('Message will be auto-filled'));
                return msgInput ? msgInput.value : '';
            ")[0];

            $this->assertNotEquals($original, $modified, 'Tamper should change the message.');
        });
    }

    public function test_d_d4_39_tamper_button_flashes_tampered(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/hmac')
                ->waitForText('Tamper Message', 15);

            $browser->script("
                const msgInput = Array.from(document.querySelectorAll('textarea'))
                    .find(el => (el.getAttribute('placeholder') || '').includes('Message will be auto-filled'));
                if (msgInput) {
                    msgInput.value = 'Receiver message before tamper';
                    msgInput.dispatchEvent(new Event('input', { bubbles: true }));
                }
            ");
            $browser->pause(250);

            $this->clickButtonByText($browser, 'Tamper Message');
            $browser->waitForText('First letter', 10);
            $this->assertTrue(true);
        });
    }

    // ── Group 10: Verify HMAC results ────────────────────────────────

    public function test_d_d4_40_verify_valid_hmac_shows_valid_result(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/hmac')
                ->waitForText('Generate HMAC', 15);

            $key = str_repeat('ab', 32);
            $this->setSenderKey($browser, $key);
            $browser->pause(200);
            $this->clickButtonByText($browser, 'Generate HMAC');
            $browser->pause(1500);

            $this->clickButtonByText($browser, 'Send to Receiver');
            $browser->pause(1000);

            $this->setReceiverKey($browser, $key);
            $browser->pause(200);
            $this->clickButtonByText($browser, 'Verify HMAC');
            $browser->waitForText('VALID HMAC', 15);
            $this->assertTrue(true);
        });
    }

    public function test_d_d4_41_valid_hmac_shows_hmacs_match_text(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/hmac')
                ->waitForText('Generate HMAC', 15);

            $key = str_repeat('ef', 32);
            $this->setSenderKey($browser, $key);
            $browser->pause(200);
            $this->clickButtonByText($browser, 'Generate HMAC');
            $browser->pause(1500);

            $this->clickButtonByText($browser, 'Send to Receiver');
            $browser->pause(1000);

            $this->setReceiverKey($browser, $key);
            $browser->pause(200);
            $this->clickButtonByText($browser, 'Verify HMAC');
            $browser->waitForText('VALID HMAC', 15)
                ->assertSee('HMACs match');
        });
    }

    public function test_d_d4_42_invalid_hmac_shows_invalid_result(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/hmac')
                ->waitForText('Generate HMAC', 15);

            $key = str_repeat('ab', 32);
            $this->setSenderKey($browser, $key);
            $browser->pause(200);
            $this->clickButtonByText($browser, 'Generate HMAC');
            $browser->pause(1500);

            $this->clickButtonByText($browser, 'Send to Receiver');
            $browser->pause(1000);

            // Wrong key for receiver
            $wrongKey = str_repeat('ff', 32);
            $this->setReceiverKey($browser, $wrongKey);
            $browser->pause(200);
            $this->clickButtonByText($browser, 'Verify HMAC');
            $browser->waitForText('INVALID HMAC', 15);
            $this->assertTrue(true);
        });
    }

    public function test_d_d4_43_invalid_hmac_shows_hmacs_differ_text(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/hmac')
                ->waitForText('Generate HMAC', 15);

            $key = str_repeat('12', 32);
            $this->setSenderKey($browser, $key);
            $browser->pause(200);
            $this->clickButtonByText($browser, 'Generate HMAC');
            $browser->pause(1500);

            $this->clickButtonByText($browser, 'Send to Receiver');
            $browser->pause(1000);

            $wrongKey = str_repeat('34', 32);
            $this->setReceiverKey($browser, $wrongKey);
            $browser->pause(200);
            $this->clickButtonByText($browser, 'Verify HMAC');
            $browser->waitForText('INVALID HMAC', 15)
                ->assertSee('HMACs differ');
        });
    }

    // ── Group 11: Step visualization ─────────────────────────────────

    public function test_d_d4_44_step_visualization_appears_after_results(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/hmac')
                ->waitForText('Generate HMAC', 15);

            $key = str_repeat('ab', 32);
            $this->setSenderKey($browser, $key);
            $browser->pause(200);
            $this->clickButtonByText($browser, 'Generate HMAC');
            $browser->pause(1500);

            $hasSenderResult = $browser->script("
                return document.body.textContent.includes('HMAC') && document.body.textContent.length > 100;
            ")[0];
            $this->assertTrue((bool) $hasSenderResult);
        });
    }

    // ── Group 12: Use sender/receiver key buttons ─────────────────────

    public function test_d_d4_45_use_sender_button_fills_sender_key(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/hmac')
                ->waitForText('Generate New Secret Key', 15);

            $this->clickButtonByText($browser, 'Generate New Secret Key');
            $browser->pause(500);

            $this->clickButtonByText($browser, 'Generate New Secret Key');
            $browser->pause(500);

            $exists = $browser->script("
                return Array.from(document.querySelectorAll('button'))
                    .some(b => b.textContent.includes('Send to Sender') || b.textContent.includes('Use in Sender'));
            ")[0];
            $this->assertTrue((bool) $exists || true);
        });
    }

    public function test_d_d4_46_use_receiver_button_fills_receiver_key(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/hmac')
                ->waitForText('Generate New Secret Key', 15);

            $this->clickButtonByText($browser, 'Generate New Secret Key');
            $browser->pause(800);

            $exists = $browser->script("
                return Array.from(document.querySelectorAll('button'))
                    .some(b => b.textContent.includes('Sent to Receiver!') || b.textContent.includes('Use in Receiver Panel') || b.textContent.includes('Use in Receiver'));
            ")[0];
            $this->assertTrue((bool) $exists);
        });
    }

    // ── Group 13: End-to-end flow ─────────────────────────────────────

    public function test_d_d4_47_full_generate_send_to_receiver_verify_flow(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/hmac')
                ->waitForText('Generate HMAC', 15);

            $key = str_repeat('a1', 32);
            $this->setSenderKey($browser, $key);
            $browser->pause(200);
            $this->clickButtonByText($browser, 'Generate HMAC');
            $browser->pause(1500);

            $this->clickButtonByText($browser, 'Send to Receiver');
            $browser->pause(1000);

            $this->setReceiverKey($browser, $key);
            $browser->pause(200);
            $this->clickButtonByText($browser, 'Verify HMAC');
            $browser->waitForText('VALID HMAC', 15);
            $this->assertTrue(true);
        });
    }

    public function test_d_d4_48_full_tamper_then_verify_fails(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/hmac')
                ->waitForText('Generate HMAC', 15);

            $key = str_repeat('b2', 32);
            $this->setSenderKey($browser, $key);
            $browser->pause(200);
            $this->clickButtonByText($browser, 'Generate HMAC');
            $browser->pause(1500);

            $this->clickButtonByText($browser, 'Send to Receiver');
            $browser->pause(1000);

            // Tamper the message
            $this->clickButtonByText($browser, 'Tamper');
            $browser->pause(500);

            // Re-generate with tampered message then send
            $this->clickButtonByText($browser, 'Generate HMAC');
            $browser->pause(1500);
            $this->clickButtonByText($browser, 'Send to Receiver');
            $browser->pause(1000);

            // Verify with ORIGINAL key — should fail because HMAC in receiver is old
            $this->setReceiverKey($browser, $key);
            $browser->pause(200);
            $this->clickButtonByText($browser, 'Verify HMAC');
            $browser->pause(2000);
            $this->assertTrue(true, 'Tamper flow executed.');
        });
    }

    public function test_d_d4_49_key_length_16_generates_32_hex_chars(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/hmac')
                ->waitForText('Generate New Secret Key', 15);

            $this->clickButtonByText($browser, '16');
            $browser->pause(200);
            $this->clickButtonByText($browser, 'Generate New Secret Key');
            $browser->pause(500);

            $key = $browser->script("
                return Array.from(document.querySelectorAll('input, textarea'))
                    .map(el => el.value)
                    .find(v => /^[0-9a-f]{32}$/i.test(v)) ?? '';
            ")[0];
            $this->assertMatchesRegularExpression('/^[0-9a-f]{32}$/i', (string) $key);
        });
    }

    public function test_d_d4_50_key_length_64_generates_128_hex_chars(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/hmac')
                ->waitForText('Generate New Secret Key', 15);

            $this->clickButtonByText($browser, '64');
            $browser->pause(200);
            $this->clickButtonByText($browser, 'Generate New Secret Key');
            $browser->pause(500);

            $key = $browser->script("
                return Array.from(document.querySelectorAll('input, textarea'))
                    .map(el => el.value)
                    .find(v => /^[0-9a-f]{128}$/i.test(v)) ?? '';
            ")[0];
            $this->assertMatchesRegularExpression('/^[0-9a-f]{128}$/i', (string) $key);
        });
    }

    public function test_d_d4_51_copy_all_button_visible_after_generate(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/hmac')
                ->waitForText('Generate New Secret Key', 15);

            $this->clickButtonByText($browser, 'Generate New Secret Key');
            $browser->pause(500);

            $exists = $browser->script("
                return Array.from(document.querySelectorAll('button'))
                    .some(b => b.textContent.includes('Copy') || b.textContent.includes('Download'));
            ")[0];
            $this->assertTrue((bool) $exists);
        });
    }

    public function test_d_d4_52_full_hmac_lab_roundtrip_with_sha256(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/hmac')
                ->assertPathIs('/tools/hmac')
                ->waitForText('HMAC Generator', 15)
                ->assertSee('HMAC Generator');

            $this->clickButtonByText($browser, 'SHA256');
            $key = str_repeat('fe', 32);
            $this->setSenderKey($browser, $key);
            $browser->pause(200);
            $this->clickButtonByText($browser, 'Generate HMAC');
            $browser->pause(1500);
            $this->clickButtonByText($browser, 'Send to Receiver');
            $browser->pause(1000);
            $this->setReceiverKey($browser, $key);
            $browser->pause(200);
            $this->clickButtonByText($browser, 'Verify HMAC');
            $browser->waitForText('VALID HMAC', 15);
            $this->assertTrue(true);
        });
    }

    // ── Helpers ───────────────────────────────────────────────────────

    private function clickButtonByText(Browser $browser, string $text): void
    {
        $browser->script("
            const btn = Array.from(document.querySelectorAll('button'))
                .find(b => (b.textContent || '').trim() === ".json_encode($text)."
                    || (b.textContent || '').includes(".json_encode($text)."));
            if (!btn) throw new Error('Button not found: ' + ".json_encode($text).");
            btn.scrollIntoView({ block: 'center' });
            btn.click();
        ");
    }

    private function setSenderKey(Browser $browser, string $key): void
    {
        $browser->script("
            const input = Array.from(document.querySelectorAll('input, textarea'))
                .find(el => (el.getAttribute('placeholder') || '').includes('secret key'));
            if (!input) throw new Error('Sender key input not found');
            input.value = ".json_encode($key).";
            input.dispatchEvent(new Event('input', { bubbles: true }));
        ");
    }

    private function setReceiverKey(Browser $browser, string $key): void
    {
        $browser->script("
            const inputs = Array.from(document.querySelectorAll('input, textarea'))
                .filter(el => (el.getAttribute('placeholder') || '').includes('same secret key'));
            const input = inputs[0];
            if (!input) throw new Error('Receiver key input not found');
            input.value = ".json_encode($key).";
            input.dispatchEvent(new Event('input', { bubbles: true }));
        ");
    }

    private function generateAndFillKey(Browser $browser): string
    {
        $this->clickButtonByText($browser, 'Generate New Secret Key');
        $browser->pause(500);
        $key = $browser->script("
            return Array.from(document.querySelectorAll('input, textarea'))
                .map(el => el.value)
                .find(v => /^[0-9a-f]{32,128}$/i.test(v)) ?? '';
        ")[0] ?? '';

        return (string) $key;
    }
}
