const TIME_ZONE = 'America/Sao_Paulo';

export function formatDate(data: string): string {
    return new Intl.DateTimeFormat('pt-BR', {
        dateStyle: 'short',
        timeZone: TIME_ZONE,
    })
        .format(new Date(data));
}

export function formatDateTime(data: string): string {
    return new Intl.DateTimeFormat('pt-BR', {
        dateStyle: 'short',
        timeStyle: 'short',
        timeZone: TIME_ZONE,
    })
        .format(new Date(data)).replace(',', '');
}
