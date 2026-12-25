<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { ref } from 'vue';
import ContactForm from '@/components/ContactForm.vue'; // BONUS

// The shape of one project
type Project = {
    id: number;
    title: string;
    description: string | null;
    category: string | null;
    project_url: string | null;
    created_at: string;
};

// "projects" comes from PortfolioController@index
defineProps<{ projects: Project[] }>();

// My profile (kept directly in Vue, as allowed by the guide)
const profile = {
    name: 'Sophie P. Rutol',
    role: 'Information Systems Student',
    bio: 'I am a 4th-year Information Systems student who is passionate about building technology solutions to real-world problems.',
    school: 'Caraga State University – Main Campus',
    photo: '/images/sofie.jpg', // my photo is in public/images/sofie.jpg
};

// If the photo is missing, show my initials instead
const photoMissing = ref(false);

// My skills, grouped into cards (also kept directly in Vue)
const skillGroups = [
    {
        title: 'Frontend',
        skills: ['HTML', 'CSS', 'JavaScript', 'Vue', 'Tailwind CSS'],
    },
    { title: 'Backend', skills: ['PHP', 'Laravel', 'Supabase'] },
    { title: 'Database', skills: ['SQLite', 'MySQL'] },
    {
        title: 'Languages & Tools',
        skills: ['C', 'Basic Python', 'Git', 'GitHub', 'VS Code'],
    },
];

// Turn "2026-12-23T..." into "Dec 23, 2026"
function formatDate(date: string) {
    return new Date(date).toLocaleDateString('en-US', {
        month: 'short',
        day: 'numeric',
        year: 'numeric',
    });
}
</script>

<template>
    <Head title="Sophie P. Rutol - Portfolio" />

    <div class="min-h-screen scroll-smooth bg-black text-white">
        <!-- TOP BAR -->
        <header
            class="sticky top-0 z-10 border-b border-white/10 bg-black/90 backdrop-blur"
        >
            <div
                class="mx-auto flex max-w-5xl items-center justify-between px-4 py-4"
            >
                <a href="#about" class="font-bold">Sophie P. Rutol</a>
                <nav class="flex items-center gap-4 text-sm text-gray-300">
                    <a
                        href="#about"
                        class="hidden hover:text-pink-400 sm:inline"
                        >About</a
                    >
                    <a
                        href="#skills"
                        class="hidden hover:text-pink-400 sm:inline"
                        >Skills</a
                    >
                    <a
                        href="#projects"
                        class="hidden hover:text-pink-400 sm:inline"
                        >Projects</a
                    >
                    <a
                        href="#contact"
                        class="hidden hover:text-pink-400 sm:inline"
                        >Contact</a
                    >
                    <!-- Dashboard if signed in, Log in if not -->
                    <Link
                        :href="$page.props.auth.user ? '/dashboard' : '/login'"
                        class="rounded-md bg-pink-500 px-4 py-1.5 font-medium text-white hover:bg-pink-400"
                    >
                        {{ $page.props.auth.user ? 'Dashboard' : 'Log in' }}
                    </Link>
                </nav>
            </div>
        </header>

        <main class="mx-auto max-w-5xl px-4">
            <!-- 1. ABOUT / PROFILE -->
            <section
                id="about"
                class="flex flex-col items-center gap-8 py-16 text-center md:flex-row md:text-left"
            >
                <!-- Round photo with a pink ring -->
                <div
                    class="size-40 shrink-0 overflow-hidden rounded-full border-4 border-pink-500 bg-white"
                >
                    <img
                        v-if="!photoMissing"
                        :src="profile.photo"
                        alt="Photo of Sophie P. Rutol"
                        class="size-full object-cover"
                        @error="photoMissing = true"
                    />
                    <div
                        v-else
                        class="flex size-full items-center justify-center text-4xl font-bold text-pink-500"
                    >
                        SR
                    </div>
                </div>

                <div>
                    <p class="text-sm text-pink-400">Hello, I'm</p>
                    <h1 class="text-4xl font-bold">{{ profile.name }}</h1>
                    <p class="mt-1 text-lg text-pink-400">{{ profile.role }}</p>
                    <p class="mt-4 max-w-xl text-gray-300">{{ profile.bio }}</p>
                    <p class="mt-3 text-sm text-gray-400">
                        🎓 {{ profile.school }}
                    </p>
                    <div
                        class="mt-6 flex flex-wrap justify-center gap-3 md:justify-start"
                    >
                        <a
                            href="#projects"
                            class="rounded-md bg-pink-500 px-4 py-2 text-sm font-medium hover:bg-pink-400"
                        >
                            View my projects
                        </a>
                        <a
                            href="#contact"
                            class="rounded-md border border-white/20 px-4 py-2 text-sm font-medium hover:border-pink-400"
                        >
                            ✉ Contact me
                        </a>
                    </div>
                </div>
            </section>

            <!-- 2. SKILLS (grouped cards) -->
            <section id="skills" class="py-10">
                <h2 class="mb-6 text-2xl font-bold">Skills</h2>
                <!-- 1 card per row on phones, 2 on tablets, 4 on desktop -->
                <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                    <div
                        v-for="group in skillGroups"
                        :key="group.title"
                        class="rounded-xl border border-white/10 bg-zinc-950 p-5"
                    >
                        <h3 class="mb-3 font-semibold text-pink-400">
                            {{ group.title }}
                        </h3>
                        <div class="flex flex-wrap gap-2">
                            <span
                                v-for="skill in group.skills"
                                :key="skill"
                                class="rounded-full bg-white/10 px-3 py-1 text-xs"
                            >
                                {{ skill }}
                            </span>
                        </div>
                    </div>
                </div>
            </section>

            <!-- 3. PROJECTS (from the database, newest first) -->
            <section id="projects" class="py-10">
                <h2 class="mb-6 text-2xl font-bold">Projects</h2>

                <p v-if="projects.length === 0" class="text-gray-400">
                    No projects yet.
                </p>

                <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                    <div
                        v-for="project in projects"
                        :key="project.id"
                        class="flex flex-col rounded-xl border border-white/10 bg-zinc-950 p-5 transition hover:border-pink-500"
                    >
                        <div
                            class="mb-2 flex items-start justify-between gap-2"
                        >
                            <h3 class="font-semibold">{{ project.title }}</h3>
                            <span
                                v-if="project.category"
                                class="shrink-0 rounded-full bg-pink-500/15 px-2 py-0.5 text-xs text-pink-300"
                            >
                                {{ project.category }}
                            </span>
                        </div>
                        <p class="flex-1 text-sm text-gray-400">
                            {{ project.description }}
                        </p>
                        <div
                            class="mt-4 flex items-center justify-between text-xs text-gray-500"
                        >
                            <span
                                >Added
                                {{ formatDate(project.created_at) }}</span
                            >
                            <a
                                v-if="project.project_url"
                                :href="project.project_url"
                                target="_blank"
                                class="text-pink-400 hover:underline"
                            >
                                View →
                            </a>
                        </div>
                    </div>
                </div>
            </section>

            <!-- 4. BONUS: CONTACT -->
            <section id="contact" class="py-16">
                <ContactForm />
            </section>
        </main>

        <footer
            class="border-t border-white/10 py-6 text-center text-sm text-gray-500"
        >
            &copy; 2026 Sophie P. Rutol · IT 110 Final Project
        </footer>
    </div>
</template>
