type Props = {
    botao: HTMLElement;
    numero: string;
    favorito: boolean;
};

export function marcarFavorito({ botao, numero, favorito }: Props): void {
    const marcado = String(favorito);

    botao.dataset.favorito = marcado;
    botao.dataset.favoritoNumeroParam = numero;
    botao.setAttribute('aria-pressed', marcado);
}
