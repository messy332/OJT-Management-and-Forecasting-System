document.addEventListener('DOMContentLoaded', function() {
  const planting = document.getElementById('planting_date');
  const harvest = document.getElementById('expected_harvest_date');
  const plantingHint = document.getElementById('plantingHint');
  const harvestHint = document.getElementById('harvestHint');
  const notes = document.getElementById('notes');
  const cropName = document.getElementById('crop_name');
  const variety = document.getElementById('variety');
  const harvestSuggestWrap = document.getElementById('harvestSuggestWrap');
  const harvestSuggest = document.getElementById('harvestSuggest');
  const applyHarvestSuggest = document.getElementById('applyHarvestSuggest');

  const today = new Date();
  const todayStr = today.toISOString().slice(0,10);
  if (planting) planting.min = todayStr; // Disallow past planting dates
  if (harvest) harvest.min = todayStr;   // Will be overridden by planting+1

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
  function parseDate(v){ const d = new Date(v); return isNaN(d.getTime()) ? null : d; }
  function addDays(date, days){ const d = new Date(date); d.setDate(d.getDate() + days); return d; }
  function fmt(d){ return d.toISOString().slice(0,10); }
  function daysBetween(a, b){ const ms = b.getTime() - a.getTime(); return Math.floor(ms / (1000*60*60*24)); }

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
  }

  planting?.addEventListener('change', validateDates);
  planting?.addEventListener('input', validateDates);
  harvest?.addEventListener('change', validateDates);
  harvest?.addEventListener('input', validateDates);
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
