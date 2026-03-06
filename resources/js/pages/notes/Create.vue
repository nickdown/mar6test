<script setup lang="ts">
import { Head, Link, useForm } from '@inertiajs/vue3';
import { index, store } from '@/actions/App/Http/Controllers/NoteController';
import Heading from '@/components/Heading.vue';
import InputError from '@/components/InputError.vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Textarea } from '@/components/ui/textarea';
import AppLayout from '@/layouts/AppLayout.vue';
import type { BreadcrumbItem } from '@/types';

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Notes',
        href: index(),
    },
    {
        title: 'Create',
        href: '#',
    },
];

const form = useForm({
    title: '',
    content: '',
});

const submit = () => {
    // Wayfinder: form.submit() with store() - type-safe route generation
    form.submit(store());
};
</script>

<template>
    <Head title="Create Note" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="mx-auto max-w-2xl p-6">
            <Heading
                title="Create Note"
                description="Add a new note to your collection"
            />

            <form @submit.prevent="submit" class="mt-6 space-y-6">
                <div class="grid gap-2">
                    <Label for="title">Title</Label>
                    <Input
                        id="title"
                        v-model="form.title"
                        type="text"
                        placeholder="Enter note title"
                        required
                        autofocus
                    />
                    <InputError :message="form.errors.title" />
                </div>

                <div class="grid gap-2">
                    <Label for="content">Content</Label>
                    <Textarea
                        id="content"
                        v-model="form.content"
                        placeholder="Write your note content here..."
                        rows="8"
                    />
                    <InputError :message="form.errors.content" />
                </div>

                <div class="flex items-center gap-4">
                    <Button type="submit" :disabled="form.processing">
                        Create Note
                    </Button>
                    <Link :href="index()">
                        <Button type="button" variant="outline">Cancel</Button>
                    </Link>
                </div>
            </form>
        </div>
    </AppLayout>
</template>
