<div class="modal fade" id="addEmployeeModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">
          <i class="bi bi-person-plus me-2"></i>Add Employee
        </h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>

      <!-- ✅ action fixed to backend -->
      <form method="post" action="../backend/employee/add_employee.php">
        <div class="modal-body">

          <div class="row g-3">
            <!-- Row 1 -->
            <div class="col-12 col-md-6">
              <label class="form-label">Employee Code</label>
              <input type="text"
                     name="employee_code"
                     class="form-control"
                     placeholder="Leave empty to auto-generate">
            </div>

            <div class="col-12 col-md-6">
              <label class="form-label">Employee Name <span class="text-danger">*</span></label>
              <input type="text"
                     name="employee_name"
                     class="form-control"
                     required
                     placeholder="Full name">
            </div>

            <!-- Row 2 -->
            <div class="col-12 col-md-6">
              <label class="form-label">Gender</label>
              <select name="gender" class="form-select">
                <option value="Male">Male</option>
                <option value="Female">Female</option>
                <option value="Other">Other</option>
              </select>
            </div>

            <div class="col-12 col-md-6">
              <label class="form-label">Date of Birth</label>
              <input type="date" name="dob" class="form-control">
            </div>

            <!-- Row 3 -->
            <div class="col-12 col-md-6">
              <label class="form-label">Hire Date</label>
              <input type="date" name="hire_date" class="form-control">
            </div>

            <div class="col-12 col-md-6">
              <label class="form-label">Department</label>
              <select name="department_id" class="form-select">
                <option value="">-- Select Department --</option>
                <?php foreach($departments as $d): ?>
                  <option value="<?= (int)$d['department_id'] ?>">
                    <?= h($d['department_name']) ?>
                  </option>
                <?php endforeach; ?>
              </select>
            </div>

            <!-- Row 4 (Full width) -->
            <div class="col-12">
              <label class="form-label">Position</label>
              <select name="position_id" class="form-select">
                <option value="">-- Select Position --</option>
                <?php foreach($positions as $p): ?>
                  <option value="<?= (int)$p['position_id'] ?>">
                    <?= h($p['position_name']) ?> ($<?= number_format((float)$p['base_salary'], 2) ?>)
                  </option>
                <?php endforeach; ?>
              </select>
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
