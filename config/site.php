<?php

/*
|--------------------------------------------------------------------------
| Dados do site (contatos e redes sociais)
|--------------------------------------------------------------------------
| Centralizados aqui para não repetir em cada página.
| Nas views, use: {{ config('site.whatsapp') }}
*/

return [

    // Abre uma conversa no WhatsApp com mensagem pronta
    'whatsapp' => 'https://wa.me/351927228925?text=' . rawurlencode('Olá Bira! Tenho interesse na consultoria online.'),

    // Abre uma conversa no WhatsApp sem mensagem (usado depois de enviar a anamnese)
    'whatsapp_direto' => 'https://wa.me/351927228925',

    'instagram' => 'https://www.instagram.com/birapersonaltrainer/',

    'youtube' => 'https://www.youtube.com/@BiraPersonalTrainer',

];
