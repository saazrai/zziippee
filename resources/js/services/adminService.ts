import axios from 'axios';
import { route } from 'ziggy-js';

export interface AdminStats {
    totalUsers: number;
    activeUsers: number;
    totalOrders: number;
    totalRevenue: number;
    recentOrders: Order[];
}

export interface OrderItem {
    id: string;
    product_id: string;
    quantity: number;
    subtotal: number;
}

export interface Order {
    id: string;
    order_number: string;
    user_name: string;
    total: number;
    total_amount: number;
    status: string;
    created_at: string;
    items: OrderItem[];
}

const getRouteOrFallback = (routeName: string, fallbackUrl: string, params: Record<string, unknown> = {}) => {
    try {
        return route(routeName, params);
    } catch {
        return fallbackUrl;
    }
};

// Admin dashboard stats
export const getAdminStats = async (): Promise<AdminStats> => {
    const endpoint = getRouteOrFallback('admin.api.admin.stats', '/admin/stats');
    const { data } = await axios.get<{ stats: AdminStats }>(endpoint);
    return data.stats;
};

// Recent orders
export const getRecentOrders = async (limit: number = 10): Promise<Order[]> => {
    const endpoint = getRouteOrFallback('admin.api.admin.orders.recent', '/admin/orders/recent', { limit });
    const { data } = await axios.get<{ orders: Order[] }>(endpoint);
    return data.orders;
};

// User management
export interface User {
    id: string;
    name: string;
    email: string;
    roles: string[];
    created_at: string;
    last_login_at: string | null;
}

export const getUsers = async (): Promise<User[]> => {
    const { data } = await axios.get<{ users: User[] }>(route('admin.users.index'));
    return data.users;
};

export const getUser = async (userId: string): Promise<User> => {
    const { data } = await axios.get<{ user: User }>(route('admin.users.show', { user: userId }));
    return data.user;
};

// Audit logs
export interface AuditLog {
    id: string;
    user_id: string | null;
    user_name: string | null;
    action: string;
    description: string;
    ip_address: string;
    user_agent: string;
    created_at: string;
}

export const getAuditLogs = async (params?: {
    page?: number;
    per_page?: number;
    action?: string;
}): Promise<{ audits: AuditLog[]; links: unknown; meta: { total: number } }> => {
    const { data } = await axios.get<{ audits: AuditLog[]; links: unknown; meta: { total: number } }>(
        route('admin.audits.index', params)
    );
    return data;
};

export const getAuditLog = async (auditId: string): Promise<AuditLog> => {
    const { data } = await axios.get<{ audit: AuditLog }>(route('admin.audits.show', { audit: auditId }));
    return data.audit;
};

// Product management
export interface Product {
    id: string;
    name: string;
    code: string;
    price: number;
    is_active: boolean;
}

export const getProducts = async (): Promise<Product[]> => {
    const { data } = await axios.get<{ products: Product[] }>(route('admin.products.index'));
    return data.products;
};

export const getProduct = async (productId: string): Promise<Product> => {
    const { data } = await axios.get<{ product: Product }>(route('admin.products.show', { product: productId }));
    return data.product;
};
