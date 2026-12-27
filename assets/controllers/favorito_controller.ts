import { ActionEvent, Controller } from '@hotwired/stimulus';
import type { Processo } from '../types/Processo';

type AlternarEvent = ActionEvent & {
    params: { id: number };
};

export default class extends Controller<HTMLElement> {
    static targets = ['botao', 'lista', 'vazio'];

    declare readonly botaoTargets: HTMLElement[];
    declare readonly listaTarget: HTMLElement;
    declare readonly vazioTarget: HTMLElement;
    declare readonly hasVazioTarget: boolean;

    private enviando = false;

    async alternar({ params: { id } }: AlternarEvent): Promise<void> {
        if (this.enviando) {
            return;
        }

        this.enviando = true;

        try {
            const { favorito } = await this.atualizarFavorito(id);

            this.element
                .querySelectorAll<HTMLElement>(`[data-favorito-id-param="${id}"]`)
                .forEach((botao) => (botao.dataset.favorito = String(favorito)));

            if (this.hasVazioTarget) {
                this.atualizarLista();
            }
        } finally {
            this.enviando = false;
        }
    }

    private atualizarLista(): void {
        for (const botao of this.botaoTargets) {
            const item = botao.closest<HTMLElement>('tr, li');

            if (item) {
                item.hidden = botao.dataset.favorito !== 'true';
            }
        }

        const vazia = this.botaoTargets.every((botao) => botao.dataset.favorito !== 'true');

        this.listaTarget.hidden = vazia;
        this.vazioTarget.hidden = !vazia;
    }

    private async atualizarFavorito(id: number): Promise<Processo> {
        const resposta = await fetch(`/api/v1/processos/${id}/favoritos`, { method: 'PUT' });

        if (!resposta.ok) {
            throw new Error(`Não foi possível atualizar o favorito (${resposta.status})`);
        }

        return resposta.json();
    }
}
