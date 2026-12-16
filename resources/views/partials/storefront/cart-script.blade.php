<style>
    .cart-notice {
        position: fixed;
        left: 50%;
        bottom: 24px;
        z-index: 2000;
        max-width: min(420px, calc(100vw - 32px));
        padding: 14px 18px;
        border-radius: 8px;
        background: #1d503d;
        color: #fff;
        font-size: 14px;
        line-height: 20px;
        text-align: center;
        box-shadow: 0 8px 24px rgba(0, 0, 0, 0.18);
        opacity: 0;
        transform: translateX(-50%) translateY(12px);
        pointer-events: none;
        transition: opacity 0.2s ease, transform 0.2s ease;
    }

    .cart-notice.is-visible {
        opacity: 1;
        transform: translateX(-50%) translateY(0);
    }
</style>
<div id="cart-notice" class="cart-notice" role="status" hidden></div>
<script>
    (function () {
        const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
        const drawerBody = document.getElementById('cart-drawer-body');
        const notice = document.getElementById('cart-notice');
        let noticeTimer = 0;

        const showNotice = (message) => {
            if (!notice) {
                return;
            }

            notice.textContent = message;
            notice.hidden = false;
            notice.classList.add('is-visible');
            window.clearTimeout(noticeTimer);
            noticeTimer = window.setTimeout(() => {
                notice.classList.remove('is-visible');
                noticeTimer = window.setTimeout(() => {
                    notice.hidden = true;
                }, 200);
            }, 2500);
        };
        const checkoutLines = document.getElementById('checkout-lines');
        const counts = () => document.querySelectorAll('[data-cart-count]');

        const apply = (data) => {
            counts().forEach((node) => {
                node.textContent = String(data.count);
                node.hidden = data.count < 1;
            });

            if (drawerBody && typeof data.html === 'string') {
                drawerBody.innerHTML = data.html;
            }

            if (checkoutLines && typeof data.checkout === 'string') {
                checkoutLines.innerHTML = data.checkout;
            }

            const form = document.getElementById('checkout-form');

            if (form) {
                form.classList.toggle('d-none', data.count < 1);
            }

            const empty = document.getElementById('checkout-empty');

            if (empty) {
                empty.classList.toggle('d-none', data.count > 0);
            }
        };

        const send = async (url, method, body) => {
            const response = await fetch(url, {
                method,
                headers: {
                    Accept: 'application/json',
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': token ?? '',
                    'X-Requested-With': 'XMLHttpRequest',
                },
                body: body ? JSON.stringify(body) : undefined,
            });

            if (!response.ok) {
                return null;
            }

            return response.json();
        };

        document.addEventListener('click', async (event) => {
            const add = event.target.closest('[data-add-cart]');
            const change = event.target.closest('[data-cart-qty], [data-cart-remove]');
            const trigger = add || change;

            if (!trigger || !drawerBody) {
                return;
            }

            event.preventDefault();
            const base = drawerBody.dataset.cartBase;
            let data = null;

            if (add) {
                data = await send(base, 'POST', {
                    product_id: Number(add.dataset.productId),
                    quantity: 1,
                });
            } else if (event.target.closest('[data-cart-remove]')) {
                data = await send(`${base}/${change.dataset.productId}`, 'DELETE');
            } else {
                data = await send(`${base}/${change.dataset.productId}`, 'PATCH', {
                    quantity: Number(change.dataset.qty),
                });
            }

            if (!data) {
                return;
            }

            apply(data);

            if (add) {
                showNotice('In den Warenkorb gelegt');
            }
        });

        const sameAddress = document.getElementById('deliver-to-billing');
        const delivery = document.getElementById('delivery-address');

        if (sameAddress && delivery) {
            const toggle = () => delivery.classList.toggle('d-none', sameAddress.checked);
            sameAddress.addEventListener('change', toggle);
            toggle();
        }
    })();
</script>
