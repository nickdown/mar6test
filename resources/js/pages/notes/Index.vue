<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { index, create, show, edit, destroy } from '@/actions/App/Http/Controllers/NoteController';
import Heading from '@/components/Heading.vue';
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card';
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
    notes: Note[];
};

defineProps<Props>();

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Notes',
        href: index(),
    },
];

const formatDate = (dateString: string): string => {
    return new Date(dateString).toLocaleDateString('en-US', {
        year: 'numeric',
        month: 'short',
        day: 'numeric',
    });
};
</script>

<template>
    <Head title="My Notes" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="mx-auto max-w-4xl p-6">
            <div class="mb-6 flex items-center justify-between">
                <Heading
                    title="My Notes"
                    description="Create and manage your personal notes"
                />
                <!-- Wayfinder: create() generates the URL for creating a new note -->
                <Link :href="create()">
                    <Button>New Note</Button>
                </Link>
            </div>

            <div v-if="notes.length === 0" class="py-12 text-center">
                <p class="text-muted-foreground">
                    You don't have any notes yet.
                </p>
                <Link :href="create()" class="mt-4 inline-block">
                    <Button variant="outline">Create your first note</Button>
                </Link>
            </div>

            <div v-else class="grid gap-4">
                <Card v-for="note in notes" :key="note.id">
                    <CardHeader>
                        <div class="flex items-start justify-between">
                            <div>
                                <!-- Wayfinder: show(note) with route model binding -->
                                <Link :href="show(note)">
                                    <CardTitle class="hover:underline">
                                        {{ note.title }}
                                    </CardTitle>
                                </Link>
                                <CardDescription>
                                    {{ formatDate(note.created_at) }}
                                </CardDescription>
                            </div>
                            <div class="flex gap-2">
                                <!-- Wayfinder: edit(note) generates edit URL -->
                                <Link :href="edit(note)">
                                    <Button variant="outline" size="sm">
                                        Edit
                                    </Button>
                                </Link>
                                <!-- Wayfinder: destroy.form(note) generates delete form attributes -->
                                <form v-bind="destroy.form(note)">
                                    <Button
                                        type="submit"
                                        variant="destructive"
                                        size="sm"
                                    >
                                        Delete
                                    </Button>
                                </form>
                            </div>
                        </div>
                    </CardHeader>
                    <CardContent v-if="note.content">
                        <p class="line-clamp-2 text-sm text-muted-foreground">
                            {{ note.content }}
                        </p>
                    </CardContent>
                </Card>
            </div>
        </div>
    </AppLayout>
</template>
