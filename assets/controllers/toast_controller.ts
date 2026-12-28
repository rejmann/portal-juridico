import { Controller } from '@hotwired/stimulus';
import { Toast } from 'bootstrap';
import { preencherMensagemErro } from '../dom/preencher_mensagem_erro.ts';

type FalhouEvent = CustomEvent<{ erro: unknown }>;
type SucessoEvent = CustomEvent<{ mensagem: string }>;

export default class extends Controller<HTMLElement> {
    static targets = ['mensagem'];

    declare readonly mensagemTarget: HTMLElement;

    disconnect(): void {
        Toast.getInstance(this.element)?.dispose();
    }

    mostrarErro({ detail: { erro } }: FalhouEvent): void {
        preencherMensagemErro(this.element, erro);
        this.abrir();
    }

    mostrarSucesso({ detail: { mensagem } }: SucessoEvent): void {
        this.mensagemTarget.textContent = mensagem;
        this.abrir();
    }

    private abrir(): void {
        Toast.getOrCreateInstance(this.element).show();
    }
}
