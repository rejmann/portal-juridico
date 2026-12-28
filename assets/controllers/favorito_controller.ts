import { ActionEvent, Controller } from '@hotwired/stimulus';
import type { Processo, ProcessoNumero } from '../types/processo';
import { Events } from '../types/events.ts';
import { httpRequest } from '../http/httpRequest.ts';
import { marcarFavorito } from '../dom/marcar_favorito.ts';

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
                .forEach((botao) => marcarFavorito({ botao, numero, favorito: data.favorito }));

            this.dispatch(Events.Favorito.Alterado, {
                detail: {
                    mensagem: data.favorito
                        ? 'Processo adicionado aos favoritos.'
                        : 'Processo removido dos favoritos.',
                },
            });
        } catch (erro) {
            this.dispatch(Events.Favorito.Falhou, { detail: { erro } });
        } finally {
            this.enviando = false;
        }
    }
}
