import { Controller } from '@hotwired/stimulus';
import { Toast } from 'bootstrap';
import { preencherMensagemErro } from '../dom/preencher_mensagem_erro.ts';

type FalhouEvent = CustomEvent<{ erro: unknown }>;

export default class extends Controller<HTMLElement> {
    disconnect(): void {
        Toast.getInstance(this.element)?.dispose();
    }

    mostrar({ detail: { erro } }: FalhouEvent): void {
        preencherMensagemErro(this.element, erro);
        Toast.getOrCreateInstance(this.element).show();
    }
}
