<script setup>
import { Head } from '@inertiajs/vue3';
import LegalLayout from '@/Layouts/LegalLayout.vue';
</script>

<template>
    <LegalLayout>
        <Head>
            <title>Privacy Policy — Scope Ledger</title>
            <meta name="description" content="Privacy Policy for Scope Ledger. How we collect, use, and protect your data." />
            <meta name="robots" content="index,follow" />
        </Head>

        <h1 class="text-3xl font-semibold tracking-tight mb-8">Privacy Policy</h1>
        <p class="mt-1 text-xs text-ink/50">Last updated: {{ new Date().toISOString().slice(0, 10) }}</p>

        <h2 class="mt-8 text-base font-semibold tracking-tight text-ink">1. Data we collect</h2>
        <p class="mt-3">
            We collect the information you provide when creating an account: your name, email
            address, and a hashed password. We also collect your currency and locale preferences,
            your projects, and the log items you add to them.
        </p>

        <h2 class="mt-8 text-base font-semibold tracking-tight text-ink">2. How we use data</h2>
        <p class="mt-3">
            Your data is used to provide the service: to authenticate you, store your projects and
            logs, compute totals, and generate public receipt links you choose to share. We use
            your locale to format currencies correctly.
        </p>

        <h2 class="mt-8 text-base font-semibold tracking-tight text-ink">3. Public receipts</h2>
        <p class="mt-3">
            When you generate a receipt, a unique token link is created that can be opened by
            anyone with the link — no login required. The receipt shows the project name, client
            name (if you supplied one), log items, and totals. Anyone with the token can view that
            receipt until you delete the project.
        </p>

        <h2 class="mt-8 text-base font-semibold tracking-tight text-ink">4. Payments</h2>
        <p class="mt-3">
            Pro upgrades are processed by NOWPayments, an independent cryptocurrency payment
            provider. We store only a payment identifier and status for your receipt records. We
            never store your wallet addresses or private keys.
        </p>

        <h2 class="mt-8 text-base font-semibold tracking-tight text-ink">5. Cookies and sessions</h2>
        <p class="mt-3">
            We use cookies to keep you signed in and to protect against request forgery
            (CSRF). We do not use advertising cookies or sell your data.
        </p>

        <h2 class="mt-8 text-base font-semibold tracking-tight text-ink">6. Data retention and deletion</h2>
        <p class="mt-3">
            Your data is kept for as long as your account is active. You can delete your account
            at any time, which removes your projects, log items, receipts, and personal data from
            our database.
        </p>

        <h2 class="mt-8 text-base font-semibold tracking-tight text-ink">7. Data security</h2>
        <p class="mt-3">
            Passwords are stored hashed (bcrypt). Data is transferred over HTTPS. Access to
            project data is restricted to the owning account, enforced by server-side policies.
        </p>

        <h2 class="mt-8 text-base font-semibold tracking-tight text-ink">8. Your rights</h2>
        <p class="mt-3">
            You may request access to, correction of, or deletion of your personal data at any
            time by contacting us or using the account tools provided.
        </p>

        <h2 class="mt-8 text-base font-semibold tracking-tight text-ink">9. Changes</h2>
        <p class="mt-3">
            We may update this policy from time to time. Changes take effect when published.
        </p>
    </LegalLayout>
</template>