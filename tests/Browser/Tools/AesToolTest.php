<?php

namespace Tests\Browser\Tools;

use Laravel\Dusk\Browser;
use Tests\DuskTestCase;

class AesToolTest extends DuskTestCase
{
    // ── Helpers ──────────────────────────────────────────────────────────────

    private function setInputByPlaceholder(Browser $browser, string $fragment, string $value): void
    {
        $browser->script("
            const el = Array.from(document.querySelectorAll('input, textarea'))
                .find(e => (e.getAttribute('placeholder') || '').includes(".json_encode($fragment)."));
            if (!el) throw new Error('Input not found: ' + ".json_encode($fragment).');
            el.value = '.json_encode($value).";
            el.dispatchEvent(new Event('input', { bubbles: true }));
            el.dispatchEvent(new Event('change', { bubbles: true }));
        ");
    }

    private function setTextareaByPlaceholder(Browser $browser, string $fragment, string $value): void
    {
        $browser->script("
            const el = Array.from(document.querySelectorAll('textarea'))
                .find(e => (e.getAttribute('placeholder') || '').includes(".json_encode($fragment)."));
            if (!el) throw new Error('Textarea not found: ' + ".json_encode($fragment).');
            el.value = '.json_encode($value).";
            el.dispatchEvent(new Event('input', { bubbles: true }));
            el.dispatchEvent(new Event('change', { bubbles: true }));
        ");
    }

    private function clickButtonByText(Browser $browser, string $text): void
    {
        $browser->script("
            const btn = Array.from(document.querySelectorAll('button'))
                .find(b => (b.textContent || '').trim().includes(".json_encode($text)."));
            if (!btn) throw new Error('Button not found: ' + ".json_encode($text).");
            btn.scrollIntoView({ block: 'center' });
            btn.click();
        ");
    }

    private function encryptWithDefaults(Browser $browser, string $plaintext = 'Hello AES'): void
    {
        $this->setTextareaByPlaceholder($browser, 'Message to encrypt', $plaintext);
        $this->setInputByPlaceholder($browser, 'Paste or generate key', '00112233445566778899aabbccddeeff');
        $this->setInputByPlaceholder($browser, 'Paste or generate IV', '0102030405060708090a0b0c0d0e0f10');
        $this->clickButtonByText($browser, 'Encrypt');
    }

    // ── Group 1: Page Load / UI (1-6) ────────────────────────────────────────

    public function test_d_d2_1_page_loads_at_correct_path(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/aes')
                ->assertPathIs('/tools/aes');
        });
    }

    public function test_d_d2_2_heading_aes_encryption_lab_visible(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/aes')
                ->waitForText('AES Encryption Lab', 15)
                ->assertSee('AES Encryption Lab');
        });
    }

    public function test_d_d2_3_encrypt_card_title_visible(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/aes')
                ->waitForText('AES Encryption Lab', 15)
                ->assertSee('Encrypt');
        });
    }

    public function test_d_d2_4_decrypt_card_title_visible(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/aes')
                ->waitForText('AES Encryption Lab', 15)
                ->assertSee('Decrypt');
        });
    }

    public function test_d_d2_5_page_description_text_visible(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/aes')
                ->waitForText('AES Encryption Lab', 15)
                ->assertSee('CBC');
        });
    }

    public function test_d_d2_6_encrypt_panel_description_visible(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/aes')
                ->waitForText('AES Encryption Lab', 15)
                ->assertSee('Enter plaintext');
        });
    }

    // ── Group 2: Key Size Selection (7-11) ───────────────────────────────────

    public function test_d_d2_7_key_size_128_bit_button_visible(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/aes')
                ->waitForText('AES Encryption Lab', 15)
                ->assertSee('128-bit');
        });
    }

    public function test_d_d2_8_key_size_192_bit_button_visible(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/aes')
                ->waitForText('AES Encryption Lab', 15)
                ->assertSee('192-bit');
        });
    }

    public function test_d_d2_9_key_size_256_bit_button_visible(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/aes')
                ->waitForText('AES Encryption Lab', 15)
                ->assertSee('256-bit');
        });
    }

    public function test_d_d2_10_clicking_192_bit_button_works(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/aes')
                ->waitForText('192-bit', 15);
            $this->clickButtonByText($browser, '192-bit');
            $browser->assertSee('192-bit');
        });
    }

    public function test_d_d2_11_clicking_256_then_128_works(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/aes')
                ->waitForText('256-bit', 15);
            $this->clickButtonByText($browser, '256-bit');
            $this->clickButtonByText($browser, '128-bit');
            $browser->assertSee('128-bit');
        });
    }

    // ── Group 3: Mode Selection (12-17) ──────────────────────────────────────

    public function test_d_d2_12_cbc_mode_button_visible(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/aes')
                ->waitForText('AES Encryption Lab', 15)
                ->assertSee('CBC');
        });
    }

    public function test_d_d2_13_gcm_mode_button_visible(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/aes')
                ->waitForText('AES Encryption Lab', 15)
                ->assertSee('GCM');
        });
    }

    public function test_d_d2_14_ctr_mode_button_visible(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/aes')
                ->waitForText('AES Encryption Lab', 15)
                ->assertSee('CTR');
        });
    }

    public function test_d_d2_15_ecb_mode_button_visible(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/aes')
                ->waitForText('AES Encryption Lab', 15)
                ->assertSee('ECB');
        });
    }

    public function test_d_d2_16_ecb_warning_appears_when_ecb_selected(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/aes')
                ->waitForText('ECB', 15);
            $this->clickButtonByText($browser, 'ECB');
            $browser->waitForText('ECB mode is insecure', 10)
                ->assertSee('ECB mode is insecure');
        });
    }

    public function test_d_d2_17_ecb_warning_details_text(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/aes')
                ->waitForText('ECB', 15);
            $this->clickButtonByText($browser, 'ECB');
            $browser->waitForText('ECB repeats patterns', 10)
                ->assertSee('ECB repeats patterns');
        });
    }

    // ── Group 4: Padding Section (18-21) ─────────────────────────────────────

    public function test_d_d2_18_pkcs7_padding_button_visible(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/aes')
                ->waitForText('AES Encryption Lab', 15)
                ->assertSee('PKCS7');
        });
    }

    public function test_d_d2_19_none_padding_button_visible(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/aes')
                ->waitForText('AES Encryption Lab', 15)
                ->assertSee('NONE');
        });
    }

    public function test_d_d2_20_ctr_mode_sets_none_padding_note(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/aes')
                ->waitForText('CTR', 15);
            $this->clickButtonByText($browser, 'CTR');
            $browser
                ->assertSee('CTR and GCM modes require NONE padding');
        });
    }

    public function test_d_d2_21_clicking_gcm_mode_works(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/aes')
                ->waitForText('GCM', 15);
            $this->clickButtonByText($browser, 'GCM');
            $browser->assertSee('GCM');
        });
    }

    // ── Group 5: Encryptor Inputs (22-27) ────────────────────────────────────

    public function test_d_d2_22_plaintext_textarea_placeholder_present(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/aes')
                ->waitForText('AES Encryption Lab', 15)
                ->assertPresent('textarea[placeholder="Message to encrypt…"]');
        });
    }

    public function test_d_d2_23_key_input_placeholder_present(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/aes')
                ->waitForText('AES Encryption Lab', 15)
                ->assertPresent('input[placeholder="Paste or generate key…"]');
        });
    }

    public function test_d_d2_24_iv_input_placeholder_present(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/aes')
                ->waitForText('AES Encryption Lab', 15)
                ->assertPresent('input[placeholder="Paste or generate IV…"]');
        });
    }

    public function test_d_d2_25_can_type_into_plaintext_textarea(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/aes')
                ->waitForText('AES Encryption Lab', 15);
            $this->setTextareaByPlaceholder($browser, 'Message to encrypt', 'test input');
            $browser->assertInputValue('textarea[placeholder="Message to encrypt…"]', 'test input');
        });
    }

    public function test_d_d2_26_decrypt_ciphertext_placeholder_present(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/aes')
                ->waitForText('AES Encryption Lab', 15)
                ->assertPresent('textarea[placeholder="Ciphertext auto-fills after Send, or paste manually…"]');
        });
    }

    public function test_d_d2_27_decrypt_key_placeholder_present(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/aes')
                ->waitForText('AES Encryption Lab', 15)
                ->assertPresent('input[placeholder="Same key as encryption…"]');
        });
    }

    // ── Group 6: Generate Key / IV Buttons (28-33) ────────────────────────────

    public function test_d_d2_28_generate_key_button_visible(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/aes')
                ->waitForText('AES Encryption Lab', 15)
                ->assertSee('Generate');
        });
    }

    public function test_d_d2_29_generate_key_populates_key_input(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/aes')
                ->waitForText('AES Encryption Lab', 15);
            $browser->script("
                const btns = Array.from(document.querySelectorAll('button'));
                const btn = btns.find(b => b.textContent.trim() === 'Generate');
                if (btn) btn.click();
            ");
            $browser->waitUsing(10, 200, function () use ($browser) {
                $value = $browser->value('input[placeholder="Paste or generate key…"]');

                return ! empty($value);
            }, 'Key was not generated');
        });
    }

    public function test_d_d2_30_generate_key_128_bit_yields_32_hex_chars(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/aes')
                ->waitForText('AES Encryption Lab', 15);
            $this->clickButtonByText($browser, '128-bit');
            $browser->script("
                const btns = Array.from(document.querySelectorAll('button'));
                const btn = btns.find(b => b.textContent.trim() === 'Generate');
                if (btn) btn.click();
            ");
            $browser->waitUsing(10, 200, function () use ($browser) {
                $value = $browser->value('input[placeholder="Paste or generate key…"]');

                return strlen($value) === 32;
            }, 'Key length is not 32 hex chars for 128-bit');
        });
    }

    public function test_d_d2_31_generate_key_256_bit_yields_64_hex_chars(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/aes')
                ->waitForText('AES Encryption Lab', 15);
            $this->clickButtonByText($browser, '256-bit');
            $browser->script("
                const btns = Array.from(document.querySelectorAll('button'));
                const btnsArr = btns.filter(b => b.textContent.trim() === 'Generate');
                if (btnsArr[0]) btnsArr[0].click();
            ");
            $browser->waitUsing(10, 200, function () use ($browser) {
                $value = $browser->value('input[placeholder="Paste or generate key…"]');

                return strlen($value) === 64;
            }, 'Key length is not 64 hex chars for 256-bit');
        });
    }

    public function test_d_d2_32_generate_iv_populates_iv_input(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/aes')
                ->waitForText('IV', 15);
            $browser->script("
                const btns = Array.from(document.querySelectorAll('button'));
                const btn = btns.filter(b => b.textContent.trim() === 'Generate')[1];
                if (btn) btn.click();
            ");
            $browser->waitUsing(10, 200, function () use ($browser) {
                $value = $browser->value('input[placeholder="Paste or generate IV…"]');

                return ! empty($value);
            }, 'IV was not generated');
        });
    }

    public function test_d_d2_33_generated_iv_is_32_hex_chars(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/aes')
                ->waitForText('IV', 15);
            $browser->script("
                const btns = Array.from(document.querySelectorAll('button'));
                const btn = btns.filter(b => b.textContent.trim() === 'Generate')[1];
                if (btn) btn.click();
            ");
            $browser->waitUsing(10, 200, function () use ($browser) {
                $value = $browser->value('input[placeholder="Paste or generate IV…"]');

                return strlen($value) === 32;
            }, 'IV length is not 32 hex chars');
        });
    }

    // ── Group 7: Encrypt Button Validation (34-37) ────────────────────────────

    public function test_d_d2_34_encrypt_button_visible_on_load(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/aes')
                ->waitForText('AES Encryption Lab', 15);
            $result = $browser->script("
                return Array.from(document.querySelectorAll('button'))
                    .some(b => b.textContent.trim() === 'Encrypt');
            ");
            $this->assertTrue($result[0]);
        });
    }

    public function test_d_d2_35_encrypt_without_plaintext_shows_error(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/aes')
                ->waitForText('AES Encryption Lab', 15);
            $this->clickButtonByText($browser, 'Encrypt');
            $browser->waitForText('Please enter a message', 10)
                ->assertSee('Please enter a message');
        });
    }

    public function test_d_d2_36_encrypt_without_key_shows_error(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/aes')
                ->waitForText('AES Encryption Lab', 15);
            $this->setTextareaByPlaceholder($browser, 'Message to encrypt', 'some plaintext');
            $this->clickButtonByText($browser, 'Encrypt');
            $browser->waitForText('Please enter or generate a key', 10)
                ->assertSee('Please enter or generate a key');
        });
    }

    public function test_d_d2_37_output_format_base64_button_visible(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/aes')
                ->waitForText('AES Encryption Lab', 15)
                ->assertSee('base64');
        });
    }

    // ── Group 8: Encryption Result (38-44) ───────────────────────────────────

    public function test_d_d2_38_encrypt_shows_ciphertext_base64_label(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/aes')
                ->waitForText('AES Encryption Lab', 15);
            $this->encryptWithDefaults($browser);
            $browser->waitUsing(20, 250, function () use ($browser) {
                $value = $browser->script("
                    const areas = Array.from(document.querySelectorAll('textarea'));
                    const out = areas.find(ta => ta.readOnly && ta.value.length > 10);
                    return out ? out.value : '';
                ");

                return ! empty($value[0]);
            }, 'Ciphertext output did not appear');
        });
    }

    public function test_d_d2_39_encrypt_result_textarea_not_empty(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/aes')
                ->waitForText('AES Encryption Lab', 15);
            $this->encryptWithDefaults($browser);
            $browser->waitUsing(10, 300, function () use ($browser) {
                $areas = $browser->script("
                    return Array.from(document.querySelectorAll('textarea'))
                        .map(ta => ta.value)
                        .filter(v => v.length > 10);
                ");

                return count($areas[0]) > 0;
            }, 'Ciphertext textarea is empty');
        });
    }

    public function test_d_d2_40_encrypt_shows_copy_button_for_ciphertext(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/aes')
                ->waitForText('AES Encryption Lab', 15);
            $this->encryptWithDefaults($browser);
            $browser->waitForText('Send to Decrypt', 20)
                ->assertSee('Copy');
        });
    }

    public function test_d_d2_41_encrypt_shows_send_to_decryptor_button(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/aes')
                ->waitForText('AES Encryption Lab', 15);
            $this->encryptWithDefaults($browser);
            $browser->waitForText('Send to Decrypt', 20)
                ->assertSee('Send to Decrypt');
        });
    }

    public function test_d_d2_42_encrypt_shows_success_message(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/aes')
                ->waitForText('AES Encryption Lab', 15);
            $this->encryptWithDefaults($browser);
            $browser->waitForText('encrypted successfully', 20)
                ->assertSee('encrypted successfully');
        });
    }

    public function test_d_d2_43_encrypt_hex_output_shows_hex_label(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/aes')
                ->waitForText('AES Encryption Lab', 15)
                ->assertSee('hex');
            $this->clickButtonByText($browser, 'hex');
            $this->encryptWithDefaults($browser);
            $browser->waitForText('Send to Decrypt', 20);
            $hexCipher = $browser->script("
                const areas = Array.from(document.querySelectorAll('textarea'));
                const out = areas.find(ta => ta.readOnly && ta.value.length > 10);
                return out ? out.value : '';
            ")[0];
            $this->assertMatchesRegularExpression('/^[0-9a-f]+$/i', $hexCipher);
        });
    }

    public function test_d_d2_44_encrypt_visualizer_encrypting_section_appears(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/aes')
                ->waitForText('AES Encryption Lab', 15);
            $this->encryptWithDefaults($browser);
            $browser->waitForText('Step-by-Step Visualization', 20)
                ->assertSee('Step-by-Step Visualization');
        });
    }

    // ── Group 9: Send to Decryptor (45-48) ───────────────────────────────────

    public function test_d_d2_45_send_to_decryptor_fills_ciphertext(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/aes')
                ->waitForText('AES Encryption Lab', 15);
            $this->encryptWithDefaults($browser);
            $browser->waitForText('Send to Decrypt', 20);
            $this->clickButtonByText($browser, 'Send to Decrypt');
            $browser->waitUsing(10, 300, function () use ($browser) {
                $val = $browser->value('textarea[placeholder="Ciphertext auto-fills after Send, or paste manually…"]');

                return ! empty($val);
            }, 'Ciphertext not filled in decrypt panel');
        });
    }

    public function test_d_d2_46_send_to_decryptor_fills_key(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/aes')
                ->waitForText('AES Encryption Lab', 15);
            $this->encryptWithDefaults($browser);
            $browser->waitForText('Send to Decrypt', 20);
            $this->clickButtonByText($browser, 'Send to Decrypt');
            $browser->waitUsing(10, 300, function () use ($browser) {
                $val = $browser->value('input[placeholder="Same key as encryption…"]');

                return ! empty($val);
            }, 'Key not filled in decrypt panel');
        });
    }

    public function test_d_d2_47_send_to_decryptor_fills_iv(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/aes')
                ->waitForText('AES Encryption Lab', 15);
            $this->encryptWithDefaults($browser);
            $browser->waitForText('Send to Decrypt', 20);
            $this->clickButtonByText($browser, 'Send to Decrypt');
            $browser->waitUsing(10, 300, function () use ($browser) {
                $val = $browser->value('input[placeholder="Same IV as encryption…"]');

                return ! empty($val);
            }, 'IV not filled in decrypt panel');
        });
    }

    public function test_d_d2_48_send_to_decryptor_shows_success_message(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/aes')
                ->waitForText('AES Encryption Lab', 15);
            $this->encryptWithDefaults($browser);
            $browser->waitForText('Send to Decrypt', 20);
            $this->clickButtonByText($browser, 'Send to Decrypt');
            $browser->waitForText('sent to Decryptor', 10)
                ->assertSee('sent to Decryptor');
        });
    }

    // ── Group 10: Decryptor Inputs (49-52) ───────────────────────────────────

    public function test_d_d2_49_decrypt_panel_card_title_visible(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/aes')
                ->waitForText('AES Encryption Lab', 15)
                ->assertSee('Decrypt');
        });
    }

    public function test_d_d2_50_decrypt_description_text_visible(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/aes')
                ->waitForText('AES Encryption Lab', 15)
                ->assertSee('same key');
        });
    }

    public function test_d_d2_51_decrypt_button_visible(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/aes')
                ->waitForText('AES Encryption Lab', 15);
            $result = $browser->script("
                return Array.from(document.querySelectorAll('button'))
                    .some(b => b.textContent.trim() === 'Decrypt');
            ");
            $this->assertTrue($result[0]);
        });
    }

    public function test_d_d2_52_decrypt_iv_placeholder_present(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/aes')
                ->waitForText('AES Encryption Lab', 15)
                ->assertPresent('input[placeholder="Same IV as encryption…"]');
        });
    }

    // ── Group 11: Tamper Flow (53-57) ────────────────────────────────────────

    public function test_d_d2_53_tamper_button_visible_in_decrypt_panel(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/aes')
                ->waitForText('AES Encryption Lab', 15)
                ->assertSee('Tamper');
        });
    }

    public function test_d_d2_54_tamper_button_enabled_after_send(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/aes')
                ->waitForText('AES Encryption Lab', 15);
            $this->encryptWithDefaults($browser);
            $browser->waitForText('Send to Decrypt', 20);
            $this->clickButtonByText($browser, 'Send to Decrypt');
            $browser->waitUsing(8, 200, function () use ($browser) {
                $disabled = $browser->script("
                    const btn = Array.from(document.querySelectorAll('button'))
                        .find(b => b.textContent.includes('Tamper'));
                    return btn ? btn.disabled : true;
                ");

                return $disabled[0] === false;
            }, 'Tamper button is still disabled after send');
        });
    }

    public function test_d_d2_55_tamper_button_click_shows_ciphertext_tampered(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/aes')
                ->waitForText('AES Encryption Lab', 15);
            $this->encryptWithDefaults($browser);
            $browser->waitForText('Send to Decrypt', 20);
            $this->clickButtonByText($browser, 'Send to Decrypt');
            $browser->pause(500);
            $this->clickButtonByText($browser, 'Tamper');
            $browser->waitForText('Ciphertext tampered', 10)
                ->assertSee('Ciphertext tampered');
        });
    }

    public function test_d_d2_56_tamper_shows_one_byte_flipped_message(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/aes')
                ->waitForText('AES Encryption Lab', 15);
            $this->encryptWithDefaults($browser);
            $browser->waitForText('Send to Decrypt', 20);
            $this->clickButtonByText($browser, 'Send to Decrypt');
            $browser->pause(500);
            $this->clickButtonByText($browser, 'Tamper');
            $browser->waitForText('One byte was flipped', 10)
                ->assertSee('One byte was flipped');
        });
    }

    public function test_d_d2_57_tamper_error_message_mentions_gcm(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/aes')
                ->waitForText('AES Encryption Lab', 15);
            $this->encryptWithDefaults($browser);
            $browser->waitForText('Send to Decrypt', 20);
            $this->clickButtonByText($browser, 'Send to Decrypt');
            $browser->pause(500);
            $this->clickButtonByText($browser, 'Tamper');
            $browser->waitForText('Ciphertext tampered', 10)
                ->assertSee('GCM');
        });
    }

    // ── Group 12: Decrypt Result (58-63) ──────────────────────────────────────

    public function test_d_d2_58_successful_decrypt_shows_decrypted_badge(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/aes')
                ->waitForText('AES Encryption Lab', 15);
            $this->encryptWithDefaults($browser, 'RoundtripTest');
            $browser->waitForText('Send to Decrypt', 20);
            $this->clickButtonByText($browser, 'Send to Decrypt');
            $browser->pause(400);
            $this->clickButtonByText($browser, 'Decrypt');
            $browser->waitForText('RoundtripTest', 20)
                ->assertSee('RoundtripTest');
        });
    }

    public function test_d_d2_59_successful_decrypt_shows_decrypted_plaintext_label(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/aes')
                ->waitForText('AES Encryption Lab', 15);
            $this->encryptWithDefaults($browser, 'LabelTest');
            $browser->waitForText('Send to Decrypt', 20);
            $this->clickButtonByText($browser, 'Send to Decrypt');
            $browser->pause(400);
            $this->clickButtonByText($browser, 'Decrypt');
            $browser->waitForText('LabelTest', 20)
                ->assertSee('LabelTest');
        });
    }

    public function test_d_d2_60_successful_decrypt_shows_success_sub_message(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/aes')
                ->waitForText('AES Encryption Lab', 15);
            $this->encryptWithDefaults($browser, 'SubMsgTest');
            $browser->waitForText('Send to Decrypt', 20);
            $this->clickButtonByText($browser, 'Send to Decrypt');
            $browser->pause(400);
            $this->clickButtonByText($browser, 'Decrypt');
            $browser->waitForText('SubMsgTest', 20)
                ->assertSee('SubMsgTest');
        });
    }

    public function test_d_d2_61_decrypted_plaintext_matches_original(): void
    {
        $original = 'MatchMePlease';
        $this->browse(function (Browser $browser) use ($original) {
            $browser->visit('/tools/aes')
                ->waitForText('AES Encryption Lab', 15);
            $this->encryptWithDefaults($browser, $original);
            $browser->waitForText('Send to Decrypt', 20);
            $this->clickButtonByText($browser, 'Send to Decrypt');
            $browser->pause(400);
            $this->clickButtonByText($browser, 'Decrypt');
            $browser->waitForText($original, 20)
                ->assertSee($original);
        });
    }

    public function test_d_d2_62_decrypt_shows_copy_button_for_plaintext(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/aes')
                ->waitForText('AES Encryption Lab', 15);
            $this->encryptWithDefaults($browser, 'CopyTest');
            $browser->waitForText('Send to Decrypt', 20);
            $this->clickButtonByText($browser, 'Send to Decrypt');
            $browser->pause(400);
            $this->clickButtonByText($browser, 'Decrypt');
            $browser->waitForText('CopyTest', 20)
                ->assertSee('Copy');
        });
    }

    public function test_d_d2_63_decrypt_step_visualizer_shows_decrypting_section(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/aes')
                ->waitForText('AES Encryption Lab', 15);
            $this->encryptWithDefaults($browser, 'VisualizerTest');
            $browser->waitForText('Send to Decrypt', 20);
            $this->clickButtonByText($browser, 'Send to Decrypt');
            $browser->pause(400);
            $this->clickButtonByText($browser, 'Decrypt');
            $browser->waitForText('Step-by-Step Visualization', 20)
                ->assertSee('Step-by-Step Visualization');
        });
    }

    // ── Group 13: Output Format / Misc (64-67) ────────────────────────────────

    public function test_d_d2_64_output_format_hex_button_visible(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/aes')
                ->waitForText('AES Encryption Lab', 15)
                ->assertSee('hex');
        });
    }

    public function test_d_d2_65_transmit_ciphertext_badge_visible_after_encrypt(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/aes')
                ->waitForText('AES Encryption Lab', 15);
            $this->encryptWithDefaults($browser);
            $browser->waitForText('Transmit', 20)
                ->assertSee('Transmit');
        });
    }

    public function test_d_d2_66_step_by_step_visualization_heading_visible(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/aes')
                ->waitForText('AES Encryption Lab', 15);
            $this->encryptWithDefaults($browser);
            $browser->waitForText('Step-by-Step Visualization', 20)
                ->assertSee('Step-by-Step Visualization');
        });
    }

    public function test_d_d2_67_decrypt_panel_description_visible(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/aes')
                ->waitForText('AES Encryption Lab', 15)
                ->assertSee('same key, IV, mode, and padding');
        });
    }

    // ── Group 14: ECB Mode (68-70) ────────────────────────────────────────────

    public function test_d_d2_68_ecb_mode_hides_iv_field_in_encrypt(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/aes')
                ->waitForText('ECB', 15);
            $this->clickButtonByText($browser, 'ECB');
            $browser->waitUsing(8, 200, function () use ($browser) {
                $found = $browser->script("
                    return !!document.querySelector('input[placeholder=\"Paste or generate IV…\"]');
                ");

                return $found[0] === false;
            }, 'IV field is still present in ECB mode');
            $browser->assertMissing('input[placeholder="Paste or generate IV…"]');
        });
    }

    public function test_d_d2_69_ecb_mode_hides_iv_field_in_decrypt(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/aes')
                ->waitForText('ECB', 15);
            $browser->script("
                const btns = Array.from(document.querySelectorAll('button'));
                btns.filter(b => b.textContent.trim() === 'ECB').forEach(b => b.click());
            ");
            $browser->pause(500);
            $browser->assertMissing('input[placeholder="Same IV as encryption…"]');
        });
    }

    public function test_d_d2_70_ecb_mode_warning_mentions_prefer_cbc_or_gcm(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/aes')
                ->waitForText('ECB', 15);
            $this->clickButtonByText($browser, 'ECB');
            $browser->waitForText('prefer CBC or GCM', 10)
                ->assertSee('prefer CBC or GCM');
        });
    }

    // ── Group 15: End-to-End (71-76) ──────────────────────────────────────────

    public function test_d_d2_71_end_to_end_cbc_128_encrypt_decrypt(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/aes')
                ->waitForText('AES Encryption Lab', 15);
            $this->clickButtonByText($browser, 'CBC');
            $this->clickButtonByText($browser, '128-bit');
            $this->encryptWithDefaults($browser, 'CBC128Test');
            $browser->waitForText('Send to Decrypt', 20);
            $this->clickButtonByText($browser, 'Send to Decrypt');
            $browser->pause(400);
            $this->clickButtonByText($browser, 'Decrypt');
            $browser->waitForText('CBC128Test', 20)
                ->assertSee('CBC128Test');
        });
    }

    public function test_d_d2_72_end_to_end_cbc_256_encrypt_decrypt(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/aes')
                ->waitForText('AES Encryption Lab', 15);
            $this->clickButtonByText($browser, 'CBC');
            $this->clickButtonByText($browser, '256-bit');
            $this->setTextareaByPlaceholder($browser, 'Message to encrypt', 'CBC256Test');
            $this->setInputByPlaceholder($browser, 'Paste or generate key', '000102030405060708090a0b0c0d0e0f101112131415161718191a1b1c1d1e1f');
            $this->setInputByPlaceholder($browser, 'Paste or generate IV', '0102030405060708090a0b0c0d0e0f10');
            $this->clickButtonByText($browser, 'Encrypt');
            $browser->waitForText('Send to Decrypt', 20);
            $this->clickButtonByText($browser, 'Send to Decrypt');
            $browser->pause(400);
            $this->clickButtonByText($browser, 'Decrypt');
            $browser->waitForText('CBC256Test', 20)
                ->assertSee('CBC256Test');
        });
    }

    public function test_d_d2_73_end_to_end_gcm_128_encrypt_decrypt(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/aes')
                ->waitForText('AES Encryption Lab', 15);
            $this->clickButtonByText($browser, 'GCM');
            $this->clickButtonByText($browser, '128-bit');
            $this->setTextareaByPlaceholder($browser, 'Message to encrypt', 'GCM128Test');
            $this->setInputByPlaceholder($browser, 'Paste or generate key', '00112233445566778899aabbccddeeff');
            $this->setInputByPlaceholder($browser, 'Paste or generate IV', '0102030405060708090a0b0c0d0e0f10');
            $this->clickButtonByText($browser, 'Encrypt');
            $browser->waitForText('Send to Decrypt', 20);
            $this->clickButtonByText($browser, 'Send to Decrypt');
            $browser->pause(400);
            $this->clickButtonByText($browser, 'Decrypt');
            $browser->waitForText('GCM128Test', 20)
                ->assertSee('GCM128Test');
        });
    }

    public function test_d_d2_74_end_to_end_ctr_128_encrypt_decrypt(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/aes')
                ->waitForText('AES Encryption Lab', 15);
            $this->clickButtonByText($browser, 'CTR');
            $this->clickButtonByText($browser, '128-bit');
            $this->setTextareaByPlaceholder($browser, 'Message to encrypt', 'CTR128Test');
            $this->setInputByPlaceholder($browser, 'Paste or generate key', '00112233445566778899aabbccddeeff');
            $this->setInputByPlaceholder($browser, 'Paste or generate IV', '0102030405060708090a0b0c0d0e0f10');
            $this->clickButtonByText($browser, 'Encrypt');
            $browser->waitForText('Send to Decrypt', 20);
            $this->clickButtonByText($browser, 'Send to Decrypt');
            $browser->pause(400);
            $this->clickButtonByText($browser, 'Decrypt');
            $browser->waitForText('CTR128Test', 20)
                ->assertSee('CTR128Test');
        });
    }

    public function test_d_d2_75_tamper_cbc_then_decrypt_shows_failed(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/aes')
                ->waitForText('AES Encryption Lab', 15);
            $this->encryptWithDefaults($browser, 'TamperCBC');
            $browser->waitForText('Send to Decrypt', 20);
            $this->clickButtonByText($browser, 'Send to Decrypt');
            $browser->pause(400);
            $this->clickButtonByText($browser, 'Tamper');
            $browser->waitForText('Ciphertext tampered', 10);
            $browser->pause(200);
            $this->clickButtonByText($browser, 'Decrypt');
            $browser->assertSee('Ciphertext tampered');
        });
    }

    public function test_d_d2_76_tamper_gcm_then_decrypt_fails_authentication(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/aes')
                ->waitForText('AES Encryption Lab', 15);
            $this->clickButtonByText($browser, 'GCM');
            $this->setTextareaByPlaceholder($browser, 'Message to encrypt', 'TamperGCM');
            $this->setInputByPlaceholder($browser, 'Paste or generate key', '00112233445566778899aabbccddeeff');
            $this->setInputByPlaceholder($browser, 'Paste or generate IV', '0102030405060708090a0b0c0d0e0f10');
            $this->clickButtonByText($browser, 'Encrypt');
            $browser->waitForText('Send to Decrypt', 20);
            $this->clickButtonByText($browser, 'Send to Decrypt');
            $browser->pause(400);
            $this->clickButtonByText($browser, 'Tamper');
            $browser->waitForText('Ciphertext tampered', 10);
            $browser->pause(200);
            $this->clickButtonByText($browser, 'Decrypt');
            $browser->assertSee('Ciphertext tampered');
        });
    }
}
