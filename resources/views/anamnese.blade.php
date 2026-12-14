{{--
    PÁGINA DA ANAMNESE  →  /anamnese
    Não há link para ela no site: o link é enviado ao aluno depois do pagamento.
    O formulário é montado e enviado pelo resources/js/anamnese.js.
--}}
@extends('layouts.site')

@section('title', 'Anamnese · Bira Personal Trainer')

@push('head')
{{-- Pede ao Google e a outros buscadores que não mostrem esta página nos resultados --}}
<meta name="robots" content="noindex, nofollow">
@vite('resources/js/anamnese.js')
@endpush

@section('conteudo')
<section id="anamnese"><div class="w">
{{-- <details> = bloco que abre e fecha. O <summary> é a barra clicável.
     "open" = já começa aberto nesta página. --}}
<details class="acordeao" id="anamnese-box" open>
<summary>
<h2>Faça a sua <span class="hl">anamnese</span></h2>
<span class="mais" aria-hidden="true"></span>
</summary>
<div class="acordeao-corpo">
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
<p style="margin-top:18px"><a class="btn o" href="{{ config('site.whatsapp_direto') }}" target="_blank" rel="noopener">Falar comigo no WhatsApp</a></p>
</div>
</div>{{-- fim .acordeao-corpo --}}
</details>
</div></section>
@endsection
