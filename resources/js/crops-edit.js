document.addEventListener('DOMContentLoaded', function() {
  const planting = document.getElementById('planting_date');
  const harvest = document.getElementById('expected_harvest_date');
  const plantingHint = document.getElementById('plantingHint');
  const harvestHint = document.getElementById('harvestHint');
  const actual = document.getElementById('actual_harvest_date');
  const actualHarvestHint = document.getElementById('actualHarvestHint');
  const notes = document.getElementById('notes');
  const cropName = document.getElementById('crop_name');
  const variety = document.getElementById('variety');
  const harvestSuggestWrap = document.getElementById('harvestSuggestWrap');
  const harvestSuggest = document.getElementById('harvestSuggest');
  const applyHarvestSuggest = document.getElementById('applyHarvestSuggest');
  const areaPlanted = document.getElementById('area_planted');

  // Use UTC-only dates to avoid timezone off-by-one issues
  const now = new Date();
  const todayUTC = new Date(Date.UTC(now.getUTCFullYear(), now.getUTCMonth(), now.getUTCDate()));
  const todayStr = todayUTC.toISOString().slice(0,10);
  if (planting) planting.min = todayStr; // Disallow past planting dates
  if (harvest) harvest.min = todayStr;   // Will be overridden by planting+1
  if (actual) actual.min = todayStr;     // Actual harvest cannot be in the past

  const cropRules = {
    'Rice': 120,
    'Corn': 100,
    'Tomato': 100,
    'Lettuce': 45,
    'Carrot': 110,
    'Eggplant': 100,
    'Cabbage': 110
  };
  const cropVarietyRules = {
    'rice:ir64': 115,
    'tomato:cherry tomato': 95,
    'corn:yellow corn': 105
  };
  function normalizedName(v){ return (v || '').trim().toLowerCase(); }
  function ruleDaysFor(name, variety){
    const cropKey = Object.keys(cropRules).find(k => k.toLowerCase() === normalizedName(name));
    const v = normalizedName(variety);
    const c = normalizedName(name);
    const cvKey = `${c}:${v}`;
    if (cropVarietyRules[cvKey] != null) return cropVarietyRules[cvKey];
    return cropKey ? cropRules[cropKey] : null;
  }
  function parseDate(v){
    if (!v) return null;
    const [y,m,d] = v.split('-').map(Number);
    const dt = new Date(Date.UTC(y, (m||1)-1, d||1));
    return isNaN(dt.getTime()) ? null : dt;
  }
  function daysInMonthUTC(y, m){ return new Date(Date.UTC(y, m+1, 0)).getUTCDate(); }
  function addMonthsUTC(date, months){
    const y = date.getUTCFullYear();
    const m = date.getUTCMonth();
    const d = date.getUTCDate();
    const tm = m + months;
    const ty = y + Math.floor(tm / 12);
    const tmon = ((tm % 12) + 12) % 12;
    const dim = daysInMonthUTC(ty, tmon);
    const td = Math.min(d, dim);
    return new Date(Date.UTC(ty, tmon, td));
  }
  function addDays(date, days){ const d = new Date(date.getTime()); d.setUTCDate(d.getUTCDate() + days); return d; }
  function fmt(d){ return d.toISOString().slice(0,10); }
  function daysBetween(a, b){
    const A = Date.UTC(a.getUTCFullYear(), a.getUTCMonth(), a.getUTCDate());
    const B = Date.UTC(b.getUTCFullYear(), b.getUTCMonth(), b.getUTCDate());
    return Math.floor((B - A) / (1000*60*60*24));
  }

  function validateDates(){
    if (plantingHint){ plantingHint.classList.add('hidden'); plantingHint.textContent=''; }
    if (harvestHint){ harvestHint.classList.add('hidden'); harvestHint.textContent=''; }
    if (harvestSuggestWrap){ harvestSuggestWrap.classList.add('hidden'); harvestSuggest.textContent=''; }
    if (actualHarvestHint){ actualHarvestHint.classList.add('hidden'); actualHarvestHint.textContent=''; }
    // Keep min restriction on Actual Harvest (today or future)

    const p = parseDate(planting?.value);
    const h = parseDate(harvest?.value);
    const a = parseDate(actual?.value);

    if (p){
      const minHarvest = addDays(p, 1);
      if (harvest) harvest.min = fmt(minHarvest);
      // Do not set a min on Actual; allow selection and show hint instead
      if (p < parseDate(todayStr)){
        if (plantingHint){ plantingHint.textContent = 'Planting date cannot be in the past.'; plantingHint.classList.remove('hidden'); }
      }
    }

    const daysRule = ruleDaysFor(cropName?.value, variety?.value);
    if (p && daysRule){
      const effectiveDays = Math.max(daysRule, 90);
      const suggested = addDays(p, effectiveDays);
      const s = fmt(suggested);
      if (harvestSuggest){ harvestSuggest.textContent = `Suggested based on crop${(variety&&variety.value)?' & variety':''} (${effectiveDays} days): ${s}`; }
      harvestSuggestWrap?.classList.remove('hidden');
      if (applyHarvestSuggest){ applyHarvestSuggest.onclick = () => { if (harvest) harvest.value = s; validateDates(); }; }
    } else if (p && !daysRule) {
      const suggested = addDays(p, 90);
      const s = fmt(suggested);
      if (harvestSuggest){ harvestSuggest.textContent = `Suggested default (90 days): ${s}`; }
      harvestSuggestWrap?.classList.remove('hidden');
      if (applyHarvestSuggest){ applyHarvestSuggest.onclick = () => { if (harvest) harvest.value = s; validateDates(); }; }
    }

    if (p && h){
      if (fmt(p) === fmt(h)){
        if (harvestHint){ harvestHint.textContent = 'Harvest date must be after planting date (not the same day).'; harvestHint.classList.remove('hidden'); }
      } else if (h <= p){
        if (harvestHint){ harvestHint.textContent = 'Harvest date must be after the planting date.'; harvestHint.classList.remove('hidden'); }
      } else {
        const diff = daysBetween(p, h);
        if (diff < 90 && harvestHint){ harvestHint.textContent = 'Harvest date should be at least 90 days after the planting date.'; harvestHint.classList.remove('hidden'); }
      }
    }

    // Actual Harvest validations: after planting, >= 3 months, not in the future
    if (p && a){
      if (fmt(p) === fmt(a)){
        if (actualHarvestHint){ actualHarvestHint.textContent = 'Actual harvest date must be after planting date (not the same day).'; actualHarvestHint.classList.remove('hidden'); }
      } else if (a <= p){
        if (actualHarvestHint){ actualHarvestHint.textContent = 'Actual harvest date must be after the planting date.'; actualHarvestHint.classList.remove('hidden'); }
      } else if (a > parseDate(todayStr)){
        if (actualHarvestHint){ actualHarvestHint.textContent = 'Actual harvest date cannot be in the future.'; actualHarvestHint.classList.remove('hidden'); }
      } else {
        const minActual = addMonthsUTC(p, 3);
        if (a < minActual && actualHarvestHint){ actualHarvestHint.textContent = 'Actual harvest date should be at least 3 months after the planting date.'; actualHarvestHint.classList.remove('hidden'); }
      }
    }
  }

  planting?.addEventListener('change', validateDates);
  planting?.addEventListener('input', validateDates);
  harvest?.addEventListener('change', validateDates);
  harvest?.addEventListener('input', validateDates);
  actual?.addEventListener('change', validateDates);
  actual?.addEventListener('input', validateDates);
  cropName?.addEventListener('input', validateDates);
  variety?.addEventListener('input', validateDates);
  validateDates();

  // Name/Variety: letters only, single spaces, title-case
  function formatWords(v){
    v = v.replace(/[^A-Za-z ]+/g, '');
    v = v.replace(/\s+/g, ' ').trim();
    v = v.split(' ').filter(Boolean).map(w => w.charAt(0).toUpperCase() + w.slice(1).toLowerCase()).join(' ');
    return v;
  }
  cropName?.addEventListener('input', () => {
    const pos = cropName.selectionStart;
    const formatted = formatWords(cropName.value);
    cropName.value = formatted;
    cropName.setSelectionRange(pos, pos);
  });
  variety?.addEventListener('input', () => {
    const pos = variety.selectionStart;
    const formatted = formatWords(variety.value);
    variety.value = formatted;
    variety.setSelectionRange(pos, pos);
  });

  // Area planted validation - numbers and decimal only
  function sanitizeArea(v) {
    v = v.replace(/[^\d.]/g, '');
    const parts = v.split('.');
    if (parts.length > 2) {
      v = parts[0] + '.' + parts.slice(1).join('');
    }
    v = v.replace(/^(\d{0,6})(?:\.(\d{0,2})?)?.*$/, (m, a, b) => b !== undefined ? (a + '.' + b) : a);
    return v;
  }

  areaPlanted?.addEventListener('input', () => {
    const pos = areaPlanted.selectionStart;
    const original = areaPlanted.value;
    const sanitized = sanitizeArea(original);
    areaPlanted.value = sanitized;
    
    // Adjust cursor position
    const diff = original.length - sanitized.length;
    areaPlanted.setSelectionRange(pos - diff, pos - diff);
  });

  // Notes: live counter and sentence-case on blur
  function updateNotesCount(){
    if (!notes) return;
    if (notes.value.length > 1000) notes.value = notes.value.slice(0, 1000);
    const c = document.getElementById('notesCount');
    if (c) c.textContent = notes.value.length;
  }
  function formatNotes(){
    if (!notes) return;
    let lines = notes.value.split(/\r?\n/).map(line => {
      line = line.replace(/\s+/g, ' ').trim();
      if (line.length === 0) return line;
      return line.charAt(0).toUpperCase() + line.slice(1);
    });
    notes.value = lines.join('\n');
    updateNotesCount();
  }
  if (notes){
    notes.addEventListener('input', updateNotesCount);
    notes.addEventListener('blur', formatNotes);
    updateNotesCount();
  }
});
