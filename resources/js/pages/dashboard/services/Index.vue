<script setup lang="ts">
import { Head, Link, router } from '@inertiajs/vue3';

defineOptions({ layout: { breadcrumbs: [{ title: 'Services', href: '/dashboard/services' }] } });
defineProps<{ services: { data: Array<{ id: number; name: string; description: string | null; sort_order: number; is_published: boolean }>; links: Array<{ url: string | null; label: string; active: boolean }> } }>();

function remove(service: { id: number; name: string }) {
    if (window.confirm(`Delete “${service.name}”?`)) router.delete(`/dashboard/services/${service.id}`);
}
</script>

<template>
    <Head title="Services" />
    <main class="space-y-6 p-6">
        <header class="flex flex-wrap items-center justify-between gap-4">
            <div><h1 class="text-2xl font-semibold">Services</h1><p class="text-muted-foreground">Manage the services shown on the public homepage.</p></div>
            <Link href="/dashboard/services/create" class="rounded-lg bg-primary px-4 py-2 text-sm font-medium text-primary-foreground">Create service</Link>
        </header>
        <section class="overflow-hidden rounded-xl border">
            <div v-for="service in services.data" :key="service.id" class="flex flex-wrap items-center gap-4 border-b p-4 last:border-0">
                <div class="min-w-0 flex-1"><p class="font-medium">{{ service.name }}</p><p class="text-sm text-muted-foreground">{{ service.is_published ? 'Published' : 'Draft' }} · Display order {{ service.sort_order }}</p></div>
                <Link :href="`/dashboard/services/${service.id}/edit`" class="rounded-md border px-3 py-2 text-sm">Edit</Link>
                <button type="button" class="rounded-md border border-destructive px-3 py-2 text-sm text-destructive" @click="remove(service)">Delete</button>
            </div>
            <p v-if="!services.data.length" class="p-8 text-center text-sm text-muted-foreground">No services yet.</p>
        </section>
        <nav class="flex flex-wrap gap-2"><template v-for="page in services.links" :key="page.label"><Link v-if="page.url" :href="page.url" v-html="page.label" :class="['rounded border px-3 py-1 text-sm', page.active ? 'bg-primary text-primary-foreground' : '']" /></template></nav>
    </main>
</template>
