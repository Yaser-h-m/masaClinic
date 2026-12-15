<script setup lang="ts">
import { Head, Link, router } from '@inertiajs/vue3';
import { ref, watch } from 'vue';

defineOptions({ layout: { breadcrumbs: [{ title: 'Users', href: '/dashboard/users' }] } });
const props = defineProps<{ users: { data: Array<{ id: number; name: string; email: string; roles: Array<{ id: number; label: string }> }>; links: Array<{ url: string | null; label: string; active: boolean }> }; filters: { search: string } }>();
const search = ref(props.filters.search);
let timer: ReturnType<typeof setTimeout>;
watch(search, (value) => { clearTimeout(timer); timer = setTimeout(() => router.get('/dashboard/users', { search: value || undefined }, { preserveState: true, replace: true }), 250); });
function remove(user: { id: number; name: string }) { if (window.confirm(`Delete user “${user.name}”?`)) router.delete(`/dashboard/users/${user.id}`); }
</script>

<template>
    <Head title="User management" />
    <main class="space-y-6 p-6">
        <header class="flex flex-wrap items-center justify-between gap-4">
            <div><h1 class="text-2xl font-semibold">Users</h1><p class="text-muted-foreground">Manage dashboard accounts and their roles.</p></div>
            <Link href="/dashboard/users/create" class="rounded-lg bg-primary px-4 py-2 text-sm font-medium text-primary-foreground">Create user</Link>
        </header>
        <input v-model="search" placeholder="Search name or email" class="w-full rounded-lg border bg-background px-3 py-2 sm:max-w-sm" />
        <section class="overflow-hidden rounded-xl border">
            <div v-for="user in props.users.data" :key="user.id" class="flex flex-wrap items-center gap-4 border-b p-4 last:border-0">
                <div class="min-w-0 flex-1"><p class="font-medium">{{ user.name }}</p><p class="text-sm text-muted-foreground">{{ user.email }}</p><p class="mt-1 text-xs text-muted-foreground">{{ user.roles.map((role) => role.label).join(', ') || 'No roles' }}</p></div>
                <Link :href="`/dashboard/users/${user.id}/edit`" class="rounded-md border px-3 py-2 text-sm">Edit</Link>
                <button type="button" class="rounded-md border border-destructive px-3 py-2 text-sm text-destructive" @click="remove(user)">Delete</button>
            </div>
            <p v-if="!props.users.data.length" class="p-8 text-center text-sm text-muted-foreground">No users found.</p>
        </section>
        <nav class="flex flex-wrap gap-2"><template v-for="page in props.users.links" :key="page.label"><Link v-if="page.url" :href="page.url" v-html="page.label" :class="['rounded border px-3 py-1 text-sm', page.active ? 'bg-primary text-primary-foreground' : '']" /></template></nav>
    </main>
</template>
