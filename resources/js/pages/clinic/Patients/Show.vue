
<script lang="ts">
export default {
    layout: {
        breadcrumbs: [
            { title: 'Patients', href: '/patients' },
            { title: 'Patient record', href: '/patients' }
        ]
    }
};
</script>

<script setup lang="ts">
import { Head, Link, useForm, usePage } from '@inertiajs/vue3';

type Appointment = {
    id: number;
    service: string;
    starts_at: string;
    status: string;
    notes: string | null;
};

type Session = {
    id: number;
    area_treated: string;
    session_date: string;
    settings: string | null;
    notes: string | null;
    follow_up_date: string | null;
};

const props = defineProps<{
    patient: {
        id: number;
        name: string;
        phone: string | null;
        email: string | null;
        date_of_birth: string | null;
        notes: string | null;
        appointments: Appointment[];
        treatment_sessions: Session[];
    };
}>();
const permissions = usePage<{ auth: { permissions: string[] } }>().props.auth.permissions;
const canUpdatePatients = permissions.includes('clinic.patients.update');
const canRecordSessions = permissions.includes('clinic.sessions.create');

const profile = useForm({
    name: props.patient.name,
    phone: props.patient.phone || '',
    email: props.patient.email || '',
    date_of_birth: props.patient.date_of_birth || '',
    notes: props.patient.notes || ''
});

const session = useForm({
    appointment_id: '',
    area_treated: '',
    session_date: new Date().toISOString().slice(0, 10),
    settings: '',
    notes: '',
    follow_up_date: ''
});
</script>

<template>
    <Head :title="patient.name" />
    <main class="space-y-6 p-6">
        <header class="flex flex-wrap items-center justify-between gap-3"><div><Link href="/patients" class="text-sm underline">← Patients</Link><h1 class="mt-2 text-2xl font-semibold">{{ patient.name }}</h1></div><Link href="/appointments" class="rounded-lg bg-primary px-4 py-2 text-primary-foreground">Book appointment</Link></header>
        <div class="grid gap-6 xl:grid-cols-2">
            <form v-if="canUpdatePatients" @submit.prevent="profile.patch(`/patients/${patient.id}`)" class="space-y-3 rounded-xl border p-5">
                <h2 class="text-lg font-semibold">Patient details</h2>
                <label class="block text-sm">Full name<input v-model="profile.name" required class="mt-1 w-full rounded border bg-background px-3 py-2" /></label>
                <div class="grid gap-3 sm:grid-cols-2"><label class="block text-sm">Phone<input v-model="profile.phone" class="mt-1 w-full rounded border bg-background px-3 py-2" /></label><label class="block text-sm">Email<input v-model="profile.email" type="email" class="mt-1 w-full rounded border bg-background px-3 py-2" /></label></div>
                <label class="block text-sm">Date of birth<input v-model="profile.date_of_birth" type="date" class="mt-1 w-full rounded border bg-background px-3 py-2" /></label>
                <label class="block text-sm">Notes<textarea v-model="profile.notes" rows="3" class="mt-1 w-full rounded border bg-background px-3 py-2" /></label>
                <button class="rounded-lg border px-4 py-2">Save details</button>
            </form>
            <form v-if="canRecordSessions" @submit.prevent="session.post(`/patients/${patient.id}/treatment-sessions`, { onSuccess: () => session.reset('area_treated', 'settings', 'notes', 'follow_up_date') })" class="space-y-3 rounded-xl border p-5">
                <h2 class="text-lg font-semibold">Record treatment session</h2>
                <label class="block text-sm">Treatment area<input v-model="session.area_treated" required class="mt-1 w-full rounded border bg-background px-3 py-2" /></label>
                <label class="block text-sm">Session date<input v-model="session.session_date" required type="date" class="mt-1 w-full rounded border bg-background px-3 py-2" /></label>
                <label class="block text-sm">Related appointment<select v-model="session.appointment_id" class="mt-1 w-full rounded border bg-background px-3 py-2"><option value="">None</option><option v-for="appointment in patient.appointments" :key="appointment.id" :value="String(appointment.id)">{{ new Date(appointment.starts_at).toLocaleString() }} — {{ appointment.service }}</option></select></label>
                <label class="block text-sm">Settings<input v-model="session.settings" class="mt-1 w-full rounded border bg-background px-3 py-2" /></label>
                <label class="block text-sm">Notes<textarea v-model="session.notes" rows="2" class="mt-1 w-full rounded border bg-background px-3 py-2" /></label>
                <label class="block text-sm">Follow-up date<input v-model="session.follow_up_date" type="date" class="mt-1 w-full rounded border bg-background px-3 py-2" /></label>
                <button :disabled="session.processing" class="rounded-lg bg-primary px-4 py-2 text-primary-foreground">Save session</button>
            </form>
        </div>
        <div class="grid gap-6 xl:grid-cols-2">
            <section class="rounded-xl border"><h2 class="border-b p-4 font-semibold">Recent appointments</h2><div v-for="item in patient.appointments" :key="item.id" class="flex justify-between gap-3 border-b p-4 last:border-0 text-sm"><span>{{ new Date(item.starts_at).toLocaleString() }} · {{ item.service }}</span><span class="capitalize text-muted-foreground">{{ item.status }}</span></div><p v-if="!patient.appointments.length" class="p-4 text-sm text-muted-foreground">No appointments yet.</p></section>
            <section class="rounded-xl border"><h2 class="border-b p-4 font-semibold">Treatment history</h2><article v-for="item in patient.treatment_sessions" :key="item.id" class="space-y-1 border-b p-4 last:border-0 text-sm"><p class="font-medium">{{ item.area_treated }} · {{ item.session_date }}</p><p v-if="item.settings">Settings: {{ item.settings }}</p><p v-if="item.notes">{{ item.notes }}</p><p v-if="item.follow_up_date" class="text-muted-foreground">Follow-up: {{ item.follow_up_date }}</p></article><p v-if="!patient.treatment_sessions.length" class="p-4 text-sm text-muted-foreground">No sessions recorded.</p></section>
        </div>
    </main>
</template>
