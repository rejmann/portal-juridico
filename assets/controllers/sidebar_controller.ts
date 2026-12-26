import { ActionEvent, Controller } from '@hotwired/stimulus';
import { Offcanvas } from 'bootstrap';

type OpenEvent = ActionEvent & {
    currentTarget: HTMLElement;
};

export default class extends Controller<HTMLElement> {
    static targets = ['painel'];

    declare readonly painelTarget: HTMLElement;

    private button: HTMLElement | null = null;

    disconnect(): void {
        Offcanvas.getInstance(this.painelTarget)?.dispose();
    }

    open({ currentTarget }: OpenEvent): void {
        this.button = currentTarget;

        Offcanvas.getOrCreateInstance(this.painelTarget).show();
    }

    close(): void {
        this.button?.focus();
    }
}
