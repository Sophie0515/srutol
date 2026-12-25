<script setup lang="ts">
import { useForm } from '@inertiajs/vue3';
import { ref } from 'vue';

// The contact form data (starts empty)
const form = useForm({
    name: '',
    email: '',
    message: '',
});

// true = show the "Thank you" box instead of the form
const sent = ref(false);

// Send the message to Laravel (POST /contact)
function sendMessage() {
    form.post('/contact', {
        preserveScroll: true,
        onSuccess: () => {
            form.reset(); // empty the form data
            sent.value = true; // show the thank-you box
        },
    });
}

// Show the empty form again
function sendAnother() {
    sent.value = false; // a fresh, empty form appears
}
</script>

<template>
    <div class="mx-auto max-w-xl text-center">
        <h2 class="text-2xl font-bold">Contact</h2>
        <p class="mt-1 text-gray-400">
            Send me a message here and I will reply soon.
        </p>

        <div
            class="mt-6 rounded-xl border border-white/10 bg-zinc-950 p-6 text-left"
        >
            <!-- After sending: thank-you box -->
            <div v-if="sent" class="text-center">
                <p class="font-medium">✅ Thank you! Your message was sent.</p>
                <button
                    type="button"
                    class="mt-4 rounded-md border border-white/20 px-4 py-2 text-sm hover:border-pink-400"
                    @click="sendAnother"
                >
                    Send another message
                </button>
            </div>

            <!-- The form (FormKit) -->
            <FormKit
                v-else
                id="contact-form"
                type="form"
                :actions="false"
                @submit="sendMessage"
            >
                <FormKit
                    v-model="form.name"
                    type="text"
                    name="name"
                    label="Your Name"
                    validation="required"
                    :errors="form.errors.name ? [form.errors.name] : []"
                />
                <FormKit
                    v-model="form.email"
                    type="email"
                    name="email"
                    label="Your Email"
                    validation="required|email"
                    :errors="form.errors.email ? [form.errors.email] : []"
                />
                <FormKit
                    v-model="form.message"
                    type="textarea"
                    name="message"
                    label="Message"
                    validation="required"
                    :errors="form.errors.message ? [form.errors.message] : []"
                />
                <button
                    type="submit"
                    class="w-full rounded-md bg-pink-500 px-4 py-2 font-medium text-white hover:bg-pink-400 disabled:opacity-50"
                    :disabled="form.processing"
                >
                    Send Message
                </button>
            </FormKit>
        </div>
    </div>
</template>
