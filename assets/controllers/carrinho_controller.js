import { Controller } from '@hotwired/stimulus';

export default class extends Controller {
    atualizar() {
        this.element.requestSubmit();
    }
}
