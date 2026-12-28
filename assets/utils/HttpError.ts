import type { ErrorResponse } from '../types/ErrorResponse';

const MENSAGEM_PADRAO = 'Ocorreu um erro inesperado. Tente novamente.';

export class HttpError extends Error {
    readonly status: number;
    readonly error: string | null;

    constructor(status: number, { message, error }: Partial<ErrorResponse> = {}) {
        super(message || MENSAGEM_PADRAO);

        this.name = 'HttpError';
        this.status = status;
        this.error = error ?? null;
    }

    static async fromResponse(response: Response): Promise<HttpError> {
        const corpo: Partial<ErrorResponse> | null = await response.json().catch(() => null);

        return new HttpError(response.status, corpo ?? {});
    }
}
