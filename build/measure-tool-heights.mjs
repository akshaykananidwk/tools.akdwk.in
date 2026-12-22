// Measures how tall each hand-built tool is once drawn (see includes/tool_heights.php).
// Usage: PORT=8800 node build/measure-tool-heights.mjs <file with one slug per line> <out.json>
import { chromium } from 'playwright';
import fs from 'fs';
const slugs = fs.readFileSync(process.argv[2], 'utf8').trim().split('\n');
const UA = 'Mozilla/5.0 (Linux; Android 13) AppleWebKit/537.36 Chrome/124.0 Mobile Safari/537.36';
const b = await chromium.launch(); const out = {};
async function measure(ctx, s) {
  const p = await ctx.newPage();
  try {
    await p.goto('http://localhost:' + (process.env.PORT || 8800) + '/tool/' + s, { waitUntil: 'load', timeout: 30000 });
    await p.waitForTimeout(1200);
    // height of what the tool drew, ignoring the min-height reservation
    return await p.evaluate(() => { const m = document.getElementById('toolMount'); m.style.minHeight = '0px'; return Math.round(m.getBoundingClientRect().height); });
  } catch (e) { return null; } finally { await p.close(); }
}
const cm = await b.newContext({ viewport: { width: 390, height: 844 }, userAgent: UA });
const cd = await b.newContext({ viewport: { width: 1280, height: 900 } });
const q = [...slugs]; const work = async () => { while (q.length) { const s = q.shift(); out[s] = [await measure(cm, s), await measure(cd, s)]; } };
await Promise.all([work(), work(), work(), work()]);
fs.writeFileSync(process.argv[3], JSON.stringify(out)); await b.close();
const v = Object.values(out); console.log('measured', v.length, 'failed', v.filter(x => x[0] == null).length);
