<script setup lang="ts">
import { Head, router, useForm } from '@inertiajs/vue3';
import { Pencil, Plus, Trash2 } from '@lucide/vue';
import { ref } from 'vue';

// Breadcrumb at the top of the dashboard panel
defineOptions({
    layout: {
        breadcrumbs: [{ title: 'Manage Projects', href: '/projects' }],
    },
});

// The shape of one project
type Project = {
    id: number;
    title: string;
    description: string | null;
    category: string | null;
    project_url: string | null;
    updated_at: string;
};

// "projects" comes from ProjectController@index
defineProps<{ projects: Project[] }>();

// The form data (starts empty)
const form = useForm({
    title: '',
    description: '',
    category: '',
    project_url: '',
});

const showForm = ref(false); // true = the form card is open
const editingId = ref<number | null>(null); // a number = EDIT mode, null = ADD mode

// Open an empty form for a NEW project
function startAdd() {
    editingId.value = null;
    form.reset();
    form.clearErrors();
    showForm.value = true;
}

// Open the form filled with a project's data, to EDIT it
function startEdit(project: Project) {
    editingId.value = project.id;
    form.clearErrors();
    form.title = project.title;
    form.description = project.description ?? '';
    form.category = project.category ?? '';
    form.project_url = project.project_url ?? '';
    showForm.value = true;
    window.scrollTo({ top: 0, behavior: 'smooth' });
}

// Close the form
function closeForm() {
    showForm.value = false;
    editingId.value = null;
    form.reset();
    form.clearErrors();
}

// Called when the Save button is clicked
function saveProject() {
    if (editingId.value === null) {
        // ADD: send a POST request to /projects (ProjectController@store)
        form.post('/projects', {
            preserveScroll: true,
            onSuccess: () => closeForm(),
        });
    } else {
        // EDIT: send a PUT request to /projects/{id} (ProjectController@update)
        form.put(`/projects/${editingId.value}`, {
            preserveScroll: true,
            onSuccess: () => closeForm(),
        });
    }
}

// Delete a project after asking "Are you sure?"
function deleteProject(project: Project) {
    if (confirm(`Delete "${project.title}"?`)) {
        router.delete(`/projects/${project.id}`, { preserveScroll: true });
    }
}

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
    <Head title="Manage Projects" />

    <div class="flex flex-col gap-6 p-4 md:p-6">
        <!-- PAGE HEADER -->
        <div
            class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between"
        >
            <div>
                <h1 class="text-2xl font-bold">Manage Projects</h1>
                <p class="text-sm text-muted-foreground">
                    Projects you save here appear on your public portfolio.
                </p>
            </div>
            <button
                v-if="!showForm"
                class="flex w-fit items-center gap-2 rounded-md bg-pink-500 px-4 py-2 text-sm font-medium text-white hover:bg-pink-400"
                @click="startAdd"
            >
                <Plus class="size-4" /> Add project
            </button>
        </div>

        <!-- FORM CARD: add or edit a project (only shown when open) -->
        <div v-if="showForm" class="rounded-xl border border-pink-500/50 p-5">
            <h2 class="mb-4 text-lg font-semibold">
                {{ editingId === null ? 'Add a New Project' : 'Edit Project' }}
            </h2>

            <!-- FormKit form. :actions="false" hides FormKit's own button so we can use ours -->
            <FormKit type="form" :actions="false" @submit="saveProject">
                <!-- Title (required). :errors shows the message from Laravel -->
                <FormKit
                    v-model="form.title"
                    type="text"
                    name="title"
                    label="Title"
                    validation="required"
                    :validation-messages="{
                        required: 'Please enter a project title.',
                    }"
                    :errors="form.errors.title ? [form.errors.title] : []"
                />

                <FormKit
                    v-model="form.description"
                    type="textarea"
                    name="description"
                    label="Description"
                    :errors="
                        form.errors.description ? [form.errors.description] : []
                    "
                />

                <FormKit
                    v-model="form.category"
                    type="select"
                    name="category"
                    label="Category"
                    placeholder="Choose a category"
                    :options="[
                        'Web App',
                        'Web Design',
                        'Mobile',
                        'Game Dev',
                        'School Project',
                        'Other',
                    ]"
                    :errors="form.errors.category ? [form.errors.category] : []"
                />

                <FormKit
                    v-model="form.project_url"
                    type="url"
                    name="project_url"
                    label="Project Link (optional)"
                    validation="url"
                    :errors="
                        form.errors.project_url ? [form.errors.project_url] : []
                    "
                />

                <div class="flex gap-2">
                    <button
                        type="submit"
                        class="rounded-md bg-pink-500 px-4 py-2 text-sm font-medium text-white hover:bg-pink-400 disabled:opacity-50"
                        :disabled="form.processing"
                    >
                        {{
                            editingId === null ? 'Save Project' : 'Save Changes'
                        }}
                    </button>
                    <button
                        type="button"
                        class="rounded-md border px-4 py-2 text-sm"
                        @click="closeForm"
                    >
                        Cancel
                    </button>
                </div>
            </FormKit>
        </div>

        <!-- LIST: all saved projects -->
        <p v-if="projects.length === 0" class="text-muted-foreground">
            No projects yet. Click "Add project" to create one.
        </p>

        <div
            v-for="project in projects"
            :key="project.id"
            class="flex flex-col gap-3 rounded-xl border p-4 sm:flex-row sm:items-center sm:justify-between"
        >
            <div>
                <div class="flex flex-wrap items-center gap-2">
                    <p class="font-semibold">{{ project.title }}</p>
                    <span
                        v-if="project.category"
                        class="rounded-full bg-pink-500/15 px-2 py-0.5 text-xs text-pink-500"
                    >
                        {{ project.category }}
                    </span>
                </div>
                <p class="text-sm text-muted-foreground">
                    {{ project.description }}
                </p>
                <p class="mt-1 text-xs text-muted-foreground">
                    Updated {{ formatDate(project.updated_at) }}
                </p>
            </div>
            <div class="flex shrink-0 gap-2">
                <button
                    class="flex items-center gap-1 rounded-md border px-3 py-1.5 text-sm hover:border-pink-500"
                    @click="startEdit(project)"
                >
                    <Pencil class="size-4" /> Edit
                </button>
                <button
                    class="flex items-center gap-1 rounded-md bg-red-600 px-3 py-1.5 text-sm text-white hover:bg-red-500"
                    @click="deleteProject(project)"
                >
                    <Trash2 class="size-4" /> Delete
                </button>
            </div>
        </div>
    </div>
</template>
