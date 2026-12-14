{{--
    LAYOUT DO SITE
    Estrutura comum a todas as páginas: <head>, cabeçalho, rodapé e botão do WhatsApp.
    Cada página usa @extends('layouts.site') e preenche:
      @section('title')    → título da aba do navegador
      @section('conteudo') → o miolo da página
      @push('head')        → itens extras no <head> (o JS da página, meta tags…)
--}}
<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>@yield('title', 'Bira Personal Trainer · Consultoria online')</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,400;0,500;0,600;0,700;0,800;0,900;1,800;1,900&display=swap" rel="stylesheet">

{{-- CSS do site (resources/css/app.css), compilado pelo Vite --}}
@vite('resources/css/app.css')

@stack('head')
</head>
<body>

<header><div class="w">
<a href="{{ route('home') }}" aria-label="Início"><img src="{{ asset('img/logo-light.png') }}" alt="Bira Personal Trainer"></a>
<nav><a href="{{ route('home') }}#video">Como funciona</a><a href="{{ route('home') }}#sobre">Sobre mim</a></nav>
<a class="btn" href="{{ config('site.whatsapp') }}" target="_blank" rel="noopener">Começar agora</a>
</div></header>

<main>
@yield('conteudo')
</main>

<footer><div class="w">
<img src="{{ asset('img/logo-light.png') }}" alt="Bira Personal Trainer">
<div class="soc">
<a href="{{ config('site.whatsapp') }}" target="_blank" rel="noopener">WhatsApp</a>
<a href="{{ config('site.instagram') }}" target="_blank" rel="noopener">Instagram</a>
<a href="{{ config('site.youtube') }}" target="_blank" rel="noopener">YouTube</a>
</div>
<span>© {{ date('Y') }} Bira Personal Trainer · Consultoria online</span>
</div></footer>

<a class="wa" href="{{ config('site.whatsapp') }}" target="_blank" rel="noopener" aria-label="Falar no WhatsApp"><svg viewBox="0 0 32 32" width="30" height="30"><path fill="#fff" d="M16 3a13 13 0 0 0-11.2 19.6L3 29l6.6-1.7A13 13 0 1 0 16 3zm0 23.6c-2 0-3.9-.5-5.6-1.5l-.4-.2-3.9 1 1-3.8-.3-.4A10.6 10.6 0 1 1 16 26.6zm5.8-7.9c-.3-.2-1.9-.9-2.2-1s-.5-.2-.7.2-.8 1-1 1.2-.4.2-.7 0a8.7 8.7 0 0 1-4.3-3.8c-.3-.6.3-.5.9-1.7.1-.2 0-.4 0-.5l-1-2.4c-.3-.6-.5-.5-.7-.5h-.6a1.2 1.2 0 0 0-.9.4 3.6 3.6 0 0 0-1.1 2.7 6.3 6.3 0 0 0 1.3 3.3 14.4 14.4 0 0 0 5.5 4.9c2 .9 2.8.9 3.9.8a3.2 3.2 0 0 0 2.1-1.5 2.6 2.6 0 0 0 .2-1.5c-.1-.2-.3-.3-.7-.5z"/></svg></a>

</body>
</html>
