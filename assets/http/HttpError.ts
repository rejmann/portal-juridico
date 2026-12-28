type ErrorResponse = {
    message: string
    error: string
    status: number
}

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
        try {
            const corpo: Partial<ErrorResponse> | null = await response.json();

            return new HttpError(response.status, corpo ?? {});
        } catch {
            return new HttpError(response.status);
        }
    }
}
