export function criarBadge(modelos: HTMLTemplateElement[], situacao: string): Node {
    const modelo = modelos.find(({ dataset }) => dataset.situacao === situacao);

    return modelo?.content.cloneNode(true) ?? document.createTextNode(situacao);
}
