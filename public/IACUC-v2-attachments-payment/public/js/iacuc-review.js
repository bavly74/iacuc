(function(){
function init(){
 const form=document.querySelector('.iacuc-shell #multiStepForm'); if(!form)return;
 const panels=Array.from(form.querySelectorAll('.form-step')), review=panels[10], list=document.getElementById('iacuc-review-sections'), confirm=document.getElementById('iacuc-confirm'); if(!review||!list)return;
 const titles=Array.from(form.querySelectorAll('.step-label')).map(x=>x.textContent.trim());
 function el(tag,cls,txt){const n=document.createElement(tag);if(cls)n.className=cls;if(txt!==undefined)n.textContent=txt;return n;}
 function label(input){const associated=input.labels&&input.labels[0];if(associated)return associated.textContent.trim();const group=input.closest('.form-group,.form-groub');const l=group&&group.querySelector('label');return l?l.textContent.trim():input.name;}
 function render(){list.replaceChildren();confirm.checked=false;
 panels.slice(0,10).forEach((panel,i)=>{
 const card=el('details','iacuc-review-card');card.open=i===0;const summary=el('summary','',`${i+1}. ${titles[i]}`);card.append(summary);
 const edit=el('button','btn btn-secondary','Edit section');edit.type='button';edit.addEventListener('click',()=>{for(let n=10;n>i;n--){const active=panels.find(p=>p.classList.contains('active'));const prev=active&&active.querySelector('.prev-step');if(prev)prev.click();}const active=panels[i];const target=active.querySelector('input:not([type=hidden]),select,textarea');if(target)target.focus();});card.append(edit);
 const grid=el('dl','iacuc-review-grid');const groups=new Map();
 panel.querySelectorAll('input,select,textarea').forEach(input=>{
 if(!input.name||input.disabled||input.type==='hidden'||input.closest('.d-none,[hidden]'))return;
 if(['radio','checkbox'].includes(input.type)&&!input.checked)return;
 let value=input.value, title=label(input);
 if(input.type==='file')value=Array.from(input.files).map(f=>f.name).join(', ');
 if(input.tagName==='SELECT')value=input.value?Array.from(input.selectedOptions).map(o=>o.textContent.trim()).join(', '):'';
 if(input.type==='radio'||input.type==='checkbox'){
 const group=input.closest('.form-group,.form-groub');const question=group&&group.querySelector('label');const option=input.labels&&input.labels[0];const row=input.closest('tr');
 if(row){title='Selected procedures';value=row.cells[1].textContent.trim();}else if(input.name==='pain_category'){title='Pain Category';value=option?option.querySelector('strong')?.textContent||option.textContent.trim():value;}else{title=question?question.textContent.trim():input.name;value=option?option.textContent.trim():value;}}
 const match=input.name.match(/^(supervisors|hazardous_chemicals)\[(\d+)\]/);if(match)title=`${match[1]==='supervisors'?'Supervisor':'Chemical'} ${Number(match[2])+1} · ${title}`;
 const key=input.name+'|'+title; if(!groups.has(key))groups.set(key,{title,values:[]});groups.get(key).values.push(value||'Not provided');
 });groups.forEach(({title,values})=>{const item=el('div','iacuc-review-value');item.append(el('dt','',title),el('dd','',values.join(', ')));grid.append(item);});card.append(grid);list.append(card);
 });}
 form.querySelectorAll('.iacuc-upload').forEach(input=>{input.addEventListener('change',()=>{const list=input.parentElement.querySelector('.iacuc-file-list');list.replaceChildren();Array.from(input.files).forEach(file=>list.append(el('div','iacuc-file-name',file.name+' · '+Math.ceil(file.size/1024)+' KB')));});});
 let wasActive=false;const sync=()=>{const active=review.classList.contains('active');if(active&&!wasActive){render();review.querySelector('h2').focus();}wasActive=active;};new MutationObserver(sync).observe(review,{attributes:true,attributeFilter:['class']});sync();
 // No POST endpoint exists in the supplied controller. Prevent accidental submission in preview.
 form.addEventListener('submit',e=>{e.preventDefault();},true);
}
if(document.readyState==='loading')document.addEventListener('DOMContentLoaded',init);else init();})();
