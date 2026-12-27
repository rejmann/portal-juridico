import { Controller } from '@hotwired/stimulus';
import type { Processo } from '../types/Processo';
import { formatDateTime } from '../utils/formatDate.ts';
import { httpRequest } from '../utils/httpRequest.ts';

type Estado = 'lista' | 'carregando' | 'vazio' | 'erro';

export default class extends Controller<HTMLElement> {
    static targets = ['form', 'estado', 'linhas', 'cards', 'modeloLinha', 'modeloCard'];
    static values = { url: String };

    declare readonly urlValue: string;
    declare readonly formTarget: HTMLFormElement;
    declare readonly hasFormTarget: boolean;
    declare readonly estadoTargets: HTMLElement[];
    declare readonly linhasTarget: HTMLElement;
    declare readonly cardsTarget: HTMLElement;
    declare readonly modeloLinhaTarget: HTMLTemplateElement;
    declare readonly modeloCardTarget: HTMLTemplateElement;

    private requisicao: AbortController | null = null;

    connect(): void {
        void this.buscar();
    }

    disconnect(): void {
        this.requisicao?.abort();
    }

    async buscar(): Promise<void> {
        this.requisicao?.abort();

        const requisicao = new AbortController();
        this.requisicao = requisicao;

        const filtros = this.filtros();

        this.atualizarUrl(filtros);
        this.mostrar('carregando');

        try {
            const { data: processos } = await httpRequest<Processo[]>(`${this.urlValue}?${filtros}`, {
                signal: requisicao.signal,
            });

            this.listar(processos);
            this.mostrar(processos.length > 0 ? 'lista' : 'vazio');
        } catch {
            if (!requisicao.signal.aborted) {
                this.mostrar('erro');
            }
        }
    }

    limpar(): Promise<void> {
        this.formTarget
            .querySelectorAll<HTMLInputElement | HTMLSelectElement>('input, select')
            .forEach((campo) => (campo.value = ''));

        return this.buscar();
    }

    private filtros(): URLSearchParams {
        const filtros = new URLSearchParams();

        if (!this.hasFormTarget) {
            return filtros;
        }

        for (const [nome, valor] of new FormData(this.formTarget)) {
            if (typeof valor === 'string' && valor.trim() !== '') {
                filtros.set(nome, valor.trim());
            }
        }

        return filtros;
    }

    private atualizarUrl(filtros: URLSearchParams): void {
        const query = filtros.toString();

        history.replaceState(history.state, '', query ? `?${query}` : location.pathname);
    }

    private listar(processos: Processo[]): void {
        this.linhasTarget.replaceChildren(
            ...processos.map((processo) => this.criarItem(this.modeloLinhaTarget, processo)),
        );
        this.cardsTarget.replaceChildren(
            ...processos.map((processo) => this.criarItem(this.modeloCardTarget, processo)),
        );
    }

    private criarItem(modelo: HTMLTemplateElement, processo: Processo): DocumentFragment {
        const item = modelo.content.cloneNode(true) as DocumentFragment;
        const [ultimaMovimentacao] = processo.movimentacoes;

        this.preencherCampos(item.querySelectorAll<HTMLElement>('[data-campo]'), {
            numero: processo.numero,
            partes: processo.partes,
            classe: processo.classe.descricao,
            situacao: processo.situacao.descricao,
            tipo: ultimaMovimentacao?.tipo.descricao,
            data: ultimaMovimentacao && formatDateTime(ultimaMovimentacao.dataMovimentacao),
        });

        item.querySelector('.badge')?.classList.add(`badge-situacao-${processo.situacao.badge}`);

        const detalhes = item.querySelector<HTMLElement>('[data-detalhes-processo-param]');
        if (detalhes) {
            detalhes.title = `Ver detalhes do processo ${processo.numero}`;
            detalhes.dataset.detalhesProcessoParam = JSON.stringify(processo);
        }

        const favorito = item.querySelector<HTMLElement>('[data-favorito]');
        if (favorito) {
            favorito.dataset.favorito = String(processo.favorito);
            favorito.dataset.favoritoNumeroParam = processo.numero;
        }

        return item;
    }

    private mostrar(estado: Estado): void {
        for (const elemento of this.estadoTargets) {
            elemento.hidden = elemento.dataset.estado !== estado;
        }

        this.element.setAttribute('aria-busy', String(estado === 'carregando'));
    }

    private preencherCampos(elementos: Iterable<HTMLElement>, dados: object): void {
        const valores = new Map<string, unknown>(Object.entries(dados));

        for (const elemento of elementos) {
            elemento.textContent = String(valores.get(elemento.dataset.campo ?? '') ?? '');
        }
    }
}
