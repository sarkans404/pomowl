<script setup lang="ts">
import Footer from '@/components/Footer.vue';
import { Link } from '@inertiajs/vue3';
</script>
<template>
    <div class="h-screen w-full bg-[#222222] py-10 text-white">
        <div class="mx-auto w-max max-w-1/2">
            <h1 class="mb-4 text-4xl font-bold text-white">Terms & Conditions</h1>
            <p class="mx-auto max-w-2xl text-lg text-white">
                Your privacy is important to us. This Privacy Policy explains how we collect, use, and protect your personal information when you use
                PomOwl. By using our application, you agree to the terms outlined in this policy.
            </p>

            <Link :href="route('home')" class="my-8 inline-block underline">back to home page</Link>
        </div>
    </div>
    <Footer />
</template>
