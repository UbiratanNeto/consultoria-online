// Comportamento da landing page (home.blade.php):
// monta os passos, o carrossel, a galeria e o vídeo.

/* ===== CONFIGURAÇÃO ===== */
const YOUTUBE_ID = 'YXZGilq7-n8';

const steps=[
 ['Passo 1','Anamnese no site','Você preenche aqui mesmo o formulário com os seus dados, objetivos, histórico e rotina.'],
 ['Passo 2','Conversa inicial','Eu analiso as suas respostas e entro em contato para tirar dúvidas e alinhar o plano.'],
 ['Passo 3','Treino liberado','Você recebe o treino individualizado no app, com vídeos de execução de cada exercício.'],
 ['Passo 4','Acompanhamento','Acompanho a sua evolução e faço os ajustes necessários ao longo do processo.']];
document.getElementById('steps').innerHTML=steps.map(s=>`<div><i>${s[0]}</i><h3>${s[1]}</h3><p>${s[2]}</p></div>`).join('');

const desc=[['tempo','Eu não tenho tempo'],['dificil','É muito difícil eu conseguir'],['corpo','Meu corpo é assim mesmo, não muda'],['taxas','Minhas taxas estão perfeitas'],['mentiras','Quais mentiras você tem contado para si mesmo?']];
const rail=document.getElementById('rail');
rail.innerHTML=desc.map(d=>`<img src="/img/${d[0]}.jpg" alt="Post: ${d[1]}" loading="lazy">`).join('');
const go=dir=>rail.scrollBy({left:dir*(rail.firstElementChild.clientWidth+16),behavior:'smooth'});
document.getElementById('pv').onclick=()=>go(-1);document.getElementById('nx').onclick=()=>go(1);
rail.tabIndex=0;rail.addEventListener('keydown',e=>{if(e.key==='ArrowRight')go(1);if(e.key==='ArrowLeft')go(-1)});


/* Vídeo: no site publicado o vídeo aparece incorporado; dentro de pré-visualizações fica o link para o YouTube */
if(YOUTUBE_ID && window.self===window.top){const v=document.getElementById('vid');const fr=document.createElement('iframe');fr.src='https://www.youtube-nocookie.com/embed/'+YOUTUBE_ID;fr.title='Como funciona a consultoria';fr.allow='accelerometer; encrypted-media; gyroscope; picture-in-picture; fullscreen';fr.allowFullscreen=true;v.appendChild(fr)}
