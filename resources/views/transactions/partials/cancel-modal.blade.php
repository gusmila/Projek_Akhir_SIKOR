<style>
    dialog.transaction-dialog {
        width: min(460px, calc(100vw - 32px));
        padding: 0;
        border: 0;
        border-radius: 14px;
        box-shadow: 0 24px 64px rgba(15, 23, 42, 0.35);
    }

    dialog.transaction-dialog::backdrop {
        background: rgba(15, 23, 42, 0.55);
    }

    .transaction-dialog-body {
        padding: 22px;
    }

    .transaction-dialog-body p {
        margin: 10px 0 20px;
        line-height: 1.55;
    }
</style>

<dialog id="cancel-transaction-dialog" class="transaction-dialog" aria-labelledby="cancel-transaction-title">
    <form id="cancel-transaction-form" method="POST">
        @csrf
        <div class="transaction-dialog-body">
            <h2 id="cancel-transaction-title">Batalkan transaksi?</h2>
            <p class="muted">
                Transaksi <strong id="cancel-transaction-number">—</strong> akan ditandai sebagai dibatalkan.
                Data tetap tersimpan di riwayat, tetapi tidak lagi dihitung dalam saldo.
            </p>
            <div class="actions">
                <button class="btn danger" type="submit">Ya, batalkan</button>
                <button class="btn secondary" type="button" data-close-dialog>Kembali</button>
            </div>
        </div>
    </form>
</dialog>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        var dialog = document.getElementById('cancel-transaction-dialog');
        var form = document.getElementById('cancel-transaction-form');
        var number = document.getElementById('cancel-transaction-number');

        if (!dialog || !form || !number) {
            return;
        }

        document.querySelectorAll('[data-cancel-transaction]').forEach(function (button) {
            button.addEventListener('click', function () {
                form.action = button.dataset.action;
                number.textContent = button.dataset.number || '—';
                dialog.showModal();
            });
        });

        dialog.querySelectorAll('[data-close-dialog]').forEach(function (button) {
            button.addEventListener('click', function () {
                dialog.close();
            });
        });
    });
</script>
