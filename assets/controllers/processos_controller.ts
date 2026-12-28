import type { Processo, ProcessosEncontrados } from '../types/Processo';
import { criarBadge } from '../utils/criarBadge.ts';
import { debounce } from '../utils/debounce.ts';
import { formatDateTime } from '../utils/formatDate.ts';
import { formatNumber } from '../utils/formatNumber.ts';
import { marcarFavorito } from '../utils/marcarFavorito.ts';
import PaginatorController from '../utils/PaginatorController.ts';
import { preencherCampos } from '../utils/preencherCampos.ts';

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
        if (this.hasFormTarget) {
            return;
        }
        void this.carregar();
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

        if (!this.hasFormTarget) {
            return filtros;
        }

        for (const [nome, valor] of new FormData(this.formTarget)) {
            const texto = String(valor).trim();
            if (!texto) {
                continue;
            }

            filtros.set(nome, texto);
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
        const texto = total === 1
            ? '1 processo'
            : `${formatNumber(total)} processos`;

        this.totalTargets.forEach((elemento) => (elemento.textContent = texto));
    }

    private atualizarIndicadores(total: number, indicadores: Record<string, number> = {}): void {
        for (const indicador of this.indicadorTargets) {
            const tipo = indicador.dataset.indicador ?? '';

            indicador.textContent = formatNumber(tipo === 'total' ? total : (indicadores[tipo] ?? 0));
        }
    }

    private limparIndicadores(): void {
        for (const indicador of this.indicadorTargets) {
            indicador.textContent = '–';
        }
    }

    private criarItem(modelo: HTMLTemplateElement, processo: Processo): DocumentFragment {
        const { ultimaMovimentacao } = processo;

        const item = modelo.content.cloneNode(true) as DocumentFragment;
        preencherCampos(item.querySelectorAll<HTMLElement>('[data-campo]'), {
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
        if (!favorito) {
            return item;
        }

        marcarFavorito({
            botao: favorito,
            numero: processo.numero,
            favorito: processo.favorito,
        });

        return item;
    }
}
