<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Bira Personal Trainer · Consultoria online</title>
<meta name="description" content="Consultoria online de treino com o personal trainer Bira: treino individualizado, acompanhamento próximo e anamnese feita no próprio site.">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,500;0,700;0,800;1,800;1,900&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">

{{-- CSS (resources/css/app.css) e JS da página (resources/js/home.js), compilados pelo Vite --}}
@vite(['resources/css/app.css', 'resources/js/home.js'])
</head>
<body>

<header><div class="w">
<a href="#topo" aria-label="Início"><img src="{{ asset('img/logo-light.png') }}" alt="Bira Personal Trainer"></a>
<nav><a href="#como">Como funciona</a><a href="#video">Vídeo</a><a href="#sobre">Sobre mim</a><a href="#evolucao">Evolução</a></nav>
<a class="btn" href="#anamnese">Começar agora</a>
</div></header>

<section class="hero" id="topo"><div class="w">
<div>
<h1>Treino feito para <span class="hl">a sua rotina</span>, onde quer que você esteja</h1>
<p>Consultoria online com treino individualizado, acompanhamento próximo e ajustes constantes. Você treina na academia ou em casa e eu acompanho cada passo da sua evolução.</p>
<div class="cta"><a class="btn" href="#anamnese">Preencher anamnese</a><a class="btn o" href="#video">Ver como funciona</a></div>
<div class="facts"><div><b>100% online</b>Treine de qualquer lugar</div><div><b>Individualizado</b>Montado a partir da sua anamnese</div><div><b>Acompanhamento</b>Ajustes ao longo do processo</div></div>
</div>
<figure><img src="{{ asset('img/hero.jpg') }}" alt="Bira, personal trainer, sentado no chão do estúdio ao lado de um kettlebell vermelho"></figure>
</div></section>

<section id="como"><div class="w">
<h2>Como funciona a <span class="hl">consultoria</span></h2>
<p class="lead">Do primeiro contato ao treino no seu celular, o processo é simples e pensado para quem tem uma rotina corrida.</p>
<div class="steps" id="steps"></div>
</div></section>

<section id="video"><div class="w">
<div>
<h2>Veja como é o <span class="hl">acompa&shy;nhamento</span></h2>
<p class="lead">Neste vídeo eu explico a consultoria do início ao fim: a anamnese, como o treino é montado, como funciona o app e como acompanho a sua evolução.</p>
<a class="btn" href="#anamnese" style="margin-top:12px">Quero começar</a>
</div>
<a class="vid" id="vid" href="https://www.youtube.com/watch?v=YXZGilq7-n8" target="_blank" rel="noopener"><div class="ph"><div class="play"><svg viewBox="0 0 24 24"><path d="M5 3l16 9-16 9z" fill="#04151a"/></svg></div><b style="font-family:Montserrat">Como funciona a consultoria</b><small>Assistir no YouTube</small></div></a>
</div></section>

<section id="desculpas"><div class="w">
<div class="top"><div><h2>Quais <span class="hl">desculpas</span> você tem contado?</h2><p class="lead">Falta de tempo, achar que é difícil demais, achar que o corpo não muda. A consultoria foi pensada justamente para derrubar cada uma delas.</p></div>
<div class="arrows"><button id="pv" aria-label="Anterior">←</button><button id="nx" aria-label="Seguinte">→</button></div></div>
<div class="rail" id="rail"></div>
</div></section>

<section id="sobre"><div class="w">
<figure><img src="{{ asset('img/sobre.jpg') }}" alt="Bira sorrindo, de braços cruzados, com a camiseta da marca"></figure>
<div>
<h2>Prazer, eu sou o <span class="hl">Bira</span></h2>
<p>Sou formado em Educação Física pela Universidade Federal de Pernambuco (UFPE) desde 2015 e pós-graduado em Reabilitação de Lesões e Doenças Músculo-esqueléticas pela Estácio. Desde que me formei, trabalho com treino e saúde.</p>
<p>Na consultoria online, eu monto o seu treino a partir da sua anamnese, da sua rotina e dos seus objetivos, e acompanho de perto a sua evolução para ajustar o que for preciso.</p>
<div class="stats"><div><b>2015</b>Formado pela UFPE</div><div><b>+300</b>Clientes atendidos na consultoria</div><div><b>Pós</b>Reabilitação de lesões</div></div>
<p>O meu objetivo é simples: que você pare de adiar e encontre um treino que cabe na sua vida.</p>
<ul class="list"><li>Treino individualizado, nunca uma ficha genérica</li><li>Vídeos de execução para treinar com segurança</li><li>Ajustes conforme o seu progresso</li><li>Contato direto comigo durante o acompanhamento</li></ul>
</div>
</div></section>

