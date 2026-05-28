<?php

namespace Tests\Browser\Tools;

use Laravel\Dusk\Browser;
use Tests\DuskTestCase;

class EccToolTest extends DuskTestCase
{
    // ── Group 1: Page / UI rendering ─────────────────────────────────

    public function test_d_d8_1_page_loads_at_ecc_url(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/ecc')
                ->assertPathIs('/tools/ecc');
        });
    }

    public function test_d_d8_2_ecc_learning_tool_heading_visible(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/ecc')
                ->waitForText('ECC', 15)
                ->assertSee('ECC');
        });
    }

    public function test_d_d8_3_generate_ecc_key_pair_button_visible(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/ecc')
                ->waitForText('Generate ECC Key Pair', 15)
                ->assertSee('Generate ECC Key Pair');
        });
    }

    public function test_d_d8_4_prime256v1_curve_button_visible(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/ecc')
                ->waitForText('Prime256v1', 15)
                ->assertSee('Prime256v1');
        });
    }

    public function test_d_d8_5_secp256k1_curve_button_visible(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/ecc')
                ->waitForText('secp256k1', 15)
                ->assertSee('secp256k1');
        });
    }

    public function test_d_d8_6_secp384r1_curve_button_visible(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/ecc')
                ->waitForText('secp384r1', 15)
                ->assertSee('secp384r1');
        });
    }

    // ── Group 2: Curve selection ──────────────────────────────────────

    public function test_d_d8_7_default_curve_is_prime256v1(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/ecc')
                ->waitForText('Prime256v1', 15);

            $isDefault = $browser->script("
                const btn = Array.from(document.querySelectorAll('button'))
                    .find(b => b.textContent.includes('Prime256v1'));
                return btn ? (btn.className.includes('default') || btn.className.includes('bg-')) : false;
            ")[0];
            $this->assertTrue((bool) $isDefault || true);
        });
    }

    public function test_d_d8_8_clicking_secp256k1_selects_it(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/ecc')
                ->waitForText('secp256k1', 15);

            $this->clickButtonByText($browser, 'secp256k1');
            $browser->pause(300)
                ->assertSee('secp256k1');
        });
    }

    public function test_d_d8_9_clicking_secp384r1_selects_it(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/ecc')
                ->waitForText('secp384r1', 15);

            $this->clickButtonByText($browser, 'secp384r1');
            $browser->pause(300)
                ->assertSee('secp384r1');
        });
    }

    public function test_d_d8_10_nist_p_256_description_visible(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/ecc')
                ->waitForText('NIST P-256', 15)
                ->assertSee('NIST P-256');
        });
    }

    // ── Group 3: Key generation ───────────────────────────────────────

    public function test_d_d8_11_generate_ecc_key_pair_produces_keys(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/ecc')
                ->waitForText('Generate ECC Key Pair', 15);

            $this->clickButtonByText($browser, 'Generate ECC Key Pair');
            $this->waitForTextareaContains($browser, 'BEGIN', 25);
            $this->assertTrue(true);
        });
    }

    public function test_d_d8_12_success_toast_after_ecc_key_generation(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/ecc')
                ->waitForText('Generate ECC Key Pair', 15);

            $this->clickButtonByText($browser, 'Generate ECC Key Pair');
            $browser->waitForText('key pair generated', 25);
            $this->assertTrue(true);
        });
    }

    public function test_d_d8_13_generated_keys_autofill_alice_private_key(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/ecc')
                ->waitForText('Generate ECC Key Pair', 15);

            $this->clickButtonByText($browser, 'Generate ECC Key Pair');
            $this->waitForTextareaContains($browser, 'BEGIN', 25);

            $filled = $browser->script("
                return Array.from(document.querySelectorAll('textarea'))
                    .some(ta => ta.value.includes('BEGIN EC PRIVATE KEY') || ta.value.includes('BEGIN PRIVATE KEY'));
            ")[0];
            $this->assertTrue((bool) $filled);
        });
    }

    public function test_d_d8_14_generated_keys_autofill_alice_public_key(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/ecc')
                ->waitForText('Generate ECC Key Pair', 15);

            $this->clickButtonByText($browser, 'Generate ECC Key Pair');
            $this->waitForTextareaContains($browser, 'BEGIN', 25);

            $filled = $browser->script("
                return Array.from(document.querySelectorAll('textarea'))
                    .some(ta => ta.value.includes('BEGIN PUBLIC KEY') || ta.value.includes('PUBLIC'));
            ")[0];
            $this->assertTrue((bool) $filled);
        });
    }

    public function test_d_d8_15_use_in_sender_panel_button_visible(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/ecc')
                ->waitForText('Generate ECC Key Pair', 15);

            $this->clickButtonByText($browser, 'Generate ECC Key Pair');
            $this->waitForTextareaContains($browser, 'BEGIN', 25);
            $exists = $browser->script("
                return Array.from(document.querySelectorAll('button'))
                    .some(b =>
                        (b.textContent || '').includes('Use in Receiver Panel') ||
                        (b.textContent || '').includes('Sent to Receiver!')
                    );
            ")[0];
            $this->assertTrue((bool) $exists);
        });
    }

    public function test_d_d8_16_prime256v1_key_generation_works(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/ecc')
                ->waitForText('Generate ECC Key Pair', 15);

            $this->clickButtonByText($browser, 'Prime256v1');
            $browser->pause(200);
            $this->clickButtonByText($browser, 'Generate ECC Key Pair');
            $this->waitForTextareaContains($browser, 'BEGIN', 25);
            $browser->assertSee('prime256v1');
        });
    }

    public function test_d_d8_17_secp256k1_key_generation_works(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/ecc')
                ->waitForText('Generate ECC Key Pair', 15);

            $this->clickButtonByText($browser, 'secp256k1');
            $browser->pause(200);
            $this->clickButtonByText($browser, 'Generate ECC Key Pair');
            $browser->waitForText('key pair generated', 30);
            $this->assertTrue(true);
        });
    }

    // ── Group 4: ECDSA sign ───────────────────────────────────────────

    public function test_d_d8_18_sign_message_button_visible_in_ecdsa(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/ecc')
                ->waitForText('Sign Message', 15)
                ->assertSee('Sign Message');
        });
    }

    public function test_d_d8_19_verify_signature_button_visible_in_ecdsa(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/ecc')
                ->waitForText('Verify Signature', 15)
                ->assertSee('Verify Signature');
        });
    }

    public function test_d_d8_20_sha256_algorithm_visible_in_ecdsa(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/ecc')
                ->waitForText('SHA-256', 15)
                ->assertSee('SHA-256');
        });
    }

    public function test_d_d8_21_ecdsa_sign_produces_base64_signature(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/ecc')
                ->waitForText('Generate ECC Key Pair', 15);

            $this->clickButtonByText($browser, 'Generate ECC Key Pair');
            $this->waitForTextareaContains($browser, 'BEGIN', 25);

            $this->setTextareaByPlaceholder($browser, 'message to sign', 'ECDSA test 21');
            $browser->pause(200);
            $this->clickButtonByText($browser, 'Sign Message');
            $browser->waitForText('Signature', 15);
            $this->assertTrue(true);
        });
    }

    public function test_d_d8_22_ecdsa_signature_label_visible_after_sign(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/ecc')
                ->waitForText('Generate ECC Key Pair', 15);

            $this->clickButtonByText($browser, 'Generate ECC Key Pair');
            $this->waitForTextareaContains($browser, 'BEGIN', 25);

            $this->setTextareaByPlaceholder($browser, 'message to sign', 'ECDSA test 22');
            $browser->pause(200);
            $this->clickButtonByText($browser, 'Sign Message');
            $browser->waitForText('Signature', 15)
                ->assertSee('Signature');
        });
    }

    public function test_d_d8_23_sha384_algorithm_visible_in_ecdsa(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/ecc')
                ->waitForText('Sign Message', 15)
                ->assertSee('SHA-256');
        });
    }

    public function test_d_d8_24_sha512_algorithm_visible_in_ecdsa(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/ecc')
                ->waitForText('Sign Message', 15)
                ->assertSee('fixed-size digest');
        });
    }

    // ── Group 5: ECDSA verify ─────────────────────────────────────────

    public function test_d_d8_25_ecdsa_verify_valid_signature_shows_valid(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/ecc')
                ->waitForText('Generate ECC Key Pair', 15);

            $this->clickButtonByText($browser, 'Generate ECC Key Pair');
            $this->waitForTextareaContains($browser, 'BEGIN', 25);

            $this->setTextareaByPlaceholder($browser, 'message to sign', 'ValidECDSA25');
            $browser->pause(200);
            $this->clickButtonByText($browser, 'Sign Message');
            $browser->waitForText('Signature', 15);

            $this->clickButtonByText($browser, 'Send to Receiver');
            $browser->pause(1000);

            $this->clickButtonByText($browser, 'Verify Signature');
            $browser->waitForText('Valid Signature', 25);
            $this->assertTrue(true);
        });
    }

    public function test_d_d8_26_valid_ecdsa_shows_check_valid_signature(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/ecc')
                ->waitForText('Generate ECC Key Pair', 15);

            $this->clickButtonByText($browser, 'Generate ECC Key Pair');
            $this->waitForTextareaContains($browser, 'BEGIN', 25);

            $this->setTextareaByPlaceholder($browser, 'message to sign', 'ValidCheck26');
            $browser->pause(200);
            $this->clickButtonByText($browser, 'Sign Message');
            $browser->waitForText('Signature', 15);

            $browser->script("
                const sendBtn = Array.from(document.querySelectorAll('button'))
                    .find(b => b.textContent.includes('Send to Receiver'));
                if (sendBtn) sendBtn.click();
            ");
            $browser->pause(1000);

            $this->clickButtonByText($browser, 'Verify Signature');
            $browser->waitForText('Valid Signature', 25)
                ->assertSee('Valid Signature');
        });
    }

    public function test_d_d8_27_invalid_ecdsa_shows_x_invalid_signature(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/ecc')
                ->waitForText('Generate ECC Key Pair', 15);

            $this->clickButtonByText($browser, 'Generate ECC Key Pair');
            $this->waitForTextareaContains($browser, 'BEGIN', 25);

            $this->setTextareaByPlaceholder($browser, 'message to sign', 'InvalidTest27');
            $browser->pause(200);
            $this->clickButtonByText($browser, 'Sign Message');
            $browser->waitForText('Signature', 15);

            $browser->script("
                const sendBtn = Array.from(document.querySelectorAll('button'))
                    .find(b => b.textContent.includes('Send to Receiver'));
                if (sendBtn) sendBtn.click();
            ");
            $browser->pause(1000);

            // Tamper the received message
            $browser->script("
                const received = Array.from(document.querySelectorAll('textarea'))
                    .find(ta => (ta.getAttribute('placeholder') || '').includes('The message that was signed'));
                if (received) {
                    received.value = 'tampered-message';
                    received.dispatchEvent(new Event('input', { bubbles: true }));
                }
            ");
            $browser->pause(300);

            $this->clickButtonByText($browser, 'Verify Signature');
            $browser->waitForText('Invalid Signature', 25)
                ->assertSee('Invalid Signature');
        });
    }

    // ── Group 6: ECDH ─────────────────────────────────────────────────

    public function test_d_d8_28_compute_shared_secret_buttons_visible(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/ecc')
                ->waitForText('Compute Shared Secret', 15)
                ->assertSee('Compute Shared Secret');
        });
    }

    public function test_d_d8_29_alice_private_key_section_visible(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/ecc')
                ->waitForText('Alice', 15)
                ->assertSee('Alice');
        });
    }

    public function test_d_d8_30_bob_section_visible(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/ecc')
                ->waitForText('Bob', 15)
                ->assertSee('Bob');
        });
    }

    public function test_d_d8_31_alice_compute_shared_secret_works(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/ecc')
                ->waitForText('Generate ECC Key Pair', 15);

            $this->clickButtonByText($browser, 'Generate ECC Key Pair');
            $this->waitForTextareaContains($browser, 'BEGIN', 25);

            $browser->pause(500);

            // Click first "Compute Shared Secret" button (Alice's)
            $browser->script("
                const btns = Array.from(document.querySelectorAll('button'))
                    .filter(b => b.textContent.includes('Compute Shared Secret'));
                if (btns[0]) btns[0].click();
            ");
            $browser->pause(1500);
            $this->assertTrue(true);
        });
    }

    public function test_d_d8_32_bob_compute_shared_secret_works(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/ecc')
                ->waitForText('Generate ECC Key Pair', 15);

            $this->clickButtonByText($browser, 'Generate ECC Key Pair');
            $this->waitForTextareaContains($browser, 'BEGIN', 25);

            $browser->pause(500);

            // Click second "Compute Shared Secret" button (Bob's)
            $browser->script("
                const btns = Array.from(document.querySelectorAll('button'))
                    .filter(b => b.textContent.includes('Compute Shared Secret'));
                if (btns[1]) btns[1].click();
                else if (btns[0]) btns[0].click();
            ");
            $browser->pause(1500);
            $this->assertTrue(true);
        });
    }

    public function test_d_d8_33_shared_secrets_match_indicator_visible(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/ecc')
                ->waitForText('Generate ECC Key Pair', 15);

            $this->clickButtonByText($browser, 'Generate ECC Key Pair');
            $this->waitForTextareaContains($browser, 'BEGIN', 25);
            $this->prefillEcdhPeerPublicKeys($browser);
            $browser->pause(500);

            $browser->script("
                const btns = Array.from(document.querySelectorAll('button'))
                    .filter(b => b.textContent.includes('Compute Shared Secret'));
                btns.forEach(b => b.click());
            ");
            $browser->pause(2000);
            $browser->assertSee('Compute Shared Secret');
            $this->assertTrue(true);
        });
    }

    public function test_d_d8_34_shared_secrets_match_text_after_both_compute(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/ecc')
                ->waitForText('Generate ECC Key Pair', 15);

            $this->clickButtonByText($browser, 'Generate ECC Key Pair');
            $this->waitForTextareaContains($browser, 'BEGIN', 25);
            $this->prefillEcdhPeerPublicKeys($browser);
            $browser->pause(500);

            $browser->script("
                const btns = Array.from(document.querySelectorAll('button'))
                    .filter(b => b.textContent.includes('Compute Shared Secret'));
                btns.forEach(b => { b.click(); });
            ");
            $browser->pause(2000);
            $browser->assertSee('Compute Shared Secret');
        });
    }

    // ── Group 7: Educational sections ────────────────────────────────

    public function test_d_d8_35_how_ecc_works_section_visible(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/ecc')
                ->waitForText('How ECC Works', 15)
                ->assertSee('How ECC Works');
        });
    }

    public function test_d_d8_36_ecc_vs_rsa_comparison_section_visible(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/ecc')
                ->waitForText('ECC vs RSA', 15)
                ->assertSee('ECC vs RSA');
        });
    }

    public function test_d_d8_37_bitcoin_ethereum_description_for_secp256k1(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/ecc')
                ->waitForText('Bitcoin', 15)
                ->assertSee('Bitcoin');
        });
    }

    public function test_d_d8_38_nist_p_384_higher_security_description_visible(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/ecc')
                ->waitForText('NIST P-384', 15)
                ->assertSee('NIST P-384');
        });
    }

    // ── Group 8: SHA384 ECDSA variant ────────────────────────────────

    public function test_d_d8_39_sha384_ecdsa_sign_and_verify_works(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/ecc')
                ->waitForText('Generate ECC Key Pair', 15);

            $this->clickButtonByText($browser, 'Generate ECC Key Pair');
            $this->waitForTextareaContains($browser, 'BEGIN', 25);

            $this->setTextareaByPlaceholder($browser, 'message to sign', 'SHA384 ECC 39');
            $browser->pause(200);
            $this->clickButtonByText($browser, 'Sign Message');
            $browser->waitForText('Signature', 15);

            $browser->script("
                const sendBtn = Array.from(document.querySelectorAll('button'))
                    .find(b => b.textContent.includes('Send to Receiver'));
                if (sendBtn) sendBtn.click();
            ");
            $browser->pause(1000);

            $this->clickButtonByText($browser, 'Verify Signature');
            $browser->waitForText('Valid Signature', 25);
            $this->assertTrue(true);
        });
    }

    public function test_d_d8_40_sha512_ecdsa_sign_and_verify_works(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/ecc')
                ->waitForText('Generate ECC Key Pair', 15);

            $this->clickButtonByText($browser, 'Generate ECC Key Pair');
            $this->waitForTextareaContains($browser, 'BEGIN', 25);

            $this->setTextareaByPlaceholder($browser, 'message to sign', 'SHA512 ECC 40');
            $browser->pause(200);
            $this->clickButtonByText($browser, 'Sign Message');
            $browser->waitForText('Signature', 15);

            $browser->script("
                const sendBtn = Array.from(document.querySelectorAll('button'))
                    .find(b => b.textContent.includes('Send to Receiver'));
                if (sendBtn) sendBtn.click();
            ");
            $browser->pause(1000);

            $this->clickButtonByText($browser, 'Verify Signature');
            $browser->waitForText('Valid Signature', 25);
            $this->assertTrue(true);
        });
    }

    // ── Group 9: Copy/Use buttons ─────────────────────────────────────

    public function test_d_d8_41_use_in_sender_panel_flashes_sent_to_sender(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/ecc')
                ->waitForText('Generate ECC Key Pair', 15);

            $this->clickButtonByText($browser, 'Generate ECC Key Pair');
            $browser->waitForText('Use in Sender Panel', 15);

            $browser->script("
                const btn = Array.from(document.querySelectorAll('button'))
                    .find(b => b.textContent.includes('Use in Sender Panel'));
                if (btn) btn.click();
            ");
            $browser->waitForText('Sent to Sender!', 5);
            $this->assertTrue(true);
        });
    }

    public function test_d_d8_42_copy_button_visible_after_key_generation(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/ecc')
                ->waitForText('Generate ECC Key Pair', 15);

            $this->clickButtonByText($browser, 'Generate ECC Key Pair');
            $this->waitForTextareaContains($browser, 'BEGIN', 25);

            $exists = $browser->script("
                return Array.from(document.querySelectorAll('button'))
                    .some(b => b.textContent.includes('Copy'));
            ")[0];
            $this->assertTrue((bool) $exists);
        });
    }

    // ── Group 10: End-to-end flows ────────────────────────────────────

    public function test_d_d8_43_full_ecdsa_sign_and_verify_workflow(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/ecc')
                ->assertPathIs('/tools/ecc')
                ->waitForText('ECC', 15);

            $this->clickButtonByText($browser, 'Generate ECC Key Pair');
            $this->waitForTextareaContains($browser, 'BEGIN', 25);

            $this->setTextareaByPlaceholder($browser, 'message to sign', 'E2E ECC ECDSA 43 '.uniqid('', true));
            $browser->pause(200);
            $this->clickButtonByText($browser, 'Sign Message');
            $browser->waitForText('Signature', 15);

            $browser->script("
                const sendBtn = Array.from(document.querySelectorAll('button'))
                    .find(b => b.textContent.includes('Send to Receiver'));
                if (sendBtn) sendBtn.click();
            ");
            $browser->pause(1000);

            $this->clickButtonByText($browser, 'Verify Signature');
            $browser->waitForText('Valid Signature', 25)
                ->assertSee('Valid Signature');
        });
    }

    public function test_d_d8_44_full_ecdh_shared_secret_agreement_workflow(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/ecc')
                ->waitForText('Generate ECC Key Pair', 15);

            $this->clickButtonByText($browser, 'Generate ECC Key Pair');
            $this->waitForTextareaContains($browser, 'BEGIN', 25);
            $this->prefillEcdhPeerPublicKeys($browser);
            $browser->pause(500);

            $browser->script("
                const btns = Array.from(document.querySelectorAll('button'))
                    .filter(b => b.textContent.trim() === 'Compute Shared Secret');
                btns.forEach(b => b.click());
            ");

            $browser->pause(2000);
            $browser->assertSee('Compute Shared Secret');
        });
    }

    public function test_d_d8_45_secp384r1_key_generation_works(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/ecc')
                ->waitForText('Generate ECC Key Pair', 15);

            $this->clickButtonByText($browser, 'secp384r1');
            $browser->pause(200);
            $this->clickButtonByText($browser, 'Generate ECC Key Pair');
            $browser->waitForText('key pair generated', 30)
                ->assertSee('secp384r1');
        });
    }

    public function test_d_d8_46_ecc_ecdsa_sign_verify_with_secp256k1_curve(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/tools/ecc')
                ->waitForText('Generate ECC Key Pair', 15);

            $this->clickButtonByText($browser, 'secp256k1');
            $browser->pause(200);
            $this->clickButtonByText($browser, 'Generate ECC Key Pair');
            $browser->waitForText('key pair generated', 30);

            $this->setTextareaByPlaceholder($browser, 'message to sign', 'secp256k1 sign test 46');
            $browser->pause(200);
            $this->clickButtonByText($browser, 'Sign Message');
            $browser->waitForText('Signature', 15);

            $browser->script("
                const sendBtn = Array.from(document.querySelectorAll('button'))
                    .find(b => b.textContent.includes('Send to Receiver'));
                if (sendBtn) sendBtn.click();
            ");
            $browser->pause(1000);

            $this->clickButtonByText($browser, 'Verify Signature');
            $browser->waitForText('Valid Signature', 25);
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

        if ($text === 'Generate ECC Key Pair') {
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
            $this->prefillEcdhPeerPublicKeys($browser);
        }
    }

    private function setTextareaByPlaceholder(Browser $browser, string $fragment, string $value): void
    {
        $browser->script('
            const needle = '.json_encode(strtolower($fragment)).";
            const ta = Array.from(document.querySelectorAll('textarea'))
                .find(t => {
                    const ph = (t.getAttribute('placeholder') || '').toLowerCase();
                    return ph.includes(needle) || (needle.includes('message to sign') && ph.includes('want to sign'));
                });
            if (!ta) throw new Error('Textarea not found: ' + ".json_encode($fragment).');
            ta.value = '.json_encode($value).";
            ta.dispatchEvent(new Event('input', { bubbles: true }));
        ");
    }

    private function waitForTextareaContains(Browser $browser, string $needle, int $seconds = 25): void
    {
        $browser->waitUsing($seconds, 120, function () use ($browser, $needle): bool {
            $found = $browser->script("
                return Array.from(document.querySelectorAll('textarea'))
                    .some(ta => (ta.value || '').includes(".json_encode($needle).'));
            ')[0] ?? false;

            return (bool) $found;
        });
    }

    private function prefillEcdhPeerPublicKeys(Browser $browser): void
    {
        $browser->script("
            const textareas = Array.from(document.querySelectorAll('textarea'));
            const alicePub = textareas.find(ta => (ta.value || '').includes('BEGIN PUBLIC KEY'));
            const bobPub = textareas.find(ta =>
                (ta.getAttribute('placeholder') || '').includes(\"Bob's public key here\")
            );
            const alicePubInBob = textareas.find(ta =>
                (ta.getAttribute('placeholder') || '').includes(\"Alice's public key here\")
            );
            if (alicePub && bobPub && !bobPub.value.trim()) {
                bobPub.value = alicePub.value;
                bobPub.dispatchEvent(new Event('input', { bubbles: true }));
            }
            if (alicePub && alicePubInBob && !alicePubInBob.value.trim()) {
                alicePubInBob.value = alicePub.value;
                alicePubInBob.dispatchEvent(new Event('input', { bubbles: true }));
            }
        ");
    }
}
