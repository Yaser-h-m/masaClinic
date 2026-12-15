<script setup lang="ts">
import { Link, usePage } from '@inertiajs/vue3';
import { LayoutGrid, CalendarDays, UsersRound, Settings2, BriefcaseBusiness } from '@lucide/vue';
import AppLogo from '@/components/AppLogo.vue';
import NavFooter from '@/components/NavFooter.vue';
import NavMain from '@/components/NavMain.vue';
import NavUser from '@/components/NavUser.vue';
import {
    Sidebar,
    SidebarContent,
    SidebarFooter,
    SidebarHeader,
    SidebarMenu,
    SidebarMenuButton,
    SidebarMenuItem,
} from '@/components/ui/sidebar';
import { dashboard } from '@/routes';
import type { NavItem } from '@/types';

const page = usePage<{ auth: { permissions: string[] } }>();
const mainNavItems = ([
    {
        title: 'Dashboard',
        href: dashboard(),
        icon: LayoutGrid,
        permission: 'clinic.dashboard.view',
    },
    { title: 'Patients', href: '/patients', icon: UsersRound, permission: 'clinic.patients.view' },
    { title: 'Appointments', href: '/appointments', icon: CalendarDays, permission: 'clinic.appointments.view' },
    { title: 'Services', href: '/dashboard/services', icon: BriefcaseBusiness, permission: 'clinic.settings.manage' },
    { title: 'Users', href: '/dashboard/users', icon: UsersRound, permission: 'clinic.users.manage' },
    { title: 'Website content', href: '/dashboard/website', icon: Settings2, permission: 'clinic.settings.manage' },
] satisfies (NavItem & { permission?: string })[]).filter(
    (item) => !item.permission || page.props.auth.permissions.includes(item.permission),
);

const footerNavItems: NavItem[] = [
    // {
    //     title: 'Repository',
    //     href: 'https://github.com/laravel/vue-starter-kit',
    //     icon: FolderGit2,
    // },
    // {
    //     title: 'Documentation',
    //     href: 'https://laravel.com/docs/starter-kits#vue',
    //     icon: BookOpen,
    // },
];
</script>

<template>
    <Sidebar collapsible="icon" variant="inset">
        <SidebarHeader>
            <SidebarMenu>
                <SidebarMenuItem>
                    <SidebarMenuButton size="lg" as-child>
                        <Link :href="dashboard()">
                            <AppLogo />
                        </Link>
                    </SidebarMenuButton>
                </SidebarMenuItem>
            </SidebarMenu>
        </SidebarHeader>

        <SidebarContent>
            <NavMain :items="mainNavItems" />
        </SidebarContent>

        <SidebarFooter>
            <NavFooter :items="footerNavItems" />
            <NavUser />
        </SidebarFooter>
    </Sidebar>
    <slot />
</template>
