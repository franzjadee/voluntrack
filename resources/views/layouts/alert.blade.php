<!-- Universal Confirmation Modal -->
<div id="alert-container" style="position: fixed; top: 0; left: 0; width: 100%; z-index: 2000;">
  <div class="modal fade" id="confirmModal" tabindex="-1" aria-labelledby="confirmModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content shadow-lg">
            <div class="modal-header">
                <h5 class="modal-title fw-bold" id="confirmModalLabel">Confirm Action</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p id="confirmMessage" class="mb-0">Are you sure you want to proceed?</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-danger" id="confirmYesBtn">Yes, Continue</button>
            </div>
        </div>
    </div>
  </div>
</div>

<script>
function showConfirmModal(message, onConfirm) {
    const modal = new bootstrap.Modal(document.getElementById('confirmModal'));
    const msg = document.getElementById('confirmMessage');
    const yesBtn = document.getElementById('confirmYesBtn');

    msg.textContent = message;

    const newYesBtn = yesBtn.cloneNode(true);
    yesBtn.parentNode.replaceChild(newYesBtn, yesBtn);

    newYesBtn.addEventListener('click', () => {
        modal.hide();
        onConfirm();
    });

    modal.show();
}
</script>
