import { ActionEvent, Controller } from '@hotwired/stimulus';
import type { Processo } from '../types/Processo';
import { formatDate, formatDateTime } from '../utils/formatDate.ts';

type MostrarEvent = ActionEvent & {
    currentTarget: HTMLElement;
    params: { processo: Processo };
};

export default class extends Controller<HTMLElement> {
    static targets = ['campo', 'favorito', 'situacao', 'movimentacoes', 'modeloMovimentacao'];

    declare readonly campoTargets: HTMLElement[];
    declare readonly favoritoTarget: HTMLElement;
    declare readonly situacaoTarget: HTMLElement;
    declare readonly movimentacoesTarget: HTMLElement;
    declare readonly modeloMovimentacaoTarget: HTMLTemplateElement;

    mostrar({ currentTarget, params: { processo } }: MostrarEvent): void {
        this.preencherCampos(this.campoTargets, {
            numero: processo.numero,
            classe: processo.classe.descricao,
            partes: processo.partes,
            distribuicao: formatDate(processo.dataDistribuicao),
        });

        this.movimentacoesTarget.replaceChildren(
            ...processo.movimentacoes.map((movimentacao) => this.criarMovimentacao(movimentacao)),
        );

        const item = currentTarget.closest('tr, li');

        const badge = item?.querySelector('.badge');
        this.situacaoTarget.replaceChildren(...(badge ? [badge.cloneNode(true)] : []));

        const favorito = item?.querySelector<HTMLElement>('[data-favorito]');
        if (favorito) {
            this.favoritoTarget.dataset.favorito = favorito.dataset.favorito;
            this.favoritoTarget.dataset.favoritoNumeroParam = favorito.dataset.favoritoNumeroParam;
        }
    }

    private criarMovimentacao({
        tipo,
        descricao,
        dataMovimentacao,
    }: Processo['movimentacoes'][number]): DocumentFragment {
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
