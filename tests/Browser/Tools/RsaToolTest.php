<?php

namespace Tests\Browser\Tools;

use Laravel\Dusk\Browser;
use Tests\DuskTestCase;

class RsaToolTest extends DuskTestCase
{
    // ── Helpers ──────────────────────────────────────────────────────────────

    private function waitForPemKeys(Browser $browser): void
    {
        $browser->waitUsing(25, 250, function () use ($browser) {
            return (bool) ($browser->script(
                "return Array.from(document.querySelectorAll('textarea')).some(t => (t.value||'').includes('BEGIN PUBLIC KEY'))
                    && Array.from(document.querySelectorAll('textarea')).some(t => (t.value||'').includes('BEGIN PRIVATE KEY'));"
            )[0] ?? false);
        }, 'RSA key pair did not appear in textareas.');
    }

    private function generateDefaultKeys(Browser $browser): void
    {
        $this->clickButtonByText($browser, 'Generate Key Pair');
        $this->waitForPemKeys($browser);
        $browser->waitForText('key pair generated and pre-filled.', 20);
    }

    private function clickButtonByText(Browser $browser, string $text): void
    {
        $browser->script("
            const btn = Array.from(document.querySelectorAll('button'))
                .find(b => (b.textContent||'').trim().includes(".json_encode($text)."));
            if (!btn) throw new Error('Button not found: ' + ".json_encode($text).");
            btn.scrollIntoView({ block: 'center' });
            btn.click();
        ");
    }

    private function clickButtonInCard(Browser $browser, string $cardTitle, string $buttonText): void
    {
        $browser->script("
            const card = Array.from(document.querySelectorAll('div, section, article'))
                .find(el => (el.textContent||'').includes(".json_encode($cardTitle)."));
            if (!card) throw new Error('Card not found: ' + ".json_encode($cardTitle).");
            const btn = Array.from(card.querySelectorAll('button'))
                .find(b => (b.textContent||'').includes(".json_encode($buttonText)."));
            if (!btn) throw new Error('Button not found: ' + ".json_encode($buttonText).');
            btn.click();
        ');
    }

    private function clickButtonInKeySection(Browser $browser, string $sectionLabel, string $buttonText): void
    {
        $browser->script("
            const label = Array.from(document.querySelectorAll('label'))
                .find(el => (el.textContent||'').includes(".json_encode($sectionLabel)."));
            if (!label) throw new Error('Section not found: ' + ".json_encode($sectionLabel).");
            const section = label.closest('div.space-y-2');
            if (!section) throw new Error('Section container not found for: ' + ".json_encode($sectionLabel).");
            const btn = Array.from(section.querySelectorAll('button'))
                .find(b => (b.textContent||'').includes(".json_encode($buttonText)."));
            if (!btn) throw new Error('Button not found in section: ' + ".json_encode($buttonText).');
            btn.click();
        ');
    }

    private function setTextareaByPlaceholder(Browser $browser, string $fragment, string $value): void
    {
        $browser->script("
            const ta = Array.from(document.querySelectorAll('textarea'))
                .find(t => (t.getAttribute('placeholder')||'').includes(".json_encode($fragment)."));
            if (!ta) throw new Error('Textarea not found: ' + ".json_encode($fragment).');
            ta.value = '.json_encode($value).";
            ta.dispatchEvent(new Event('input', { bubbles: true }));
            ta.dispatchEvent(new Event('change', { bubbles: true }));
        ");
    }

    private function waitForTextareaValue(Browser $browser, string $needle, int $seconds = 10): void
    {
        $browser->waitUsing($seconds, 100, function () use ($browser, $needle): bool {
            $found = $browser->script("
                return Array.from(document.querySelectorAll('textarea'))
                    .some(ta => (ta.value || '').includes(".json_encode($needle).'));
            ')[0] ?? false;

            return (bool) $found;
        });
    }

    // ── Group 1: Page Load / UI (1-7) ────────────────────────────────────────

    public function test_d_d1_1_page_loads_at_correct_path(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/rsa')
                ->assertPathIs('/tools/rsa');
        });
    }

    public function test_d_d1_2_heading_rsa_encryption_lab_visible(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/rsa')
                ->waitForText('RSA Encryption Lab', 15)
                ->assertSee('RSA Encryption Lab');
        });
    }

    public function test_d_d1_3_key_generation_card_title_visible(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/rsa')
                ->waitForText('RSA Encryption Lab', 15)
                ->assertSee('Key Generation');
        });
    }

    public function test_d_d1_4_sender_encrypt_card_title_visible(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/rsa')
                ->waitForText('RSA Encryption Lab', 15)
                ->assertSee('Sender — Encrypt Message');
        });
    }

    public function test_d_d1_5_receiver_decrypt_card_title_visible(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/rsa')
                ->waitForText('RSA Encryption Lab', 15)
                ->assertSee('Receiver — Decrypt Message');
        });
    }

