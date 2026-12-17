        </div>
    </div>
</div>

<!-- Delete Confirmation Modal -->
<div class="modal fade" id="cdDeleteModal" tabindex="-1" aria-labelledby="cdDeleteModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow rounded-4">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title fw-bold text-danger" id="cdDeleteModalLabel">
                    <i class="fa-solid fa-triangle-exclamation me-2"></i>ยืนยันการลบข้อมูล
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body py-3">
                <p class="mb-1 text-secondary" id="cdDeleteModalText">คุณต้องการลบรายการนี้ใช่หรือไม่?</p>
                <small class="text-muted">การดำเนินการนี้ไม่สามารถย้อนกลับได้</small>
            </div>
            <div class="modal-footer border-0 pt-0">
                <button type="button" class="btn btn-outline-secondary btn-sm px-3" data-bs-dismiss="modal">ยกเลิก</button>
                <button type="button" class="btn btn-danger btn-sm px-3" id="cdConfirmDeleteBtn">
                    <i class="fa-solid fa-trash me-1"></i>ยืนยันการลบ
                </button>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= e(url('assets/js/admin.js?v=3')) ?>"></script>
</body>
</html>
