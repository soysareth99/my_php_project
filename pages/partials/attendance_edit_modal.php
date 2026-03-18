    <div class="modal fade" id="editAttendanceModal" tabindex="-1" aria-hidden="true">
      <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title"><i class="bi bi-pencil-square me-2"></i>Edit Attendance</h5>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
          </div>

          <form method="post" action="../backend/attendance/edit_attendance.php">
            <div class="modal-body">

              <input type="hidden" name="attendance_id" id="edit_attendance_id">
              <input type="hidden" name="return_date" value="<?= h($date) ?>">
              <input type="hidden" name="return_q" value="<?= h($q) ?>">

              <div class="row g-3">
                <div class="col-12 col-md-6">
                  <label class="form-label">Attendance Date</label>
                  <input type="date" name="attendance_date" id="edit_attendance_date" class="form-control" required>
                </div>

                <div class="col-12 col-md-3">
                  <label class="form-label">Check-in</label>
                  <input type="time" name="check_in" id="edit_check_in" class="form-control">
                </div>

                <div class="col-12 col-md-3">
                  <label class="form-label">Check-out</label>
                  <input type="time" name="check_out" id="edit_check_out" class="form-control">
                </div>

                <div class="col-12 col-md-6">
                  <label class="form-label">Status</label>
                  <select name="status" id="edit_status" class="form-select">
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
                <i class="bi bi-check2-circle me-1"></i> Update
              </button>
            </div>
          </form>

        </div>
      </div>
    </div>