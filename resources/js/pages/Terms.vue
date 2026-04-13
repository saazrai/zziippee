<template>
    <AppLayout>
        <Head>
            <title>Terms and Conditions | zziippee</title>
            <meta
                name="description"
                content="Read the terms and conditions for using zziippee's website and services."
            />
        </Head>

        <section class="py-16 px-6 max-w-4xl mx-auto text-gray-800">
            <h1 class="text-4xl font-bold mb-8 text-center">
                Terms and Conditions
            </h1>

            <p class="mb-4">
                These Terms and Conditions ("Terms") govern your access to and
                use of the zziippee website and any courses, services, or
                materials offered by zziippee ("we", "us", "our"). By
                accessing or using our website, you agree to comply with and be
                bound by these Terms.
            </p>

            <h2 class="text-2xl font-semibold mt-10 mb-4">
                1. Use of Services
            </h2>
            <p class="mb-4">
                You may use our services solely for personal, non-commercial
                educational purposes. You agree not to reproduce, distribute, or
                exploit any content without written permission.
            </p>

            <h2 class="text-2xl font-semibold mt-10 mb-4">
                2. Account Registration
            </h2>
            <p class="mb-4">
                To access certain features, you may be required to create an
                account. You must provide accurate information and are
                responsible for maintaining the confidentiality of your login
                credentials.
            </p>

            <h2 class="text-2xl font-semibold mt-10 mb-4">
                3. Payments and Refunds
            </h2>
            <p class="mb-4">
                All fees are clearly displayed before purchase. We offer a
                30-day refund policy, subject to conditions outlined on our
                Refund Policy page.
            </p>

            <h2 class="text-2xl font-semibold mt-10 mb-4">
                4. Intellectual Property
            </h2>
            <p class="mb-4">
                All content on our platform, including videos, questions, and
                documents, is protected by copyright and other intellectual
                property laws.
            </p>

            <h2 class="text-2xl font-semibold mt-10 mb-4">5. Termination</h2>
            <p class="mb-4">
                We reserve the right to suspend or terminate your access if you
                violate these Terms or misuse our services.
            </p>

            <h2 class="text-2xl font-semibold mt-10 mb-4">6. Modifications</h2>
            <p class="mb-4">
                We may modify these Terms at any time. Continued use of our site
                after changes constitutes acceptance.
            </p>

            <h2 class="text-2xl font-semibold mt-10 mb-4">7. Contact Us</h2>
            <p>
                For questions regarding these Terms, contact us at
                <a
                    href="mailto:support@zziippee.com"
                    class="text-blue-600 underline"
                    >support@zziippee.com</a
                >.
            </p>
        </section>
    </AppLayout>
</template>

<script setup>
import { Head } from "@inertiajs/vue3";
import AppLayout from '@/Layouts/AppLayout.vue'
</script>

<style scoped>
section {
    line-height: 1.75;
}
</style>

<script>
export default {
  layout: AppLayout
}
</script>
