import { ActionEvent, Controller } from '@hotwired/stimulus';
import { Events } from '../types/events.ts';
import { formatNumber } from '../utils/format_number.ts';
import { listarPaginas, RETICENCIAS } from '../utils/listar_paginas.ts';

type IrEvent = ActionEvent & {
    params: { pagina: number };
};

export default class extends Controller<HTMLElement> {
    static targets = ['anterior', 'proxima', 'numeros', 'resumo', 'modeloNumero', 'modeloReticencias'];
    static values = {
        atual: { type: Number, default: 1 },
        total: { type: Number, default: 1 },
    };

    declare readonly anteriorTarget: HTMLButtonElement;
    declare readonly proximaTarget: HTMLButtonElement;
    declare readonly numerosTarget: HTMLElement;
    declare readonly resumoTarget: HTMLElement;
    declare readonly modeloNumeroTarget: HTMLTemplateElement;
    declare readonly modeloReticenciasTarget: HTMLTemplateElement;
    declare readonly atualValue: number;
    declare readonly totalValue: number;

    atualValueChanged(): void {
        this.renderizar();
    }

    totalValueChanged(): void {
        this.renderizar();
    }

    anterior(): void {
        this.mudar(this.atualValue - 1);
    }

    proxima(): void {
        this.mudar(this.atualValue + 1);
    }

    ir({ params: { pagina } }: IrEvent): void {
        this.mudar(pagina);
    }

    private mudar(pagina: number): void {
        if (pagina === this.atualValue || pagina < 1 || pagina > this.totalValue) {
            return;
        }

        this.dispatch(Events.Paginacao.Mudar, { detail: { pagina } });
    }

    private renderizar(): void {
        this.element.hidden = this.totalValue <= 1;
        this.anteriorTarget.disabled = this.atualValue <= 1;
        this.proximaTarget.disabled = this.atualValue >= this.totalValue;
        this.resumoTarget.textContent =
            `Página ${formatNumber(this.atualValue)} de ${formatNumber(this.totalValue)}`;

        this.numerosTarget.replaceChildren(
            ...listarPaginas(this.atualValue, this.totalValue).map((pagina) =>
                pagina === RETICENCIAS
                    ? this.modeloReticenciasTarget.content.cloneNode(true)
                    : this.criarNumero(pagina),
            ),
        );
    }

    private criarNumero(pagina: number): DocumentFragment {
        const item = this.modeloNumeroTarget.content.cloneNode(true) as DocumentFragment;
        const botao = item.querySelector<HTMLElement>('button');

        if (!botao) {
            return item;
        }

        botao.textContent = formatNumber(pagina);
        botao.dataset.paginacaoPaginaParam = String(pagina);
        botao.setAttribute('aria-label', `Página ${formatNumber(pagina)}`);

        if (pagina !== this.atualValue) {
            return item
        }

        botao.classList.add('active');
        botao.setAttribute('aria-current', 'page');

        return item;
    }
}
