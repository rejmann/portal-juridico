import { Controller } from '@hotwired/stimulus';
import type { Processo } from '../types/Processo';
import { debounce } from '../utils/debounce.ts';
import { formatDateTime } from '../utils/formatDate.ts';
import { formatTotal } from '../utils/formatTotal.ts';
import { httpRequest } from '../utils/httpRequest.ts';

type Estado = 'lista' | 'carregando' | 'vazio' | 'erro';

export default class extends Controller<HTMLElement> {
    static targets = [
        'form',
        'botao',
        'estado',
        'linhas',
        'cards',
        'modeloLinha',
        'modeloCard',
        'indicador',
        'ordenacao',
        'total',
    ];
    static values = { url: String };

    declare readonly urlValue: string;
    declare readonly formTarget: HTMLFormElement;
    declare readonly hasFormTarget: boolean;
    declare readonly botaoTargets: HTMLButtonElement[];
    declare readonly estadoTargets: HTMLElement[];
    declare readonly linhasTarget: HTMLElement;
    declare readonly cardsTarget: HTMLElement;
    declare readonly modeloLinhaTarget: HTMLTemplateElement;
    declare readonly modeloCardTarget: HTMLTemplateElement;
    declare readonly indicadorTargets: HTMLElement[];
    declare readonly ordenacaoTarget: HTMLSelectElement;
    declare readonly totalTargets: HTMLElement[];

    private requisicao: AbortController | null = null;
    private agendarConsulta = debounce(() => void this.consultar());

    connect(): void {
        void this.consultar();
    }

    disconnect(): void {
        this.agendarConsulta.cancel();
        this.requisicao?.abort();
    }

    buscar(): void {
        this.requisicao?.abort();
        this.mostrar('carregando');
        this.agendarConsulta();
    }

    limpar(): void {
        this.formTarget
            .querySelectorAll<HTMLInputElement | HTMLSelectElement>('input, select')
            .forEach((campo) => (campo.value = ''));

        this.buscar();
    }

    async ordenar(): Promise<void> {
        this.requisicao?.abort();
        await this.consultar();
        this.ordenacaoTarget.focus();
    }

    private async consultar(): Promise<void> {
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
            this.atualizarIndicadores(processos);
            this.mostrar(processos.length > 0 ? 'lista' : 'vazio');
        } catch {
            if (!requisicao.signal.aborted) {
                this.limparIndicadores();
                this.mostrar('erro');
            }
        }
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
        this.atualizarTotal(processos.length);
    }

    private atualizarTotal(total: number): void {
        const texto = total === 1 ? '1 processo' : `${formatTotal(total)} processos`;

        this.totalTargets.forEach((elemento) => (elemento.textContent = texto));
    }

    private atualizarIndicadores(processos: Processo[]): void {
        for (const indicador of this.indicadorTargets) {
            const { indicador: tipo } = indicador.dataset;
            const total =
                tipo === 'total'
                    ? processos.length
                    : processos.filter(({ situacao }) => situacao.badge === tipo).length;

            indicador.textContent = total.toLocaleString('pt-BR');
        }
    }

    private limparIndicadores(): void {
        for (const indicador of this.indicadorTargets) {
            indicador.textContent = '–';
        }
    }

    private criarItem(modelo: HTMLTemplateElement, processo: Processo): DocumentFragment {
        const item = modelo.content.cloneNode(true) as DocumentFragment;
        const { ultimaMovimentacao } = processo;

        this.preencherCampos(item.querySelectorAll<HTMLElement>('[data-campo]'), {
            numero: processo.numero,
            partes: processo.partes,
            classe: processo.classe.descricao,
            situacao: processo.situacao.descricao,
            tipo: ultimaMovimentacao?.tipo.descricao,
            data: ultimaMovimentacao && formatDateTime(ultimaMovimentacao.dataMovimentacao),
        });

        item.querySelector('.badge')?.classList.add(`badge-situacao-${processo.situacao.badge}`);

        const detalhes = item.querySelector<HTMLElement>('[data-detalhes-numero-param]');
        if (detalhes) {
            detalhes.title = `Ver detalhes do processo ${processo.numero}`;
            detalhes.dataset.detalhesNumeroParam = processo.numero;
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

        const carregando = estado === 'carregando';

        for (const botao of this.botaoTargets) {
            botao.disabled = carregando;
        }

        this.element.setAttribute('aria-busy', String(carregando));
    }

    private preencherCampos(elementos: Iterable<HTMLElement>, dados: object): void {
        const valores = new Map<string, unknown>(Object.entries(dados));

        for (const elemento of elementos) {
            elemento.textContent = String(valores.get(elemento.dataset.campo ?? '') ?? '');
        }
    }
}
