<script setup lang="ts">
import { Head, Link, router, useForm } from '@inertiajs/vue3';
import { ref, watch } from 'vue';
import { usePage } from '@inertiajs/vue3';

defineOptions({ layout: { breadcrumbs: [{ title: 'Patients', href: '/patients' }] } });
const props = defineProps<{ patients: { data: Array<{ id: number; name: string; phone: string | null; email: string | null }>; links: Array<{ url: string | null; label: string; active: boolean }> }; filters: { search: string } }>();
const search = ref(props.filters.search);
const canCreatePatients = usePage<{ auth: { permissions: string[] } }>().props.auth.permissions.includes('clinic.patients.create');
let timer: ReturnType<typeof setTimeout>;
watch(search, (value) => { clearTimeout(timer); timer = setTimeout(() => router.get('/patients', { search: value || undefined }, { preserveState: true, replace: true }), 250); });
const form = useForm({ name: '', phone: '', email: '', date_of_birth: '', notes: '' });
function submit() { form.post('/patients', { onSuccess: () => form.reset() }); }
</script>

<template>
    <Head title="Patients" />
    <main class="grid gap-6 p-6 lg:grid-cols-[minmax(0,1fr)_340px]">
        <section class="space-y-4">
            <div><h1 class="text-2xl font-semibold">Patients</h1><p class="text-muted-foreground">Patient details and treatment history.</p></div>
            <input v-model="search" placeholder="Search name, phone, or email" class="w-full rounded-lg border bg-background px-3 py-2" />
            <div class="overflow-hidden rounded-xl border">
                <Link v-for="patient in patients.data" :key="patient.id" :href="`/patients/${patient.id}`" class="flex items-center justify-between border-b p-4 last:border-0 hover:bg-muted/50">
                    <span class="font-medium">{{ patient.name }}</span><span class="text-sm text-muted-foreground">{{ patient.phone || patient.email || 'No contact details' }}</span>
                </Link>
                <p v-if="!patients.data.length" class="p-6 text-center text-sm text-muted-foreground">No patients found.</p>
            </div>
            <nav class="flex gap-2"><template v-for="page in patients.links" :key="page.label"><Link v-if="page.url" :href="page.url" v-html="page.label" :class="['rounded border px-3 py-1 text-sm', page.active ? 'bg-primary text-primary-foreground' : '']" /></template></nav>
        </section>
        <form v-if="canCreatePatients" @submit.prevent="submit" class="h-fit space-y-3 rounded-xl border p-5">
            <h2 class="text-lg font-semibold">Add patient</h2>
            <label class="block text-sm">Full name<input v-model="form.name" required class="mt-1 w-full rounded border bg-background px-3 py-2" /><small v-if="form.errors.name" class="text-destructive">{{ form.errors.name }}</small></label>
            <label class="block text-sm">Phone<input v-model="form.phone" class="mt-1 w-full rounded border bg-background px-3 py-2" /></label>
            <label class="block text-sm">Email<input v-model="form.email" type="email" class="mt-1 w-full rounded border bg-background px-3 py-2" /><small v-if="form.errors.email" class="text-destructive">{{ form.errors.email }}</small></label>
            <label class="block text-sm">Date of birth<input v-model="form.date_of_birth" type="date" class="mt-1 w-full rounded border bg-background px-3 py-2" /></label>
            <label class="block text-sm">Notes<textarea v-model="form.notes" rows="3" class="mt-1 w-full rounded border bg-background px-3 py-2" /></label>
            <button :disabled="form.processing" class="w-full rounded-lg bg-primary px-4 py-2 text-primary-foreground">Save patient</button>
        </form>
    </main>
</template>
