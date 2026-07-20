import axios from 'axios';
import { route } from 'ziggy-js';

export interface Order {
    id: string;
    order_number: string;
    status: string;
    total: number;
    created_at: string;
    items: OrderItem[];
    payment?: Payment;
}

export interface OrderItem {
    id: string;
    product_id: string;
    quantity: number;
    price: number;
    product?: Product;
}

export interface Payment {
    id: string;
    amount: number;
    status: string;
    gateway: string;
    paid_at: string;
}

export interface Product {
    id: string;
    name: string;
    code: string;
    price: number;
}

export const getOrders = async (): Promise<Order[]> => {
    const { data } = await axios.get<{ orders: Order[] }>(route('api.orders.index'));
    return data.orders;
};

export const getOrder = async (orderNumber: string): Promise<Order> => {
    const { data } = await axios.get<{ order: Order }>(route('api.orders.show', { order: orderNumber }));
    return data.order;
};

export const createOrder = async (payload: { course_id: string; plan: string; payment_method: string }): Promise<Order> => {
    const { data } = await axios.post<{ order: Order }>(route('api.orders.store'), payload);
    return data.order;
};

export const getPaymentGateways = async (): Promise<{ gateways: string[] }> => {
    const { data } = await axios.get<{ gateways: string[] }>(route('api.payment.gateways'));
    return data;
};

export const verifyPayment = async (payload: {
    order_id: string;
    payment_data: Record<string, unknown>;
}): Promise<{ success: boolean; message: string }> => {
    const { data } = await axios.post<{ success: boolean; message: string }>(route('api.payment.verify'), payload);
    return data;
};
