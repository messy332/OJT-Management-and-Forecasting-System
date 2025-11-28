document.addEventListener('DOMContentLoaded', function () {
  const farmerFilter = document.getElementById('farmer_filter');
  const cropSel = document.getElementById('crop_id');
  const dateInp = document.getElementById('log_date');
  const activitySel = document.getElementById('activity_type');
  const desc = document.getElementById('description');
  const cost = document.getElementById('cost');
  const weather = document.getElementById('weather_condition');
  const stage = document.getElementById('growth_stage');
  const obs = document.getElementById('observations');

  const cropHint = document.getElementById('cropHint');
  const activityHint = document.getElementById('activityHint');
  const descHint = document.getElementById('descHint');
  const obsHint = document.getElementById('obsHint');
  const descCount = document.getElementById('descCount');
  const obsCount = document.getElementById('obsCount');

  function hide(el) { if (el) { el.classList.add('hidden'); el.textContent = ''; } }
  function show(el, msg) { if (el) { el.textContent = msg; el.classList.remove('hidden'); } }

  // Farmer filter functionality
  if (farmerFilter && cropSel) {
    farmerFilter.addEventListener('change', function () {
      const selectedFarmerId = this.value;
      const options = cropSel.querySelectorAll('option');

      // Reset crop selection
      cropSel.value = '';

      // Show/hide options based on farmer
      options.forEach(option => {
        if (!option.value) {
          // Keep the placeholder option
          option.style.display = '';
          return;
        }

        const optionFarmerId = option.getAttribute('data-farmer');

        if (!selectedFarmerId || optionFarmerId === selectedFarmerId) {
          option.style.display = '';
        } else {
          option.style.display = 'none';
        }
      });

      // Show/hide optgroups based on visible options
      const optgroups = cropSel.querySelectorAll('optgroup');
      optgroups.forEach(optgroup => {
        const visibleOptions = Array.from(optgroup.querySelectorAll('option')).filter(
          opt => opt.style.display !== 'none'
        );
        optgroup.style.display = visibleOptions.length > 0 ? '' : 'none';
      });
    });
  }

  // Activity type to growth stage mapping (1-10 scale)
  const activityToGrowthStage = {
    'land_preparation': 1,           // Land Preparation - Stage 1
    'seed_preparation_nursery': 2,   // Seed Preparation & Nursery - Stage 2
    'transplanting_seeding': 3,      // Transplanting/Seeding - Stage 3
    'watering_irrigation': 5,        // Watering/Irrigation - Stage 5 (vegetative)
    'fertilization': 5,              // Fertilization - Stage 5 (vegetative)
    'weeding': 6,                    // Weeding - Stage 6 (tillering)
    'pest_disease_management': 7,    // Pest & Disease - Stage 7 (reproductive)
    'panicle_flowering_care': 8,     // Panicle/Flowering - Stage 8 (flowering)
    'preharvest_drainage': 9,        // Pre-Harvest Drainage - Stage 9 (maturation)
    'harvesting': 10                 // Harvesting - Stage 10 (ready)
  };

  // Auto-calculate growth stage based on activity type
  function updateGrowthStage() {
    const selectedActivity = activitySel?.value;
    if (selectedActivity && activityToGrowthStage[selectedActivity]) {
      if (stage) {
        stage.value = activityToGrowthStage[selectedActivity];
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

  // Update growth stage when activity type changes
  activitySel?.addEventListener('change', function () {
    updateGrowthStage();
    validateActivity();
  });

  function validateActivity() {
    hide(activityHint);
    if (!activitySel || !activitySel.value) {
      show(activityHint, 'Activity type is required.');
    }
  }

  function validateCrop() {
    hide(cropHint);
    if (!cropSel || !cropSel.value) {
      show(cropHint, 'Please select a rice variety.');
    }
  }

  cropSel?.addEventListener('change', validateCrop);

  // Initialize
  updateGrowthStage();
  validateDesc();
  validateObs();
  validateCrop();
  validateActivity();
});
