import { ActionEvent, Controller } from '@hotwired/stimulus';
import type { ProcessoDetalhado, ProcessoNumero } from '../types/Processo';
import { formatDate, formatDateTime } from '../utils/formatDate.ts';
import { httpRequest } from '../utils/httpRequest.ts';

type Estado = 'carregando' | 'detalhes' | 'erro';

type MostrarEvent = ActionEvent & {
    params: ProcessoNumero;
};

export default class extends Controller<HTMLElement> {
    static targets = ['estado', 'campo', 'favorito', 'situacao', 'movimentacoes', 'modeloMovimentacao'];

    declare readonly estadoTargets: HTMLElement[];
    declare readonly campoTargets: HTMLElement[];
    declare readonly favoritoTarget: HTMLElement;
    declare readonly situacaoTarget: HTMLElement;
    declare readonly movimentacoesTarget: HTMLElement;
    declare readonly modeloMovimentacaoTarget: HTMLTemplateElement;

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
        } catch {
            if (!requisicao.signal.aborted) {
                this.mostrarEstado('erro');
            }
        }
    }

    private preencher(processo: ProcessoDetalhado): void {
        this.preencherCampos(this.campoTargets, {
            numero: processo.numero,
            classe: processo.classe.descricao,
            partes: processo.partes,
            distribuicao: formatDate(processo.dataDistribuicao),
        });

        this.preencherSituacao(processo.situacao);

        this.movimentacoesTarget.replaceChildren(
            ...processo.movimentacoes.map((movimentacao) => this.criarMovimentacao(movimentacao)),
        );

        this.favoritoTarget.dataset.favorito = String(processo.favorito);
        this.favoritoTarget.dataset.favoritoNumeroParam = processo.numero;
        this.favoritoTarget.setAttribute('aria-pressed', String(processo.favorito));
    }

    private preencherSituacao({ descricao, badge }: ProcessoDetalhado['situacao']): void {
        const { classList } = this.situacaoTarget;

        classList.remove(...[...classList].filter((classe) => classe.startsWith('badge-situacao-')));
        classList.add(`badge-situacao-${badge}`);

        this.preencherCampos(this.situacaoTarget.querySelectorAll<HTMLElement>('[data-campo]'), {
            situacao: descricao,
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

        this.preencherCampos(copia.querySelectorAll<HTMLElement>('[data-campo]'), {
            tipo: tipo.descricao,
            data: formatDateTime(dataMovimentacao),
            descricao,
        });

        return copia;
    }

    private preencherCampos(elementos: Iterable<HTMLElement>, dados: object): void {
        const valores = new Map<string, unknown>(Object.entries(dados));

        for (const elemento of elementos) {
            elemento.textContent = String(valores.get(elemento.dataset.campo ?? '') ?? '');
        }
    }
}
