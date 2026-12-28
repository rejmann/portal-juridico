export function preencherCampos(elementos: Iterable<HTMLElement>, dados: object): void {
    const valores = new Map<string, unknown>(Object.entries(dados));

    for (const elemento of elementos) {
        elemento.textContent = String(valores.get(elemento.dataset.campo ?? '') ?? '');
    }
}
