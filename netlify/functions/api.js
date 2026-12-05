/**
 * Netlify Function: PHP API Proxy
 *
 * Netlify не поддерживает PHP нативно. Эта функция проксирует API-запросы
 * к внешнему PHP-бэкенду (cPanel-сервер, Vercel PHP runtime, или другой хост).
 *
 * Настройте API_BACKEND_URL в переменных окружения Netlify
 * (Site settings → Environment variables), например:
 *   API_BACKEND_URL=https://php-backend.example.com
 *
 * Запросы /api/auth.php → ${API_BACKEND_URL}/api/auth.php
 */

const handle = async (event, context) => {
  const backend = process.env.API_BACKEND_URL;
  if (!backend) {
    return {
      statusCode: 500,
      body: JSON.stringify({
        ok: false,
        error: 'API_BACKEND_URL not configured. Set it in Netlify environment variables.',
      }),
      headers: { 'Content-Type': 'application/json' },
    };
  }

  // Реконструируем путь: /.netlify/functions/api/auth.php → /api/auth.php
  const path = event.path.replace('/.netlify/functions/api', '/api');
  const url = backend.replace(/\/+$/, '') + path + (event.queryStringParameters
    ? '?' + new URLSearchParams(event.queryStringParameters).toString()
    : '');

  const headers = { ...event.headers };
  // Удаляем заголовки Netlify, чтобы не конфликтовали с бэкендом
  delete headers['host'];
  delete headers['content-length'];
  delete headers['x-netlify-...'];

  try {
    const resp = await fetch(url, {
      method: event.httpMethod,
      headers,
      body: ['GET', 'HEAD'].includes(event.httpMethod) ? undefined : event.body,
      redirect: 'manual',
    });

    const respHeaders = {};
    resp.headers.forEach((v, k) => { respHeaders[k] = v; });

    return {
      statusCode: resp.status,
      body: await resp.text(),
      headers: respHeaders,
    };
  } catch (err) {
    return {
      statusCode: 502,
      body: JSON.stringify({
        ok: false,
        error: 'Backend unreachable: ' + err.message,
      }),
      headers: { 'Content-Type': 'application/json' },
    };
  }
};

module.exports = { handler: handle };
