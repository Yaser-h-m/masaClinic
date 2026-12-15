<script setup lang="ts">
import { Head, Link, useForm } from '@inertiajs/vue3';
import { Button } from '@/components/ui/button';
import InputError from '@/components/InputError.vue';
import { Label } from '@/components/ui/label';
import { computed } from 'vue';

const props = defineProps<{ service: { id: number; name: string; description: string | null; sort_order: number; is_published: boolean; image_url: string } | null }>();
const form = useForm({ name: props.service?.name ?? '', description: props.service?.description ?? '', image: null as File | null, sort_order: props.service?.sort_order ?? 0, is_published: props.service?.is_published ?? true });

const breadcrumbs = computed(() => [
    { title: 'Users', href: '/dashboard/users' },
    {
        title: props.service ? 'Edit service' : 'Create service',
        href: props.service
            ? `/dashboard/services/${props.service.id}/edit`
            : '/dashboard/services/create',
    },
]);
// defineOptions({ layout: { breadcrumbs: [{ title: 'Services', href: '/dashboard/services' }, { title: props.service ? 'Edit service' : 'Create service', href: props.service ? `/dashboard/services/${props.service.id}/edit` : '/dashboard/services/create' }] } });
function submit() { if (props.service) form.patch(`/dashboard/services/${props.service.id}`, { forceFormData: true }); else form.post('/dashboard/services', { forceFormData: true }); }
</script>

<template>
    <Head :title="service ? 'Edit service' : 'Create service'" />
    <main class="max-w-2xl space-y-6 p-6">
        <header><h1 class="text-2xl font-semibold">{{ service ? 'Edit service' : 'Create service' }}</h1><p class="text-muted-foreground">Service name and picture appear in the homepage service tabs.</p></header>
        <form class="space-y-5 rounded-xl border p-5" @submit.prevent="submit">
            <div class="space-y-2"><Label for="name">Name</Label><input id="name" v-model="form.name" required maxlength="255" class="w-full rounded-md border bg-background px-3 py-2 text-sm" /><InputError :message="form.errors.name" /></div>
            <div class="space-y-2"><Label for="description">Description</Label><textarea id="description" v-model="form.description" rows="4" maxlength="2000" class="w-full rounded-md border bg-background px-3 py-2 text-sm" /><InputError :message="form.errors.description" /></div>
            <div class="space-y-2"><Label for="image">Picture</Label><img v-if="service" :src="service.image_url" :alt="service.name" class="max-h-48 rounded-lg object-cover" /><input id="image" type="file" accept="image/png,image/jpeg,image/webp" :required="!service" class="block w-full text-sm" @change="form.image = ($event.target as HTMLInputElement).files?.[0] ?? null" /><p class="text-xs text-muted-foreground">PNG, JPG, or WebP; maximum 5 MB.</p><InputError :message="form.errors.image" /></div>
            <div class="space-y-2"><Label for="sort_order">Display order</Label><input id="sort_order" v-model.number="form.sort_order" type="number" min="0" max="10000" required class="w-full rounded-md border bg-background px-3 py-2 text-sm" /><InputError :message="form.errors.sort_order" /></div>
            <label class="flex items-center gap-2 text-sm"><input v-model="form.is_published" type="checkbox" class="rounded border" /> Publish on homepage</label>
            <InputError :message="form.errors.is_published" />
            <div class="flex gap-3"><Button :disabled="form.processing">{{ service ? 'Save changes' : 'Create service' }}</Button><Link href="/dashboard/services" class="rounded-md border px-4 py-2 text-sm">Cancel</Link></div>
        </form>
    </main>
</template>
