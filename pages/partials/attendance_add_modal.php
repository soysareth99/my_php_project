    <div class="modal fade" id="addAttendanceModal" tabindex="-1" aria-hidden="true">
      <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title"><i class="bi bi-plus-circle me-2"></i>Add Attendance</h5>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
          </div>

          <form method="post" action="../backend/attendance/add_attendance.php">
            <div class="modal-body">

              <!-- keep filters after redirect -->
              <input type="hidden" name="return_date" value="<?= h($date) ?>">
              <input type="hidden" name="return_q" value="<?= h($q) ?>">

              <div class="row g-3">
                <div class="col-12 col-md-6">
                  <label class="form-label">Employee <span class="text-danger">*</span></label>
                  <select name="employee_id" class="form-select" required>
                    <option value="">-- Select Employee --</option>
                    <?php foreach($employees as $e): ?>
                      <option value="<?= (int)$e['employee_id'] ?>">
                        <?= h($e['employee_name']) ?> (<?= h($e['employee_code']) ?>) - <?= h($e['department_name'] ?? '—') ?>
                      </option>
                    <?php endforeach; ?>
                  </select>
                </div>

                <div class="col-12 col-md-6">
                  <label class="form-label">Attendance Date <span class="text-danger">*</span></label>
                  <input type="date" name="attendance_date" class="form-control" required value="<?= h($date) ?>">
                </div>

                <div class="col-12 col-md-4">
                  <label class="form-label">Check-in</label>
                  <input type="time" name="check_in" class="form-control">
                </div>

                <div class="col-12 col-md-4">
                  <label class="form-label">Check-out</label>
                  <input type="time" name="check_out" class="form-control">
                </div>

                <div class="col-12 col-md-4">
                  <label class="form-label">Status</label>
                  <select name="status" class="form-select">
                    <option value="Present">Present</option>
                    <option value="Late">Late</option>
                    <option value="Absent">Absent</option>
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