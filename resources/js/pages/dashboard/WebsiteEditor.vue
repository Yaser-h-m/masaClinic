<script setup lang="ts">
import { Head, router, useForm } from '@inertiajs/vue3';
import { ref } from 'vue';
import Heading from '@/components/Heading.vue';
import InputError from '@/components/InputError.vue';
import { Button } from '@/components/ui/button';
import { Label } from '@/components/ui/label';

type WebsiteContent = {
    page_title: string;
    nav_home: string;
    nav_about: string;
    nav_doctor: string;
    nav_services: string;
    nav_contact: string;
    hero_eyebrow: string;
    hero_title: string;
    hero_description: string;
    hero_button_label: string;
    hero_button_url: string;
    services_title: string;
    services_description: string;
    contact_title: string;
    contact_description: string;
    contact_email: string;
    contact_phone: string;
    contact_address: string;
    contact_whatsapp: string;
    footer_brand: string;
    footer_message: string;
    footer_copyright: string;
    footer_instagram_url: string;
    footer_facebook_url: string;
};
type Service = {
    id: number;
    name: string;
    description: string | null;
    sort_order: number;
    is_published: boolean;
    image_url: string;
};

const props = defineProps<{
    content: WebsiteContent;
    logoUrl: string | null;
    heroImageUrl: string | null;
    services: Service[];
}>();

defineOptions({
    layout: {
        breadcrumbs: [{ title: 'Website content', href: '/dashboard/website' }],
    },
});

const contentForm = useForm({
    ...props.content,
    logo: null as File | null,
    hero_image: null as File | null,
});

const selectedService = ref<number | null>(null);
const serviceForm = useForm({
    id: null as number | null,
    name: '',
    description: '',
    image: null as File | null,
    sort_order: 0,
    is_published: true,
});

function saveContent() {
    contentForm.patch('/dashboard/website', { forceFormData: true });
}

function startNewService() {
    selectedService.value = null;
    serviceForm.reset();
    serviceForm.is_published = true;
}

function editService(service: Service) {
    selectedService.value = service.id;
    serviceForm.id = service.id;
    serviceForm.name = service.name;
    serviceForm.description = service.description ?? '';
    serviceForm.image = null;
    serviceForm.sort_order = service.sort_order;
    serviceForm.is_published = service.is_published;
    serviceForm.clearErrors();
}

function saveService() {
    const options = { forceFormData: true, onSuccess: startNewService };

    if (serviceForm.id) {
        serviceForm.patch(`/dashboard/website/services/${serviceForm.id}`, options);
    } else {
        serviceForm.post('/dashboard/website/services', options);
    }
}

function deleteService(service: Service) {
    if (window.confirm(`Remove “${service.name}” from the homepage?`)) {
        router.delete(`/dashboard/website/services/${service.id}`);
    }
}
</script>

