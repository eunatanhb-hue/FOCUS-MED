(function(){
"use strict";
const KEY="focusMedAnotacoesV2";
const $=id=>document.getElementById(id);
let notes=[],category="Todas",onlyFavorites=false,search="";
try{notes=JSON.parse(localStorage.getItem(KEY)||"[]");}catch(e){notes=[];}
if(!Array.isArray(notes))notes=[];
function save(){localStorage.setItem(KEY,JSON.stringify(notes));render();}
function esc(v){return String(v??"").replace(/[&<>"']/g,c=>({"&":"&amp;","<":"&lt;",">":"&gt;",'"':"&quot;","'":"&#39;"}[c]));}
function toast(msg){$("toast").textContent=msg;$("toast").classList.add("show");setTimeout(()=>$("toast").classList.remove("show"),2500);}
function formatDate(value){return new Date(value).toLocaleDateString("pt-BR",{day:"2-digit",month:"short",year:"numeric"});}
function openModal(note){
 $("noteForm").reset();
 $("noteId").value=note?.id||"";
 $("modalTitle").textContent=note?"Editar anotação":"Nova anotação";
 $("noteTitle").value=note?.title||"";
 $("noteCategory").value=note?.category||"Estudos";
 $("noteContent").value=note?.content||"";
 $("noteFavorite").checked=!!note?.favorite;
 $("modalOverlay").classList.add("show");
}
function closeModal(){$("modalOverlay").classList.remove("show");}
function render(){
 const normalized=search.trim().toLocaleLowerCase("pt-BR");
 const shown=notes.filter(n=>(category==="Todas"||n.category===category)&&(!onlyFavorites||n.favorite)&&(!normalized||(n.title+" "+n.content).toLocaleLowerCase("pt-BR").includes(normalized))).sort((a,b)=>Number(b.favorite)-Number(a.favorite)||new Date(b.updatedAt)-new Date(a.updatedAt));
 $("notesList").innerHTML=shown.map(n=>`
 <article class="note-card">
 <div class="note-top"><span class="note-category">${esc(n.category)}</span><button class="note-favorite" data-favorite="${n.id}" aria-label="Favoritar">${n.favorite?"★":"☆"}</button></div>
 <h3>${esc(n.title)}</h3>
 <div class="note-content">${esc(n.content)}</div>
 <div class="note-footer"><span class="note-date">Atualizada em ${formatDate(n.updatedAt)}</span>
 <div class="note-actions"><button class="icon-button" data-edit="${n.id}" aria-label="Editar">✎</button><button class="icon-button" data-delete="${n.id}" aria-label="Excluir">⌫</button></div></div>
 </article>`).join("");
 $("emptyState").style.display=shown.length?"none":"block";
 $("notesList").style.display=shown.length?"grid":"none";
 $("totalNotes").textContent=notes.length;
 $("favoriteNotes").textContent=notes.filter(n=>n.favorite).length;
 $("categoryCount").textContent=new Set(notes.map(n=>n.category)).size;
 $("emptyState").querySelector("h3").textContent=notes.length?"Nenhuma anotação encontrada":"Nenhuma anotação cadastrada";
 $("emptyState").querySelector("p").textContent=notes.length?"Experimente alterar a pesquisa ou o filtro selecionado.":"Comece criando sua primeira anotação.";
}
function makeId(){return window.crypto?.randomUUID?.()||String(Date.now())+Math.random().toString(16).slice(2);}
$("newNote").addEventListener("click",()=>openModal());
$("emptyNew").addEventListener("click",()=>openModal());
$("closeModal").addEventListener("click",closeModal);
$("cancelModal").addEventListener("click",closeModal);
$("modalOverlay").addEventListener("click",e=>{if(e.target===$("modalOverlay"))closeModal();});
$("noteForm").addEventListener("submit",e=>{
 e.preventDefault();
 const id=$("noteId").value,old=notes.find(n=>n.id===id);
 const title=$("noteTitle").value.trim(),content=$("noteContent").value.trim();
 if(!title||!content)return;
 const note={id:id||makeId(),title,content,category:$("noteCategory").value,favorite:$("noteFavorite").checked,createdAt:old?.createdAt||new Date().toISOString(),updatedAt:new Date().toISOString()};
 const index=notes.findIndex(n=>n.id===id);
 if(index>=0)notes[index]=note;else notes.push(note);
 save();closeModal();toast(index>=0?"Anotação atualizada!":"Anotação salva com sucesso!");
});
$("notesList").addEventListener("click",e=>{
 const fav=e.target.closest("[data-favorite]"),edit=e.target.closest("[data-edit]"),del=e.target.closest("[data-delete]");
 if(fav){const n=notes.find(x=>x.id===fav.dataset.favorite);if(n){n.favorite=!n.favorite;save();toast(n.favorite?"Adicionada aos favoritos.":"Removida dos favoritos.");}}
 if(edit){const n=notes.find(x=>x.id===edit.dataset.edit);if(n)openModal(n);}
 if(del){const n=notes.find(x=>x.id===del.dataset.delete);if(n&&confirm("Deseja excluir a anotação \""+n.title+"\"?")){notes=notes.filter(x=>x.id!==n.id);save();toast("Anotação excluída.");}}
});
$("searchNotes").addEventListener("input",e=>{search=e.target.value;render();});
document.querySelectorAll(".filter").forEach(button=>button.addEventListener("click",()=>{
 category=button.dataset.category;
 document.querySelectorAll(".filter").forEach(b=>b.classList.toggle("active",b===button));
 render();
}));
$("favoriteFilter").addEventListener("click",()=>{
 onlyFavorites=!onlyFavorites;$("favoriteFilter").classList.toggle("active",onlyFavorites);render();
});
$("menuToggle").addEventListener("click",()=>$("sidebar").classList.toggle("open"));
document.addEventListener("keydown",e=>{if(e.key==="Escape")closeModal();});
render();
})();
