<div class="modal fade" id="editDepartmentModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">

      <div class="modal-header">
        <h5 class="modal-title">
          <i class="bi bi-pencil-square me-2"></i>Edit Department
        </h5>
        <button type="button"
                class="btn-close btn-close-white"
                data-bs-dismiss="modal"></button>
      </div>

      <!-- ✅ action to backend -->
      <form method="post" action="../backend/department/edit_department.php">
        <div class="modal-body">

          <!-- hidden id -->
          <input type="hidden"
                 name="department_id"
                 id="edit_department_id">

          <div class="mb-3">
            <label class="form-label">
              Department Name <span class="text-danger">*</span>
            </label>
            <input type="text"
                   name="department_name"
                   id="edit_department_name"
                   class="form-control"
                   required
                   placeholder="Department name">
          </div>

        </div>

        <div class="modal-footer">
          <button type="button"
                  class="btn btn-secondary"
                  data-bs-dismiss="modal">
            Cancel
          </button>

          <button type="submit"
                  class="btn btn-primary">
            <i class="bi bi-check2-circle me-1"></i> Update
          </button>
        </div>
      </form>

    </div>
  </div>
</div>
