// Formulário de anamnese (resources/views/anamnese.blade.php → /anamnese):
// monta as perguntas, cuida do campo de celular e envia as respostas ao Google Forms.

/* ===== CONFIGURAÇÃO ===== */
const GFORM = 'https://docs.google.com/forms/d/e/1FAIpQLSedD-zhpYr9VDGU74d_FSsL6PdT8cnYAWuFPT8_555qXRtcvQ/';

/* ===== ANAMNESE (mesmas perguntas e códigos do Google Forms "Cadastro") =====
   [tipo, código entry, pergunta, obrigatória, opções, mostrar só quando {código: resposta}] */
const SN=['Sim','Não'];
const Q=[
 ['sec',0,'Dados pessoais'],
 ['email','emailAddress','E-mail',1],
 ['phone',932556111,'Celular (WhatsApp)',1],
 ['text',1609181845,'Qual seu @ no Instagram?',1],
 ['text',2005620554,'Nome e sobrenome',1],
 ['radio',747114297,'Gênero',1,['Masculino','Feminino','Outro']],
 ['text',1175709038,'Qual sua profissão?',1],
 ['text',1263981690,'Estado civil',1],
 ['text',466908521,'Filhos? Quantos?',1],
 ['date',407171578,'Qual sua data de nascimento?',1],
 ['sec',0,'Anamnese','Breve questionário sobre sua condição física que servirá de suporte para realizar seus treinos!'],
 ['text',1497368126,'Peso',0],
 ['text',903983171,'Altura',0],
 ['text',1650204314,'Gordura corporal',0],
 ['radio',925038263,'Está seguindo alguma dieta prescrita por nutricionista?',1,SN],
 ['radio',1493719103,'Você sente prazer em treinar?',1,SN],
 ['radio',145067516,'Quantas vezes pretende treinar por semana?',1,['1','2','3','4','5','6']],
 ['radio',1368288878,'Quanto tempo você tem disponível para cada sessão de treino?',1,["30'","45'","60'",'Livre']],
 ['text',1963820232,'Quais materiais você tem disponíveis para serem usados no treino?',1],
 ['radio',2139184553,'Você possui alguma lesão ou desconforto articular?',1,SN],
 ['area',1445001881,'Onde fica sua lesão ou desconforto?',0,null,{2139184553:'Sim'}],
 ['check',1556631882,'Possui alguma patologia abaixo? (pode marcar mais de uma)',1,['Artrite/Osteoartrose','Câncer','Diabetes','Hérnia de disco','Hipertensão','Tendinite','Bursite','Osteoporose','Nenhuma das opções acima']],
 ['area',1384082640,'Qual o diagnóstico? Fale mais sobre sua lesão.',0],
 ['area',598944259,'Faz uso de algum medicamento? Qual?',1],
 ['radio',1655402976,'Fez alguma cirurgia recente?',0,SN],
 ['text',1146457483,'Qual cirurgia? Onde?',0,null,{1655402976:'Sim'}],
 ['radio',68640196,'Em que nível de treino você está?',1,['Inexperiente  (nunca treinou)','Iniciante (treino há menos de 1 ano)','Intermediário (treino há mais de 1 ano)','Avançado (treino há mais de 5 anos)']],
 ['radio',514367244,'Já foi atleta?',1,['Sim','Não','Ainda sou atleta']],
 ['area',1995742097,'Qual esporte praticou e por quanto tempo?',0],
 ['radio',839337160,'Nos últimos 3 meses...',1,['Não realizava nenhuma atividade física (sedentário)','Treinei, 3x por semana ou mais... (ativo)','Treinei, mas não com regularidade...','Realizava caminhadas esporádicas...','Realizava caminhada 3x por semana ou mais...']],
 ['check',298561852,'Qual formato de treino você prefere?',0,['Treinos livres com carga externa (halter, anilha, barra,kettlebell).','Treinos guiados utilizando máquinas.','Treinos livres utilizando meu corpo.','Não tenho preferência.']],
 ['radio',290881467,'Você dorme bem?',1,SN],
 ['text',355147512,'Quantas horas você dorme normalmente?',1],
 ['radio',254270677,'Qual seu objetivo com o treino?',1,['Emagrecer','Ganhar massa muscular','Terapia','Promoção da saúde','Reabilitação','Teste de aptidão física']],
 ['radio',794651403,'Tem ou teve hábito de fumar?',1,SN],
 ['text',2119799321,'Parou de fumar há quanto tempo?',0,null,{794651403:'Sim'}],
 ['radio',1018924506,'Faz uso de bebida alcoólica?',1,['Raramente','Diariamente','Ocasionalmente','Não bebo','Bebia mas parei.']],
 ['area',550278394,'Espaço livre para observação e sugestão',0]
];
/* ===== PAÍSES DO CAMPO DE CELULAR =====
   [nome, DDI, exemplo de número]. Para incluir um país, acrescente uma linha.
   Brasil e Portugal ficam no topo; os outros em ordem alfabética. */
