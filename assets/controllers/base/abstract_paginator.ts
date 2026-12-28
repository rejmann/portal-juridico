import { Controller } from '@hotwired/stimulus';
import type { Metadata, Paginador } from '../../types/paginador';
import { httpRequest } from '../../http/httpRequest.ts';
import { preencherMensagemErro } from '../../dom/preencher_mensagem_erro.ts';

type Estado = 'lista' | 'carregando' | 'vazio' | 'erro';

type PaginarEvent = CustomEvent<{ pagina: number }>;

export default abstract class <Resposta extends Paginador<unknown>> extends Controller<HTMLElement> {
    static targets = ['form', 'lista', 'paginacao', 'estado', 'botao'];

    declare readonly hasFormTarget: boolean;
    declare readonly listaTarget: HTMLElement;
    declare readonly paginacaoTarget: HTMLElement;
    declare readonly estadoTargets: HTMLElement[];
    declare readonly botaoTargets: HTMLButtonElement[];

    protected pagina = 1;
    private requisicao: AbortController | null = null;

    protected abstract filtros(): URLSearchParams;

    protected abstract renderizar(resposta: Resposta): void;

    connect(): void {
        this.pagina = this.paginaDaUrl();
        void this.consultar();
    }

    disconnect(): void {
        this.cancelar();
    }

    async paginar({ detail: { pagina } }: PaginarEvent): Promise<void> {
        this.pagina = pagina;
        await this.consultar();
        this.listaTarget.focus({ preventScroll: true });
        this.listaTarget.scrollIntoView({ block: 'start' });
    }

    protected consultar(): Promise<void> {
        this.mostrar('carregando');

        return this.carregar();
    }

    protected async carregar(): Promise<void> {
        this.cancelar();

        const requisicao = new AbortController();
        this.requisicao = requisicao;

        const parametros = this.parametros();

        this.atualizarUrl(parametros);

        try {
            const { data: resposta } = await httpRequest<Resposta>(
                `${this.hasFormTarget ? '/v1/processos' : '/v1/processos/favoritos'}?${parametros}`,
                { signal: requisicao.signal },
            );

            this.renderizar(resposta);
            this.atualizarPaginacao(resposta.metadata);
            this.mostrar(resposta.metadata.totalItems > 0 ? 'lista' : 'vazio');
        } catch (erro) {
            if (requisicao.signal.aborted) {
                return;
            }

            preencherMensagemErro(
                this.estadoTargets.find(({ dataset }) => dataset.estado === 'erro'),
                erro,
            );
            this.falhar();
            this.mostrar('erro');
        }
    }

    protected cancelar(): void {
        this.requisicao?.abort();
    }

    protected falhar(): void { }

    protected mostrar(estado: Estado): void {
        for (const elemento of this.estadoTargets) {
            elemento.hidden = elemento.dataset.estado !== estado;
        }

        const carregando = estado === 'carregando';

        for (const botao of this.botaoTargets) {
            botao.disabled = carregando;
        }

        this.element.setAttribute('aria-busy', String(carregando));
    }

    private parametros(): URLSearchParams {
        const parametros = this.filtros();

        if (this.pagina > 1) {
            parametros.set('pagina', String(this.pagina));
        }

        return parametros;
    }

    private paginaDaUrl(): number {
        const pagina = Number(new URLSearchParams(location.search).get('pagina'));

        return Number.isSafeInteger(pagina) && pagina > 0 ? pagina : 1;
    }

    private atualizarUrl(parametros: URLSearchParams): void {
        const query = parametros.toString();

        history.replaceState(history.state, '', query ? `?${query}` : location.pathname);
    }

    private atualizarPaginacao({ page: pagina, totalPages: totalPaginas }: Metadata): void {
        this.paginacaoTarget.dataset.paginacaoAtualValue = String(pagina);
        this.paginacaoTarget.dataset.paginacaoTotalValue = String(totalPaginas);

        if (pagina === this.pagina) {
            return;
        }

        this.pagina = pagina;
        this.atualizarUrl(this.parametros());
    }
}
