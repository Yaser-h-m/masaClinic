<script setup lang="ts">
import { Head, router, useForm } from '@inertiajs/vue3';
import { reactive, watch } from 'vue';

defineOptions({ layout: { breadcrumbs: [{ title: 'Appointments', href: '/appointments' }] } });
type ScheduledAppointment = { id: number; patient_id: number; service: string; starts_at: string; ends_at: string | null; status: string; notes: string | null; patient: { name: string; phone: string | null } };
const props = defineProps<{ date: string; patients: Array<{ id: number; name: string }>; appointments: ScheduledAppointment[]; week: Array<{ date: string; appointments: ScheduledAppointment[] }> }>();
const form = useForm({ patient_id: '', service: '', starts_at: `${props.date}T09:00`, ends_at: '', notes: '' });
function submit() { form.post('/appointments', { onSuccess: () => form.reset('service', 'ends_at', 'notes') }); }
function setStatus(id: number, status: string) { router.patch(`/appointments/${id}`, { status }, { preserveScroll: true }); }
const rescheduleTimes = reactive<Record<number, string>>({});
function localDateTime(value: string) {
    const date = new Date(value);
    date.setMinutes(date.getMinutes() - date.getTimezoneOffset());
    return date.toISOString().slice(0, 16);
}
watch(() => props.appointments, (items) => {
    for (const item of items) rescheduleTimes[item.id] = localDateTime(item.starts_at);
}, { immediate: true });
function reschedule(id: number) {
    router.patch(`/appointments/${id}`, { starts_at: rescheduleTimes[id] }, { preserveScroll: true });
}
function changeDate(event: Event) {
    const value = (event.target as HTMLInputElement).value;
    router.get('/appointments', { date: value }, { preserveState: true });
}
watch(() => props.date, (date) => { form.starts_at = `${date}T09:00`; });
</script>

<template>
    <Head title="Appointments" />
    <main class="grid gap-6 p-6 xl:grid-cols-[minmax(0,1fr)_360px]">
        <section class="space-y-4">
            <header class="flex flex-wrap items-end justify-between gap-3"><div><h1 class="text-2xl font-semibold">Appointments</h1><p class="text-muted-foreground">Daily schedule and booking.</p></div><label class="text-sm">Schedule date<input :value="date" type="date" class="ml-2 rounded border bg-background px-3 py-2" @change="changeDate" /></label></header>
            <div class="grid grid-cols-2 gap-2 sm:grid-cols-4 xl:grid-cols-7">
                <button v-for="day in week" :key="day.date" @click="router.get('/appointments', { date: day.date }, { preserveState: true })" :class="['rounded-lg border p-3 text-left', day.date === date ? 'border-primary bg-primary/5' : '']">
                    <p class="text-xs text-muted-foreground">{{ new Date(`${day.date}T12:00:00`).toLocaleDateString([], { weekday: 'short' }) }}</p><p class="font-medium">{{ new Date(`${day.date}T12:00:00`).toLocaleDateString([], { month: 'short', day: 'numeric' }) }}</p><p class="mt-1 text-xs">{{ day.appointments.length }} appointment{{ day.appointments.length === 1 ? '' : 's' }}</p>
                </button>
            </div>
            <div class="overflow-hidden rounded-xl border">
                <article v-for="item in appointments" :key="item.id" class="flex flex-wrap items-center justify-between gap-3 border-b p-4 last:border-0">
                    <div><p class="font-medium">{{ item.patient.name }} <span class="font-normal text-muted-foreground">· {{ item.service }}</span></p><p class="text-sm text-muted-foreground">{{ new Date(item.starts_at).toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' }) }}<span v-if="item.ends_at"> – {{ new Date(item.ends_at).toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' }) }}</span><span v-if="item.patient.phone"> · {{ item.patient.phone }}</span></p><p v-if="item.notes" class="mt-1 text-sm">{{ item.notes }}</p></div>
                    <div class="flex flex-wrap items-center gap-2"><span class="rounded-full bg-muted px-2 py-1 text-xs capitalize">{{ item.status }}</span><template v-if="item.status === 'scheduled'"><input v-model="rescheduleTimes[item.id]" :placeholder="localDateTime(item.starts_at)" type="datetime-local" class="rounded border bg-background px-2 py-1 text-xs" /><button @click="reschedule(item.id)" class="rounded border px-2 py-1 text-xs">Reschedule</button><button @click="setStatus(item.id, 'completed')" class="rounded border px-2 py-1 text-xs">Complete</button><button @click="setStatus(item.id, 'cancelled')" class="rounded border px-2 py-1 text-xs">Cancel</button></template></div>
                </article>
                <p v-if="!appointments.length" class="p-8 text-center text-sm text-muted-foreground">No appointments on this date.</p>
            </div>
        </section>
        <form @submit.prevent="submit" class="h-fit space-y-3 rounded-xl border p-5">
            <h2 class="text-lg font-semibold">Book appointment</h2>
            <label class="block text-sm">Patient<select v-model="form.patient_id" required class="mt-1 w-full rounded border bg-background px-3 py-2"><option value="" disabled>Select a patient</option><option v-for="patient in patients" :key="patient.id" :value="String(patient.id)">{{ patient.name }}</option></select><small v-if="form.errors.patient_id" class="text-destructive">{{ form.errors.patient_id }}</small></label>
            <label class="block text-sm">Service<input v-model="form.service" required placeholder="Laser hair removal" class="mt-1 w-full rounded border bg-background px-3 py-2" /><small v-if="form.errors.service" class="text-destructive">{{ form.errors.service }}</small></label>
            <label class="block text-sm">Start<input v-model="form.starts_at" required type="datetime-local" class="mt-1 w-full rounded border bg-background px-3 py-2" /></label>
            <label class="block text-sm">End (optional)<input v-model="form.ends_at" type="datetime-local" class="mt-1 w-full rounded border bg-background px-3 py-2" /></label>
            <label class="block text-sm">Notes<textarea v-model="form.notes" rows="3" class="mt-1 w-full rounded border bg-background px-3 py-2" /></label>
            <button :disabled="form.processing || !patients.length" class="w-full rounded-lg bg-primary px-4 py-2 text-primary-foreground">Save appointment</button>
            <p v-if="!patients.length" class="text-sm text-muted-foreground">Add a patient before booking.</p>
        </form>
    </main>
</template>
