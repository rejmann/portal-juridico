import { ActionEvent, Controller } from '@hotwired/stimulus';
import type { Processo, ProcessoNumero } from '../types/Processo';
import { httpRequest } from '../utils/httpRequest.ts';

type AlternarEvent = ActionEvent & {
    params: ProcessoNumero;
};

export default class extends Controller<HTMLElement> {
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
                .forEach((botao) => {
                    const favorito = String(data.favorito)
                    botao.dataset.favorito = favorito;
                    botao.setAttribute('aria-pressed', favorito);
                });

            this.dispatch('alterado');
        } catch (erro) {
            this.dispatch('falhou', { detail: { erro } });
        } finally {
            this.enviando = false;
        }
    }
}
