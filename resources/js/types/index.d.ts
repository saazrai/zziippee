import type { LucideIcon } from 'lucide-vue-next';
import type { Config } from 'ziggy-js';

export interface Auth {
    user: User;
    roles: string[];
}

export interface BreadcrumbItem {
    title: string;
    href: string;
}

export interface NavItem {
    title: string;
    href: string;
    icon?: LucideIcon | string;
    description?: string;
    isActive?: boolean;
}

export type AppPageProps<T extends Record<string, unknown> = Record<string, unknown>> = T & {
    name: string;
    quote: { message: string; author: string };
    auth: Auth;
    ziggy: Config & { location: string };
    sidebarOpen: boolean;
};

export interface User {
    id: number;
    name: string;
    email: string;
    country_code?: string | null;
    avatar?: string;
    email_verified_at: string | null;
    created_at: string;
    updated_at: string;
}

export type BreadcrumbItemType = BreadcrumbItem;

export interface Enrollment {
    id: number;
    user_id: number;
    course_id: number;
    product_id: number | null;
    enrolled_at: string;
    status: 'active' | 'inactive';
    pivot?: {
        enrolled_at?: string;
        status?: 'active' | 'inactive';
     };
}

export interface Vendor {
    id: number;
    name: string;
    code: string;
}

export interface Domain {
    id: number;
    course_id: number;
    name: string;
    description?: string;
    number: number;
    topics?: Topic[];
}

export interface Topic {
    id: number;
    domain_id: number;
    name: string;
    description?: string;
    is_active: boolean;
}

export interface Course {
    id: number;
    vendor_id: number;
    name: string;
    slug: string;
    code?: string;
    description?: string;
    logo_path?: string | null;
    course_level_id: number;
    exam_duration_minutes?: number | null;
    passing_score?: number | null;
    total_questions?: number | null;
    is_active: boolean;
    vendor?: Vendor;
    domains?: Domain[];
    is_enrolled?: boolean;
}
