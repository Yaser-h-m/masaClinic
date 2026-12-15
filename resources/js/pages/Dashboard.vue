<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { dashboard } from '@/routes';

defineOptions({ layout: { breadcrumbs: [{ title: 'Dashboard', href: dashboard() }] } });

defineProps<{
    stats: { patients: number; today: number; sessions: number };
    appointments: Array<{ id: number; starts_at: string; service: string; status: string; patient: { name: string } }>;
    canManageWebsite: boolean;
}>();
</script>

<template>
    <Head title="Clinic dashboard" />
    <main class="space-y-6 p-6">
        <div><h1 class="text-2xl font-semibold">Clinic dashboard</h1><p class="text-muted-foreground">Your clinic at a glance.</p></div>
        <div class="grid gap-4 sm:grid-cols-3">
            <section v-for="card in [{ label: 'Patients', value: stats.patients }, { label: 'Appointments today', value: stats.today }, { label: 'Sessions today', value: stats.sessions }]" :key="card.label" class="rounded-xl border p-5">
                <p class="text-sm text-muted-foreground">{{ card.label }}</p><p class="mt-2 text-3xl font-semibold">{{ card.value }}</p>
            </section>
        </div>
        <section v-if="canManageWebsite" class="flex flex-wrap items-center justify-between gap-4 rounded-xl border bg-white p-5 dark:bg-card">
            <div><h2 class="font-semibold">Public homepage</h2><p class="mt-1 text-sm text-muted-foreground">Edit the logo, hero, services, contact details, and footer.</p></div>
            <Link href="/dashboard/website" class="rounded-lg bg-primary px-4 py-2 text-sm font-medium text-primary-foreground">Edit homepage</Link>
        </section>
        <section class="rounded-xl border">
            <div class="flex items-center justify-between border-b p-4"><h2 class="font-semibold">Today's appointments</h2><Link href="/appointments" class="text-sm underline">Manage schedule</Link></div>
            <div v-if="appointments.length" class="divide-y">
                <div v-for="appointment in appointments" :key="appointment.id" class="flex justify-between p-4 text-sm">
                    <span>{{ appointment.patient.name }} · {{ appointment.service }}</span><span>{{ new Date(appointment.starts_at).toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' }) }}</span>
                </div>
            </div>
            <p v-else class="p-6 text-sm text-muted-foreground">No appointments scheduled today.</p>
        </section>
    </main>
</template>
