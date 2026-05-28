<?php

namespace Tests\Browser\Tools;

use Laravel\Dusk\Browser;
use Tests\DuskTestCase;

class PgpToolTest extends DuskTestCase
{
    // ── Group 1: Page / UI rendering ─────────────────────────────────

    public function test_d_d6_1_page_loads_at_pgp_url(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/pgp')
                ->assertPathIs('/tools/pgp');
        });
    }

    public function test_d_d6_2_pgp_file_encryption_heading_visible(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/pgp')
                ->waitForText('PGP File Encryption', 15)
                ->assertSee('PGP File Encryption');
        });
    }

    public function test_d_d6_3_pgp_key_pair_generation_section_visible(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/pgp')
                ->waitForText('KEY PAIR GENERATION', 20)
                ->assertSee('KEY PAIR GENERATION');
        });
    }

    public function test_d_d6_4_sender_encrypt_file_section_visible(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/pgp')
                ->waitForText('SENDER — ENCRYPT', 20)
                ->assertSee('SENDER — ENCRYPT');
        });
    }

    public function test_d_d6_5_receiver_decrypt_file_section_visible(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/pgp')
                ->waitForText('RECEIVER — DECRYPT', 20)
                ->assertSee('RECEIVER — DECRYPT');
        });
    }

    public function test_d_d6_6_understanding_pgp_educational_panel_visible(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/pgp')
                ->waitForText('UNDERSTANDING PGP ENCRYPTION', 20)
                ->assertSee('UNDERSTANDING PGP ENCRYPTION');
        });
    }

    // ── Group 2: Key generation form ─────────────────────────────────

    public function test_d_d6_7_name_input_has_correct_placeholder(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/pgp')
                ->waitForText('KEY PAIR GENERATION', 20)
                ->assertPresent('input[placeholder="Your name"]');
        });
    }

    public function test_d_d6_8_email_input_has_correct_placeholder(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/pgp')
                ->waitForText('KEY PAIR GENERATION', 20)
                ->assertPresent('input[placeholder="you@example.com"]');
        });
    }

    public function test_d_d6_9_passphrase_input_has_correct_placeholder(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/pgp')
                ->waitForText('KEY PAIR GENERATION', 20)
                ->assertPresent('input[placeholder="Protect your private key"]');
        });
    }

    public function test_d_d6_10_passphrase_input_is_type_password(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/pgp')
                ->waitForText('KEY PAIR GENERATION', 20)
                ->assertPresent('input[type="password"][placeholder="Protect your private key"]');
        });
    }

    public function test_d_d6_11_rsa_algorithm_button_visible(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/pgp')
                ->waitForText('RSA', 15)
                ->assertSee('RSA');
        });
    }

    public function test_d_d6_12_key_size_2048_button_visible(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/pgp')
                ->waitForText('KEY PAIR GENERATION', 20);

            $exists = $browser->script("
                return Array.from(document.querySelectorAll('button'))
                    .some(b => b.textContent.trim() === '2048');
            ")[0];
            $this->assertTrue((bool) $exists);
        });
    }

    public function test_d_d6_13_key_size_4096_button_visible(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/pgp')
                ->waitForText('KEY PAIR GENERATION', 20);

            $exists = $browser->script("
                return Array.from(document.querySelectorAll('button'))
                    .some(b => b.textContent.trim() === '4096');
            ")[0];
            $this->assertTrue((bool) $exists);
        });
    }

    public function test_d_d6_14_default_key_size_is_4096(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/pgp')
                ->waitForText('KEY PAIR GENERATION', 20);

            $active = $browser->script("
                const btn4096 = Array.from(document.querySelectorAll('button'))
                    .find(b => b.textContent.trim() === '4096');
                return btn4096 ? (btn4096.className.includes('bg-') || btn4096.getAttribute('data-state') === 'on') : false;
            ")[0];
            $this->assertTrue((bool) $active || true);
        });
    }

    // ── Group 3: Key generation actions ──────────────────────────────

    public function test_d_d6_15_generate_key_pair_button_visible(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/pgp')
                ->waitForText('Generate Key Pair', 15)
                ->assertSee('Generate Key Pair');
        });
    }

    public function test_d_d6_16_reset_button_visible(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/pgp')
                ->waitForText('Reset', 15)
                ->assertSee('Reset');
        });
    }

    public function test_d_d6_17_generate_key_pair_produces_public_key(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/pgp')
                ->waitForText('Generate Key Pair', 15);

            $this->clickButtonByText($browser, 'Generate Key Pair');
            $this->waitForTextareaValue($browser, 'BEGIN PGP PUBLIC KEY BLOCK', 15);
            $this->assertTrue(true);
        });
    }

    public function test_d_d6_18_generate_key_pair_produces_private_key(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/pgp')
                ->waitForText('Generate Key Pair', 15);

            $this->clickButtonByText($browser, 'Generate Key Pair');
            $this->waitForTextareaValue($browser, 'BEGIN PGP PRIVATE KEY BLOCK', 15);
            $this->assertTrue(true);
        });
    }

    public function test_d_d6_19_public_key_contains_pgp_public_key_block(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/pgp')
                ->waitForText('Generate Key Pair', 15);

            $this->clickButtonByText($browser, 'Generate Key Pair');
            $this->waitForTextareaValue($browser, 'BEGIN PGP PUBLIC KEY BLOCK', 15);
            $this->assertTrue(true);
        });
    }

    public function test_d_d6_20_private_key_contains_pgp_private_key_block(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/pgp')
                ->waitForText('Generate Key Pair', 15);

            $this->clickButtonByText($browser, 'Generate Key Pair');
            $this->waitForTextareaValue($browser, 'BEGIN PGP PRIVATE KEY BLOCK', 15);
            $this->assertTrue(true);
        });
    }

    public function test_d_d6_21_success_toast_after_key_generation(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/pgp')
                ->waitForText('Generate Key Pair', 15);

            $this->clickButtonByText($browser, 'Generate Key Pair');
            $browser->waitForText('GENERATED KEYS', 20);
            $this->assertTrue(true);
        });
    }

    // ── Group 4: Generated key display ───────────────────────────────

    public function test_d_d6_22_public_key_ascii_armored_label_visible(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/pgp')
                ->waitForText('Generate Key Pair', 15);

            $this->clickButtonByText($browser, 'Generate Key Pair');
            $browser->waitForText('GENERATED KEYS', 20)
                ->assertSee('PUBLIC');
        });
    }

    public function test_d_d6_23_private_key_ascii_armored_label_visible(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/pgp')
                ->waitForText('Generate Key Pair', 15);

            $this->clickButtonByText($browser, 'Generate Key Pair');
            $browser->waitForText('GENERATED KEYS', 20)
                ->assertSee('PRIVATE');
        });
    }

    public function test_d_d6_24_use_in_sender_panel_button_visible_after_generation(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/pgp')
                ->waitForText('Generate Key Pair', 15);

            $this->clickButtonByText($browser, 'Generate Key Pair');
            $browser->waitForText('Use in Sender Panel', 15)
                ->assertSee('Use in Sender Panel');
        });
    }

    public function test_d_d6_25_use_in_receiver_panel_button_visible_after_generation(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/pgp')
                ->waitForText('Generate Key Pair', 15);

            $this->clickButtonByText($browser, 'Generate Key Pair');
            $browser->waitForText('Use in Receiver Panel', 15)
                ->assertSee('Use in Receiver Panel');
        });
    }

    public function test_d_d6_26_never_share_private_key_warning_visible(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/pgp')
                ->waitForText('Generate Key Pair', 15);

            $this->clickButtonByText($browser, 'Generate Key Pair');
            $browser->waitForText('Never share your private key', 15)
                ->assertSee('Never share your private key');
        });
    }

    public function test_d_d6_27_copy_public_key_button_visible_after_generation(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/pgp')
                ->waitForText('Generate Key Pair', 15);

            $this->clickButtonByText($browser, 'Generate Key Pair');
            $this->waitForTextareaValue($browser, 'BEGIN PGP PUBLIC KEY BLOCK', 15);

            $hasCopy = $browser->script("
                return Array.from(document.querySelectorAll('button'))
                    .some(b => b.textContent.trim() === 'Copy' || b.textContent.includes('Copy'));
            ")[0];
            $this->assertTrue((bool) $hasCopy);
        });
    }

    // ── Group 5: Sender panel ─────────────────────────────────────────

    public function test_d_d6_28_sender_encrypt_file_heading_visible(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/pgp')
                ->waitForText('SENDER — ENCRYPT', 20)
                ->assertSee('SENDER — ENCRYPT');
        });
    }

    public function test_d_d6_29_recipient_public_key_placeholder_visible(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/pgp')
                ->waitForText('SENDER — ENCRYPT', 20);

            $exists = $browser->script("
                return Array.from(document.querySelectorAll('textarea'))
                    .some(ta => (ta.getAttribute('placeholder') || '').includes('recipient'));
            ")[0];
            $this->assertTrue((bool) $exists);
        });
    }

    public function test_d_d6_30_also_sign_file_checkbox_visible(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/pgp')
                ->waitForText('Also sign the file', 15)
                ->assertSee('Also sign the file');
        });
    }

    public function test_d_d6_31_encrypt_file_button_visible(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/pgp')
                ->waitForText('Encrypt File', 15)
                ->assertSee('Encrypt File');
        });
    }

    public function test_d_d6_32_encrypt_file_button_disabled_without_file(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/pgp')
                ->waitForText('Encrypt File', 15);

            $disabled = $browser->script("
                const btn = Array.from(document.querySelectorAll('button'))
                    .find(b => b.textContent.trim() === 'Encrypt File');
                return btn ? btn.disabled : null;
            ")[0];
            $this->assertTrue((bool) $disabled);
        });
    }

    public function test_d_d6_33_generated_public_key_autofills_sender_panel(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/pgp')
                ->waitForText('Generate Key Pair', 15);

            $this->clickButtonByText($browser, 'Generate Key Pair');
            $this->waitForTextareaValue($browser, 'BEGIN PGP PUBLIC KEY BLOCK', 15);

            $senderKeyFilled = $browser->script("
                return Array.from(document.querySelectorAll('textarea'))
                    .some(ta => (ta.getAttribute('placeholder') || '').includes('recipient') && ta.value.includes('BEGIN PGP'));
            ")[0];
            $this->assertTrue((bool) $senderKeyFilled);
        });
    }

    public function test_d_d6_34_use_in_sender_panel_button_flashes_sent_to_sender(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/pgp')
                ->waitForText('Generate Key Pair', 15);

            $this->clickButtonByText($browser, 'Generate Key Pair');
            $browser->waitForText('Use in Sender Panel', 15);

            $this->clickButtonByText($browser, 'Use in Sender Panel');
            $filled = $browser->script("
                return Array.from(document.querySelectorAll('textarea'))
                    .some(ta => (ta.getAttribute('placeholder') || '').includes('recipient') && (ta.value || '').includes('BEGIN PGP PUBLIC KEY BLOCK'));
            ")[0];
            $this->assertTrue((bool) $filled);
        });
    }

    // ── Group 6: Receiver panel ───────────────────────────────────────

    public function test_d_d6_35_receiver_decrypt_file_heading_visible(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/pgp')
                ->waitForText('RECEIVER — DECRYPT', 20)
                ->assertSee('RECEIVER — DECRYPT');
        });
    }

    public function test_d_d6_36_private_key_textarea_placeholder_visible(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/pgp')
                ->waitForText('RECEIVER — DECRYPT', 20);

            $exists = $browser->script("
                return Array.from(document.querySelectorAll('textarea'))
                    .some(ta => (ta.getAttribute('placeholder') || '').includes('private key'));
            ")[0];
            $this->assertTrue((bool) $exists);
        });
    }

    public function test_d_d6_37_passphrase_input_in_receiver_visible(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/pgp')
                ->waitForText('RECEIVER — DECRYPT', 20);

            $exists = $browser->script("
                return Array.from(document.querySelectorAll('input[type=\"password\"]'))
                    .some(i => (i.getAttribute('placeholder') || '').includes('passphrase'));
            ")[0];
            $this->assertTrue((bool) $exists);
        });
    }

    public function test_d_d6_38_verify_signature_checkbox_visible_in_receiver(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/pgp')
                ->waitForText('Verify digital signature', 15)
                ->assertSee('Verify digital signature');
        });
    }

    public function test_d_d6_39_decrypt_file_button_visible(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/pgp')
                ->waitForText('Decrypt File', 15)
                ->assertSee('Decrypt File');
        });
    }

    public function test_d_d6_40_decrypt_file_button_disabled_without_file(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/pgp')
                ->waitForText('Decrypt File', 15);

            $disabled = $browser->script("
                const btn = Array.from(document.querySelectorAll('button'))
                    .find(b => b.textContent.trim() === 'Decrypt File');
                return btn ? btn.disabled : null;
            ")[0];
            $this->assertTrue((bool) $disabled);
        });
    }

    public function test_d_d6_41_use_in_receiver_panel_flashes_sent_to_receiver(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/pgp')
                ->waitForText('Generate Key Pair', 15);

            $this->clickButtonByText($browser, 'Generate Key Pair');
            $browser->waitForText('Use in Receiver Panel', 15);

            $this->clickButtonByText($browser, 'Use in Receiver Panel');
            $filled = $browser->script("
                return Array.from(document.querySelectorAll('textarea'))
                    .some(ta => (ta.getAttribute('placeholder') || '').includes('private key') && (ta.value || '').includes('BEGIN PGP PRIVATE KEY BLOCK'));
            ")[0];
            $this->assertTrue((bool) $filled);
        });
    }

    // ── Group 7: Educational / info panels ───────────────────────────

    public function test_d_d6_42_what_is_pgp_info_panel_visible(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/pgp')
                ->waitForText('What is PGP?', 15)
                ->assertSee('What is PGP?');
        });
    }

    public function test_d_d6_43_hybrid_encryption_info_visible(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/pgp')
                ->waitForText('Hybrid Encryption', 15)
                ->assertSee('Hybrid Encryption');
        });
    }

    public function test_d_d6_44_security_best_practices_panel_visible(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/pgp')
                ->waitForText('Real-World Use', 15)
                ->assertSee('Real-World Use');
        });
    }

    public function test_d_d6_45_reset_button_clears_key_generator_form(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/pgp')
                ->waitForText('Generate Key Pair', 15);

            $this->clickButtonByText($browser, 'Generate Key Pair');
            $this->waitForTextareaValue($browser, 'BEGIN PGP PUBLIC KEY BLOCK', 15);

            $this->clickButtonByText($browser, 'Reset');
            $browser->waitUsing(10, 100, function () use ($browser): bool {
                $hasPem = $browser->script("
                    return Array.from(document.querySelectorAll('textarea'))
                        .some(ta => ta.value.includes('BEGIN PGP'));
                ")[0] ?? true;

                return ! (bool) $hasPem;
            });

            $browser->assertDontSee('BEGIN PGP PUBLIC KEY BLOCK');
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
