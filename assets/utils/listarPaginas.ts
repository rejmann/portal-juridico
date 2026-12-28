export const RETICENCIAS = '…';

export function listarPaginas(atual: number, total: number): (number | typeof RETICENCIAS)[] {
    const paginas = [...new Set([1, atual - 1, atual, atual + 1, total])].filter(
        (pagina) => pagina >= 1 && pagina <= total,
    );

    return paginas.flatMap((pagina, indice) => {
        const intervalo = pagina - (paginas[indice - 1] ?? 0);

        if (intervalo === 2) {
            return [pagina - 1, pagina];
        }

        return intervalo > 2 ? [RETICENCIAS, pagina] : [pagina];
    });
}
