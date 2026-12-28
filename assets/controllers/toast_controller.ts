import { Controller } from '@hotwired/stimulus';
import { Toast } from 'bootstrap';

export default class extends Controller<HTMLElement> {
    disconnect(): void {
        Toast.getInstance(this.element)?.dispose();
    }

    mostrar(): void {
        Toast.getOrCreateInstance(this.element).show();
    }
}
