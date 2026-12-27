import { ActionEvent, Controller } from '@hotwired/stimulus';
import type { Processo, ProcessoNumero } from '../types/Processo';
import { formatTotal } from '../utils/formatTotal.ts';
import { httpRequest } from '../utils/httpRequest.ts';

type AlternarEvent = ActionEvent & {
    params: ProcessoNumero;
};

export default class extends Controller<HTMLElement> {
    static targets = ['botao', 'lista', 'vazio', 'total'];

    declare readonly botaoTargets: HTMLElement[];
    declare readonly listaTarget: HTMLElement;
    declare readonly vazioTarget: HTMLElement;
    declare readonly hasVazioTarget: boolean;
    declare readonly totalTargets: HTMLElement[];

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

        const favoritos = this.listaTarget.querySelectorAll('tbody [data-favorito="true"]').length;
        const vazia = favoritos === 0;

        this.atualizarTotal(favoritos);

        this.listaTarget.hidden = vazia;
        this.vazioTarget.hidden = !vazia;
    }

    private atualizarTotal(total: number): void {
        const texto = total === 1 ? '1 processo' : `${formatTotal(total)} processos`;

        this.totalTargets.forEach((elemento) => (elemento.textContent = texto));
    }
}
