<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { index, show, edit, destroy } from '@/actions/App/Http/Controllers/NoteController';
import Heading from '@/components/Heading.vue';
import { Button } from '@/components/ui/button';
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
        // Wayfinder: show() with route model binding using the note object
        href: show(props.note),
    },
];

const formatDate = (dateString: string): string => {
    return new Date(dateString).toLocaleDateString('en-US', {
        year: 'numeric',
        month: 'long',
        day: 'numeric',
        hour: '2-digit',
        minute: '2-digit',
    });
};
</script>

<template>
    <Head :title="note.title" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="mx-auto max-w-2xl p-6">
            <div class="mb-6 flex items-start justify-between">
                <div>
                    <Heading :title="note.title" />
                    <p class="text-sm text-muted-foreground">
                        Last updated: {{ formatDate(note.updated_at) }}
                    </p>
                </div>
                <div class="flex gap-2">
                    <!-- Wayfinder: edit(note) for route model binding -->
                    <Link :href="edit(note)">
                        <Button variant="outline">Edit</Button>
                    </Link>
                    <!-- Wayfinder: destroy.form(note) generates form attributes for DELETE -->
                    <form v-bind="destroy.form(note)">
                        <Button type="submit" variant="destructive">
                            Delete
                        </Button>
                    </form>
                </div>
            </div>

            <div
                v-if="note.content"
                class="prose prose-neutral dark:prose-invert max-w-none"
            >
                <p class="whitespace-pre-wrap">{{ note.content }}</p>
            </div>
            <p v-else class="text-muted-foreground italic">
                This note has no content.
            </p>

            <div class="mt-8">
                <Link :href="index()">
                    <Button variant="ghost">&larr; Back to Notes</Button>
                </Link>
            </div>
        </div>
    </AppLayout>
</template>
