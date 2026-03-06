<script setup lang="ts">
import { Head, Link, useForm } from '@inertiajs/vue3';
import { index, show, update } from '@/actions/App/Http/Controllers/NoteController';
import Heading from '@/components/Heading.vue';
import InputError from '@/components/InputError.vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Textarea } from '@/components/ui/textarea';
import AppLayout from '@/layouts/AppLayout.vue';
import type { BreadcrumbItem } from '@/types';

type Note = {
    id: number;
    title: string;
    content: string | null;
    created_at: string;
    updated_at: string;
};

type Props = {
    note: Note;
};

const props = defineProps<Props>();

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Notes',
        href: index(),
    },
    {
        title: props.note.title,
        href: show(props.note),
    },
    {
        title: 'Edit',
        href: '#',
    },
];

const form = useForm({
    title: props.note.title,
    content: props.note.content ?? '',
});

const submit = () => {
    // Wayfinder: form.submit() with update(note) - handles PATCH method automatically
    form.submit(update(props.note));
};
</script>

<template>
    <Head :title="`Edit: ${note.title}`" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="mx-auto max-w-2xl p-6">
            <Heading title="Edit Note" description="Update your note details" />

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
                        Save Changes
                    </Button>
                    <Link :href="show(note)">
                        <Button type="button" variant="outline">Cancel</Button>
                    </Link>
                </div>
            </form>
        </div>
    </AppLayout>
</template>
