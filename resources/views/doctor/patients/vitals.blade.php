<!-- Vital Sign Modal -->
<div class="modal fade" id="vitalModal" tabindex="-1" aria-labelledby="vitalModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <form id="vitalForm">
        @csrf
        <input type="hidden" name="id" id="vital_id">
        <input type="hidden" name="patient_id" id="vital_patient_id" value="{{ $patient->id }}">
        
        <div class="modal-header bg-primary text-white">
          <h5 class="modal-title" id="vitalModalLabel">Add Vital Sign</h5>
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>

        <div class="modal-body">
          <div class="row g-3">
            <div class="col-md-4">
              <label class="form-label">Heart Rate</label>
              <input type="number" name="heart_rate" class="form-control" id="heart_rate">
            </div>
            <div class="col-md-4">
              <label class="form-label">Systolic BP</label>
              <input type="number" name="systolic_bp" class="form-control" id="systolic_bp">
            </div>
            <div class="col-md-4">
              <label class="form-label">Diastolic BP</label>
              <input type="number" name="diastolic_bp" class="form-control" id="diastolic_bp">
            </div>
            <div class="col-md-4">
              <label class="form-label">Temperature (°C)</label>
              <input type="number" step="0.1" name="temperature" class="form-control" id="temperature">
            </div>
            <div class="col-md-4">
              <label class="form-label">Oxygen Saturation (%)</label>
              <input type="number" name="oxygen_saturation" class="form-control" id="oxygen_saturation">
            </div>
            <div class="col-md-4">
              <label class="form-label">BMI</label>
              <input type="number" step="0.1" name="bmi" class="form-control" id="bmi">
            </div>
            <div class="col-md-4">
              <label class="form-label">Height (cm)</label>
              <input type="number" name="height_cm" class="form-control" id="height_cm">
            </div>
            <div class="col-md-4">
              <label class="form-label">Weight (kg)</label>
              <input type="number" name="weight_kg" class="form-control" id="weight_kg">
            </div>
          </div>
        </div>

        <div class="modal-footer">
          <button type="submit" class="btn btn-success">Save</button>
        </div>
      </form>
    </div>
  </div>
</div>
