(function(){
"use strict";
const TASK_KEY="focusMedTarefasV2",GOAL_KEY="focusMedMetasV2";
const $=id=>document.getElementById(id);
let tasks=[],goals=[],filter="all";
try{tasks=JSON.parse(localStorage.getItem(TASK_KEY)||"[]");}catch(e){tasks=[];}
try{goals=JSON.parse(localStorage.getItem(GOAL_KEY)||"[]");}catch(e){goals=[];}
if(!Array.isArray(tasks))tasks=[];if(!Array.isArray(goals))goals=[];
function persist(){localStorage.setItem(TASK_KEY,JSON.stringify(tasks));localStorage.setItem(GOAL_KEY,JSON.stringify(goals));render();}
function esc(v){return String(v??"").replace(/[&<>"']/g,c=>({"&":"&amp;","<":"&lt;",">":"&gt;",'"':"&quot;","'":"&#39;"}[c]));}
function toast(msg){$("toast").textContent=msg;$("toast").classList.add("show");setTimeout(()=>$("toast").classList.remove("show"),2500);}
function openModal(type,item){
 $("itemForm").reset();$("itemId").value=item?.id||"";$("itemType").value=type;
 const goal=type==="goal";
 $("modalTitle").textContent=item?(goal?"Editar meta":"Editar tarefa"):(goal?"Nova meta":"Nova tarefa");
 $("modalEyebrow").textContent=goal?"OBJETIVOS E CONQUISTAS":"ORGANIZE SUA ROTINA";
 $("priorityField").classList.toggle("hidden",goal);
 $("dateField").classList.toggle("hidden",goal);
 $("goalField").classList.toggle("hidden",!goal);
 $("itemTitle").value=item?.title||"";
 $("itemCategory").value=item?.category||"Estudos";
 $("itemPriority").value=item?.priority||"Média";
 $("itemDate").value=item?.date||"";
 $("itemProgress").value=item?.progress??0;
 $("itemDescription").value=item?.description||"";
 $("modalOverlay").classList.add("show");
}
function closeModal(){$("modalOverlay").classList.remove("show");}
function render(){
 const shown=tasks.filter(t=>filter==="all"||(filter==="pending"&&!t.done)||(filter==="done"&&t.done)).sort((a,b)=>(a.date||"9999").localeCompare(b.date||"9999"));
 $("taskList").innerHTML=shown.map(t=>`
 <article class="task-card ${t.done?"completed":""}">
 <input class="task-check" type="checkbox" data-check="${t.id}" ${t.done?"checked":""} aria-label="Concluir tarefa">
 <div class="task-body"><h3>${esc(t.title)}</h3><p>${esc(t.description||"Sem descrição")}</p>
 <div class="task-meta"><span class="tag">${esc(t.category)}</span><span class="tag ${t.priority==="Alta"?"high":t.priority==="Baixa"?"low":"medium"}">${esc(t.priority)}</span>${t.date?`<span class="task-date">Prazo: ${new Date(t.date+"T12:00:00").toLocaleDateString("pt-BR")}</span>`:""}</div></div>
 <div class="task-actions"><button class="icon-button" data-edit-task="${t.id}" aria-label="Editar">✎</button><button class="icon-button" data-delete-task="${t.id}" aria-label="Excluir">⌫</button></div>
 </article>`).join("");
 $("emptyTasks").style.display=tasks.length?"none":"block";
 $("taskList").style.display=shown.length?"grid":"none";
 const done=tasks.filter(t=>t.done).length,total=tasks.length,percent=total?Math.round(done/total*100):0;
 $("totalTasks").textContent=total;$("doneTasks").textContent=done;$("pendingTasks").textContent=total-done;
 $("progressPercent").textContent=percent+"%";$("progressBar").style.width=percent+"%";
 $("progressText").textContent=total?`${done} de ${total} tarefas concluídas. Continue avançando!`:"Você ainda não concluiu nenhuma tarefa. Vamos começar!";
 $("goalList").innerHTML=goals.map(g=>`
 <article class="goal-card"><div class="goal-top"><h3>${esc(g.title)}</h3><strong class="goal-percent">${g.progress}%</strong></div>
 <p>${esc(g.description||"Uma meta de cada vez.")}</p><div class="goal-track"><div style="width:${Math.max(0,Math.min(100,Number(g.progress)||0))}%"></div></div>
 <div class="goal-footer"><small>${g.progress>=100?"Meta concluída!":"Progresso da meta"}</small><div class="goal-actions"><button class="icon-button" data-edit-goal="${g.id}" aria-label="Editar meta">✎</button><button class="icon-button" data-delete-goal="${g.id}" aria-label="Excluir meta">⌫</button></div></div></article>`).join("");
 $("emptyGoals").style.display=goals.length?"none":"block";
}
function id(){return window.crypto?.randomUUID?.()||String(Date.now())+Math.random().toString(16).slice(2);}
$("addTask").addEventListener("click",()=>openModal("task"));
$("emptyAdd").addEventListener("click",()=>openModal("task"));
$("addGoal").addEventListener("click",()=>openModal("goal"));
$("emptyGoalAdd").addEventListener("click",()=>openModal("goal"));
$("closeModal").addEventListener("click",closeModal);
$("cancelModal").addEventListener("click",closeModal);
$("modalOverlay").addEventListener("click",e=>{if(e.target===$("modalOverlay"))closeModal();});
$("itemForm").addEventListener("submit",e=>{
 e.preventDefault();
 const type=$("itemType").value,isGoal=type==="goal",idValue=$("itemId").value;
 const item={id:idValue||id(),title:$("itemTitle").value.trim(),category:$("itemCategory").value,description:$("itemDescription").value.trim()};
 if(!item.title)return;
 if(isGoal){
  item.progress=Math.max(0,Math.min(100,Number($("itemProgress").value)||0));
  const i=goals.findIndex(g=>g.id===idValue);if(i>=0)goals[i]=item;else goals.push(item);
 }else{
  item.priority=$("itemPriority").value;item.date=$("itemDate").value;item.done=tasks.find(t=>t.id===idValue)?.done||false;
  const i=tasks.findIndex(t=>t.id===idValue);if(i>=0)tasks[i]=item;else tasks.push(item);
 }
 persist();closeModal();toast(isGoal?"Meta salva com sucesso!":"Tarefa salva com sucesso!");
});
$("taskList").addEventListener("change",e=>{
 if(e.target.matches("[data-check]")){
  const t=tasks.find(x=>x.id===e.target.dataset.check);if(t){t.done=e.target.checked;persist();toast(t.done?"Tarefa concluída!":"Tarefa reaberta.");}
 }
});
$("taskList").addEventListener("click",e=>{
 const edit=e.target.closest("[data-edit-task]"),del=e.target.closest("[data-delete-task]");
 if(edit){const t=tasks.find(x=>x.id===edit.dataset.editTask);if(t)openModal("task",t);}
 if(del){const t=tasks.find(x=>x.id===del.dataset.deleteTask);if(t&&confirm("Excluir a tarefa \""+t.title+"\"?")){tasks=tasks.filter(x=>x.id!==t.id);persist();toast("Tarefa excluída.");}}
});
$("goalList").addEventListener("click",e=>{
 const edit=e.target.closest("[data-edit-goal]"),del=e.target.closest("[data-delete-goal]");
 if(edit){const g=goals.find(x=>x.id===edit.dataset.editGoal);if(g)openModal("goal",g);}
 if(del){const g=goals.find(x=>x.id===del.dataset.deleteGoal);if(g&&confirm("Excluir a meta \""+g.title+"\"?")){goals=goals.filter(x=>x.id!==g.id);persist();toast("Meta excluída.");}}
});
document.querySelectorAll(".filter").forEach(b=>b.addEventListener("click",()=>{
 filter=b.dataset.filter;document.querySelectorAll(".filter").forEach(x=>x.classList.toggle("active",x===b));render();
}));
$("menuToggle").addEventListener("click",()=>$("sidebar").classList.toggle("open"));
document.addEventListener("keydown",e=>{if(e.key==="Escape")closeModal();});
render();
})();