<template>
    <Head title="Website content" />

    <div class="space-y-8 p-6">
        <Heading
            variant="small"
            title="Website content"
            description="Manage the public homepage, services, and clinic contact information."
        />

        <form class="space-y-8" @submit.prevent="saveContent">
            <section class="space-y-5 rounded-xl border p-5">
                <div><h2 class="text-lg font-semibold">Menu and branding</h2><p class="text-sm text-muted-foreground">Set the homepage logo and menu labels.</p></div>
                <div class="space-y-2"><Label for="page_title">Browser page title</Label><input id="page_title" v-model="contentForm.page_title" required maxlength="255" class="w-full rounded-md border bg-background px-3 py-2 text-sm" /><InputError :message="contentForm.errors.page_title" /></div>
                <div class="grid gap-4 sm:grid-cols-2">
                    <div v-for="field in [
                        { key: 'nav_home', label: 'Home menu label' },
                        { key: 'nav_about', label: 'About menu label' },
                        { key: 'nav_services', label: 'Services menu label' },
                        { key: 'nav_contact', label: 'Contact menu label' },
                    ]" :key="field.key" class="space-y-2">
                        <Label :for="field.key">{{ field.label }}</Label>
                        <input :id="field.key" v-model="contentForm[field.key]" required maxlength="100" class="w-full rounded-md border bg-background px-3 py-2 text-sm" />
                        <InputError :message="contentForm.errors[field.key]" />
                    </div>
                </div>
                <div class="space-y-2">
                    <Label for="nav_doctor">Doctor menu label</Label>
                    <input id="nav_doctor" v-model="contentForm.nav_doctor" required maxlength="100" class="w-full rounded-md border bg-background px-3 py-2 text-sm" />
                    <InputError :message="contentForm.errors.nav_doctor" />
                </div>
                <div class="space-y-2">
                    <Label for="logo">Clinic logo</Label>
                    <img v-if="props.logoUrl" :src="props.logoUrl" alt="Current clinic logo" class="max-h-20 max-w-56 rounded border bg-muted/30 p-2 object-contain" />
                    <input id="logo" type="file" accept="image/png,image/jpeg,image/webp" class="block w-full text-sm" @change="contentForm.logo = ($event.target as HTMLInputElement).files?.[0] ?? null" />
                    <p class="text-xs text-muted-foreground">PNG, JPG, or WebP. Maximum 2 MB. Leave empty to keep the current logo.</p>
                    <InputError :message="contentForm.errors.logo" />
                </div>
            </section>

            <section class="space-y-5 rounded-xl border p-5">
                <div><h2 class="text-lg font-semibold">Hero section</h2><p class="text-sm text-muted-foreground">The first content visitors see below the menu.</p></div>
                <div class="grid gap-4 sm:grid-cols-2">
                    <div v-for="field in [
                        { key: 'hero_eyebrow', label: 'Eyebrow' },
                        { key: 'hero_title', label: 'Headline' },
                        { key: 'hero_button_label', label: 'Button label' },
                        { key: 'hero_button_url', label: 'Button link' },
                    ]" :key="field.key" class="space-y-2">
                        <Label :for="field.key">{{ field.label }}</Label>
                        <input :id="field.key" v-model="contentForm[field.key]" required maxlength="2048" class="w-full rounded-md border bg-background px-3 py-2 text-sm" />
                        <InputError :message="contentForm.errors[field.key]" />
                    </div>
                </div>
                <div class="space-y-2"><Label for="hero_description">Description</Label><textarea id="hero_description" v-model="contentForm.hero_description" required rows="3" maxlength="2000" class="w-full rounded-md border bg-background px-3 py-2 text-sm" /><InputError :message="contentForm.errors.hero_description" /></div>
                <div class="space-y-2">
                    <Label for="hero_image">Hero picture</Label>
                    <img v-if="props.heroImageUrl" :src="props.heroImageUrl" alt="Current hero picture" class="max-h-48 max-w-full rounded-lg object-cover" />
                    <input id="hero_image" type="file" accept="image/png,image/jpeg,image/webp" class="block w-full text-sm" @change="contentForm.hero_image = ($event.target as HTMLInputElement).files?.[0] ?? null" />
                    <p class="text-xs text-muted-foreground">PNG, JPG, or WebP. Maximum 5 MB. Leave empty to keep the current picture.</p>
                    <InputError :message="contentForm.errors.hero_image" />
                </div>
            </section>

            <section class="space-y-5 rounded-xl border p-5">
                <div><h2 class="text-lg font-semibold">Services section</h2><p class="text-sm text-muted-foreground">Edit the heading above the service tabs.</p></div>
                <div class="grid gap-4 sm:grid-cols-2">
                    <div class="space-y-2"><Label for="services_title">Heading</Label><input id="services_title" v-model="contentForm.services_title" required class="w-full rounded-md border bg-background px-3 py-2 text-sm" /><InputError :message="contentForm.errors.services_title" /></div>
                    <div class="space-y-2"><Label for="services_description">Description</Label><textarea id="services_description" v-model="contentForm.services_description" required rows="2" class="w-full rounded-md border bg-background px-3 py-2 text-sm" /><InputError :message="contentForm.errors.services_description" /></div>
                </div>
            </section>

            <section class="space-y-5 rounded-xl border p-5">
                <div><h2 class="text-lg font-semibold">Contact us section</h2><p class="text-sm text-muted-foreground">Add the information visitors can use to reach the clinic.</p></div>
                <div class="grid gap-4 sm:grid-cols-2">
                    <div v-for="field in [
                        { key: 'contact_title', label: 'Heading', required: true },
                        { key: 'contact_email', label: 'Email', required: false },
                        { key: 'contact_phone', label: 'Phone', required: false },
                        { key: 'contact_whatsapp', label: 'WhatsApp number', required: false },
                        { key: 'contact_address', label: 'Address', required: false },
                    ]" :key="field.key" class="space-y-2">
                        <Label :for="field.key">{{ field.label }}</Label>
                        <input :id="field.key" v-model="contentForm[field.key]" :required="field.required" maxlength="2000" class="w-full rounded-md border bg-background px-3 py-2 text-sm" />
                        <InputError :message="contentForm.errors[field.key]" />
                    </div>
                    <div class="space-y-2 sm:col-span-2"><Label for="contact_description">Description</Label><textarea id="contact_description" v-model="contentForm.contact_description" required rows="2" class="w-full rounded-md border bg-background px-3 py-2 text-sm" /><InputError :message="contentForm.errors.contact_description" /></div>
                </div>
            </section>

            <section class="space-y-5 rounded-xl border p-5">
                <div><h2 class="text-lg font-semibold">Footer</h2><p class="text-sm text-muted-foreground">Manage the closing message and social links.</p></div>
                <div class="grid gap-4 sm:grid-cols-2">
                    <div class="space-y-2"><Label for="footer_brand">Clinic name</Label><input id="footer_brand" v-model="contentForm.footer_brand" required class="w-full rounded-md border bg-background px-3 py-2 text-sm" /><InputError :message="contentForm.errors.footer_brand" /></div>
                    <div class="space-y-2"><Label for="footer_message">Footer message</Label><input id="footer_message" v-model="contentForm.footer_message" required class="w-full rounded-md border bg-background px-3 py-2 text-sm" /><InputError :message="contentForm.errors.footer_message" /></div>
                    <div class="space-y-2"><Label for="footer_copyright">Copyright line</Label><input id="footer_copyright" v-model="contentForm.footer_copyright" required class="w-full rounded-md border bg-background px-3 py-2 text-sm" /><InputError :message="contentForm.errors.footer_copyright" /></div>
                    <div class="space-y-2"><Label for="footer_instagram_url">Instagram URL</Label><input id="footer_instagram_url" v-model="contentForm.footer_instagram_url" type="url" class="w-full rounded-md border bg-background px-3 py-2 text-sm" /><InputError :message="contentForm.errors.footer_instagram_url" /></div>
                    <div class="space-y-2"><Label for="footer_facebook_url">Facebook URL</Label><input id="footer_facebook_url" v-model="contentForm.footer_facebook_url" type="url" class="w-full rounded-md border bg-background px-3 py-2 text-sm" /><InputError :message="contentForm.errors.footer_facebook_url" /></div>
                </div>
            </section>

            <Button :disabled="contentForm.processing">Save homepage content</Button>
        </form>

        <section class="space-y-5 rounded-xl border p-5">
            <div class="flex flex-wrap items-start justify-between gap-3">
                <div><h2 class="text-lg font-semibold">Services</h2><p class="text-sm text-muted-foreground">Each published service appears as its own tab on the homepage.</p></div>
                <Button type="button" variant="outline" @click="startNewService">Add service</Button>
            </div>

            <div v-if="props.services.length" class="divide-y rounded-lg border">
                <div v-for="service in props.services" :key="service.id" class="flex flex-wrap items-center gap-4 p-3">
                    <img :src="service.image_url" :alt="service.name" class="size-16 rounded-md object-cover" />
                    <div class="min-w-0 flex-1"><p class="font-medium">{{ service.name }}</p><p class="text-sm text-muted-foreground">{{ service.is_published ? 'Published' : 'Draft' }} · Order {{ service.sort_order }}</p></div>
                    <Button type="button" variant="outline" @click="editService(service)">Edit</Button>
                    <Button type="button" variant="destructive" @click="deleteService(service)">Delete</Button>
                </div>
            </div>
            <p v-else class="rounded-lg border border-dashed p-5 text-sm text-muted-foreground">No services yet. Add a service with a name and picture to create the first tab.</p>

            <form class="space-y-4 rounded-lg bg-muted/30 p-4" @submit.prevent="saveService">
                <h3 class="font-medium">{{ serviceForm.id ? 'Edit service' : 'New service' }}</h3>
                <div class="grid gap-4 sm:grid-cols-2">
                    <div class="space-y-2"><Label for="service_name">Name</Label><input id="service_name" v-model="serviceForm.name" required maxlength="255" class="w-full rounded-md border bg-background px-3 py-2 text-sm" /><InputError :message="serviceForm.errors.name" /></div>
                    <div class="space-y-2"><Label for="service_order">Tab order</Label><input id="service_order" v-model.number="serviceForm.sort_order" type="number" min="0" max="10000" required class="w-full rounded-md border bg-background px-3 py-2 text-sm" /><InputError :message="serviceForm.errors.sort_order" /></div>
                    <div class="space-y-2 sm:col-span-2"><Label for="service_description">Description</Label><textarea id="service_description" v-model="serviceForm.description" rows="3" maxlength="2000" class="w-full rounded-md border bg-background px-3 py-2 text-sm" /><InputError :message="serviceForm.errors.description" /></div>
                    <div class="space-y-2 sm:col-span-2"><Label for="service_image">Picture</Label><input id="service_image" type="file" accept="image/png,image/jpeg,image/webp" :required="!serviceForm.id" class="block w-full text-sm" @change="serviceForm.image = ($event.target as HTMLInputElement).files?.[0] ?? null" /><p class="text-xs text-muted-foreground">PNG, JPG, or WebP. Maximum 5 MB. On edit, leave empty to keep the current picture.</p><InputError :message="serviceForm.errors.image" /></div>
                </div>
                <label class="flex items-center gap-2 text-sm"><input v-model="serviceForm.is_published" type="checkbox" class="rounded border" /> Publish on homepage</label>
                <div class="flex flex-wrap gap-2"><Button :disabled="serviceForm.processing">{{ serviceForm.id ? 'Save service' : 'Add service' }}</Button><Button v-if="selectedService" type="button" variant="outline" @click="startNewService">Cancel edit</Button></div>
            </form>
        </section>
    </div>
</template>
