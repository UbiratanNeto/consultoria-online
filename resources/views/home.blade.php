{{--
    PÁGINA INICIAL  →  /
    Cabeçalho, rodapé e botão do WhatsApp vêm do layout (resources/views/layouts/site.blade.php).
    O comportamento (passos, carrossel, galeria, vídeo) está em resources/js/home.js.
--}}
@extends('layouts.site')

@push('head')
<meta name="description" content="Consultoria online de treino com o personal trainer Bira: treino individualizado, acompanhamento próximo e ajustes ao longo do processo.">
@vite('resources/js/home.js')
@endpush

@section('conteudo')
<section class="hero" id="topo"><div class="w">
<div>
<h1>Treino feito para <span class="hl">a sua rotina</span>, onde quer que você esteja</h1>
<p>Consultoria online com treino individualizado, acompanhamento próximo e ajustes constantes. Você treina na academia ou em casa e eu acompanho cada passo da sua evolução.</p>
<div class="cta"><a class="btn" href="{{ config('site.whatsapp') }}" target="_blank" rel="noopener">Quero começar</a><a class="btn o" href="#video">Ver como funciona</a></div>
<div class="facts"><div><b>100% online</b>Treine de qualquer lugar</div><div><b>Individualizado</b>Montado a partir da sua anamnese</div><div><b>Acompanhamento</b>Ajustes ao longo do processo</div></div>
</div>
<figure><img src="{{ asset('img/hero.webp') }}" alt="Bira, personal trainer, sentado no chão do estúdio ao lado de um kettlebell vermelho"></figure>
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
<a class="btn" href="{{ config('site.whatsapp') }}" target="_blank" rel="noopener" style="margin-top:12px">Quero começar</a>
</div>
<a class="vid" id="vid" style="background-image:url('{{ asset('img/sobre.jpg') }}')" href="https://www.youtube.com/watch?v=YXZGilq7-n8" target="_blank" rel="noopener"><div class="ph"><div class="play"><svg viewBox="0 0 24 24"><path d="M5 3l16 9-16 9z" fill="#04151a"/></svg></div><b style="font-family:Montserrat">Como funciona a consultoria</b><small>Assistir no YouTube</small></div></a>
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
<p>Sou formado em Educação Física pela Universidade Federal de Pernambuco (UFPE) desde 2015 e tenho especialização em Reabilitação de Lesões e Doenças Músculo-esqueléticas pela Faculdade Estácio.</p>
<p>Na consultoria online, eu monto o seu treino a partir da sua anamnese, da sua rotina e dos seus objetivos, e acompanho de perto a sua evolução para ajustar o que for preciso, análise de movimento através dos vídeos do seu treino.</p>
<div class="stats"><div><b>2015</b>Formado pela UFPE</div><div><b>+300</b>Clientes atendidos na consultoria</div><div><b>Especialista</b>Reabilitação de lesões</div></div>
<p>O meu objetivo é simples: que você pare de adiar e encontre um treino que cabe na sua rotina.</p>
<ul class="list">
<li>Treino individualizado, nunca uma ficha genérica</li>
<li>Análise de movimento para treinar com segurança</li>
<li>Ajustes conforme o seu progresso</li>
<li>Contato direto comigo durante o acompanhamento</li>
<li>Biblioteca de exercícios</li>
</ul>
</div>
</div></section>

@endsection
