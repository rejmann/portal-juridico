import { HttpError } from '../http/HttpError.ts';

export function preencherMensagemErro(elemento: HTMLElement | undefined, erro: unknown): void {
    const mensagem = elemento?.querySelector<HTMLElement>('[data-mensagem-padrao]');

    if (mensagem) {
        mensagem.textContent = erro instanceof HttpError
            ? erro.message
            : (mensagem.dataset.mensagemPadrao ?? '');
    }
}
