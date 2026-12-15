<script setup lang="ts">
import { Head, Link, useForm } from '@inertiajs/vue3';
import { computed } from 'vue';

import { Button } from '@/components/ui/button';
import InputError from '@/components/InputError.vue';
import { Label } from '@/components/ui/label';

const props = defineProps<{
    user: {
        id: number;
        name: string;
        email: string;
        roles: number[];
    } | null;
    roles: Array<{
        id: number;
        name: string;
        label: string;
    }>;
}>();

const form = useForm({
    name: props.user?.name ?? '',
    email: props.user?.email ?? '',
    password: '',
    password_confirmation: '',
    roles: props.user?.roles ?? [] as number[],
});

const breadcrumbs = computed(() => [
    { title: 'Users', href: '/dashboard/users' },
    {
        title: props.user ? 'Edit user' : 'Create user',
        href: props.user
            ? `/dashboard/users/${props.user.id}/edit`
            : '/dashboard/users/create',
    },
]);

function submit() {
    if (props.user) {
        form.patch(`/dashboard/users/${props.user.id}`);
    } else {
        form.post('/dashboard/users');
    }
}
</script>

<template>
    <Head :title="user ? 'Edit user' : 'Create user'" />
    <main class="max-w-2xl space-y-6 p-6">
        <header><h1 class="text-2xl font-semibold">{{ user ? 'Edit user' : 'Create user' }}</h1><p class="text-muted-foreground">Set the account details and access roles.</p></header>
        <form class="space-y-5 rounded-xl border p-5" @submit.prevent="submit">
            <div class="space-y-2"><Label for="name">Name</Label><input id="name" v-model="form.name" required maxlength="255" autocomplete="name" class="w-full rounded-md border bg-background px-3 py-2 text-sm" /><InputError :message="form.errors.name" /></div>
            <div class="space-y-2"><Label for="email">Email</Label><input id="email" v-model="form.email" type="email" required maxlength="255" autocomplete="email" class="w-full rounded-md border bg-background px-3 py-2 text-sm" /><InputError :message="form.errors.email" /></div>
            <div class="grid gap-4 sm:grid-cols-2">
                <div class="space-y-2"><Label for="password">{{ user ? 'New password (optional)' : 'Password' }}</Label><input id="password" v-model="form.password" type="password" :required="!user" minlength="8" autocomplete="new-password" class="w-full rounded-md border bg-background px-3 py-2 text-sm" /><InputError :message="form.errors.password" /></div>
                <div class="space-y-2"><Label for="password_confirmation">Confirm password</Label><input id="password_confirmation" v-model="form.password_confirmation" type="password" :required="!user || !!form.password" minlength="8" autocomplete="new-password" class="w-full rounded-md border bg-background px-3 py-2 text-sm" /></div>
            </div>
            <fieldset class="space-y-3"><legend class="text-sm font-medium">Roles</legend><label v-for="role in roles" :key="role.id" class="flex items-start gap-3 rounded-md border p-3"><input v-model="form.roles" type="checkbox" :value="role.id" class="mt-1 rounded border" /><span><span class="block text-sm font-medium">{{ role.label }}</span><span class="text-xs text-muted-foreground">{{ role.name }}</span></span></label><InputError :message="form.errors.roles" /></fieldset>
            <div class="flex gap-3"><Button :disabled="form.processing">{{ user ? 'Save changes' : 'Create user' }}</Button><Link href="/dashboard/users" class="rounded-md border px-4 py-2 text-sm">Cancel</Link></div>
        </form>
    </main>
</template>
