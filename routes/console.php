<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\Vite;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

/*
|--------------------------------------------------------------------------
| site:exportar
|--------------------------------------------------------------------------
| Gera a pasta "dist" com o site pronto para a HostGator: páginas em HTML,
| CSS/JS compilados e imagens. Não precisa de PHP nem de Laravel no servidor.
|
| Uso:  npm run exportar   (compila com o Vite e depois roda este comando)
| Depois: envie o CONTEÚDO da pasta dist para o public_html.
|
| Para uma página nova: crie a rota em routes/web.php e acrescente-a em $paginas.
*/
Artisan::command('site:exportar', function () {
    $saida = base_path('dist');

    // Páginas exportadas: arquivo de saída => view
    // "anamnese/index.html" faz o endereço /anamnese funcionar sem configurar o servidor.
    $paginas = [
        'index.html'          => 'home',
        'anamnese/index.html' => 'anamnese',
    ];

    if (! File::exists(public_path('build/manifest.json'))) {
        $this->error('Não encontrei public/build/manifest.json. Rode "npm run build" antes.');
        return 1;
    }

    // Usa sempre os arquivos compilados (public/build), mesmo se o "npm run dev" estiver aberto.
    Vite::useHotFile(storage_path('framework/vite.hot.ignorado'));

    // Endereço provisório: depois de gerar o HTML, ele vira um caminho a partir da raiz ("/img/...").
    // Assim o site funciona em qualquer domínio, com http ou https.
    $raiz = 'http://exportar.local';
    URL::forceRootUrl($raiz);

    File::deleteDirectory($saida);
    File::ensureDirectoryExists($saida);

    foreach ($paginas as $arquivo => $view) {
        $html = view($view)->render();
        $html = preg_replace('~' . preg_quote($raiz, '~') . '/?~', '/', $html);

        File::ensureDirectoryExists(dirname("$saida/$arquivo"));
        File::put("$saida/$arquivo", $html);
        $this->line("  página: $arquivo");
    }

    // Arquivos estáticos que o site usa
    foreach (['img', 'build'] as $pasta) {
        File::copyDirectory(public_path($pasta), "$saida/$pasta");
    }
    foreach (['robots.txt', 'favicon.ico'] as $arq) {
        if (File::exists(public_path($arq))) {
            File::copy(public_path($arq), "$saida/$arq");
        }
    }

    // Configuração mínima do servidor (Apache da HostGator)
    File::put("$saida/.htaccess", implode("\n", [
        'DirectoryIndex index.html',
        'Options -Indexes',
        '',
    ]));

    $this->info('Site exportado em: ' . $saida);
    $this->line('Envie o CONTEÚDO da pasta dist para o public_html da HostGator.');
})->purpose('Gera a pasta dist com o site estático para publicar na HostGator');
