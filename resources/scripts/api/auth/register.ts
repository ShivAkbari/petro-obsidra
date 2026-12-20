import http from '@/api/http';

export interface RegisterPayload {
    email: string;
    username: string;
    name_first: string;
    name_last: string;
    password: string;
    password_confirmation: string;
    recaptchaData?: string;
}

export interface RegisterResponse {
    complete: boolean;
    intended: string;
}

export default (payload: RegisterPayload): Promise<RegisterResponse> => {
    return new Promise((resolve, reject) => {
        http.get('/sanctum/csrf-cookie')
            .then(() =>
                http.post('/auth/register', {
                    ...payload,
                    'g-recaptcha-response': payload.recaptchaData,
                })
            )
            .then((response) => resolve(response.data.data))
            .catch(reject);
    });
};
