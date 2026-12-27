import { ActionEvent, Controller } from '@hotwired/stimulus';
import type { Processo } from '../types/Processo';
import { formatDate, formatDateTime } from '../utils/formatDate.ts';

type MostrarEvent = ActionEvent & {
    currentTarget: HTMLElement;
    params: { processo: Processo };
};

export default class extends Controller<HTMLElement> {
    static targets = ['campo', 'situacao', 'movimentacoes', 'modeloMovimentacao'];

    declare readonly campoTargets: HTMLElement[];
    declare readonly situacaoTarget: HTMLElement;
    declare readonly movimentacoesTarget: HTMLElement;
    declare readonly modeloMovimentacaoTarget: HTMLTemplateElement;

    mostrar({ currentTarget, params: { processo } }: MostrarEvent): void {
        this.preencher(this.campoTargets, {
            numero: processo.numero,
            classe: processo.classe.descricao,
            partes: processo.partes.map(({ nome }) => nome).join(' × '),
            distribuicao: formatDate(processo.dataDistribuicao),
        });

        this.movimentacoesTarget.replaceChildren(
            ...processo.movimentacoes.map((movimentacao) => this.criarMovimentacao(movimentacao)),
        );

        const badge = currentTarget.closest('tr, li')?.querySelector('.badge');
        this.situacaoTarget.replaceChildren(...(badge ? [badge.cloneNode(true)] : []));
    }

    private criarMovimentacao({
        tipo,
        descricao,
        dataMovimentacao,
    }: Processo['movimentacoes'][number]): DocumentFragment {
        const copia = this.modeloMovimentacaoTarget.content.cloneNode(true) as DocumentFragment;

        this.preencher(copia.querySelectorAll<HTMLElement>('[data-campo]'), {
            tipo: tipo.descricao,
            data: formatDateTime(dataMovimentacao),
            descricao,
        });

        return copia;
    }

    private preencher(elementos: Iterable<HTMLElement>, dados: object): void {
        const valores = new Map<string, unknown>(Object.entries(dados));

        for (const elemento of elementos) {
            elemento.textContent = String(valores.get(elemento.dataset.campo ?? '') ?? '');
        }
    }
}