const PAISES=[
 ['Brasil','+55','11 91234-5678'],
 ['Portugal','+351','912 345 678'],
 ['Alemanha','+49','1512 3456789'],
 ['Angola','+244','923 123 456'],
 ['Argentina','+54','9 11 2345-6789'],
 ['Austrália','+61','412 345 678'],
 ['Bélgica','+32','470 12 34 56'],
 ['Cabo Verde','+238','991 12 34'],
 ['Canadá','+1','506 234 5678'],
 ['Chile','+56','9 6123 4567'],
 ['Espanha','+34','612 34 56 78'],
 ['Estados Unidos','+1','201 555 0123'],
 ['França','+33','6 12 34 56 78'],
 ['Irlanda','+353','85 012 3456'],
 ['Itália','+39','312 345 6789'],
 ['Japão','+81','90 1234 5678'],
 ['Luxemburgo','+352','628 123 456'],
 ['Moçambique','+258','82 123 4567'],
 ['Países Baixos','+31','6 12345678'],
 ['Paraguai','+595','961 456789'],
 ['Reino Unido','+44','7400 123456'],
 ['Suíça','+41','78 123 45 67'],
 ['Uruguai','+598','94 231 234']
];

const nm=id=>id==='emailAddress'?id:'entry.'+id;
const esc=s=>String(s).replace(/[&<>"']/g,c=>({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
document.getElementById('fields').innerHTML=Q.map(([t,id,lab,req,opts,when])=>{
 if(t==='sec')return `<h3 class="sec">${lab}</h3>${opts===undefined&&req?`<p class="secd">${req}</p>`:''}`;
 const n=nm(id),star=req?' *':'',w=when?` data-when='${JSON.stringify(when)}'`:'',cls=when?'q hide':'q';
 /* Celular: 1º escolhe o país (o DDI entra sozinho), 2º digita o número.
    O campo escondido (hidden) junta os dois ("+55 11 91234-5678") e é ele que vai para o Google Forms. */
 if(t==='phone')return `<div class="${cls}" data-id="${id}" data-req="${req}"${w}>
  <label for="q${id}">${lab}${star}</label>
  <div class="fone">
   <select id="q${id}-pais" aria-label="País do celular">
    <option value="">País</option>
    ${PAISES.map(([p,ddi,ex],i)=>`<option value="${i}">${p} (${ddi})</option>`).join('')}
   </select>
   <div class="fone-num">
    <span class="ddi" id="q${id}-ddi">+</span>
    <input id="q${id}" type="tel" inputmode="tel" autocomplete="tel-national" placeholder="Escolha o país primeiro" disabled>
   </div>
  </div>
  <input type="hidden" name="${n}">
 </div>`;
 if(t==='radio'||t==='check'){const it=t==='radio'?'radio':'checkbox';
  return `<div class="${cls}" data-id="${id}" data-req="${req}"${w}><label>${lab}${star}</label><div class="opts">${opts.map(o=>`<label><input type="${it}" name="${n}" value="${esc(o)}"> ${esc(o.trim())}</label>`).join('')}</div></div>`}
 const fid='q'+id,inp=t==='area'?`<textarea id="${fid}" name="${n}"></textarea>`:`<input id="${fid}" name="${n}" type="${t}"${t==='email'?' autocomplete="email"':t==='tel'?' autocomplete="tel" placeholder="+351 9xx xxx xxx"':''}>`;
 return `<div class="${cls}" data-id="${id}" data-req="${req}"${w}><label for="${fid}">${lab}${star}</label>${inp}</div>`;
}).join('');

/* ===== CELULAR: país → DDI ===== */
document.querySelectorAll('.fone').forEach(caixa=>{
 const q=caixa.closest('.q');
 const pais=caixa.querySelector('select');
 const ddi=caixa.querySelector('.ddi');
 const num=caixa.querySelector('input[type=tel]');
 const final=q.querySelector('input[type=hidden]');

 // Junta DDI + número no campo escondido (vazio se o número estiver vazio)
 const juntar=()=>{
  const p=PAISES[pais.value];
  const n=num.value.trim();
  final.value=p&&n?`${p[1]} ${n}`:'';
 };

 // Ao escolher o país: mostra o DDI, libera o número e ajusta o exemplo
 pais.addEventListener('change',()=>{
  const p=PAISES[pais.value];
  ddi.textContent=p?p[1]:'+';
  num.disabled=!p;
  num.placeholder=p?p[2]:'Escolha o país primeiro';
  juntar();
  if(p)num.focus();
 });

 // Aceita só números, espaços, hífen e parênteses
 num.addEventListener('input',()=>{
  num.value=num.value.replace(/[^\d\s()-]/g,'');
  juntar();
 });
});

const f=document.getElementById('f'),err=document.getElementById('err'),btn=document.getElementById('send'),alt=document.getElementById('alt');
const vals=id=>[...f.querySelectorAll(`[name="${nm(id)}"]`)].filter(e=>(e.type!=='radio'&&e.type!=='checkbox')||e.checked).map(e=>e.value.trim()).filter(Boolean);
const sync=()=>f.querySelectorAll('[data-when]').forEach(d=>{const c=JSON.parse(d.dataset.when);d.classList.toggle('hide',!Object.entries(c).every(([k,v])=>vals(k).includes(v)))});
f.addEventListener('change',sync);

/* Caixas de seleção com "Nenhuma das opções acima": marcar "Nenhuma" desmarca as outras,
   e marcar qualquer outra desmarca "Nenhuma". */
f.addEventListener('change',e=>{
 const c=e.target;
 if(c.type!=='checkbox'||!c.checked)return;
 const grupo=[...f.querySelectorAll(`input[type=checkbox][name="${c.name}"]`)];
 const nenhuma=grupo.find(x=>x.value.startsWith('Nenhuma'));
 if(!nenhuma)return;
 if(c===nenhuma)grupo.forEach(x=>{if(x!==nenhuma)x.checked=false});
 else nenhuma.checked=false;
});

function params(){const p=new URLSearchParams();
 for(const q of f.querySelectorAll('.q:not(.hide)')){const id=q.dataset.id,t=Q.find(x=>String(x[1])===id)[0];
  for(const v of vals(id)){if(t==='date'){const [y,m,d]=v.split('-');p.append(`entry.${id}_year`,y);p.append(`entry.${id}_month`,m);p.append(`entry.${id}_day`,d)}else p.append(nm(id),v)}}
 return p}

f.addEventListener('submit',async e=>{
 e.preventDefault();err.textContent='';alt.style.display='none';
 const miss=[...f.querySelectorAll('.q:not(.hide)')].find(q=>q.dataset.req==='1'&&!vals(q.dataset.id).length);
 if(miss){err.textContent='Responda a pergunta: '+miss.querySelector('label').textContent.replace(' *','');(miss.querySelector('input:not([disabled]):not([type=hidden]),textarea')||miss.querySelector('select')).focus();return}
 const em=f.querySelector('[name=emailAddress]');if(!em.validity.valid){err.textContent='Verifique o e-mail.';em.focus();return}
 if(!document.getElementById('rgpd').checked){err.textContent='Para enviar, autorize o uso dos dados.';return}
 btn.disabled=true;btn.textContent='Enviando…';
 const p=params();p.append('pageHistory','0,1');
 const name=vals(2005620554)[0]||'';
 try{
  await fetch(GFORM+'formResponse',{method:'POST',mode:'no-cors',body:p});
  document.getElementById('okname').textContent=name.split(/\s+/)[0];
  f.style.display='none';const ok=document.getElementById('ok');ok.style.display='block';ok.focus();
 }catch(_){
  const pre=params();pre.set('usp','pp_url');
  for(const k of [...pre.keys()])if(/_year$/.test(k)){const id=k.split('_')[0];pre.set(id,`${pre.get(id+'_year')}-${pre.get(id+'_month')}-${pre.get(id+'_day')}`);['_year','_month','_day'].forEach(s=>pre.delete(id+s))}
  alt.innerHTML=`Não foi possível enviar direto daqui. <a href="${GFORM}viewform?${esc(pre.toString())}" target="_blank" rel="noopener" style="color:var(--cyan)">Clique aqui para concluir no formulário</a>: as suas respostas já vão preenchidas.`;
  alt.style.display='block';btn.disabled=false;btn.textContent='Enviar anamnese'}
});
