<div class="modal fade" id="addPositionModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">

      <div class="modal-header">
        <h5 class="modal-title">
          <i class="bi bi-plus-circle me-2"></i>Add Position
        </h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>

      <!-- ✅ action to backend -->
      <form method="post" action="../backend/position/add_position.php">
        <div class="modal-body">

          <div class="row g-3">
            <div class="col-12 col-md-6">
              <label class="form-label">Position Name <span class="text-danger">*</span></label>
              <input type="text"
                     name="position_name"
                     class="form-control"
                     required
                     placeholder="Example: Manager">
            </div>

            <div class="col-12 col-md-6">
              <label class="form-label">Base Salary ($) <span class="text-danger">*</span></label>
              <input type="number"
                     step="0.01"
                     min="0"
                     name="base_salary"
                     class="form-control"
                     required
                     placeholder="Example: 500">
            </div>
          </div>

        </div>

        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
          <button type="submit" class="btn btn-primary">
            <i class="bi bi-check2-circle me-1"></i> Save
          </button>
        </div>
      </form>

    </div>
  </div>
</div>
