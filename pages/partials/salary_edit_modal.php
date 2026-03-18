    <div class="modal fade" id="editSalaryModal" tabindex="-1" aria-hidden="true">
      <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title"><i class="bi bi-pencil-square me-2"></i>Edit Salary</h5>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
          </div>

          <form method="post" action="../backend/salary/edit_salary.php">
            <div class="modal-body">
              <input type="hidden" name="salary_id" id="edit_salary_id">
              <input type="hidden" name="return_month_year" value="<?= h($month_year) ?>">
              <input type="hidden" name="return_q" value="<?= h($q) ?>">

              <div class="row g-3">
                <div class="col-12 col-md-6">
                  <label class="form-label">Employee</label>
                  <select name="employee_id" id="edit_employee_id" class="form-select" required>
                    <?php foreach($employees as $e): ?>
                      <option value="<?= (int)$e['employee_id'] ?>"><?= h($e['employee_name']) ?> (<?= h($e['employee_code']) ?>)</option>
                    <?php endforeach; ?>
                  </select>
                </div>

                <div class="col-12 col-md-6">
                  <label class="form-label">Month-Year</label>
                  <input type="month" name="month_year" id="edit_month_year" class="form-control" required>
                </div>

                <div class="col-12 col-md-3">
                  <label class="form-label">Basic</label>
                  <input type="number" step="0.01" min="0" name="basic_salary" id="edit_basic_salary" class="form-control" required>
                </div>

                <div class="col-12 col-md-3">
                  <label class="form-label">Bonus</label>
                  <input type="number" step="0.01" min="0" name="bonus" id="edit_bonus" class="form-control">
                </div>

                <div class="col-12 col-md-3">
                  <label class="form-label">Deduction</label>
                  <input type="number" step="0.01" min="0" name="deduction" id="edit_deduction" class="form-control">
                </div>

                <div class="col-12 col-md-3">
                  <label class="form-label">Net</label>
                  <input type="number" step="0.01" min="0" name="net_salary" id="edit_net_salary" class="form-control" required readonly>
                </div>

                <div class="col-12 col-md-6">
                  <label class="form-label">Paid Date</label>
                  <input type="date" name="paid_date" id="edit_paid_date" class="form-control">
                </div>
              </div>

            </div>

            <div class="modal-footer">
              <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
              <button type="submit" class="btn btn-primary">
                <i class="bi bi-check2-circle me-1"></i> Update
              </button>
            </div>
          </form>

        </div>
      </div>
    </div>