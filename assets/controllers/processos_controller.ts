import type { Processo, ProcessosEncontrados } from '../types/Processo';
import { criarBadge } from '../utils/criarBadge.ts';
import { debounce } from '../utils/debounce.ts';
import { formatDateTime } from '../utils/formatDate.ts';
import { formatTotal } from '../utils/formatTotal.ts';
import PaginatorController from '../utils/PaginatorController.ts';

export default class extends PaginatorController<ProcessosEncontrados> {
    static targets = [
        'form',
        'linhas',
        'cards',
        'modeloLinha',
        'modeloCard',
        'modeloBadge',
        'indicador',
        'ordenacao',
        'total',
    ];

    declare readonly formTarget: HTMLFormElement;
    declare readonly hasFormTarget: boolean;
    declare readonly linhasTarget: HTMLElement;
    declare readonly cardsTarget: HTMLElement;
    declare readonly modeloLinhaTarget: HTMLTemplateElement;
    declare readonly modeloCardTarget: HTMLTemplateElement;
    declare readonly modeloBadgeTargets: HTMLTemplateElement[];
    declare readonly indicadorTargets: HTMLElement[];
    declare readonly ordenacaoTarget: HTMLSelectElement;
    declare readonly totalTargets: HTMLElement[];

    private agendarConsulta = debounce(() => void this.consultar());

    disconnect(): void {
        this.agendarConsulta.cancel();
        super.disconnect();
    }

    buscar(): void {
        this.pagina = 1;
        this.cancelar();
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
        this.pagina = 1;
        await this.consultar();
        this.ordenacaoTarget.focus();
    }

    atualizar(): void {
        if (!this.hasFormTarget) {
            void this.carregar();
        }
    }

    protected renderizar({ data, metadata, indicadores }: ProcessosEncontrados): void {
        this.listar(data);
        this.atualizarTotal(metadata.totalItems);
        this.atualizarIndicadores(metadata.totalItems, indicadores);
    }

    protected falhar(): void {
        this.limparIndicadores();
    }

    protected filtros(): URLSearchParams {
        const filtros = new URLSearchParams();

        if (this.hasFormTarget) {
            for (const [nome, valor] of new FormData(this.formTarget)) {
                if (typeof valor === 'string' && valor.trim() !== '') {
                    filtros.set(nome, valor.trim());
                }
            }
        }

        return filtros;
    }

    private listar(processos: Processo[]): void {
        this.linhasTarget.replaceChildren(
            ...processos.map((processo) => this.criarItem(this.modeloLinhaTarget, processo)),
        );
        this.cardsTarget.replaceChildren(
            ...processos.map((processo) => this.criarItem(this.modeloCardTarget, processo)),
        );
    }

    private atualizarTotal(total: number): void {
        const texto = total === 1 ? '1 processo' : `${formatTotal(total)} processos`;

        this.totalTargets.forEach((elemento) => (elemento.textContent = texto));
    }

    private atualizarIndicadores(total: number, indicadores: Record<string, number> = {}): void {
        for (const indicador of this.indicadorTargets) {
            const tipo = indicador.dataset.indicador ?? '';

            indicador.textContent = formatTotal(tipo === 'total' ? total : (indicadores[tipo] ?? 0));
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
            tipo: ultimaMovimentacao?.tipo.descricao,
            data: ultimaMovimentacao && formatDateTime(ultimaMovimentacao.dataMovimentacao),
        });

        item.querySelector('[data-badge]')?.replaceChildren(
            criarBadge(this.modeloBadgeTargets, processo.situacao.descricao),
        );

        for (const detalhes of item.querySelectorAll<HTMLElement>('[data-detalhes-numero-param]')) {
            detalhes.title = `Ver detalhes do processo ${processo.numero}`;
            detalhes.dataset.detalhesNumeroParam = processo.numero;
        }

        const favorito = item.querySelector<HTMLElement>('[data-favorito]');
        if (favorito) {
            favorito.dataset.favorito = String(processo.favorito);
            favorito.dataset.favoritoNumeroParam = processo.numero;
            favorito.setAttribute('aria-pressed', String(processo.favorito));
        }

        return item;
    }

    private preencherCampos(elementos: Iterable<HTMLElement>, dados: object): void {
        const valores = new Map<string, unknown>(Object.entries(dados));

        for (const elemento of elementos) {
            elemento.textContent = String(valores.get(elemento.dataset.campo ?? '') ?? '');
        }
    }
}
