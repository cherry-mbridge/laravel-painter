<div class="modal modal-blur fade" id="confirmModal" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-bold">確認</h5>
                <button type="button" class="btn-close" id="closeModal"></button>
            </div>
            <div class="modal-body p-4">
                {{ $message ?? '実行してもよろしいですか？' }}
            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" id="cancelModal">キャンセル</button>
                <button type="button" class="btn btn-primary" id="confirmSubmit">確認</button>
            </div>
        </div>
    </div>
</div>