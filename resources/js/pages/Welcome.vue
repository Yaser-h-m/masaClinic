<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { computed, ref, watch } from 'vue';
import { dashboard, login } from '@/routes';

type Service = { id: number; name: string; description: string | null; imageUrl: string };

const props = defineProps<{
    auth: { user: { name: string } | null; permissions: string[] };
    content: Record<string, string>;
    logoUrl: string | null;
    heroImageUrl: string | null;
    services: Service[];
}>();

const activeServiceId = ref<number | null>(props.services[0]?.id ?? null);
watch(() => props.services, (services) => {
    if (!services.some((service) => service.id === activeServiceId.value)) {
        activeServiceId.value = services[0]?.id ?? null;
    }
});

const activeService = computed(() => props.services.find((service) => service.id === activeServiceId.value) ?? null);
const canOpenDashboard = computed(() => props.auth.permissions.includes('clinic.dashboard.view'));
const whatsappUrl = computed(() => {
    const number = props.content.contact_whatsapp?.replace(/\D/g, '') ?? '';
    return number ? `https://wa.me/${number}` : null;
});
const copyright = computed(() => (props.content.footer_copyright || '© {year} Masa Clinic. All rights reserved.')
    .replace('{year}', String(new Date().getFullYear())));
</script>

<template>

    <Head :title="content.footer_brand || 'Masa Clinic'" />
    <main class="min-h-screen bg-[#faf4ea] text-[#3a2e24]">
        <header id="home" class="sticky top-0 z-20 border-b border-[#eadfcb] bg-[#faf4ea]/95 backdrop-blur">
            <div class="mx-auto flex max-w-7xl flex-wrap items-center justify-between gap-4 px-6 py-4 lg:px-10">
                <a href="#home" class="flex min-w-32 items-center gap-3" aria-label="Homepage">
                    <img v-if="logoUrl" :src="logoUrl" :alt="content.footer_brand || 'MASA DermaClinic'"
                        class="h-12 max-w-48 object-contain" />
                    <span v-else class="text-lg font-bold tracking-[.12em]">MASA <span
                            class="font-normal text-[#b49254]">DERMACLINIC</span></span>
                </a>

                <nav aria-label="Main menu"
                    class="order-3 flex w-full items-center justify-center gap-6 text-sm font-medium text-[#6b5a48] sm:order-2 sm:w-auto sm:gap-7">
                    <a href="#home" class="transition hover:text-[#3a2e24]">{{ content.nav_home || 'الرئيسية' }}</a>
                    <a href="#about" class="transition hover:text-[#3a2e24]">{{ content.nav_about || 'عن العيادة' }}</a>
                    <a href="#doctor" class="transition hover:text-[#3a2e24]">{{ content.nav_doctor || 'كلمة الطبيبة'
                        }}</a>
                    <a href="#services" class="transition hover:text-[#3a2e24]">{{ content.nav_services || 'الخدمات'
                        }}</a>
                    <a href="#contact" class="transition hover:text-[#3a2e24]">{{ content.nav_contact || 'تواصل معنا'
                        }}</a>
                </nav>

                <Link v-if="auth.user && canOpenDashboard" :href="dashboard()"
                    class="order-2 rounded-full bg-[#b49254] px-5 py-2.5 text-sm font-medium text-white transition hover:bg-[#9a7b40] sm:order-3">
                    Dashboard</Link>
                <Link v-else :href="login()"
                    class="order-2 rounded-full bg-[#b49254] px-5 py-2.5 text-sm font-medium text-white transition hover:bg-[#9a7b40] sm:order-3">
                    Staff sign in</Link>
            </div>
        </header>

        <section id="about"
            class="mx-auto grid max-w-7xl items-center gap-12 px-6 py-16 lg:grid-cols-2 lg:px-10 lg:py-24">
            <div class="max-w-2xl">
                <p
                    class="mb-5 inline-flex items-center gap-2 rounded-full border border-[#eadfcb] bg-white px-4 py-2 text-xs font-semibold tracking-[.16em] text-[#8a6d34]">
                    <span class="size-2 rounded-full bg-[#b49254]" />
                    {{ content.hero_eyebrow || 'عيادة ماسا للأمراض الجلدية والتجميل' }}
                </p>
                <h1
                    class="whitespace-pre-line font-serif text-5xl leading-[1.12] font-semibold tracking-tight sm:text-6xl lg:text-7xl">
                    {{ content.hero_title || 'بشرتك أمانة عندنا' }}</h1>
                <p class="mt-6 max-w-xl text-lg leading-8 text-[#6b5a48]">{{ content.hero_description || 'في عيادة ماسا،                    كل زيارة لقاء شخصي بينك وبين د.نعمة إبراهيم: نستمع إليك، نفهم حالتك، ونختار معًا ما يناسب بشرتك.'
                    }}</p>
                <div class="mt-8 flex flex-wrap items-center gap-4">
                    <a :href="content.hero_button_url || '#contact'"
                        class="inline-flex items-center gap-3 rounded-full bg-[#b49254] px-7 py-3.5 text-sm font-semibold text-white shadow-lg shadow-[#6b541f]/10 transition hover:bg-[#9a7b40]">
                        {{ content.hero_button_label || 'احجزي موعدك' }} <span aria-hidden="true">→</span>
                    </a>
                    <a v-if="whatsappUrl" :href="whatsappUrl" target="_blank" rel="noopener noreferrer"
                        class="inline-flex items-center gap-2 rounded-full border border-[#3a2e24] px-6 py-3.5 text-sm font-semibold text-[#3a2e24] transition hover:bg-white">
                        راسلينا واتساب
                    </a>
                </div>
            </div>

            <div class="relative mx-auto w-full max-w-xl">
                <div class="absolute -inset-4 rounded-[2.5rem] bg-[#efe4cf]" />
                <img v-if="heroImageUrl" :src="heroImageUrl" :alt="content.footer_brand || 'MASA DermaClinic'"
                    class="relative aspect-[5/4] w-full rounded-[2rem] object-cover shadow-2xl shadow-[#6b541f]/10" />
                <div v-else
                    class="relative space-y-3 overflow-hidden rounded-[2rem] border border-white/80 bg-white p-7 shadow-2xl shadow-[#6b541f]/10 sm:p-9">
                    <p class="text-sm font-medium text-[#a08c6a]">MASA DERMACLINIC</p>
                    <h2 class="font-serif text-2xl font-semibold">رعاية تشعرين بها.</h2>
                    <div class="flex items-center gap-4 rounded-2xl bg-[#f7f1e4] p-4"><span
                            class="grid size-11 place-items-center rounded-xl bg-[#eadfcb] text-lg">♡</span>
                        <div>
                            <p class="font-medium">اهتمام شخصي</p>
                            <p class="mt-1 text-sm text-[#9a8c74]">كل زيارة تدور حولك أنتِ</p>
                        </div>
                    </div>
                    <div class="flex items-center gap-4 rounded-2xl bg-[#f7f1e4] p-4"><span
                            class="grid size-11 place-items-center rounded-xl bg-[#f1e9d7] text-lg">✧</span>
                        <div>
                            <p class="font-medium">علاجات مدروسة</p>
                            <p class="mt-1 text-sm text-[#9a8c74]">نختار معًا ما يناسب بشرتك</p>
                        </div>
                    </div>
                    <div class="h-2 overflow-hidden rounded-full bg-[#f0e9da]">
                        <div class="h-full w-2/3 rounded-full bg-[#c9ae78]" />
                    </div>
                </div>
            </div>
        </section>

        <section id="doctor" class="mx-auto max-w-7xl px-6 pb-8 lg:px-10">
            <div class="rounded-[2rem] bg-[#f3e7d3] p-8 sm:p-12 lg:p-16">
                <p class="font-serif text-sm font-semibold tracking-[.16em] text-[#a0783c]">{{
                    content.doctor_message_title || 'كلمة د. نعمة' }}</p>
                <p class="mt-5 max-w-3xl text-lg leading-9 text-[#4a3b2c]">{{ content.doctor_message_body || 'عزيزتي، أؤمن أن الجمال يبدأ من بشرة صحية ومن شعورك بالراحة.في عيادتنا لن تخرجي قبل أن تفهمي بشرتك وخطة علاجك خطوة بخطوة.خذي وقتك واسأليني كل ما يدور في بالك، فالمتابعة الصادقة هي أجمل ما نقدمه لك.' }}
                </p>
                <p class="mt-8 font-serif text-xl font-semibold text-[#b49254]">{{ content.doctor_name || 'د. نعمة إبراهيم' }}</p>
                <p class="mt-1 text-sm text-[#8a765c]">{{ content.doctor_title || 'أخصائية الأمراض الجلدية والتجميل - ماجستير جامعة حلب' }}</p>
            </div>
        </section>

        <section id="services" class="scroll-mt-24 bg-white py-20">
            <div class="mx-auto max-w-7xl px-6 lg:px-10">
                <div class="mx-auto mb-10 max-w-2xl text-center">
                    <p class="text-xs font-semibold tracking-[.16em] text-[#a08c5a]">MASA DERMACLINIC</p>
                    <h2 class="mt-3 font-serif text-3xl font-semibold tracking-tight sm:text-4xl">{{
                        content.services_title || 'خدماتنا بلمسة شخصية' }}</h2>
                    <p class="mt-4 leading-7 text-[#7a6c55]">{{ content.services_description || 'كل خدمة عندنا تبدأ باستماعك، وتنتهي بخطة علاج تفهمينها وتثقين بها.' }}</p>
                </div>

                <div v-if="services.length" class="mx-auto max-w-5xl">
                    <div role="tablist" aria-label="Clinic services"
                        class="flex flex-wrap justify-center gap-2 border-b border-[#eadfcb]">
                        <button v-for="service in services" :id="`service-tab-${service.id}`" :key="service.id"
                            type="button" role="tab" :aria-selected="activeServiceId === service.id"
                            :aria-controls="`service-panel-${service.id}`"
                            class="rounded-t-xl px-5 py-3 text-sm font-medium transition"
                            :class="activeServiceId === service.id ? 'border-b-2 border-[#b49254] text-[#3a2e24]' : 'text-[#7a6c55] hover:text-[#3a2e24]'"
                            @click="activeServiceId = service.id">{{ service.name }}</button>
                    </div>
                    <article v-if="activeService" :id="`service-panel-${activeService.id}`" role="tabpanel"
                        :aria-labelledby="`service-tab-${activeService.id}`"
                        class="grid items-center gap-8 py-8 md:grid-cols-2">
                        <img :src="activeService.imageUrl" :alt="activeService.name"
                            class="aspect-[4/3] w-full rounded-3xl object-cover" />
                        <div class="max-w-lg">
                            <h3 class="font-serif text-2xl font-semibold">{{ activeService.name }}</h3>
                            <p v-if="activeService.description" class="mt-4 leading-7 text-[#7a6c55]">{{
                                activeService.description }}</p>
                            <a href="#contact"
                                class="mt-6 inline-flex items-center gap-2 text-sm font-semibold text-[#8a6d34] hover:text-[#3a2e24]">اسألينا
                                عن هذه الخدمة <span aria-hidden="true">→</span></a>
                        </div>
                    </article>
                </div>
                <p v-else
                    class="mx-auto max-w-xl rounded-2xl border border-dashed border-[#eadfcb] p-8 text-center text-sm text-[#7a6c55]">
                    قائمة خدماتنا ستُضاف هنا قريبًا. تواصلي معنا لمعرفة المزيد.</p>
            </div>
        </section>

        <section id="contact" class="scroll-mt-24 bg-[#f3ebda] py-20">
            <div class="mx-auto grid max-w-7xl gap-10 px-6 lg:grid-cols-2 lg:px-10">
                <div>
                    <p class="text-xs font-semibold tracking-[.16em] text-[#a08c5a]">{{ content.contact_eyebrow ||
                        'تواصل' }}</p>
                    <h2 class="mt-3 font-serif text-3xl font-semibold tracking-tight sm:text-4xl">{{
                        content.contact_title || 'احكيلنا عن بشرتك' }}</h2>
                    <p class="mt-4 max-w-xl leading-7 text-[#6b5a48]">{{ content.contact_description || 'رسالة واحدة تكفي، ونحن نرتّب لكِ الموعد ونجيب أسئلتك قبل الزيارة.' }}</p>
                </div>
                <div class="grid gap-3 sm:grid-cols-2">
                    <a v-if="content.contact_phone" :href="`tel:${content.contact_phone}`"
                        class="rounded-2xl border border-[#eadfcb] bg-white p-5"><span
                            class="text-xs tracking-wide text-[#a08c6a]">اتصل بنا</span>
                        <p class="mt-2 font-medium">{{ content.contact_phone }}</p>
                    </a>
                    <a v-if="content.contact_email" :href="`mailto:${content.contact_email}`"
                        class="rounded-2xl border border-[#eadfcb] bg-white p-5"><span
                            class="text-xs tracking-wide text-[#a08c6a]">البريد الإلكتروني</span>
                        <p class="mt-2 break-all font-medium">{{ content.contact_email }}</p>
                    </a>
                    <a v-if="whatsappUrl" :href="whatsappUrl" target="_blank" rel="noopener noreferrer"
                        class="rounded-2xl border border-[#eadfcb] bg-white p-5"><span
                            class="text-xs tracking-wide text-[#a08c6a]">واتساب</span>
                        <p class="mt-2 font-medium">أرسلي لنا رسالة</p>
                    </a>
                    <div v-if="content.contact_address"
                        class="rounded-2xl border border-[#eadfcb] bg-white p-5 sm:col-span-2"><span
                            class="text-xs tracking-wide text-[#a08c6a]">زورونا</span>
                        <p class="mt-2 whitespace-pre-line font-medium">{{ content.contact_address }}</p>
                    </div>
                    <p v-if="!content.contact_phone && !content.contact_email && !content.contact_address && !whatsappUrl"
                        class="rounded-2xl border border-dashed border-[#eadfcb] p-5 text-sm text-[#7a6c55] sm:col-span-2">
                        بيانات التواصل ستُضاف قريبًا.</p>
                </div>
            </div>
        </section>

        <footer class="bg-[#3a2e24] text-white">
            <div
                class="mx-auto flex max-w-7xl flex-col gap-6 px-6 py-8 sm:flex-row sm:items-center sm:justify-between lg:px-10">
                <div>
                    <p class="font-semibold">{{ content.footer_brand || 'MASA DermaClinic' }}</p>
                    <p class="mt-1 text-sm text-white/70">{{ content.footer_message || 'رعاية صادقة، في كل خطوة.' }}</p>
                </div>
                <div class="flex flex-wrap items-center gap-5 text-sm text-white/75">
                    <a v-if="content.footer_instagram_url" :href="content.footer_instagram_url" target="_blank"
                        rel="noopener noreferrer" class="hover:text-white">Instagram</a>
                    <a v-if="content.footer_facebook_url" :href="content.footer_facebook_url" target="_blank"
                        rel="noopener noreferrer" class="hover:text-white">Facebook</a>
                    <span>{{ copyright }}</span>
                </div>
            </div>
        </footer>
    </main>


</template>
