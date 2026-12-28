import { HttpError } from './HttpError.ts';

const BASE_URL = '/api';

type Response<T> = {
    data: T;
};

export async function httpRequest<T>(url: string, options: RequestInit = {}): Promise<Response<T>> {
    const response = await fetch(`${BASE_URL}${url}`, {
        ...options,
        headers: { Accept: 'application/json', ...options.headers },
    });

    if (!response.ok) {
        throw await HttpError.fromResponse(response);
    }

    return { data: await response.json() };
}
