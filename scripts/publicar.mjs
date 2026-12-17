/*
 * PUBLICAR O SITE NA HOSTGATOR
 * ----------------------------
 * Uso:  npm run publicar
 *
 * O que acontece:
 *   1. "npm run exportar" gera a pasta dist (feito pelo package.json antes deste script)
 *   2. este script conecta por FTP na HostGator
 *   3. apaga só a pasta "build" antiga no servidor (CSS/JS com nomes que mudam a cada versão)
 *   4. envia todo o conteúdo da pasta dist para a pasta do site (public_html)
 *
 * Nada mais no servidor é apagado (.well-known do SSL, por exemplo, continua lá).
 *
 * Os dados de acesso ficam no arquivo .env (que NÃO vai para o Git):
 *   FTP_HOST=ftp.birapersonaltrainer.com.br
 *   FTP_USER=usuario-da-conta-ftp
 *   FTP_PASSWORD=senha-da-conta-ftp
 *   FTP_DIR=/public_html        (ou "/" se a conta FTP já abre direto no public_html)
 *   FTP_SECURE=true             (conexão criptografada; use false só se der erro de certificado)
 *   FTP_PORT=21                 (opcional)
 */
import { Client } from 'basic-ftp';
import { existsSync, readFileSync } from 'node:fs';
import { resolve } from 'node:path';

const raiz = resolve(import.meta.dirname ?? new URL('.', import.meta.url).pathname, '..');
const dist = resolve(raiz, 'dist');

// Lê o .env sem precisar de biblioteca extra
function lerEnv(arquivo) {
    const env = {};
    if (!existsSync(arquivo)) return env;
    for (const linha of readFileSync(arquivo, 'utf8').split(/\r?\n/)) {
        const m = linha.match(/^\s*([A-Z0-9_]+)\s*=\s*(.*)\s*$/);
        if (!m) continue;
        let valor = m[2];
        if ((valor.startsWith('"') && valor.endsWith('"')) || (valor.startsWith("'") && valor.endsWith("'"))) {
            valor = valor.slice(1, -1);
        }
        env[m[1]] = valor;
    }
    return env;
}

const env = { ...lerEnv(resolve(raiz, '.env')), ...process.env };
const host = env.FTP_HOST;
const user = env.FTP_USER;
const password = env.FTP_PASSWORD;
const pasta = env.FTP_DIR || '/public_html';
const seguro = (env.FTP_SECURE ?? 'true') !== 'false';

if (!host || !user || !password) {
    console.error('Faltam dados de acesso. Preencha FTP_HOST, FTP_USER e FTP_PASSWORD no arquivo .env.');
    process.exit(1);
}
if (!existsSync(resolve(dist, 'index.html'))) {
    console.error('Não encontrei dist/index.html. Rode "npm run exportar" antes (o "npm run publicar" já faz isso).');
    process.exit(1);
}

const cliente = new Client(60_000);
try {
    console.log(`Conectando em ${host}${seguro ? ' (conexão segura)' : ''}...`);
    await cliente.access({ host, user, password, secure: seguro, port: Number(env.FTP_PORT || 21) });

    await cliente.cd(pasta);
    console.log(`Pasta do site no servidor: ${await cliente.pwd()}`);

    // Remove os CSS/JS antigos para não acumular arquivos sem uso
    try {
        await cliente.removeDir('build');
        console.log('Pasta build antiga removida.');
    } catch {
        // primeira publicação: a pasta ainda não existe
    }

    console.log('Enviando arquivos...');
    let ultimo = '';
    cliente.trackProgress(info => {
        if (info.name && info.name !== ultimo) {
            ultimo = info.name;
            console.log(`  ${info.name}`);
        }
    });
    await cliente.uploadFromDir(dist);
    cliente.trackProgress();

    console.log('\nSite publicado! Abra https://birapersonaltrainer.com.br (Ctrl + F5 para atualizar sem cache).');
} catch (erro) {
    console.error('\nNão foi possível publicar:', erro.message);
    if (/certificate|self.signed|altnames/i.test(erro.message)) {
        console.error('Dica: o certificado do FTP não bateu com FTP_HOST. Tente usar o endereço do servidor (ex.: sh00104.hostgator.com.br).');
    }
    if (/530|login|auth/i.test(erro.message)) {
        console.error('Dica: confira FTP_USER e FTP_PASSWORD no .env (o usuário costuma ser completo, ex.: deploy@birapersonaltrainer.com.br).');
    }
    process.exitCode = 1;
} finally {
    cliente.close();
}
