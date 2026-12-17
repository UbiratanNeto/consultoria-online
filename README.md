# consultoria-online
Este será o respositório da minha consultoria online.

## Comandos do dia a dia

| Comando | Para que serve |
|---|---|
| `composer run dev` | Abre o site no meu computador em http://localhost:8000 (atualiza sozinho quando eu mudo algo). Para parar: **Ctrl + C**. |
| `npm run exportar` | Gera a pasta `dist` com o site pronto para a HostGator (HTML, CSS, JS e imagens). |
| `npm run publicar` | **Publica o site na HostGator**: roda o `exportar` e envia a pasta `dist` por FTP para o `public_html`. |

## Publicar o site (npm run publicar)

1. Confira o site no computador com `composer run dev`.
2. Pare o servidor (**Ctrl + C**) e rode:

   ```
   npm run publicar
   ```

3. Abra https://birapersonaltrainer.com.br e confira se a mudança apareceu.

O script envia tudo da pasta `dist` e apaga no servidor só a pasta `build` antiga. O resto (como o certificado SSL) continua lá.

### Primeira vez: dados do FTP no `.env`

O script lê o acesso FTP do arquivo `.env` (que **não** vai para o Git):

```
FTP_HOST=ftp.birapersonaltrainer.com.br
FTP_USER=usuario-da-conta-ftp
FTP_PASSWORD=senha-da-conta-ftp
FTP_DIR=/public_html
FTP_SECURE=true
```

- Se a conta FTP já abrir direto no `public_html`, use `FTP_DIR=/`.
- Se der erro de certificado, troque para `FTP_SECURE=false`.

### Sem FTP (envio manual)

Rode `npm run exportar` e envie **o conteúdo** da pasta `dist` para o `public_html` pelo Gerenciador de Arquivos da HostGator.

## Anamnese

- Endereço: https://birapersonaltrainer.com.br/anamnese (não tem link no site; envio ao aluno depois do pagamento).
- As respostas vão para o Google Forms "Anamnese". As perguntas ficam em `resources/js/anamnese.js`.
- **Antes de mudar uma pergunta no Google Forms** (criar, apagar, trocar o tipo, tornar obrigatória ou colocar validação), ajuste também o site. Se os dois ficarem diferentes, o Google recusa a anamnese sem avisar ninguém. Depois de qualquer mudança, faça um envio de teste.
