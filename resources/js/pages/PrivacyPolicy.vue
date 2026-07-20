<template>
    <div class="min-h-screen bg-gray-50 px-6 pt-24 text-gray-800">
        <!-- SEO HEAD -->
        <Head>
            <title>Privacy Policy | zziippee</title>
            <meta
                name="description"
                content="Learn how zziippee protects your personal information in compliance with global privacy laws including GDPR, DPDP, CCPA, and PIPEDA."
            />
        </Head>

        <!-- HEADER -->
        <div class="mx-auto mb-12 max-w-4xl text-center">
            <h1 class="mb-4 text-4xl font-bold">Privacy Policy</h1>
            <p class="text-gray-600">Effective Date: June 2025 (Version 1.0)</p>
            <p class="mt-2 text-gray-600">
                zziippee is committed to protecting your personal data and your privacy rights across India, the Middle East, Canada, the United
                States, and the European Union.
            </p>
        </div>

        <!-- CONTENT -->
        <div class="mx-auto max-w-4xl space-y-10 text-left text-gray-700">
            <!-- Information We Collect -->
            <div>
                <h2 class="mb-2 text-2xl font-bold">Information We Collect</h2>
                <p>
                    We collect personal information you voluntarily provide when registering for courses, subscribing to newsletters, or contacting
                    us. This includes:
                </p>
                <ul class="mt-2 list-inside list-disc">
                    <li>Name</li>
                    <li>Email address</li>
                    <li>Billing and payment details</li>
                    <li>Course participation and activity data</li>
                    <li>Feedback and support requests</li>
                </ul>
            </div>

            <!-- How We Use Your Information -->
            <div>
                <h2 class="mb-2 text-2xl font-bold">How We Use Your Information</h2>
                <p>We use your data to:</p>
                <ul class="mt-2 list-inside list-disc">
                    <li>Provide access to purchased courses and services</li>
                    <li>Send transactional or promotional communications</li>
                    <li>Respond to support inquiries</li>
                    <li>Comply with legal and regulatory obligations</li>
                    <li>Analyze and improve our services</li>
                </ul>
            </div>

            <!-- Cookies and Tracking -->
            <div>
                <h2 class="mb-2 text-2xl font-bold">Cookies and Tracking Technologies</h2>
                <p>
                    We use cookies and similar technologies to personalize content, improve user experience, and analyze website performance. You can
                    manage your cookie preferences through your browser settings.
                </p>
            </div>

            <!-- Cross-Border Data Transfers -->
            <div>
                <h2 class="mb-2 text-2xl font-bold">Cross-Border Data Transfers</h2>
                <p>
                    We may transfer, process, and store your information outside your country of residence, including in jurisdictions that may not
                    have equivalent data protection laws. In such cases, we implement safeguards such as Standard Contractual Clauses (SCCs) and
                    industry best practices to protect your information.
                </p>
            </div>

            <!-- Legal Basis for Processing (GDPR/Global) -->
            <div>
                <h2 class="mb-2 text-2xl font-bold">Legal Basis for Processing</h2>
                <p>For users located in the European Union and other jurisdictions, we rely on the following legal bases:</p>
                <ul class="mt-2 list-inside list-disc">
                    <li>Consent</li>
                    <li>Contractual necessity</li>
                    <li>Compliance with legal obligations</li>
                    <li>Legitimate interests (e.g., improving services)</li>
                </ul>
            </div>

            <!-- Your Rights -->
            <div>
                <h2 class="mb-2 text-2xl font-bold">Your Privacy Rights</h2>
                <p>
                    You have rights regarding your personal information under various laws, including GDPR (EU), PIPEDA (Canada), DPDP (India), and
                    CCPA (US):
                </p>
                <ul class="mt-2 list-inside list-disc">
                    <li>Right to access and receive a copy of your information</li>
                    <li>Right to correct inaccuracies</li>
                    <li>Right to delete your information ("Right to be forgotten")</li>
                    <li>Right to restrict or object to processing</li>
                    <li>Right to data portability</li>
                    <li>Right to withdraw consent at any time</li>
                    <li>Right to file a complaint with a supervisory authority</li>
                </ul>
                <p class="mt-2">To exercise your rights, contact us at support@zziippee.com.</p>
            </div>

            <!-- Data Retention -->
            <div>
                <h2 class="mb-2 text-2xl font-bold">Data Retention</h2>
                <p>
                    We retain personal data only as long as necessary for the purposes outlined above, unless a longer retention period is required or
                    permitted by law.
                </p>
            </div>

            <!-- Children's Privacy -->
            <div>
                <h2 class="mb-2 text-2xl font-bold">Children's Privacy</h2>
                <p>
                    Our services are not directed to individuals under the age of 16. We do not knowingly collect personal information from minors
                    without verifiable parental consent.
                </p>
            </div>

            <!-- Updates to This Policy -->
            <div>
                <h2 class="mb-2 text-2xl font-bold">Updates to This Privacy Policy</h2>
                <p>
                    We may update this Privacy Policy to reflect changes in law or our practices. Updates will be posted on this page with a revised
                    "Effective Date."
                </p>
            </div>

            <!-- Contact Information -->
            <div>
                <h2 class="mb-2 text-2xl font-bold">Contact Us</h2>
                <p>If you have any questions, concerns, or complaints regarding this Privacy Policy or our data practices, you may contact us at:</p>
                <p class="mt-2 font-semibold">Email:</p>
                <p>support@zziippee.com</p>
            </div>
        </div>
    </div>
</template>

<script setup>
import AppLayout from '@/layouts/AppLayout.vue';
import { Head } from '@inertiajs/vue3';

defineOptions({
    layout: AppLayout,
});
</script>
