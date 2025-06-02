import { Controller } from '@hotwired/stimulus';

export default class extends Controller {
    static targets = [ "content" ]

    connect() {
        // Add click outside listener
        this.clickHandler = this.handleClickOutside.bind(this);
        document.addEventListener('mousedown', this.clickHandler);

        // Add escape key listener
        this.keyHandler = this.handleKeyPress.bind(this);
        document.addEventListener('keydown', this.keyHandler);
    }

    disconnect() {
      document.removeEventListener('click', this.clickHandler);
      document.removeEventListener('keydown', this.keyHandler);
    }

    isOpen() {
        return this.hasContentTarget && this.contentTarget.dataset.state === 'open';
    }

    toggle() {
        if (this.isOpen()) {
            this.close();
        } else {
            this.open();
        }
    }

    open() {
      this.hasContentTarget && this.contentTarget.setAttribute('data-state',  'open');
    }

    close() {
      this.hasContentTarget && this.contentTarget.setAttribute('data-state',  'closed');
    }

    handleClickOutside(event) {
        if (!this.element.contains(event.target) && this.isOpen()) {
            this.close();
        }
    }

    handleKeyPress(event) {
        if (event.keyCode === 27) { // ESC key
            this.close();
        }
    }
}
