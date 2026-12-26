// Draws the share image (assets/img/logo/og.png) and one 1200×630 diagram per guide (assets/img/guides/<slug>.png).
// The numbers are the ones in includes/blog_articles.php: change both together. Run: node build/build-images.cjs (needs Playwright).
const { chromium } = require('playwright'); const fs = require('fs'), path = require('path');
const root = path.join(__dirname, '..'), b64 = f => fs.readFileSync(path.join(root, f)).toString('base64');
const logo = 'data:image/svg+xml;base64,' + b64('assets/img/logo/logo.svg');
const css = `@font-face{font-family:Inter;font-weight:400 700;src:url(data:font/woff2;base64,${b64('assets/fonts/inter-latin.woff2')})}
@font-face{font-family:InterX;font-weight:400 700;src:url(data:font/woff2;base64,${b64('assets/fonts/inter-latin-ext.woff2')})}
*{box-sizing:border-box;margin:0}body{width:1200px;height:630px;font-family:Inter,InterX,sans-serif;background:#fff;color:#1f2937;padding:44px 56px;position:relative}
h1{font-size:42px;line-height:1.15;color:#1E3A8A;font-weight:700;letter-spacing:-.5px}.sub{font-size:23px;color:#4b5563;margin-top:8px}
.foot{position:absolute;left:56px;right:56px;bottom:30px;display:flex;align-items:center;gap:12px;font-size:20px;color:#4b5563;border-top:2px solid #e5e7eb;padding-top:16px}.foot img{width:34px}
.row{display:flex;align-items:center;gap:18px;margin-top:13px;font-size:23px}.row .l{width:330px}.row .b{height:32px;background:#0E7490;border-radius:0 5px 5px 0}.row .b.h{background:#D97706}.row b{white-space:nowrap}
.boxes{display:flex;gap:24px;margin-top:44px}.bx{flex:1;border:2px solid #0E7490;border-radius:14px;padding:26px 22px;text-align:center}.bx b{display:block;font-size:46px;color:#0E7490}.bx span{font-size:22px;display:block;margin-top:8px}`;
const bars = (rows, max, w = 560) => rows.map(([l, v, t, h]) => `<div class="row"><div class="l">${l}</div><div class="b${h ? ' h' : ''}" style="width:${Math.round(v / max * w)}px"></div><b>${t}</b></div>`).join('');
const span = (rows, lo, hi, w = 640) => rows.map(([l, a, b, t, h]) => `<div class="row"><div class="l">${l}</div><div style="width:${w}px;position:relative;height:32px;background:#f1f5f9;border-radius:5px"><div class="b${h ? ' h' : ''}" style="position:absolute;border-radius:5px;left:${(a - lo) / (hi - lo) * w}px;width:${(b - a) / (hi - lo) * w}px"></div></div><b>${t}</b></div>`).join('');
const boxes = a => '<div class="boxes">' + a.map(([b, s]) => `<div class="bx"><b>${b}</b><span>${s}</span></div>`).join('') + '</div>';
const guide = (t, s, body) => `<h1>${t}</h1><div class="sub">${s}</div><div style="margin-top:26px">${body}</div><div class="foot"><img src="${logo}">Krishna Tools by AK Computer, Dwarka <span style="margin-left:auto">tools.akdwk.in</span></div>`;
const P = {
  'assets/img/logo/og.png': `<div style="position:absolute;inset:0;background:#1E3A8A;color:#fff;padding:80px"><img src="${logo}" style="width:120px;border-radius:50%;border:4px solid #fff"><h1 style="color:#fff;font-size:76px;margin-top:34px">Krishna Tools</h1><div style="font-size:36px;margin-top:14px">Free online tools and unit converters</div><div style="font-size:27px;margin-top:30px;color:#FCD34D">PDF · Photo · GST · CCTV · Quintal, tola and bigha</div><div style="position:absolute;left:80px;bottom:64px;font-size:26px">by AK Computer, Dwarka, Gujarat</div><div style="position:absolute;right:80px;bottom:64px;font-size:26px">tools.akdwk.in</div></div>`,
  'cctv-hard-disk-size-guide': guide('Days of CCTV recording on a 1 TB disk', '24-hour recording, H.265, 15 frames per second', bars([['2 cameras, 2 MP', 28, '28 days'], ['4 cameras, 2 MP', 14, '14 days'], ['8 cameras, 2 MP', 7, '7 days'], ['16 cameras, 2 MP', 3.5, '3.5 days'], ['4 cameras, 4 MP', 8.5, '8.5 days', 1], ['8 cameras, 4 MP', 4, '4 days', 1]], 28)),
  'bigha-size-by-state': guide('One bigha in square feet, by state', 'The size changes with the state, so always write square metres in the deed', bars([['Rajasthan pucca, UP, Bihar', 27225, '27,225'], ['Gujarat (Saurashtra)', 17424, '17,424', 1], ['West Bengal, Assam', 14400, '14,400'], ['Madhya Pradesh', 12000, '12,000'], ['Himachal Pradesh', 8712, '8,712'], ['Uttarakhand (hills)', 6806, '6,806']], 27225)),
  'tola-to-gram-gold-guide': guide('1 tola = 11.66 grams, not 10 grams', 'The standard tola of India is 11.6638 g. Many jewellers loosely call 10 g “one tola”.', bars([['Standard tola', 11.6638, '11.66 g'], ['“Tola” of 10 grams', 10, '10 g', 1], ['Difference', 1.6638, '1.66 g']], 11.6638) + '<div class="sub" style="margin-top:34px">Rate per 10 g × 1.16638 = rate per standard tola</div>'),
  'quintal-to-kg-price-per-kg': guide('1 quintal = 100 kg', 'The same weight in the units used in Indian market yards', boxes([['100 kg', '1 quintal'], ['20 kg', '1 maund in Gujarat yards'], ['1,000 kg', '1 metric ton = 10 quintals']]) + '<div class="sub" style="margin-top:44px">Price per kg = rate per quintal ÷ 100. Example: ₹7,500 a quintal is ₹75 a kg.</div>'),
  'upsc-ssc-cgl-age-limit-2026': guide('UPSC and SSC CGL 2026: age limit', 'Age on 1 August 2026, before any extra relaxation for PwBD or ex-servicemen', span([['UPSC, General / EWS', 21, 32, '21–32'], ['UPSC, OBC', 21, 35, '21–35'], ['UPSC, SC / ST', 21, 37, '21–37'], ['SSC CGL, Tax Assistant', 18, 27, '18–27', 1], ['SSC CGL, Tax Inspector', 18, 30, '18–30', 1], ['SSC CGL, Statistical Officer', 18, 32, '18–32', 1]], 18, 38)),
  'merge-pdf-for-government-forms': guide('One PDF for a government form', 'Four steps, all inside your browser', boxes([['1', 'Turn every photo into a clear PDF page'], ['2', 'Merge in order: identity, 10th upwards, caste and income'], ['3', 'Compress to the limit on the form'], ['4', 'Open the file, count pages, zoom in on numbers']])),
};
(async () => {
  const b = await chromium.launch(), p = await b.newPage({ viewport: { width: 1200, height: 630 } });
  for (const [k, h] of Object.entries(P)) {
    await p.setContent(`<meta charset="utf-8"><style>${css}</style>${h}`); await p.evaluate(() => document.fonts.ready);
    const f = path.join(root, k.endsWith('.png') ? k : `assets/img/guides/${k}.png`);
    await p.screenshot({ path: f }); console.log(f, fs.statSync(f).size);
  }
  await b.close();
})();
