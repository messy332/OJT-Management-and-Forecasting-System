document.addEventListener('DOMContentLoaded', function() {
  const planting = document.getElementById('planting_date');
  const harvest = document.getElementById('expected_harvest_date');
  const plantingHint = document.getElementById('plantingHint');
  const harvestHint = document.getElementById('harvestHint');
  const variety = document.getElementById('variety');
  const cropName = document.getElementById('crop_name');
  const harvestSuggestWrap = document.getElementById('harvestSuggestWrap');
  const harvestSuggest = document.getElementById('harvestSuggest');
  const applyHarvestSuggest = document.getElementById('applyHarvestSuggest');

  // Use UTC-only dates to avoid timezone off-by-one issues
  const now = new Date();
  const todayUTC = new Date(Date.UTC(now.getUTCFullYear(), now.getUTCMonth(), now.getUTCDate()));
  const todayStr = todayUTC.toISOString().slice(0,10);
  if (planting) planting.min = todayStr;
  if (harvest) harvest.min = todayStr;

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
  function addDays(date, days){
    const d = new Date(date.getTime());
    d.setUTCDate(d.getUTCDate() + days);
    return d;
  }
  function fmt(d){ return d.toISOString().slice(0,10); }
  function daysBetween(a, b){
    // Difference in whole UTC days
    const A = Date.UTC(a.getUTCFullYear(), a.getUTCMonth(), a.getUTCDate());
    const B = Date.UTC(b.getUTCFullYear(), b.getUTCMonth(), b.getUTCDate());
    return Math.floor((B - A) / (1000*60*60*24));
  }

  function validateDates(){
    if (plantingHint){ plantingHint.classList.add('hidden'); plantingHint.textContent=''; }
    if (harvestHint){ harvestHint.classList.add('hidden'); harvestHint.textContent=''; }
    if (harvestSuggestWrap){ harvestSuggestWrap.classList.add('hidden'); harvestSuggest.textContent=''; }

    const p = parseDate(planting?.value);
    const h = parseDate(harvest?.value);

    if (p){
      const minHarvest = addDays(p, 1);
      if (harvest) harvest.min = fmt(minHarvest);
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
    } else if (p && !daysRule){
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
      } else if (h < parseDate(todayStr)) {
        if (harvestHint){ harvestHint.textContent = 'Harvest date cannot be in the past.'; harvestHint.classList.remove('hidden'); }
      } else {
        const diff = daysBetween(p, h);
        if (diff < 90 && harvestHint){ harvestHint.textContent = 'Expected harvest date should be at least 90 days after the planting date.'; harvestHint.classList.remove('hidden'); }
      }
    }
  }

  planting?.addEventListener('change', validateDates);
  planting?.addEventListener('input', validateDates);
  harvest?.addEventListener('change', validateDates);
  harvest?.addEventListener('input', validateDates);
  cropName?.addEventListener('input', validateDates);
  variety?.addEventListener('input', validateDates);
  validateDates();
});
