<div class="modal fade" id="vitalModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg"><div class="modal-content">
    <form id="vitalForm">
      @csrf
      <input type="hidden" name="id" id="vital_id">
      <input type="hidden" name="patient_id" id="patient_id">
      <div class="modal-header"><h5 class="modal-title">Vital Sign</h5></div>
      <div class="modal-body">
        <div class="row">
          <div class="col-md-6"><label>Heart Rate</label><input type="number" name="heart_rate" id="heart_rate" class="form-control"></div>
          <div class="col-md-6"><label>Systolic BP</label><input type="number" name="systolic_bp" id="systolic_bp" class="form-control"></div>
          <div class="col-md-6"><label>Diastolic BP</label><input type="number" name="diastolic_bp" id="diastolic_bp" class="form-control"></div>
          <div class="col-md-6"><label>Temperature</label><input type="number" step="0.1" name="temperature" id="temperature" class="form-control"></div>
          <div class="col-md-6"><label>Oxygen Saturation</label><input type="number" step="0.1" name="oxygen_saturation" id="oxygen_saturation" class="form-control"></div>
          <div class="col-md-6"><label>BMI</label><input type="number" step="0.1" name="bmi" id="bmi" class="form-control"></div>
          <div class="col-md-6"><label>Height (cm)</label><input type="number" name="height_cm" id="height_cm" class="form-control"></div>
          <div class="col-md-6"><label>Weight (kg)</label><input type="number" name="weight_kg" id="weight_kg" class="form-control"></div>
        </div>
      </div>
      <div class="modal-footer">
        <button type="submit" class="btn btn-primary">Save</button>
      </div>
    </form>
  </div></div>
</div>
