// Vérifie le devis en étapes sans jamais envoyer (toute requête autre que GET est bloquée).
const { chromium } = require('playwright');
(async () => {
  const b = await chromium.launch();
  const pages = [['https://www.masterkey.ma/fr/contact/', {width:390,height:844}], ['https://www.masterkey.ma/contact-us/', {width:1280,height:900}],
                 ['https://www.masterkey.ma/fr/location-av/', {width:1280,height:900}], ['https://www.masterkey.ma/sound-hire/', {width:1280,height:900}]];
  for (const [url, vp] of pages) {
    const p = await b.newPage({ viewport: vp, userAgent: 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0 Safari/537.36' });
    const errs = []; p.on('pageerror', e => errs.push(e.message));
    await p.route('**/*', r => r.request().method() !== 'GET' ? r.abort() : r.continue());
    await p.goto(url, { waitUntil: 'load', timeout: 60000 }); await p.waitForTimeout(1500);
    const n = await p.locator('.mk-etapes').count();
    const count = n ? await p.locator('.mk-etapes__count').first().textContent() : null;
    console.log(url, 'boxes=', n, '|', count, '| errors=', errs.length ? errs : 'none');
    await p.close(); await new Promise(r => setTimeout(r, 2500));
  }
  await b.close();
})();
