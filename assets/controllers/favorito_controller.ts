import { ActionEvent, Controller } from '@hotwired/stimulus';
import type { Processo, ProcessoNumero } from '../types/Processo';
import { httpRequest } from '../utils/httpRequest.ts';

type AlternarEvent = ActionEvent & {
    params: ProcessoNumero;
};

export default class extends Controller<HTMLElement> {
    static targets = ['botao', 'lista', 'vazio'];

    declare readonly botaoTargets: HTMLElement[];
    declare readonly listaTarget: HTMLElement;
    declare readonly vazioTarget: HTMLElement;
    declare readonly hasVazioTarget: boolean;

    private enviando = false;

    async alternar({ params: { numero } }: AlternarEvent): Promise<void> {
        if (this.enviando) {
            return;
        }

        this.enviando = true;

        try {
            const { data } = await httpRequest<Processo>(
                `/v1/processos/${encodeURIComponent(numero)}/favoritos`,
                { method: 'PUT' },
            );

            this.element
                .querySelectorAll<HTMLElement>(`[data-favorito-numero-param="${numero}"]`)
                .forEach((botao) => (botao.dataset.favorito = String(data.favorito)));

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
}
