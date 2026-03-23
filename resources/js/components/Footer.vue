<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
</script>
<template>
    <footer class="w-full bg-[#232323] py-4">
        <div class="mx-auto flex max-w-300 items-center justify-between text-neutral-400">
            <span class="">&copy; 2026 PomOwl. All rights reserved.</span>
            <div>
                <Link :href="route('policy')" class="mx-2 hover:text-white">Privacy Policy</Link>
                <Link :href="route('terms')" class="mx-2 hover:text-white">Terms of Service</Link>
            </div>
        </div>
    </footer>
</template>