<section id="evolucao"><div class="w">
<h2>Como medimos a sua <span class="hl">evolução</span></h2>
<p class="lead">Evoluir não é só o número na balança. No acompanhamento, olhamos para os sinais que mostram que o treino está funcionando.</p>
<div class="grid" id="grid"></div>
</div></section>

<section id="anamnese"><div class="w">
<h2>Faça a sua <span class="hl">anamnese</span></h2>
<p class="lead">É o primeiro passo da consultoria. Com estas informações eu conheço a sua rotina, o seu histórico e os seus objetivos para montar o seu treino. Leva cerca de 5 minutos.</p>
<form id="f" novalidate>
<div id="fields"></div>
<label class="check"><input type="checkbox" id="rgpd" required> Autorizo o uso destes dados apenas para a elaboração e o acompanhamento do meu treino. *</label>
<p class="err" id="err" role="alert"></p>
<button class="btn" type="submit" id="send" style="width:100%;margin-top:8px">Enviar anamnese</button>
<p class="note" id="alt" style="display:none;text-align:center;margin-top:14px"></p>
</form>

<div class="ok" id="ok" tabindex="-1">
<div class="tick"><svg width="34" viewBox="0 0 24 24"><path d="M4 12.5l5 5L20 6.5" fill="none" stroke="#04151a" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/></svg></div>
<h3>Anamnese recebida!</h3>
<p>Obrigado, <span id="okname"></span>. Recebi as suas informações e vou entrar em contato em breve pelo WhatsApp ou e-mail para liberar o seu treino.</p>
<p style="margin-top:18px"><a class="btn o" href="https://wa.me/351927228925" target="_blank" rel="noopener">Falar comigo no WhatsApp</a></p>
</div>
</div></section>

<footer><div class="w">
<img src="{{ asset('img/logo-light.png') }}" alt="Bira Personal Trainer">
<div class="soc"><a href="https://wa.me/351927228925" target="_blank" rel="noopener">WhatsApp +351 927 228 925</a><a href="https://www.instagram.com/birapersonaltrainer/" target="_blank" rel="noopener">Instagram @birapersonaltrainer</a><a href="https://www.youtube.com/@BiraPersonalTrainer" target="_blank" rel="noopener">YouTube</a></div>
<span>© {{ date('Y') }} Bira Personal Trainer · Consultoria online</span>
</div></footer>
<a class="wa" href="https://wa.me/351927228925?text=Ol%C3%A1%20Bira!%20Tenho%20interesse%20na%20consultoria%20online." target="_blank" rel="noopener" aria-label="Falar no WhatsApp"><svg viewBox="0 0 32 32" width="30" height="30"><path fill="#fff" d="M16 3a13 13 0 0 0-11.2 19.6L3 29l6.6-1.7A13 13 0 1 0 16 3zm0 23.6c-2 0-3.9-.5-5.6-1.5l-.4-.2-3.9 1 1-3.8-.3-.4A10.6 10.6 0 1 1 16 26.6zm5.8-7.9c-.3-.2-1.9-.9-2.2-1s-.5-.2-.7.2-.8 1-1 1.2-.4.2-.7 0a8.7 8.7 0 0 1-4.3-3.8c-.3-.6.3-.5.9-1.7.1-.2 0-.4 0-.5l-1-2.4c-.3-.6-.5-.5-.7-.5h-.6a1.2 1.2 0 0 0-.9.4 3.6 3.6 0 0 0-1.1 2.7 6.3 6.3 0 0 0 1.3 3.3 14.4 14.4 0 0 0 5.5 4.9c2 .9 2.8.9 3.9.8a3.2 3.2 0 0 0 2.1-1.5 2.6 2.6 0 0 0 .2-1.5c-.1-.2-.3-.3-.7-.5z"/></svg></a>

</body>
</html>
