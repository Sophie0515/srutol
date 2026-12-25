<script setup lang="ts">
import { Head, router } from '@inertiajs/vue3';
import { computed } from 'vue';

// Breadcrumb at the top of the dashboard panel
defineOptions({
    layout: {
        breadcrumbs: [{ title: 'Inbox', href: '/inbox' }],
    },
});

// The shape of one message
type Message = {
    id: number;
    name: string;
    email: string;
    message: string;
    is_read: boolean;
    created_at: string;
};

// "messages" comes from MessageController@index
const props = defineProps<{ messages: Message[] }>();

// Count the messages that are not read yet
const unreadCount = computed(
    () => props.messages.filter((m) => !m.is_read).length,
);

// Mark a message as read (PATCH /inbox/{id}/read)
function markAsRead(message: Message) {
    router.patch(`/inbox/${message.id}/read`, {}, { preserveScroll: true });
}

// Turn the date into "Dec 23, 2026, 7:21 PM"
function formatDate(date: string) {
    return new Date(date).toLocaleString('en-US', {
        dateStyle: 'medium',
        timeStyle: 'short',
    });
}
</script>

<template>
    <Head title="Inbox" />

    <div class="flex flex-col gap-4 p-4 md:p-6">
        <div>
            <h1 class="text-2xl font-bold">Inbox</h1>
            <p class="text-sm text-muted-foreground">
                Messages from your public portfolio. Unread:
                <span class="font-semibold text-pink-500">{{
                    unreadCount
                }}</span>
            </p>
        </div>

        <p v-if="messages.length === 0" class="text-muted-foreground">
            No messages yet.
        </p>

        <div
            v-for="message in messages"
            :key="message.id"
            class="rounded-xl border p-4"
            :class="message.is_read ? '' : 'border-pink-500'"
        >
            <div class="flex flex-wrap items-center gap-2">
                <p class="font-semibold">{{ message.name }}</p>
                <span
                    v-if="message.is_read"
                    class="rounded-full border px-2 py-0.5 text-xs"
                    >Read</span
                >
                <span
                    v-else
                    class="rounded-full bg-pink-500 px-2 py-0.5 text-xs text-white"
                    >New</span
                >
            </div>
            <p class="text-sm text-muted-foreground">{{ message.email }}</p>
            <p class="my-3 whitespace-pre-line">{{ message.message }}</p>
            <div class="flex items-center justify-between">
                <span class="text-xs text-muted-foreground">{{
                    formatDate(message.created_at)
                }}</span>
                <button
                    v-if="!message.is_read"
                    class="rounded-md bg-pink-500 px-3 py-1.5 text-sm text-white hover:bg-pink-400"
                    @click="markAsRead(message)"
                >
                    Mark as read
                </button>
            </div>
        </div>
    </div>
</template>
