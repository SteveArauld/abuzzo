<div class="modal modalCentered fade modal-quickview" id="quickView" tabindex="-1" aria-labelledby="quickViewTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="col-left">
                <div class="item">
                    <img id="quickViewImage" src="{{ asset('assets/images/logo/logo-abruzzo.png') }}" width="500" height="600" alt="">
                </div>
            </div>
            <div class="col-right">
                <button type="button" class="btn-close-popup link" data-bs-dismiss="modal" aria-label="Schließen">
                    <i class="icon icon-Close"></i>
                </button>
                <div class="tf-product-info-wrap">
                    <div class="tf-product-info-list">
                        <p id="quickViewCategory" class="product-infor-badge text-caption cl-text-main fw-medium mb-8"></p>
                        <h3 id="quickViewTitle" class="product-infor-name h4 mb-12"></h3>
                        <div class="product-infor-price mb-16">
                            <span id="quickViewPrice" class="price-on-sale h5 text-primary"></span>
                        </div>
                        <p id="quickViewSummary" class="text-body-s cl-text-7 letter-space--2 mb-24"></p>
                        <div class="tf-product-total-quantity d-grid gap-12">
                            <button
                                type="button"
                                id="quickViewAddCart"
                                class="tf-btn btn-green gr-2 size2 px-large w-100"
                                data-add-cart
                            >
                                In den Warenkorb
                            </button>
                            <a id="quickViewLink" href="#" class="tf-btn style-stroke-5 size2 w-100 text-center">
                                Details ansehen
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    (function () {
        const modal = document.getElementById('quickView');

        if (! modal) {
            return;
        }

        const image = document.getElementById('quickViewImage');
        const category = document.getElementById('quickViewCategory');
        const title = document.getElementById('quickViewTitle');
        const price = document.getElementById('quickViewPrice');
        const summary = document.getElementById('quickViewSummary');
        const link = document.getElementById('quickViewLink');
        const addCart = document.getElementById('quickViewAddCart');

        const fill = (trigger) => {
            const name = trigger.dataset.productName || '';
            const url = trigger.dataset.productUrl || '#';
            const src = trigger.dataset.productImage || '';

            if (image) {
                image.src = src;
                image.alt = name;
            }

            if (category) {
                category.textContent = trigger.dataset.productCategory || '';
                category.hidden = ! trigger.dataset.productCategory;
            }

            if (title) {
                title.textContent = name;
            }

            if (price) {
                price.textContent = trigger.dataset.productPrice || '';
            }

            if (summary) {
                summary.textContent = trigger.dataset.productSummary || '';
                summary.hidden = ! trigger.dataset.productSummary;
            }

            if (link) {
                link.href = url;
            }

            if (addCart) {
                addCart.dataset.productId = trigger.dataset.productId || '';
            }
        };

        document.addEventListener('click', (event) => {
            const trigger = event.target.closest('[data-quick-view]');

            if (! trigger) {
                return;
            }

            fill(trigger);

            if (typeof bootstrap === 'undefined' || ! bootstrap.Modal) {
                return;
            }

            event.preventDefault();
            bootstrap.Modal.getOrCreateInstance(modal).show();
        });

        modal.addEventListener('show.bs.modal', (event) => {
            const trigger = event.relatedTarget?.closest?.('[data-quick-view]') || event.relatedTarget;

            if (trigger?.dataset?.productName) {
                fill(trigger);
            }
        });
    })();
</script>
