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

export interface ActiveGateway {
    key: 'razorpay' | 'cashfree';
    name: string;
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
    available_gateways?: string[];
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

export const getPlans = async (params?: {
    category?: string;
    q?: string;
}): Promise<{
    categories: PlanCategory[];
    plans: ServicePlan[];
    active_gateway: ActiveGateway | null;
}> => {
    const { data } = await http.get('/api/client/plans', { params });
    return {
        categories: data?.categories || [],
        plans: data?.plans || [],
        active_gateway: data?.active_gateway || null,
    };
};

export const purchasePlanDirect = async (
    slug: string,
    payload: {
        gateway: string;
        idempotency_key?: string;
        razorpay_order_id?: string;
        razorpay_payment_id?: string;
        razorpay_signature?: string;
        cashfree_order_id?: string;
    }
): Promise<{
    message: string;
    deduplicated: boolean;
    service: CustomerService;
}> => {
    const { data } = await http.post(`/api/client/plans/${encodeURIComponent(slug)}/purchase`, payload);
    return data;
};

export const createGatewayCheckout = async (
    slug: string,
    gateway?: 'razorpay' | 'cashfree'
): Promise<{
    gateway: string;
    key_id?: string | null;
    order_id: string | null;
    payment_session_id?: string | null;
    amount_minor: number;
    currency: string;
    plan_name?: string;
}> => {
    const { data } = await http.post(`/api/client/plans/${encodeURIComponent(slug)}/checkout`, { gateway });
    return data;
};

export const getMyPlans = async (): Promise<CustomerService[]> => {
    const { data } = await http.get('/api/client/my-plans');
    return data?.services || [];
};
