import http from '@/api/http';

export interface PlanCategory {
    id: number;
    name: string;
    slug: string;
    description: string | null;
    icon: string | null;
}

export interface PlanResources {
    cpu_limit: number;
    ram_limit_mb: number;
    storage_limit_mb: number;
    bandwidth_limit_mb: number;
    database_limit: number;
    backup_limit: number;
    server_limit: number;
    features: string[];
}

export interface ServicePlan {
    id: number;
    name: string;
    slug: string;
    description: string | null;
    category: PlanCategory | null;
    price_minor: number;
    formatted_price: string;
    currency: string;
    billing_cycle: 'one_time' | 'daily' | 'weekly' | 'monthly' | 'yearly';
    resources: PlanResources;
    available_gateways: string[];
}

export interface CustomerService {
    service_uuid: string;
    plan_name: string;
    category: PlanCategory | null;
    billing_cycle: string;
    status: 'active' | 'expired' | 'suspended' | 'cancelled';
    provisioning_status: string;
    provisioning_error?: string | null;
    server?: {
        uuid: string;
        uuid_short: string;
        name: string;
    } | null;
    resource_limits: PlanResources;
    activated_at: string;
    expires_at: string | null;
    purchase: {
        purchase_uuid: string;
        payment_method: string;
        price_minor: number;
        currency: string;
    } | null;
}

export const getPlans = async (params?: { category?: string; q?: string }): Promise<{
    categories: PlanCategory[];
    plans: ServicePlan[];
}> => {
    const { data } = await http.get('/api/client/plans', { params });
    return data;
};

export const purchasePlanDirect = async (
    slug: string,
    gateway: string,
    idempotencyKey?: string
): Promise<{
    message: string;
    deduplicated: boolean;
    service: CustomerService;
}> => {
    const { data } = await http.post(`/api/client/plans/${encodeURIComponent(slug)}/purchase`, {
        gateway,
        idempotency_key: idempotencyKey,
    });
    return data;
};

export const createGatewayCheckout = async (
    slug: string,
    gateway: 'razorpay' | 'cashfree'
): Promise<{
    gateway: string;
    order_id: string | null;
    payment_session_id?: string | null;
    amount_minor: number;
    currency: string;
}> => {
    const { data } = await http.post(`/api/client/plans/${encodeURIComponent(slug)}/checkout`, { gateway });
    return data;
};

export const getMyPlans = async (): Promise<CustomerService[]> => {
    const { data } = await http.get('/api/client/my-plans');
    return data.services || [];
};
