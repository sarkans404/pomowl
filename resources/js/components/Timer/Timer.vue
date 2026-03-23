<script setup lang="ts">
import { ref, onMounted, onUnmounted } from 'vue';

const isFullscreen = ref(false);

const toggleFullscreen = () => {
    if (!document.fullscreenElement) {
        document.documentElement.requestFullscreen().catch((err) => {
            console.error(`Error attempting to enable fullscreen: ${err.message}`);
        });

        window.scrollTo(0, 0);
        document.body.classList.add('overflow-hidden');

        const header = document.querySelector('header');
        if (header) header.style.display = 'none';
    } else {
        exitFullscreen();
    }
};

const exitFullscreen = () => {
    if (document.fullscreenElement) {
        document.exitFullscreen();
    }

    document.body.classList.remove('overflow-hidden');

    const header = document.querySelector('header');
    if (header) header.style.display = 'flex';
};

const handleFullscreenChange = () => {
    const isFs = !!document.fullscreenElement;
    isFullscreen.value = isFs;

    document.body.classList.toggle('overflow-hidden', isFs);

    const header = document.querySelector('header');
    if (header) {
        header.style.display = isFs ? 'none' : 'flex';
    }
};

onMounted(() => {
    document.addEventListener('fullscreenchange', handleFullscreenChange);
});

onUnmounted(() => {
    document.removeEventListener('fullscreenchange', handleFullscreenChange);
});
</script>
<template>
    <div class="h-screen w-full bg-[url(/assets/background/background.gif)] bg-cover bg-center bg-no-repeat">
        <button
            @click="toggleFullscreen"
            class=".5h-8 absolute right-2 bottom-2 w-8 cursor-pointer rounded bg-neutral-800 p-1 text-center text-white"
        >
            <svg
                v-if="!isFullscreen"
                xmlns="http://www.w3.org/2000/svg"
                class="icon icon-tabler icon-tabler-arrows-maximize"
                viewBox="0 0 24 24"
                stroke-width="2"
                stroke="currentColor"
                fill="none"
                stroke-linecap="round"
                stroke-linejoin="round"
            >
                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                <polyline points="16 4 20 4 20 8" />
                <line x1="14" y1="10" x2="20" y2="4" />
                <polyline points="8 20 4 20 4 16" />
                <line x1="4" y1="20" x2="10" y2="14" />
                <polyline points="16 20 20 20 20 16" />
                <line x1="14" y1="14" x2="20" y2="20" />
                <polyline points="8 4 4 4 4 8" />
                <line x1="4" y1="4" x2="10" y2="10" />
            </svg>

            <svg
                v-else
                xmlns="http://www.w3.org/2000/svg"
                class="icon icon-tabler icon-tabler-arrows-minimize"
                viewBox="0 0 24 24"
                stroke-width="2"
                stroke="currentColor"
                fill="none"
                stroke-linecap="round"
                stroke-linejoin="round"
            >
                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                <polyline points="5 9 9 9 9 5" />
                <line x1="3" y1="3" x2="9" y2="9" />
                <polyline points="5 15 9 15 9 19" />
                <line x1="3" y1="21" x2="9" y2="15" />
                <polyline points="19 9 15 9 15 5" />
                <line x1="15" y1="9" x2="21" y2="3" />
                <polyline points="19 15 15 15 15 19" />
                <line x1="15" y1="15" x2="21" y2="21" />
            </svg>
        </button>
    </div>
</template>
