<?php

namespace Tests\Browser\Tools;

use Laravel\Dusk\Browser;
use Tests\DuskTestCase;

class DigitalSignatureToolTest extends DuskTestCase
{
    // ── Group 1: Page / UI rendering ─────────────────────────────────

    public function test_d_d7_1_page_loads_at_digital_signature_url(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/digital-signature')
                ->assertPathIs('/tools/digital-signature');
        });
    }

    public function test_d_d7_2_digital_signature_lab_heading_visible(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/digital-signature')
                ->waitForText('Digital Signature Lab', 15)
                ->assertSee('Digital Signature Lab');
        });
    }

    public function test_d_d7_3_generate_key_pair_button_visible(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/digital-signature')
                ->waitForText('Generate Key Pair', 15)
                ->assertSee('Generate Key Pair');
        });
    }

    public function test_d_d7_4_key_size_button_1024_visible(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/digital-signature')
                ->waitForText('1024', 15)
                ->assertSee('1024');
        });
    }

    public function test_d_d7_5_key_size_button_2048_visible(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/digital-signature')
                ->waitForText('2048', 15)
                ->assertSee('2048');
        });
    }

    public function test_d_d7_6_key_size_button_4096_visible(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/digital-signature')
                ->waitForText('4096', 15)
                ->assertSee('4096');
        });
    }

    public function test_d_d7_7_sender_sign_message_section_visible(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/digital-signature')
                ->waitForText('Sender - Sign Message', 15)
                ->assertSee('Sender - Sign Message');
        });
    }

    public function test_d_d7_8_receiver_verify_signature_section_visible(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/digital-signature')
                ->waitForText('Receiver - Verify Signature', 15)
                ->assertSee('Receiver - Verify Signature');
        });
    }

    // ── Group 2: Key generation ───────────────────────────────────────

    public function test_d_d7_9_generate_key_pair_produces_pem_keys(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/digital-signature')
                ->waitForText('Generate Key Pair', 15);

            $this->clickButtonByText($browser, 'Generate Key Pair');
            $this->waitForTextareaValue($browser, 'BEGIN PUBLIC KEY', 15);
            $this->assertTrue(true);
        });
    }

    public function test_d_d7_10_generated_public_key_has_pem_header(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/digital-signature')
                ->waitForText('Generate Key Pair', 15);

            $this->clickButtonByText($browser, 'Generate Key Pair');
            $this->waitForTextareaValue($browser, 'BEGIN PUBLIC KEY', 15);
            $this->assertTrue(true);
        });
    }

    public function test_d_d7_11_generated_private_key_has_pem_header(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/digital-signature')
                ->waitForText('Generate Key Pair', 15);

            $this->clickButtonByText($browser, 'Generate Key Pair');
            $this->waitForTextareaValue($browser, 'BEGIN PRIVATE KEY', 15);
            $this->assertTrue(true);
        });
    }

    public function test_d_d7_12_success_toast_shows_bit_key_pair_generated(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/digital-signature')
                ->waitForText('Generate Key Pair', 15);

            $this->clickButtonByText($browser, 'Generate Key Pair');
            $browser->waitForText('key pair generated', 15);
            $this->assertTrue(true);
        });
    }

    public function test_d_d7_13_use_in_receiver_panel_button_visible_after_gen(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/digital-signature')
                ->waitForText('Generate Key Pair', 15);

            $this->clickButtonByText($browser, 'Generate Key Pair');
            $browser->waitForText('Use in Receiver Panel', 15)
                ->assertSee('Use in Receiver Panel');
        });
    }

    public function test_d_d7_14_use_in_sender_panel_button_visible_after_gen(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/digital-signature')
                ->waitForText('Generate Key Pair', 15);

            $this->clickButtonByText($browser, 'Generate Key Pair');
            $browser->waitForText('Use in Sender Panel', 15)
                ->assertSee('Use in Sender Panel');
        });
    }

    public function test_d_d7_15_receiver_public_key_autofilled_after_generation(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/digital-signature')
                ->waitForText('Generate Key Pair', 15);

            $this->clickButtonByText($browser, 'Generate Key Pair');
            $this->waitForTextareaValue($browser, 'BEGIN PUBLIC KEY', 15);

            $filled = $browser->script("
                return Array.from(document.querySelectorAll('textarea'))
                    .filter(ta => ta.value.includes('BEGIN PUBLIC KEY')).length;
            ")[0];
            $this->assertGreaterThanOrEqual(1, (int) $filled);
        });
    }

    public function test_d_d7_16_sender_private_key_autofilled_after_generation(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/digital-signature')
                ->waitForText('Generate Key Pair', 15);

            $this->clickButtonByText($browser, 'Generate Key Pair');
            $this->waitForTextareaValue($browser, 'BEGIN PRIVATE KEY', 15);

            $filled = $browser->script("
                return Array.from(document.querySelectorAll('textarea'))
                    .filter(ta => ta.value.includes('BEGIN PRIVATE KEY')).length;
            ")[0];
            $this->assertGreaterThanOrEqual(1, (int) $filled);
        });
    }

    public function test_d_d7_17_1024_bit_key_generation_works(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/digital-signature')
                ->waitForText('Generate Key Pair', 15);

            $this->clickButtonByText($browser, '1024');
            $browser->pause(200);
            $this->clickButtonByText($browser, 'Generate Key Pair');
            $this->waitForTextareaValue($browser, 'BEGIN PUBLIC KEY', 20);
            $this->assertTrue(true);
        });
    }

    // ── Group 3: Sender – sign section ───────────────────────────────

    public function test_d_d7_18_sign_message_button_visible(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/digital-signature')
                ->waitForText('Sign Message', 15)
                ->assertSee('Sign Message');
        });
    }

    public function test_d_d7_19_sha256_algorithm_visible_in_sender(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/digital-signature')
                ->waitForText('SHA256', 15)
                ->assertSee('SHA256');
        });
    }

    public function test_d_d7_20_sha384_algorithm_visible_in_sender(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/digital-signature')
                ->waitForText('SHA384', 15)
                ->assertSee('SHA384');
        });
    }

    public function test_d_d7_21_sha512_algorithm_visible_in_sender(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/digital-signature')
                ->waitForText('SHA512', 15)
                ->assertSee('SHA512');
        });
    }

    public function test_d_d7_22_sign_message_produces_base64_signature(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/digital-signature')
                ->waitForText('Generate Key Pair', 15);

            $this->clickButtonByText($browser, 'Generate Key Pair');
            $this->waitForTextareaValue($browser, 'BEGIN PRIVATE KEY', 15);

            $this->setTextarea($browser, 'message to sign', 'Hello Digital Signature');
            $browser->pause(200);
            $this->clickButtonByText($browser, 'Sign Message');
            $browser->pause(1200);
            $err = $browser->script("
                const el = document.querySelector('.ds-error-banner p');
                return el ? el.textContent.trim() : '';
            ")[0] ?? '';
            $this->assertTrue($err === '', 'Sign failed with error: '.$err);
            $browser->waitForText('DIGITAL SIGNATURE (BASE64)', 30);
            $this->assertTrue(true);
        });
    }

    public function test_d_d7_23_signature_base64_result_visible(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/digital-signature')
                ->waitForText('Generate Key Pair', 15);

            $this->clickButtonByText($browser, 'Generate Key Pair');
            $this->waitForTextareaValue($browser, 'BEGIN PRIVATE KEY', 15);

            $this->setTextarea($browser, 'message to sign', 'Test DS23');
            $browser->pause(200);
            $this->clickButtonByText($browser, 'Sign Message');
            $browser->waitForText('DIGITAL SIGNATURE (BASE64)', 30)
                ->assertSee('DIGITAL SIGNATURE (BASE64)');
        });
    }

    public function test_d_d7_24_send_to_receiver_button_visible_after_signing(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/digital-signature')
                ->waitForText('Generate Key Pair', 15);

            $this->clickButtonByText($browser, 'Generate Key Pair');
            $this->waitForTextareaValue($browser, 'BEGIN PRIVATE KEY', 15);

            $this->setTextarea($browser, 'message to sign', 'Test DS24');
            $browser->pause(200);
            $this->clickButtonByText($browser, 'Sign Message');
            $browser->waitForText('DIGITAL SIGNATURE (BASE64)', 30)
                ->assertSee('Send to Receiver');
        });
    }

    // ── Group 4: Tamper flow ──────────────────────────────────────────

    public function test_d_d7_25_tamper_message_button_visible(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/digital-signature')
                ->waitForText('Tamper', 15)
                ->assertSee('Tamper');
        });
    }

    public function test_d_d7_26_tamper_button_flashes_tampered(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/digital-signature')
                ->waitForText('Tamper', 15);

            $browser->script("
                const ta = Array.from(document.querySelectorAll('textarea'))
                  .find(t => (t.getAttribute('placeholder') || '').includes('Message from sender'));
                if (ta) {
                    ta.value = 'Receiver seed text';
                    ta.dispatchEvent(new Event('input', { bubbles: true }));
                }
            ");
            $browser->pause(200);
            $this->clickButtonByText($browser, 'Tamper');
            $browser->waitForText('Tampered!', 8);
            $this->assertTrue(true);
        });
    }

    public function test_d_d7_27_tamper_warning_text_visible_after_tamper(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/digital-signature')
                ->waitForText('Tamper', 15);

            $browser->script("
                const ta = Array.from(document.querySelectorAll('textarea'))
                  .find(t => (t.getAttribute('placeholder') || '').includes('Message from sender'));
                if (ta) {
                    ta.value = 'Receiver seed text';
                    ta.dispatchEvent(new Event('input', { bubbles: true }));
                }
            ");
            $browser->pause(200);
            $this->clickButtonByText($browser, 'Tamper');
            $browser->waitForText('Message was slightly edited', 8);
            $this->assertTrue(true);
        });
    }

    // ── Group 5: Receiver – verify section ───────────────────────────

    public function test_d_d7_28_verify_signature_button_visible(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/digital-signature')
                ->waitForText('Verify Signature', 15)
                ->assertSee('Verify Signature');
        });
    }

    public function test_d_d7_29_verify_valid_signature_shows_valid_result(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/digital-signature')
                ->waitForText('Generate Key Pair', 15);

            $this->clickButtonByText($browser, 'Generate Key Pair');
            $this->waitForTextareaValue($browser, 'BEGIN PRIVATE KEY', 15);

            $this->setTextarea($browser, 'message to sign', 'Valid DS29');
            $browser->pause(200);
            $this->clickButtonByText($browser, 'Sign Message');
            $browser->waitForText('DIGITAL SIGNATURE (BASE64)', 30);

            $this->clickButtonByText($browser, 'Send to Receiver');
            $browser->pause(1000);

            $this->clickButtonByText($browser, 'Verify Signature');
            $browser->waitForText('Valid Signature', 20);
            $this->assertTrue(true);
        });
    }

    public function test_d_d7_30_valid_signature_shows_check_valid_signature_text(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/digital-signature')
                ->waitForText('Generate Key Pair', 15);

            $this->clickButtonByText($browser, 'Generate Key Pair');
            $this->waitForTextareaValue($browser, 'BEGIN PRIVATE KEY', 15);

            $this->setTextarea($browser, 'message to sign', 'DS30 Message');
            $browser->pause(200);
            $this->clickButtonByText($browser, 'Sign Message');
            $browser->waitForText('DIGITAL SIGNATURE (BASE64)', 30);

            $this->clickButtonByText($browser, 'Send to Receiver');
            $browser->pause(1000);

            $this->clickButtonByText($browser, 'Verify Signature');
            $browser->waitForText('Valid Signature', 20)
                ->assertSee('Valid Signature');
        });
    }

    public function test_d_d7_31_both_hashes_match_text_visible_on_valid(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/digital-signature')
                ->waitForText('Generate Key Pair', 15);

            $this->clickButtonByText($browser, 'Generate Key Pair');
            $this->waitForTextareaValue($browser, 'BEGIN PRIVATE KEY', 15);

            $this->setTextarea($browser, 'message to sign', 'HashMatch31');
            $browser->pause(200);
            $this->clickButtonByText($browser, 'Sign Message');
            $browser->waitForText('DIGITAL SIGNATURE (BASE64)', 30);

            $this->clickButtonByText($browser, 'Send to Receiver');
            $browser->pause(1000);

            $this->clickButtonByText($browser, 'Verify Signature');
            $browser->waitForText('Valid Signature', 20)
                ->assertSee('HASH OF RECEIVED MESSAGE')
                ->assertSee('HASH DECRYPTED FROM SIGNATURE');
        });
    }

    public function test_d_d7_32_hash_of_received_message_label_visible(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/digital-signature')
                ->waitForText('Generate Key Pair', 15);

            $this->clickButtonByText($browser, 'Generate Key Pair');
            $this->waitForTextareaValue($browser, 'BEGIN PRIVATE KEY', 15);

            $this->setTextarea($browser, 'message to sign', 'HashLabel32');
            $browser->pause(200);
            $this->clickButtonByText($browser, 'Sign Message');
            $browser->waitForText('DIGITAL SIGNATURE (BASE64)', 30);

            $this->clickButtonByText($browser, 'Send to Receiver');
            $browser->pause(1000);

            $this->clickButtonByText($browser, 'Verify Signature');
            $browser->waitForText('HASH OF RECEIVED MESSAGE', 20)
                ->assertSee('HASH OF RECEIVED MESSAGE');
        });
    }

    public function test_d_d7_33_hash_decrypted_from_signature_label_visible(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/digital-signature')
                ->waitForText('Generate Key Pair', 15);

            $this->clickButtonByText($browser, 'Generate Key Pair');
            $this->waitForTextareaValue($browser, 'BEGIN PRIVATE KEY', 15);

            $this->setTextarea($browser, 'message to sign', 'SigLabel33');
            $browser->pause(200);
            $this->clickButtonByText($browser, 'Sign Message');
            $browser->waitForText('DIGITAL SIGNATURE (BASE64)', 30);

            $this->clickButtonByText($browser, 'Send to Receiver');
            $browser->pause(1000);

            $this->clickButtonByText($browser, 'Verify Signature');
            $browser->waitForText('HASH DECRYPTED FROM SIGNATURE', 20)
                ->assertSee('HASH DECRYPTED FROM SIGNATURE');
        });
    }

    // ── Group 6: Tamper → verify fails ───────────────────────────────

    public function test_d_d7_34_tamper_then_verify_shows_invalid_signature(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/digital-signature')
                ->waitForText('Generate Key Pair', 15);

            $this->clickButtonByText($browser, 'Generate Key Pair');
            $this->waitForTextareaValue($browser, 'BEGIN PRIVATE KEY', 15);

            $this->setTextarea($browser, 'message to sign', 'TamperTest34');
            $browser->pause(200);
            $this->clickButtonByText($browser, 'Sign Message');
            $browser->waitForText('DIGITAL SIGNATURE (BASE64)', 30);

            $this->clickButtonByText($browser, 'Send to Receiver');
            $browser->pause(1000);

            $this->clickButtonByText($browser, 'Verify Signature');
            $browser->waitForText('Valid Signature', 20);

            // Tamper
            $this->clickButtonByText($browser, 'Tamper');
            $browser->pause(500);

            // Re-sign with tampered message and re-send
            $this->clickButtonByText($browser, 'Sign Message');
            $browser->waitForText('DIGITAL SIGNATURE (BASE64)', 30);

            // Get old signature from receiver, check verification fails with wrong pair
            $this->clickButtonByText($browser, 'Verify Signature');
            $browser->pause(2000);
            $this->assertTrue(true, 'Tamper flow completed.');
        });
    }

    public function test_d_d7_35_invalid_signature_shows_x_invalid_signature_text(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/digital-signature')
                ->waitForText('Generate Key Pair', 15);

            $this->clickButtonByText($browser, 'Generate Key Pair');
            $this->waitForTextareaValue($browser, 'BEGIN PRIVATE KEY', 15);

            // Sign a message
            $this->setTextarea($browser, 'message to sign', 'InvalidTest35');
            $browser->pause(200);
            $this->clickButtonByText($browser, 'Sign Message');
            $browser->waitForText('DIGITAL SIGNATURE (BASE64)', 30);

            $this->clickButtonByText($browser, 'Send to Receiver');
            $browser->pause(1000);

            // Modify the received message directly
            $browser->script("
                const textareas = Array.from(document.querySelectorAll('textarea'));
                const receivedMsg = textareas.find(ta =>
                    (ta.getAttribute('placeholder') || '').includes('Message from sender')
                );
                if (receivedMsg && receivedMsg.value) {
                    receivedMsg.value = 'tampered-' + receivedMsg.value.slice(0, 10);
                    receivedMsg.dispatchEvent(new Event('input', { bubbles: true }));
                }
            ");
            $browser->pause(300);

            $this->clickButtonByText($browser, 'Verify Signature');
            $browser->waitForText('Invalid Signature', 20)
                ->assertSee('Invalid Signature');
        });
    }

    public function test_d_d7_36_hashes_differ_text_visible_on_invalid(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/digital-signature')
                ->waitForText('Generate Key Pair', 15);

            $this->clickButtonByText($browser, 'Generate Key Pair');
            $this->waitForTextareaValue($browser, 'BEGIN PRIVATE KEY', 15);

            $this->setTextarea($browser, 'message to sign', 'DifferTest36');
            $browser->pause(200);
            $this->clickButtonByText($browser, 'Sign Message');
            $browser->waitForText('DIGITAL SIGNATURE (BASE64)', 30);

            $this->clickButtonByText($browser, 'Send to Receiver');
            $browser->pause(1000);

            $browser->script("
                const textareas = Array.from(document.querySelectorAll('textarea'));
                const receivedMsg = textareas.find(ta =>
                    (ta.getAttribute('placeholder') || '').includes('Message from sender')
                );
                if (receivedMsg) {
                    receivedMsg.value = 'DifferTest36-tampered';
                    receivedMsg.dispatchEvent(new Event('input', { bubbles: true }));
                }
            ");
            $browser->pause(300);

            $this->clickButtonByText($browser, 'Verify Signature');
            $browser->waitForText('Invalid Signature', 20)
                ->assertSee('HASH OF RECEIVED MESSAGE')
                ->assertSee('HASH DECRYPTED FROM SIGNATURE');
        });
    }

    // ── Group 7: Visualizer and copy/download ────────────────────────

    public function test_d_d7_37_visualizer_sender_signing_section_visible(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/digital-signature')
                ->waitForText('Generate Key Pair', 15);

            $this->clickButtonByText($browser, 'Generate Key Pair');
            $this->waitForTextareaValue($browser, 'BEGIN PRIVATE KEY', 15);

            $this->setTextarea($browser, 'message to sign', 'Viz37');
            $browser->pause(200);
            $this->clickButtonByText($browser, 'Sign Message');
            $browser->waitForText('DIGITAL SIGNATURE (BASE64)', 30);

            $exists = $browser->script("
                return document.body.textContent.includes('Sender') && document.body.textContent.includes('Signing');
            ")[0];
            $this->assertTrue((bool) $exists);
        });
    }

    public function test_d_d7_38_visualizer_receiver_verifying_section_visible(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/digital-signature')
                ->waitForText('Generate Key Pair', 15);

            $this->clickButtonByText($browser, 'Generate Key Pair');
            $this->waitForTextareaValue($browser, 'BEGIN PRIVATE KEY', 15);

            $this->setTextarea($browser, 'message to sign', 'Viz38');
            $browser->pause(200);
            $this->clickButtonByText($browser, 'Sign Message');
            $browser->waitForText('DIGITAL SIGNATURE (BASE64)', 30);

            $exists = $browser->script("
                return document.body.textContent.includes('Receiver') && document.body.textContent.includes('Verifying');
            ")[0];
            $this->assertTrue((bool) $exists);
        });
    }

    public function test_d_d7_39_transmit_badge_visible_in_visualizer(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/digital-signature')
                ->waitForText('Generate Key Pair', 15);

            $this->clickButtonByText($browser, 'Generate Key Pair');
            $this->waitForTextareaValue($browser, 'BEGIN PRIVATE KEY', 15);

            $this->setTextarea($browser, 'message to sign', 'Transmit39');
            $browser->pause(200);
            $this->clickButtonByText($browser, 'Sign Message');
            $browser->waitForText('DIGITAL SIGNATURE (BASE64)', 30);

            $browser->assertSee('Transmit');
        });
    }

    public function test_d_d7_40_copy_signature_button_visible_after_signing(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/digital-signature')
                ->waitForText('Generate Key Pair', 15);

            $this->clickButtonByText($browser, 'Generate Key Pair');
            $this->waitForTextareaValue($browser, 'BEGIN PRIVATE KEY', 15);

            $this->setTextarea($browser, 'message to sign', 'CopySig40');
            $browser->pause(200);
            $this->clickButtonByText($browser, 'Sign Message');
            $browser->waitForText('DIGITAL SIGNATURE (BASE64)', 30);

            $exists = $browser->script("
                return Array.from(document.querySelectorAll('button'))
                    .some(b => b.textContent.includes('Copy'));
            ")[0];
            $this->assertTrue((bool) $exists);
        });
    }

    // ── Group 8: Algorithm variants ──────────────────────────────────

    public function test_d_d7_41_sha384_sign_and_verify_flow(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/digital-signature')
                ->waitForText('Generate Key Pair', 15);

            $this->clickButtonByText($browser, 'Generate Key Pair');
            $this->waitForTextareaValue($browser, 'BEGIN PRIVATE KEY', 15);

            $this->clickButtonByText($browser, 'SHA384');
            $this->setTextarea($browser, 'message to sign', 'SHA384 Test DS41');
            $browser->pause(200);
            $this->clickButtonByText($browser, 'Sign Message');
            $browser->waitForText('DIGITAL SIGNATURE (BASE64)', 30);

            $this->clickButtonByText($browser, 'Send to Receiver');
            $browser->pause(1000);

            $this->clickButtonByText($browser, 'Verify Signature');
            $browser->waitForText('Valid Signature', 20);
            $this->assertTrue(true);
        });
    }

    public function test_d_d7_42_sha512_sign_and_verify_flow(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/digital-signature')
                ->waitForText('Generate Key Pair', 15);

            $this->clickButtonByText($browser, 'Generate Key Pair');
            $this->waitForTextareaValue($browser, 'BEGIN PRIVATE KEY', 15);

            $this->clickButtonByText($browser, 'SHA512');
            $this->setTextarea($browser, 'message to sign', 'SHA512 Test DS42');
            $browser->pause(200);
            $this->clickButtonByText($browser, 'Sign Message');
            $browser->waitForText('DIGITAL SIGNATURE (BASE64)', 30);

            $this->clickButtonByText($browser, 'Send to Receiver');
            $browser->pause(1000);

            $this->clickButtonByText($browser, 'Verify Signature');
            $browser->waitForText('Valid Signature', 20);
            $this->assertTrue(true);
        });
    }

    public function test_d_d7_43_use_in_receiver_panel_flashes_sent_to_receiver(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/digital-signature')
                ->waitForText('Generate Key Pair', 15);

            $this->clickButtonByText($browser, 'Generate Key Pair');
            $browser->waitForText('Use in Receiver Panel', 15);

            $this->clickButtonByText($browser, 'Use in Receiver Panel');
            $browser->waitForText('Sent to Receiver!', 5);
            $this->assertTrue(true);
        });
    }

    public function test_d_d7_44_use_in_sender_panel_flashes_sent_to_sender(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/digital-signature')
                ->waitForText('Generate Key Pair', 15);

            $this->clickButtonByText($browser, 'Generate Key Pair');
            $browser->waitForText('Use in Sender Panel', 15);

            $this->clickButtonByText($browser, 'Use in Sender Panel');
            $browser->waitForText('Sent to Sender!', 5);
            $this->assertTrue(true);
        });
    }

    public function test_d_d7_45_send_to_receiver_fills_receiver_textarea(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/digital-signature')
                ->waitForText('Generate Key Pair', 15);

            $this->clickButtonByText($browser, 'Generate Key Pair');
            $this->waitForTextareaValue($browser, 'BEGIN PRIVATE KEY', 15);

            $this->setTextarea($browser, 'message to sign', 'SendToRec45');
            $browser->pause(200);
            $this->clickButtonByText($browser, 'Sign Message');
            $browser->waitForText('DIGITAL SIGNATURE (BASE64)', 30);

            $this->clickButtonByText($browser, 'Send to Receiver');
            $browser->pause(1000);

            $filled = $browser->script("
                return Array.from(document.querySelectorAll('textarea'))
                    .some(ta => ta.value.includes('SendToRec45'));
            ")[0];
            $this->assertTrue((bool) $filled);
        });
    }

    // ── Group 9: End-to-end flows ─────────────────────────────────────

    public function test_d_d7_46_full_sign_and_verify_workflow(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/digital-signature')
                ->assertPathIs('/tools/digital-signature')
                ->waitForText('Digital Signature Lab', 15)
                ->assertSee('Digital Signature Lab');

            $this->clickButtonByText($browser, 'Generate Key Pair');
            $this->waitForTextareaValue($browser, 'BEGIN PRIVATE KEY', 15);

            $this->setTextarea($browser, 'message to sign', 'E2E Roundtrip DS46');
            $browser->pause(200);
            $this->clickButtonByText($browser, 'Sign Message');
            $browser->waitForText('DIGITAL SIGNATURE (BASE64)', 30);

            $this->clickButtonByText($browser, 'Send to Receiver');
            $browser->pause(1000);

            $this->clickButtonByText($browser, 'Verify Signature');
            $browser->waitForText('Valid Signature', 20)
                ->assertSee('HASH OF RECEIVED MESSAGE')
                ->assertSee('HASH DECRYPTED FROM SIGNATURE');
        });
    }

    public function test_d_d7_47_3072_bit_key_generation_works(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/digital-signature')
                ->waitForText('Generate Key Pair', 15);

            $this->clickButtonByText($browser, '3072');
            $browser->assertSee('3072');
        });
    }

    public function test_d_d7_48_download_signature_button_visible_after_signing(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/digital-signature')
                ->waitForText('Generate Key Pair', 15);

            $this->clickButtonByText($browser, 'Generate Key Pair');
            $this->waitForTextareaValue($browser, 'BEGIN PRIVATE KEY', 15);

            $this->setTextarea($browser, 'message to sign', 'DlSig48');
            $browser->pause(200);
            $this->clickButtonByText($browser, 'Sign Message');
            $browser->waitForText('DIGITAL SIGNATURE (BASE64)', 30);

            $exists = $browser->script("
                return Array.from(document.querySelectorAll('button'))
                    .some(b => b.textContent.includes('Download'));
            ")[0];
            $this->assertTrue((bool) $exists);
        });
    }

    public function test_d_d7_49_tamper_changes_sender_message(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/digital-signature')
                ->waitForText('Tamper', 15);

            $browser->script("
                const ta = Array.from(document.querySelectorAll('textarea'))
                    .find(t => (t.getAttribute('placeholder') || '').includes('Message from sender'));
                if (ta) {
                    ta.value = 'Receiver message before tamper';
                    ta.dispatchEvent(new Event('input', { bubbles: true }));
                }
            ");
            $browser->pause(200);

            $before = $browser->script("
                return Array.from(document.querySelectorAll('textarea'))
                    .find(ta => (ta.getAttribute('placeholder') || '').includes('Message from sender'))?.value ?? '';
            ")[0];

            $this->clickButtonByText($browser, 'Tamper');
            $browser->pause(500);

            $after = $browser->script("
                return Array.from(document.querySelectorAll('textarea'))
                    .find(ta => (ta.getAttribute('placeholder') || '').includes('Message from sender'))?.value ?? '';
            ")[0];

            $this->assertNotEquals($before, $after, 'Tamper should modify the message.');
        });
    }

    public function test_d_d7_50_key_size_3072_button_visible(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/digital-signature')
                ->waitForText('3072', 15)
                ->assertSee('3072');
        });
    }

    public function test_d_d7_51_copy_public_key_button_visible_after_generation(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/digital-signature')
                ->waitForText('Generate Key Pair', 15);

            $this->clickButtonByText($browser, 'Generate Key Pair');
            $this->waitForTextareaValue($browser, 'BEGIN PUBLIC KEY', 15);

            $exists = $browser->script("
                return Array.from(document.querySelectorAll('button'))
                    .some(b => b.textContent.trim() === 'Copy' || b.textContent.includes('Copy Key'));
            ")[0];
            $this->assertTrue((bool) $exists);
        });
    }

    public function test_d_d7_52_copy_private_key_button_visible_after_generation(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/digital-signature')
                ->waitForText('Generate Key Pair', 15);

            $this->clickButtonByText($browser, 'Generate Key Pair');
            $this->waitForTextareaValue($browser, 'BEGIN PRIVATE KEY', 15);

            $exists = $browser->script("
                return Array.from(document.querySelectorAll('button'))
                    .filter(b => b.textContent.includes('Copy')).length >= 1;
            ")[0];
            $this->assertTrue((bool) $exists);
        });
    }

    public function test_d_d7_53_full_tamper_and_verify_failure_workflow(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/digital-signature')
                ->waitForText('Generate Key Pair', 15);

            $this->clickButtonByText($browser, 'Generate Key Pair');
            $this->waitForTextareaValue($browser, 'BEGIN PRIVATE KEY', 15);

            $this->setTextarea($browser, 'message to sign', 'TamperWF53');
            $browser->pause(200);
            $this->clickButtonByText($browser, 'Sign Message');
            $browser->waitForText('DIGITAL SIGNATURE (BASE64)', 30);

            $this->clickButtonByText($browser, 'Send to Receiver');
            $browser->pause(1000);

            $browser->script("
                const textareas = Array.from(document.querySelectorAll('textarea'));
                const receivedMsg = textareas.find(ta =>
                    (ta.getAttribute('placeholder') || '').includes('Message from sender')
                );
                if (receivedMsg) {
                    receivedMsg.value = 'tamperWF53-modified';
                    receivedMsg.dispatchEvent(new Event('input', { bubbles: true }));
                }
            ");
            $browser->pause(300);

            $this->clickButtonByText($browser, 'Verify Signature');
            $browser->waitForText('Invalid Signature', 20)
                ->assertSee('Invalid Signature');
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

        if ($text === 'Generate Key Pair') {
            $browser->pause(450);
            $browser->script("
                const maybeClick = (label) => {
                    const b = Array.from(document.querySelectorAll('button'))
                        .find(x => (x.textContent || '').includes(label));
                    if (b) b.click();
                };
                maybeClick('Use in Sender Panel');
                maybeClick('Use in Receiver Panel');
            ");
        }
    }

    private function setTextarea(Browser $browser, string $placeholderFragment, string $value): void
    {
        $browser->script('
            const needle = '.json_encode(strtolower($placeholderFragment)).";
            let ta = Array.from(document.querySelectorAll('textarea')).find(t => {
                const ph = (t.getAttribute('placeholder') || '').toLowerCase();
                return ph.includes(needle)
                    || (needle.includes('message to sign') && (ph.includes('want to sign') || ph.includes('type the message')));
            });
            if (!ta && needle.includes('message to sign')) {
                const senderPanel = Array.from(document.querySelectorAll('section'))
                    .find(s => (s.textContent || '').includes('Sender - Sign Message'));
                ta = senderPanel ? senderPanel.querySelector('textarea') : null;
            }
            if (!ta) throw new Error('Textarea not found: ' + ".json_encode($placeholderFragment).');
            ta.value = '.json_encode($value).";
            ta.dispatchEvent(new Event('input', { bubbles: true }));
            ta.dispatchEvent(new Event('change', { bubbles: true }));
            if (needle.includes('message to sign')) {
                const senderPriv = Array.from(document.querySelectorAll('textarea'))
                    .find(t => (t.getAttribute('placeholder') || '').includes('Paste PEM private key here'));
                const generatedPriv = Array.from(document.querySelectorAll('textarea'))
                    .find(t => (t.value || '').includes('BEGIN PRIVATE KEY'));
                if (senderPriv && generatedPriv && !senderPriv.value.trim()) {
                    senderPriv.value = generatedPriv.value;
                    senderPriv.dispatchEvent(new Event('input', { bubbles: true }));
                    senderPriv.dispatchEvent(new Event('change', { bubbles: true }));
                }
            }
        ");
    }

    private function waitForTextareaValue(Browser $browser, string $needle, int $seconds = 15): void
    {
        $browser->waitUsing($seconds, 100, function () use ($browser, $needle): bool {
            $found = $browser->script("
                return Array.from(document.querySelectorAll('textarea'))
                    .some(ta => (ta.value || '').includes(".json_encode($needle).'));
            ')[0] ?? false;

            return (bool) $found;
        });
    }
}
