<script setup>
import { Head } from '@inertiajs/vue3';
import LegalLayout from '@/Layouts/LegalLayout.vue';
</script>

<template>
    <LegalLayout>
        <Head>
            <title>Terms of Service — Scope Ledger</title>
            <meta name="description" content="Terms of Service for Scope Ledger, the freelancer scope-log and receipt tool." />
            <meta name="robots" content="index,follow" />
        </Head>

        <h1 class="text-3xl font-semibold tracking-tight mb-8">Terms of Service</h1>
        <p class="mt-1 text-xs text-ink/50">Last updated: {{ new Date().toISOString().slice(0, 10) }}</p>

        <h2 class="mt-8 text-base font-semibold tracking-tight text-ink">1. The service</h2>
        <p class="mt-3">
            Scope Ledger helps freelancers and small studios log out-of-scope client requests on
            fixed-price or retainer projects and generate shareable receipt links. By using the
            service you agree to these terms.
        </p>

        <h2 class="mt-8 text-base font-semibold tracking-tight text-ink">2. Accounts</h2>
        <p class="mt-3">
            You are responsible for safeguarding your account credentials and for all activity
            under your account. You must provide accurate information and keep it up to date.
            A free account may be upgraded to a Pro account through a one-time crypto payment
            processed by NOWPayments.
        </p>

        <h2 class="mt-8 text-base font-semibold tracking-tight text-ink">3. Your content</h2>
        <p class="mt-3">
            You retain ownership of all project data, log items, and receipts you create. Public
            receipts are accessible by anyone who has the unique token link. Do not include
            sensitive or confidential information in public receipts.
        </p>

        <h2 class="mt-8 text-base font-semibold tracking-tight text-ink">4. Acceptable use</h2>
        <p class="mt-3">
            You may not use the service to log unlawful work, misrepresent charges, distribute
            malicious content, or attempt to disrupt the service or access other users' data.
        </p>

        <h2 class="mt-8 text-base font-semibold tracking-tight text-ink">5. Payments</h2>
        <p class="mt-3">
            Pro upgrades are one-time payments processed through NOWPayments in cryptocurrency.
            Payments are final once confirmed on the blockchain. The provider handles the
            transaction; we do not store your wallet or payment details.
        </p>

        <h2 class="mt-8 text-base font-semibold tracking-tight text-ink">6. No warranty</h2>
        <p class="mt-3">
            The service is provided "as is" without warranties of any kind. We do not guarantee
            that totals are correct for every tax or invoicing purpose, nor that the service will
            be uninterrupted or error-free.
        </p>

        <h2 class="mt-8 text-base font-semibold tracking-tight text-ink">7. Limitation of liability</h2>
        <p class="mt-3">
            To the maximum extent permitted by law, Scope Ledger is not liable for indirect,
            incidental, or consequential damages arising from your use of the service.
        </p>

        <h2 class="mt-8 text-base font-semibold tracking-tight text-ink">8. Termination</h2>
        <p class="mt-3">
            You may delete your account at any time. We may suspend or terminate accounts that
            violate these terms. On deletion, your projects, log items, and public receipts are
            removed.
        </p>

        <h2 class="mt-8 text-base font-semibold tracking-tight text-ink">9. Changes</h2>
        <p class="mt-3">
            We may update these terms from time to time. Continued use of the service after
            changes means you accept the updated terms.
        </p>

        <h2 class="mt-8 text-base font-semibold tracking-tight text-ink">10. Contact</h2>
        <p class="mt-3">
            Questions about these terms can be sent through the contact details on our site.
        </p>
    </LegalLayout>
</template>