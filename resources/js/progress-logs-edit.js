document.addEventListener('DOMContentLoaded', function(){
  const cropSel = document.getElementById('crop_id');
  const dateInp = document.getElementById('log_date');
  const activitySel = document.getElementById('activity_type');
  const desc = document.getElementById('description');
  const cost = document.getElementById('cost');
  const weather = document.getElementById('weather_condition');
  const stage = document.getElementById('growth_stage');
  const obs = document.getElementById('observations');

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

  function validateDesc(){
    hide(descHint);
    if (!desc) return;
    const len = (desc.value||'').length;
    if (descCount) descCount.textContent = len;
    if (len < 10){ show(descHint, 'Description must be at least 10 characters.'); }
    else if (len > 1000){ show(descHint, 'Description cannot exceed 1,000 characters.'); desc.value = desc.value.slice(0,1000); if (descCount) descCount.textContent = 1000; }
  }

  function validateCost(){
    hide(costHint);
    if (!cost || cost.value==='') return;
    const v = Number(cost.value);
    if (isNaN(v) || v < 0){ show(costHint, 'Cost cannot be negative.'); }
    else if (v > 100000){ show(costHint, 'Cost cannot exceed 100,000.'); }
  }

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

  cropSel?.addEventListener('change', setDateHints);
  dateInp?.addEventListener('change', setDateHints);
  dateInp?.addEventListener('input', setDateHints);
  desc?.addEventListener('input', validateDesc);
  cost?.addEventListener('input', validateCost);
  stage?.addEventListener('input', validateStage);
  activitySel?.addEventListener('change', validateActivity);
  cropSel?.addEventListener('change', validateCrop);
  obs?.addEventListener('input', () => {
    if (!obsCount) return;
    let len = (obs.value||'').length;
    if (len > 1000) { obs.value = obs.value.slice(0,1000); len = 1000; }
    obsCount.textContent = len;
  });

  // init
  setDateHints();
  validateDesc();
  validateCost();
  validateStage();
  if (obs && obsCount) obsCount.textContent = (obs.value||'').length;
});
