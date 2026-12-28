import { ActionEvent, Controller } from '@hotwired/stimulus';
import type { ProcessoDetalhado, ProcessoNumero } from '../types/processo';
import { criarBadge } from '../dom/criar_badge.ts';
import { formatDate, formatDateTime } from '../utils/format_date.ts';
import { httpRequest } from '../http/httpRequest.ts';
import { marcarFavorito } from '../dom/marcar_favorito.ts';
import { preencherCampos } from '../dom/preencher_campos.ts';
import { preencherMensagemErro } from '../dom/preencher_mensagem_erro.ts';

type Estado = 'carregando' | 'detalhes' | 'erro';

type MostrarEvent = ActionEvent & {
    params: ProcessoNumero;
};

export default class extends Controller<HTMLElement> {
    static targets = ['estado', 'campo', 'favorito', 'situacao', 'movimentacoes', 'modeloMovimentacao', 'modeloBadge'];

    declare readonly estadoTargets: HTMLElement[];
    declare readonly campoTargets: HTMLElement[];
    declare readonly favoritoTarget: HTMLElement;
    declare readonly situacaoTarget: HTMLElement;
    declare readonly movimentacoesTarget: HTMLElement;
    declare readonly modeloMovimentacaoTarget: HTMLTemplateElement;
    declare readonly modeloBadgeTargets: HTMLTemplateElement[];

    private numero = '';
    private requisicao: AbortController | null = null;

    disconnect(): void {
        this.requisicao?.abort();
    }

    mostrar({ params: { numero } }: MostrarEvent): Promise<void> {
        this.numero = numero;

        return this.buscar();
    }

    async buscar(): Promise<void> {
        this.requisicao?.abort();

        const requisicao = new AbortController();
        this.requisicao = requisicao;

        this.mostrarEstado('carregando');

        try {
            const { data: processo } = await httpRequest<ProcessoDetalhado>(
                `/v1/processos/${encodeURIComponent(this.numero)}/detalhes`,
                { signal: requisicao.signal },
            );

            this.preencher(processo);
            this.mostrarEstado('detalhes');
        } catch (erro) {
            if (requisicao.signal.aborted) {
                return;
            }

            preencherMensagemErro(
                this.estadoTargets.find(({ dataset }) => dataset.estado === 'erro'),
                erro,
            );
            this.mostrarEstado('erro');
        }
    }

    private preencher(processo: ProcessoDetalhado): void {
        preencherCampos(this.campoTargets, {
            numero: processo.numero,
            classe: processo.classe.descricao,
            partes: processo.partes,
            distribuicao: formatDate(processo.dataDistribuicao),
        });

        this.situacaoTarget.replaceChildren(
            criarBadge(this.modeloBadgeTargets, processo.situacao.descricao),
        );

        this.movimentacoesTarget.replaceChildren(
            ...processo.movimentacoes.map((movimentacao) => this.criarMovimentacao(movimentacao)),
        );

        marcarFavorito({
            botao: this.favoritoTarget,
            numero: processo.numero,
            favorito: processo.favorito,
        });
    }

    private mostrarEstado(estado: Estado): void {
        for (const elemento of this.estadoTargets) {
            elemento.hidden = elemento.dataset.estado !== estado;
        }
    }

    private criarMovimentacao({
        tipo,
        descricao,
        dataMovimentacao,
    }: ProcessoDetalhado['movimentacoes'][number]): DocumentFragment {
        const copia = this.modeloMovimentacaoTarget.content.cloneNode(true) as DocumentFragment;

        preencherCampos(copia.querySelectorAll<HTMLElement>('[data-campo]'), {
            tipo: tipo.descricao,
            data: formatDateTime(dataMovimentacao),
            descricao,
        });

        return copia;
    }
}
