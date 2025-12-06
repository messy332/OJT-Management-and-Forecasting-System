document.addEventListener('DOMContentLoaded', function(){
  const cropSel = document.getElementById('crop_id');
  const dateInp = document.getElementById('log_date');
  const activitySel = document.getElementById('activity_type');
  const desc = document.getElementById('description');
  const cost = document.getElementById('cost');
  const weather = document.getElementById('weather_condition');
  const stage = document.getElementById('growth_stage');
  const obs = document.getElementById('observations');
  const applyBtn = document.getElementById('applyActivityBtn');

  // Activity type to growth stage mapping (must match create.js)
  const activityToGrowthStage = {
    'land_preparation': 1,
    'seed_preparation_nursery': 2,
    'transplanting_seeding': 3,
    'watering_irrigation': 4,
    'fertilization': 5,
    'weeding': 6,
    'pest_disease_management': 7,
    'panicle_flowering_care': 8,
    'preharvest_drainage': 9,
    'harvesting': 10,
  };

  const cropHint = document.getElementById('cropHint');
  const dateHint = document.getElementById('dateHint');
  const activityHint = document.getElementById('activityHint');
  const descHint = document.getElementById('descHint');
  const costHint = document.getElementById('costHint');
  const weatherHint = document.getElementById('weatherHint');
  const stageHint = document.getElementById('stageHint');
  const obsHint = document.getElementById('obsHint');
  const descCount = document.getElementById('descCount');
  const obsCount = document.getElementById('obsCount');

  function hide(el){ if(el){ el.classList.add('hidden'); el.textContent=''; } }
  function show(el, msg){ if(el){ el.textContent = msg; el.classList.remove('hidden'); } }

  function setDateHints(){
    hide(dateHint);
    const opt = cropSel?.selectedOptions?.[0];
    if (!opt) return;
    const planting = opt.getAttribute('data-planting');
    const actual = opt.getAttribute('data-actual');
    // No min/max set to avoid blocking calendar selection
    dateInp?.removeAttribute('min');
    dateInp?.removeAttribute('max');
    if (dateInp?.value){
      if (planting && dateInp.value < planting){
        show(dateHint, 'Activity date cannot be before the crop planting date.');
      } else if (actual && dateInp.value > actual){
        show(dateHint, 'Activity date cannot be after the crop harvest date.');
      }
    }
  }

  // Validate description - letters only, no numbers or special characters
  function validateDesc() {
    hide(descHint);
    if (!desc) return;

    const value = desc.value || '';
    const len = value.length;
    if (descCount) descCount.textContent = len;

    // Check for numbers
    if (/\d/.test(value)) {
      show(descHint, 'Numbers are not allowed in description');
      return;
    }

    // Check for special characters (allow letters, spaces, commas, periods, hyphens)
    if (/[^A-Za-z\s,.\-]/.test(value)) {
      show(descHint, 'Special characters (except ,.-) are not allowed in description');
      return;
    }

    // Ensure first character is uppercase
    if (value.length > 0 && value[0] !== value[0].toUpperCase()) {
      show(descHint, 'Description must start with a capital letter');
      return;
    }

    if (len < 10) {
      show(descHint, 'Description must be at least 10 characters.');
    } else if (len > 1000) {
      show(descHint, 'Description cannot exceed 1,000 characters.');
      desc.value = desc.value.slice(0, 1000);
      if (descCount) descCount.textContent = 1000;
    }
  }

  // Sanitize description input
  desc?.addEventListener('input', () => {
    const pos = desc.selectionStart;
    const original = desc.value;

    // Remove numbers
    let cleaned = original.replace(/\d/g, '');
    // Remove special characters except allowed ones
    cleaned = cleaned.replace(/[^A-Za-z\s,.\-]/g, '');

    desc.value = cleaned;

    // Adjust cursor position
    const diff = original.length - cleaned.length;
    desc.setSelectionRange(pos - diff, pos - diff);

    validateDesc();
  });

  // Validate observations - letters only, no numbers or special characters
  function validateObs() {
    hide(obsHint);
    if (!obs) return;

    const value = obs.value || '';
    const len = value.length;
    if (obsCount) obsCount.textContent = len;

    // Check for numbers
    if (/\d/.test(value)) {
      show(obsHint, 'Numbers are not allowed in observations');
      return;
    }

    // Check for special characters (allow letters, spaces, commas, periods, hyphens)
    if (/[^A-Za-z\s,.\-]/.test(value)) {
      show(obsHint, 'Special characters (except ,.-) are not allowed in observations');
      return;
    }

    // Ensure first character is uppercase
    if (value.length > 0 && value[0] !== value[0].toUpperCase()) {
      show(obsHint, 'Observations must start with a capital letter');
      return;
    }

    if (len > 1000) {
      show(obsHint, 'Observations cannot exceed 1,000 characters.');
      obs.value = obs.value.slice(0, 1000);
      if (obsCount) obsCount.textContent = 1000;
    }
  }

  // Sanitize observations input
  obs?.addEventListener('input', () => {
    const pos = obs.selectionStart;
    const original = obs.value;

    // Remove numbers
    let cleaned = original.replace(/\d/g, '');
    // Remove special characters except allowed ones
    cleaned = cleaned.replace(/[^A-Za-z\s,.\-]/g, '');

    obs.value = cleaned;

    // Adjust cursor position
    const diff = original.length - cleaned.length;
    obs.setSelectionRange(pos - diff, pos - diff);

    validateObs();
  });

  // Validate cost - numbers and decimal point only
  function sanitizeCost(v) {
    // Only allow digits and decimal point
    v = v.replace(/[^\d.]/g, '');
    
    // Ensure only one decimal point
    const parts = v.split('.');
    if (parts.length > 2) {
      v = parts[0] + '.' + parts.slice(1).join('');
    }
    
    // Limit to 8 digits before decimal and 2 digits after
    v = v.replace(/^(\d{0,8})(?:\.(\d{0,2})?)?.*$/, (m, a, b) => b !== undefined ? (a + '.' + b) : a);
    return v;
  }

  cost?.addEventListener('input', () => {
    const pos = cost.selectionStart;
    const original = cost.value;
    const sanitized = sanitizeCost(original);
    cost.value = sanitized;
    
    // Adjust cursor position
    const diff = original.length - sanitized.length;
    cost.setSelectionRange(pos - diff, pos - diff);
  });

  function validateStage(){
    hide(stageHint);
    if (!stage || stage.value==='') return;
    const v = Number(stage.value);
    if (v < 1 || v > 10){ show(stageHint, 'Growth stage must be between 1 and 10.'); }
  }

  function validateActivity(){
    hide(activityHint);
    if (!activitySel || !activitySel.value){ show(activityHint, 'Activity type is required.'); }
  }

  function validateCrop(){
    hide(cropHint);
    if (!cropSel || !cropSel.value){ show(cropHint, 'Please select a crop.'); }
  }

  // Apply button - auto-calculate growth stage based on activity type
  applyBtn?.addEventListener('click', function(e) {
    e.preventDefault();
    
    if (!activitySel || !activitySel.value) {
      alert('Please select an activity type first');
      return;
    }
    
    const selectedActivity = activitySel.value;
    if (activityToGrowthStage[selectedActivity]) {
      const newGrowthStage = activityToGrowthStage[selectedActivity];
      if (stage) {
        stage.value = newGrowthStage;
        validateStage();
      }
    }
  });

  cropSel?.addEventListener('change', setDateHints);
  dateInp?.addEventListener('change', setDateHints);
  dateInp?.addEventListener('input', setDateHints);
  stage?.addEventListener('input', validateStage);
  activitySel?.addEventListener('change', validateActivity);
  cropSel?.addEventListener('change', validateCrop);

  // init
  setDateHints();
  validateDesc();
  validateObs();
  validateStage();
});
