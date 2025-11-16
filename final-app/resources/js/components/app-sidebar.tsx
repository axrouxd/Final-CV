import { NavFooter } from '@/components/nav-footer';
import { NavMain } from '@/components/nav-main';
import { NavUser } from '@/components/nav-user';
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
import { type NavItem } from '@/types';
import { Link, usePage } from '@inertiajs/react';
import { BookOpen, Folder, LayoutGrid, FileText, Users, Briefcase, ClipboardList } from 'lucide-react';
import AppLogo from './app-logo';

export function AppSidebar() {
    const { auth } = usePage().props as { auth: { user: { role: string } } };
    const userRole = auth?.user?.role;

    // Items base para todos los usuarios
    const baseNavItems: NavItem[] = [
        {
            title: 'Dashboard',
            href: dashboard(),
            icon: LayoutGrid,
        },
    ];

    // Items según rol
    const roleNavItems: NavItem[] = [];

    if (userRole === 'ciudadano') {
        // Ciudadanos ven: Dashboard, Currículums, Documentos, Solicitudes
        roleNavItems.push(
            {
                title: 'Currículums',
                href: '/resumes',
                icon: Users,
            },
            {
                title: 'Documentos',
                href: '/documents',
                icon: FileText,
            },
            {
                title: 'Solicitudes',
                href: '/applications',
                icon: ClipboardList,
            }
        );
    } else if (userRole === 'reclutador') {
        // Reclutadores ven: Dashboard, Ofertas, Currículums, Documentos
        roleNavItems.push(
            {
                title: 'Ofertas de Trabajo',
                href: '/job-postings',
                icon: Briefcase,
            },
            {
                title: 'Currículums',
                href: '/resumes',
                icon: Users,
            },
            {
                title: 'Documentos',
                href: '/documents',
                icon: FileText,
            }
        );
    } else if (userRole === 'admin' || userRole === 'operador') {
        // Admin/Operador ven todo
        roleNavItems.push(
            {
                title: 'Ofertas de Trabajo',
                href: '/job-postings',
                icon: Briefcase,
            },
            {
                title: 'Currículums',
                href: '/resumes',
                icon: Users,
            },
            {
                title: 'Documentos',
                href: '/documents',
                icon: FileText,
            }
        );
    }

    const mainNavItems = [...baseNavItems, ...roleNavItems];

    const footerNavItems: NavItem[] = [
        {
            title: 'Repository',
            href: 'https://github.com/laravel/react-starter-kit',
            icon: Folder,
        },
        {
            title: 'Documentation',
            href: 'https://laravel.com/docs/starter-kits#react',
            icon: BookOpen,
        },
    ];

    return (
        <Sidebar collapsible="icon" variant="inset">
            <SidebarHeader>
                <SidebarMenu>
                    <SidebarMenuItem>
                        <SidebarMenuButton size="lg" asChild>
                            <Link href={dashboard()} prefetch>
                                <AppLogo />
                            </Link>
                        </SidebarMenuButton>
                    </SidebarMenuItem>
                </SidebarMenu>
            </SidebarHeader>

            <SidebarContent>
                <NavMain items={mainNavItems} />
            </SidebarContent>

            <SidebarFooter>
                <NavFooter items={footerNavItems} className="mt-auto" />
                <NavUser />
            </SidebarFooter>
        </Sidebar>
    );
}