    public function test_d_d1_6_signer_card_title_visible(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/rsa')
                ->waitForText('RSA Encryption Lab', 15)
                ->assertSee('Signer — Sign with Private Key');
        });
    }

    public function test_d_d1_7_verifier_card_title_visible(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/rsa')
                ->waitForText('RSA Encryption Lab', 15)
                ->assertSee('Verifier — Verify with Public Key');
        });
    }

    // ── Group 2: Key Size Buttons (8-13) ─────────────────────────────────────

    public function test_d_d1_8_key_size_1024_button_visible(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/rsa')
                ->waitForText('RSA Encryption Lab', 15)
                ->assertSee('1024');
        });
    }

    public function test_d_d1_9_key_size_2048_button_visible(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/rsa')
                ->waitForText('RSA Encryption Lab', 15)
                ->assertSee('2048');
        });
    }

    public function test_d_d1_10_key_size_3072_button_visible(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/rsa')
                ->waitForText('RSA Encryption Lab', 15)
                ->assertSee('3072');
        });
    }

    public function test_d_d1_11_key_size_4096_button_visible(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/rsa')
                ->waitForText('RSA Encryption Lab', 15)
                ->assertSee('4096');
        });
    }

    public function test_d_d1_12_key_size_recommendation_text_visible(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/rsa')
                ->waitForText('RSA Encryption Lab', 15)
                ->assertSee('2048 bits recommended');
        });
    }

    public function test_d_d1_13_click_1024_key_size_button(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/rsa')
                ->waitForText('Key Size (bits)', 15);
            $this->clickButtonByText($browser, '1024');
            $browser->assertSee('1024');
        });
    }

    // ── Group 3: Key Generation (14-21) ──────────────────────────────────────

    public function test_d_d1_14_generate_key_pair_button_visible(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/rsa')
                ->waitForText('RSA Encryption Lab', 15)
                ->assertSee('Generate Key Pair');
        });
    }

    public function test_d_d1_15_generate_keys_produces_success_toast(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/rsa')
                ->waitForText('Generate Key Pair', 15);
            $this->generateDefaultKeys($browser);
            $browser->assertSee('key pair generated and pre-filled.');
        });
    }

    public function test_d_d1_16_generate_keys_toast_mentions_2048(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/rsa')
                ->waitForText('Generate Key Pair', 15);
            $this->generateDefaultKeys($browser);
            $browser->assertSee('RSA 2048-bit key pair generated and pre-filled.');
        });
    }

    public function test_d_d1_17_generated_public_key_starts_with_begin_public_key(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/rsa')
                ->waitForText('Generate Key Pair', 15);
            $this->generateDefaultKeys($browser);
            $this->waitForTextareaValue($browser, 'BEGIN PUBLIC KEY', 10);
            $this->assertTrue(true);
        });
    }

    public function test_d_d1_18_generated_private_key_starts_with_begin_private_key(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/rsa')
                ->waitForText('Generate Key Pair', 15);
            $this->generateDefaultKeys($browser);
            $this->waitForTextareaValue($browser, 'BEGIN PRIVATE KEY', 10);
            $this->assertTrue(true);
        });
    }

    public function test_d_d1_19_public_key_x509_pem_label_visible(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/rsa')
                ->waitForText('Generate Key Pair', 15);
            $this->generateDefaultKeys($browser);
            $browser->assertSee('Public Key (X.509 PEM)');
        });
    }

    public function test_d_d1_20_private_key_pkcs8_pem_label_visible(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/rsa')
                ->waitForText('Generate Key Pair', 15);
            $this->generateDefaultKeys($browser);
            $browser->assertSee('Private Key (PKCS8 PEM)');
        });
    }

    public function test_d_d1_21_copy_button_for_public_key_visible(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/rsa')
                ->waitForText('Generate Key Pair', 15);
            $this->generateDefaultKeys($browser);
            $browser->assertSee('Copy');
        });
    }

    // ── Group 4: Key Generation Actions (22-28) ───────────────────────────────

    public function test_d_d1_22_download_button_for_public_key_visible(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/rsa')
                ->waitForText('Generate Key Pair', 15);
            $this->generateDefaultKeys($browser);
            $browser->assertSee('Download');
        });
    }

    public function test_d_d1_23_use_in_sender_panel_button_visible(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/rsa')
                ->waitForText('Generate Key Pair', 15);
            $this->generateDefaultKeys($browser);
            $browser->assertSee('Use in Sender Panel');
        });
    }

    public function test_d_d1_24_use_in_receiver_panel_button_visible(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/rsa')
                ->waitForText('Generate Key Pair', 15);
            $this->generateDefaultKeys($browser);
            $browser->assertSee('Use in Receiver Panel');
        });
    }

    public function test_d_d1_25_use_in_signer_panel_button_visible(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/rsa')
                ->waitForText('Generate Key Pair', 15);
            $this->generateDefaultKeys($browser);
            $browser->assertSee('Use in Signer Panel');
        });
    }

    public function test_d_d1_26_use_in_verifier_panel_button_visible(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/rsa')
                ->waitForText('Generate Key Pair', 15);
            $this->generateDefaultKeys($browser);
            $browser->assertSee('Use in Verifier Panel');
        });
    }

    public function test_d_d1_27_click_copy_public_key_flashes_copied(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/rsa')
                ->waitForText('Generate Key Pair', 15);
            $this->generateDefaultKeys($browser);
            $browser->script("
                Object.defineProperty(navigator, 'clipboard', {
                    value: { writeText: () => Promise.resolve() },
                    configurable: true
                });
            ");
            $this->clickButtonInKeySection($browser, 'Public Key', 'Copy');
            $browser->waitForText('Copied!', 5);
            $browser->assertSee('Copied!');
        });
    }

    public function test_d_d1_28_click_copy_private_key_flashes_copied(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/rsa')
                ->waitForText('Generate Key Pair', 15);
            $this->generateDefaultKeys($browser);
            $browser->script("
                Object.defineProperty(navigator, 'clipboard', {
                    value: { writeText: () => Promise.resolve() },
                    configurable: true
                });
            ");
            $this->clickButtonInKeySection($browser, 'Private Key', 'Copy');
            $browser->waitForText('Copied!', 5);
            $browser->assertSee('Copied!');
        });
    }

    // ── Group 5: Key Size Variants (29-32) ────────────────────────────────────

    public function test_d_d1_29_generate_1024_bit_toast_message(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/rsa')
                ->waitForText('Generate Key Pair', 15);
            $this->clickButtonByText($browser, '1024');
            $this->generateDefaultKeys($browser);
            $browser->assertSee('RSA 1024-bit key pair generated and pre-filled.');
        });
    }

    public function test_d_d1_30_generate_4096_bit_toast_message(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/rsa')
                ->waitForText('Generate Key Pair', 15);
            $this->clickButtonByText($browser, '4096');
            $this->generateDefaultKeys($browser);
            $browser->assertSee('RSA 4096-bit key pair generated and pre-filled.');
        });
    }

    public function test_d_d1_31_generated_key_fills_sender_public_key(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/rsa')
                ->waitForText('Generate Key Pair', 15);
            $this->generateDefaultKeys($browser);
            $browser->waitUsing(10, 200, function () use ($browser) {
                $values = $browser->script("
                    return Array.from(document.querySelectorAll('textarea'))
                        .filter(ta => (ta.value||'').includes('BEGIN PUBLIC KEY')).length;
                ");

                return ($values[0] ?? 0) >= 1;
            }, 'Public key not filled in sender textarea');
        });
    }

    public function test_d_d1_32_click_different_key_sizes_works(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/rsa')
                ->waitForText('Key Size (bits)', 15);
            foreach ([1024, 2048, 3072] as $size) {
                $this->clickButtonByText($browser, (string) $size);
            }
            $browser->assertSee('3072');
        });
    }

    // ── Group 6: Sender Panel Inputs (33-38) ──────────────────────────────────

    public function test_d_d1_33_sender_panel_description_visible(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/rsa')
                ->waitForText('RSA Encryption Lab', 15)
                ->assertSee("recipient's public key");
        });
    }

    public function test_d_d1_34_sender_public_key_placeholder_present(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/rsa')
                ->waitForText('RSA Encryption Lab', 15)
                ->assertPresent('textarea[placeholder="Paste PEM public key here…"]');
        });
    }

    public function test_d_d1_35_sender_plaintext_placeholder_present(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/rsa')
                ->waitForText('RSA Encryption Lab', 15)
                ->assertPresent('textarea[placeholder="Type the message to encrypt…"]');
        });
    }

    public function test_d_d1_36_oaep_recommended_button_visible_in_sender(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/rsa')
                ->waitForText('RSA Encryption Lab', 15)
                ->assertSee('OAEP (Recommended)');
        });
    }

    public function test_d_d1_37_pkcs1_button_visible_in_sender(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/rsa')
                ->waitForText('RSA Encryption Lab', 15)
                ->assertSee('PKCS#1 v1.5');
        });
    }

    public function test_d_d1_38_encrypt_message_button_visible(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/rsa')
                ->waitForText('RSA Encryption Lab', 15)
                ->assertSee('Encrypt Message');
        });
    }

    // ── Group 7: Encrypt Validation (39-43) ───────────────────────────────────

    public function test_d_d1_39_encrypt_without_message_shows_error(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/rsa')
                ->waitForText('RSA Encryption Lab', 15);
            $this->clickButtonByText($browser, 'Encrypt Message');
            $browser->waitForText('Please enter a message to encrypt', 10)
                ->assertSee('Please enter a message to encrypt');
        });
    }

    public function test_d_d1_40_encrypt_without_public_key_shows_error(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/rsa')
                ->waitForText('RSA Encryption Lab', 15);
            $this->setTextareaByPlaceholder($browser, 'Type the message to encrypt', 'Hello RSA');
            $this->clickButtonByText($browser, 'Encrypt Message');
            $browser->waitForText("recipient's public key", 10)
                ->assertSee("recipient's public key");
        });
    }

    public function test_d_d1_41_encrypt_with_invalid_pem_shows_format_error(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/rsa')
                ->waitForText('RSA Encryption Lab', 15);
            $this->setTextareaByPlaceholder($browser, 'Type the message to encrypt', 'Hello RSA');
            $this->setTextareaByPlaceholder($browser, 'Paste PEM public key here', 'notvalidpem');
            $this->clickButtonByText($browser, 'Encrypt Message');
            $browser->waitForText('Invalid public key format', 10)
                ->assertSee('Invalid public key format');
        });
    }

    public function test_d_d1_42_sender_oaep_info_text_visible(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/rsa')
                ->waitForText('RSA Encryption Lab', 15)
                ->assertSee('OAEP is more secure');
        });
    }

    public function test_d_d1_43_sender_pkcs1_button_clickable(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/rsa')
                ->waitForText('PKCS#1 v1.5', 15);
            $this->clickButtonInCard($browser, 'Sender — Encrypt Message', 'PKCS#1 v1.5');
            $browser->assertSee('PKCS#1 v1.5');
        });
    }

    // ── Group 8: Encryption Flow (44-51) ──────────────────────────────────────

    public function test_d_d1_44_encrypt_with_oaep_shows_ciphertext_label(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/rsa')
                ->waitForText('Generate Key Pair', 15);
            $this->generateDefaultKeys($browser);
            $this->setTextareaByPlaceholder($browser, 'Type the message to encrypt', 'OAEP Test');
            $this->clickButtonByText($browser, 'Encrypt Message');
            $browser->waitForText('Ciphertext (Base64)', 20)
                ->assertSee('Ciphertext (Base64)');
        });
    }

    public function test_d_d1_45_encrypt_result_ciphertext_textarea_not_empty(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/rsa')
                ->waitForText('Generate Key Pair', 15);
            $this->generateDefaultKeys($browser);
            $this->setTextareaByPlaceholder($browser, 'Type the message to encrypt', 'NonEmptyTest');
            $this->clickButtonByText($browser, 'Encrypt Message');
            $browser->waitForText('Ciphertext (Base64)', 20);
            $browser->waitUsing(10, 300, function () use ($browser) {
                $count = $browser->script("
                    return Array.from(document.querySelectorAll('textarea'))
                        .filter(ta => (ta.value||'').length > 50).length;
                ");

                return ($count[0] ?? 0) > 0;
            }, 'Ciphertext textarea is empty');
        });
    }

    public function test_d_d1_46_encrypt_result_shows_copy_button(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/rsa')
                ->waitForText('Generate Key Pair', 15);
            $this->generateDefaultKeys($browser);
            $this->setTextareaByPlaceholder($browser, 'Type the message to encrypt', 'CopyTest');
            $this->clickButtonByText($browser, 'Encrypt Message');
            $browser->waitForText('Ciphertext (Base64)', 20)
                ->assertSee('Copy');
        });
    }

    public function test_d_d1_47_encrypt_result_shows_send_to_receiver_button(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/rsa')
                ->waitForText('Generate Key Pair', 15);
            $this->generateDefaultKeys($browser);
            $this->setTextareaByPlaceholder($browser, 'Type the message to encrypt', 'SendTest');
            $this->clickButtonByText($browser, 'Encrypt Message');
            $browser->waitForText('Send to Receiver', 20)
                ->assertSee('Send to Receiver');
        });
    }

    public function test_d_d1_48_send_to_receiver_flashes_sent_to_receiver(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/rsa')
                ->waitForText('Generate Key Pair', 15);
            $this->generateDefaultKeys($browser);
            $this->setTextareaByPlaceholder($browser, 'Type the message to encrypt', 'FlashTest');
            $this->clickButtonByText($browser, 'Encrypt Message');
            $browser->waitForText('Send to Receiver', 20);
            $this->clickButtonByText($browser, 'Send to Receiver');
            $browser->waitForText('Sent to Receiver!', 5)
                ->assertSee('Sent to Receiver!');
        });
    }

    public function test_d_d1_49_send_to_receiver_fills_ciphertext(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/rsa')
                ->waitForText('Generate Key Pair', 15);
            $this->generateDefaultKeys($browser);
            $this->setTextareaByPlaceholder($browser, 'Type the message to encrypt', 'FillTest');
            $this->clickButtonByText($browser, 'Encrypt Message');
            $browser->waitForText('Send to Receiver', 20);
            $this->clickButtonByText($browser, 'Send to Receiver');
            $browser->waitUsing(10, 200, function () use ($browser) {
                $val = $browser->value('textarea[placeholder="Ciphertext will auto-fill after Send, or paste manually…"]');

                return ! empty($val);
            }, 'Ciphertext not filled in receiver panel');
        });
    }

    public function test_d_d1_50_encrypt_with_pkcs1_shows_ciphertext_label(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/rsa')
                ->waitForText('Generate Key Pair', 15);
            $this->generateDefaultKeys($browser);
            $this->clickButtonInCard($browser, 'Sender — Encrypt Message', 'PKCS#1 v1.5');
            $this->setTextareaByPlaceholder($browser, 'Type the message to encrypt', 'PKCS1Test');
            $this->clickButtonByText($browser, 'Encrypt Message');
            $browser->waitForText('Ciphertext (Base64)', 20)
                ->assertSee('Ciphertext (Base64)');
        });
    }

    public function test_d_d1_51_step_visualizer_sender_encrypting_appears(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/rsa')
                ->waitForText('Generate Key Pair', 15);
            $this->generateDefaultKeys($browser);
            $this->setTextareaByPlaceholder($browser, 'Type the message to encrypt', 'VisTest');
            $this->clickButtonByText($browser, 'Encrypt Message');
            $browser->waitForText('Step-by-Step Visualization', 20)
                ->assertSee('Step-by-Step Visualization')
                ->assertSee('SENDER (ENCRYPTING)');
        });
    }

    // ── Group 9: Receiver Panel (52-59) ───────────────────────────────────────

    public function test_d_d1_52_receiver_card_description_visible(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/rsa')
                ->waitForText('RSA Encryption Lab', 15)
                ->assertSee('private key to recover');
        });
    }

    public function test_d_d1_53_receiver_ciphertext_placeholder_present(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/rsa')
                ->waitForText('RSA Encryption Lab', 15)
                ->assertPresent('textarea[placeholder="Ciphertext will auto-fill after Send, or paste manually…"]');
        });
    }

    public function test_d_d1_54_receiver_private_key_placeholder_present(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/rsa')
                ->waitForText('RSA Encryption Lab', 15);
            $count = $browser->script("
                return Array.from(document.querySelectorAll('textarea'))
                    .filter(ta => (ta.getAttribute('placeholder')||'').includes('Paste PEM private key here')).length;
            ");
            $this->assertGreaterThanOrEqual(1, $count[0]);
        });
    }

    public function test_d_d1_55_receiver_oaep_button_visible(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/rsa')
                ->waitForText('RSA Encryption Lab', 15)
                ->assertSee('OAEP (Recommended)');
        });
    }

    public function test_d_d1_56_decrypt_message_button_visible(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/rsa')
                ->waitForText('RSA Encryption Lab', 15)
                ->assertSee('Decrypt Message');
        });
    }

    public function test_d_d1_57_successful_decrypt_shows_decrypted_badge(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/rsa')
                ->waitForText('Generate Key Pair', 15);
            $this->generateDefaultKeys($browser);
            $this->setTextareaByPlaceholder($browser, 'Type the message to encrypt', 'DecryptMe');
            $this->clickButtonByText($browser, 'Encrypt Message');
            $browser->waitForText('Send to Receiver', 20);
            $this->clickButtonByText($browser, 'Send to Receiver');
            $browser->pause(300);
            $this->clickButtonByText($browser, 'Decrypt Message');
            $browser->waitForText('DECRYPTED', 20)
                ->assertSee('DECRYPTED');
        });
    }

    public function test_d_d1_58_successful_decrypt_shows_sub_message(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/rsa')
                ->waitForText('Generate Key Pair', 15);
            $this->generateDefaultKeys($browser);
            $this->setTextareaByPlaceholder($browser, 'Type the message to encrypt', 'SubMsgTest');
            $this->clickButtonByText($browser, 'Encrypt Message');
            $browser->waitForText('Send to Receiver', 20);
            $this->clickButtonByText($browser, 'Send to Receiver');
            $browser->pause(300);
            $this->clickButtonByText($browser, 'Decrypt Message');
            $browser->waitForText('Ciphertext successfully decrypted', 20)
                ->assertSee('Ciphertext successfully decrypted');
        });
    }

    public function test_d_d1_59_successful_decrypt_shows_decrypted_plaintext_label(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/rsa')
                ->waitForText('Generate Key Pair', 15);
            $this->generateDefaultKeys($browser);
            $this->setTextareaByPlaceholder($browser, 'Type the message to encrypt', 'PlaintextLabel');
            $this->clickButtonByText($browser, 'Encrypt Message');
            $browser->waitForText('Send to Receiver', 20);
            $this->clickButtonByText($browser, 'Send to Receiver');
            $browser->pause(300);
            $this->clickButtonByText($browser, 'Decrypt Message');
            $browser->waitForText('Decrypted Plaintext', 20)
                ->assertSee('Decrypted Plaintext');
        });
    }

    // ── Group 10: Tamper Ciphertext (60-63) ───────────────────────────────────

    public function test_d_d1_60_tamper_ciphertext_button_visible_in_receiver(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/rsa')
                ->waitForText('RSA Encryption Lab', 15)
                ->assertSee('Tamper Ciphertext');
        });
    }

    public function test_d_d1_61_tamper_button_enabled_after_send_to_receiver(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/rsa')
                ->waitForText('Generate Key Pair', 15);
            $this->generateDefaultKeys($browser);
            $this->setTextareaByPlaceholder($browser, 'Type the message to encrypt', 'TamperSetup');
            $this->clickButtonByText($browser, 'Encrypt Message');
            $browser->waitForText('Send to Receiver', 20);
            $this->clickButtonByText($browser, 'Send to Receiver');
            $browser->waitUsing(8, 200, function () use ($browser) {
                $disabled = $browser->script("
                    const btn = Array.from(document.querySelectorAll('button'))
                        .find(b => b.textContent.includes('Tamper Ciphertext'));
                    return btn ? btn.disabled : true;
                ");

                return $disabled[0] === false;
            }, 'Tamper Ciphertext button is still disabled');
        });
    }

    public function test_d_d1_62_tamper_ciphertext_shows_flipped_message(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/rsa')
                ->waitForText('Generate Key Pair', 15);
            $this->generateDefaultKeys($browser);
            $this->setTextareaByPlaceholder($browser, 'Type the message to encrypt', 'TamperMsg');
            $this->clickButtonByText($browser, 'Encrypt Message');
            $browser->waitForText('Send to Receiver', 20);
            $this->clickButtonByText($browser, 'Send to Receiver');
            $browser->pause(500);
            $this->clickButtonByText($browser, 'Tamper Ciphertext');
            $browser->waitForText('One base64 character was flipped', 10)
                ->assertSee('One base64 character was flipped');
        });
    }

    public function test_d_d1_63_tamper_then_decrypt_shows_failed(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/rsa')
                ->waitForText('Generate Key Pair', 15);
            $this->generateDefaultKeys($browser);
            $this->setTextareaByPlaceholder($browser, 'Type the message to encrypt', 'TamperFail');
            $this->clickButtonByText($browser, 'Encrypt Message');
            $browser->waitForText('Send to Receiver', 20);
            $this->clickButtonByText($browser, 'Send to Receiver');
            $browser->pause(500);
            $this->clickButtonByText($browser, 'Tamper Ciphertext');
            $browser->pause(200);
            $this->clickButtonByText($browser, 'Decrypt Message');
            $browser->waitForText('DECRYPTION FAILED', 20)
                ->assertSee('DECRYPTION FAILED');
        });
    }

    // ── Group 11: Signer Panel (64-69) ────────────────────────────────────────

    public function test_d_d1_64_signer_panel_description_visible(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/rsa')
                ->waitForText('RSA Encryption Lab', 15)
                ->assertSee('private key to produce a signature');
        });
    }

    public function test_d_d1_65_sign_message_placeholder_present(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/rsa')
                ->waitForText('RSA Encryption Lab', 15)
                ->assertPresent('textarea[placeholder="Type the message to sign…"]');
        });
    }

    public function test_d_d1_66_oaep_raw_rsa_button_visible_in_signer(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/rsa')
                ->waitForText('RSA Encryption Lab', 15)
                ->assertSee('OAEP (Raw RSA)');
        });
    }

    public function test_d_d1_67_pkcs1_standard_button_visible_in_signer(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/rsa')
                ->waitForText('RSA Encryption Lab', 15)
                ->assertSee('PKCS#1 v1.5 (Standard)');
        });
    }

    public function test_d_d1_68_sign_message_button_visible(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/rsa')
                ->waitForText('RSA Encryption Lab', 15)
                ->assertSee('Sign Message');
        });
    }

    public function test_d_d1_69_successful_sign_shows_signature_base64_label(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/rsa')
                ->waitForText('Generate Key Pair', 15);
            $this->generateDefaultKeys($browser);
            $this->setTextareaByPlaceholder($browser, 'Type the message to sign', 'Sign this');
            $this->clickButtonByText($browser, 'Sign Message');
            $browser->waitForText('Signature (Base64)', 20)
                ->assertSee('Signature (Base64)');
        });
    }

    // ── Group 12: Sign Validation (70-72) ─────────────────────────────────────

    public function test_d_d1_70_sign_without_message_shows_error(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/rsa')
                ->waitForText('RSA Encryption Lab', 15);
            $this->clickButtonByText($browser, 'Sign Message');
            $browser->waitForText('Please enter a message to sign', 10)
                ->assertSee('Please enter a message to sign');
        });
    }

    public function test_d_d1_71_sign_without_private_key_shows_error(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/rsa')
                ->waitForText('RSA Encryption Lab', 15);
            $this->setTextareaByPlaceholder($browser, 'Type the message to sign', 'SignMsg');
            $this->clickButtonByText($browser, 'Sign Message');
            $browser->waitForText('paste your PEM private key', 10)
                ->assertSee('paste your PEM private key');
        });
    }

    public function test_d_d1_72_sign_with_invalid_pem_shows_format_error(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/rsa')
                ->waitForText('RSA Encryption Lab', 15);
            $this->setTextareaByPlaceholder($browser, 'Type the message to sign', 'SignMsg');
            $browser->script("
                const ta = Array.from(document.querySelectorAll('textarea'))
                    .filter(t => (t.getAttribute('placeholder')||'').includes('Paste PEM private key here'))[1];
                if (ta) {
                    ta.value = 'notvalidpem';
                    ta.dispatchEvent(new Event('input', { bubbles: true }));
                }
            ");
            $this->clickButtonByText($browser, 'Sign Message');
            $browser->waitForText('Invalid private key format', 10)
                ->assertSee('Invalid private key format');
        });
    }

    // ── Group 13: Sign Flow (73-76) ───────────────────────────────────────────

    public function test_d_d1_73_sign_result_signature_textarea_not_empty(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/rsa')
                ->waitForText('Generate Key Pair', 15);
            $this->generateDefaultKeys($browser);
            $this->setTextareaByPlaceholder($browser, 'Type the message to sign', 'SigNotEmpty');
            $this->clickButtonByText($browser, 'Sign Message');
            $browser->waitForText('Signature (Base64)', 20);
            $browser->waitUsing(10, 300, function () use ($browser) {
                $count = $browser->script("
                    return Array.from(document.querySelectorAll('textarea'))
                        .filter(ta => (ta.value||'').length > 50).length;
                ");

                return ($count[0] ?? 0) > 0;
            }, 'Signature textarea is empty');
        });
    }

    public function test_d_d1_74_sign_result_shows_copy_button(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/rsa')
                ->waitForText('Generate Key Pair', 15);
            $this->generateDefaultKeys($browser);
            $this->setTextareaByPlaceholder($browser, 'Type the message to sign', 'CopySig');
            $this->clickButtonByText($browser, 'Sign Message');
            $browser->waitForText('Signature (Base64)', 20)
                ->assertSee('Copy');
        });
    }

    public function test_d_d1_75_sign_result_shows_send_to_verifier_button(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/rsa')
                ->waitForText('Generate Key Pair', 15);
            $this->generateDefaultKeys($browser);
            $this->setTextareaByPlaceholder($browser, 'Type the message to sign', 'SendSig');
            $this->clickButtonByText($browser, 'Sign Message');
            $browser->waitForText('Send to Verifier', 20)
                ->assertSee('Send to Verifier');
        });
    }

    public function test_d_d1_76_send_to_verifier_flashes_sent_to_verifier(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/rsa')
                ->waitForText('Generate Key Pair', 15);
            $this->generateDefaultKeys($browser);
            $this->setTextareaByPlaceholder($browser, 'Type the message to sign', 'FlashVerifier');
            $this->clickButtonByText($browser, 'Sign Message');
            $browser->waitForText('Send to Verifier', 20);
            $this->clickButtonByText($browser, 'Send to Verifier');
            $browser->waitForText('Sent to Verifier!', 5)
                ->assertSee('Sent to Verifier!');
        });
    }

    // ── Group 14: Verifier Panel (77-82) ──────────────────────────────────────

    public function test_d_d1_77_verifier_signature_placeholder_present(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/rsa')
                ->waitForText('RSA Encryption Lab', 15)
                ->assertPresent('textarea[placeholder="Signature will auto-fill after Send, or paste manually…"]');
        });
    }

    public function test_d_d1_78_verify_signature_button_visible(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/rsa')
                ->waitForText('RSA Encryption Lab', 15)
                ->assertSee('Verify Signature');
        });
    }

    public function test_d_d1_79_tamper_signature_button_visible(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/rsa')
                ->waitForText('RSA Encryption Lab', 15)
                ->assertSee('Tamper Signature');
        });
    }

    public function test_d_d1_80_sign_send_verify_shows_valid_signature(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/rsa')
                ->waitForText('Generate Key Pair', 15);
            $this->generateDefaultKeys($browser);
            $this->setTextareaByPlaceholder($browser, 'Type the message to sign', 'VerifyMe');
            $this->clickButtonByText($browser, 'Sign Message');
            $browser->waitForText('Send to Verifier', 20);
            $this->clickButtonByText($browser, 'Send to Verifier');
            $browser->pause(300);
            $this->clickButtonByText($browser, 'Verify Signature');
            $browser->waitForText('VALID SIGNATURE', 20)
                ->assertSee('VALID SIGNATURE');
        });
    }

    public function test_d_d1_81_tamper_signature_then_verify_shows_invalid(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/rsa')
                ->waitForText('Generate Key Pair', 15);
            $this->generateDefaultKeys($browser);
            $this->setTextareaByPlaceholder($browser, 'Type the message to sign', 'TamperSig');
            $this->clickButtonByText($browser, 'Sign Message');
            $browser->waitForText('Send to Verifier', 20);
            $this->clickButtonByText($browser, 'Send to Verifier');
            $browser->pause(500);
            $this->clickButtonByText($browser, 'Tamper Signature');
            $browser->pause(200);
            $this->clickButtonByText($browser, 'Verify Signature');
            $browser->waitForText('INVALID SIGNATURE', 20)
                ->assertSee('INVALID SIGNATURE');
        });
    }

    public function test_d_d1_82_sign_verify_visualization_heading_appears(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/rsa')
                ->waitForText('Generate Key Pair', 15);
            $this->generateDefaultKeys($browser);
            $this->setTextareaByPlaceholder($browser, 'Type the message to sign', 'VisHeading');
            $this->clickButtonByText($browser, 'Sign Message');
            $browser->waitForText('Sign & Verify Visualization', 20)
                ->assertSee('Sign & Verify Visualization');
        });
    }
}
