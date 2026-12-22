// Runs every formula of the tools in a JSON file with default inputs and with the tools' tests,
// using the same helper object (H) and the same input rules as assets/js/engines-more.js + app.js.
import fs from 'fs';
const src = fs.readFileSync(new URL('../assets/js/engines-more.js', import.meta.url), 'utf8');
const hSrc = src.slice(src.indexOf('const H = {'), src.indexOf('\n};', src.indexOf('const H = {')) + 3);
const wSrc = src.slice(src.indexOf('function inWords'), src.indexOf('\n}\n', src.indexOf('function inWords')) + 3);
const GU = false;
const H = new Function('GU', `${wSrc}\n${hSrc}\nreturn H;`)(GU);
const jobs = JSON.parse(fs.readFileSync(process.argv[2], 'utf8'));
const today = new Date().toISOString().slice(0, 10);
const bad = [];
function vals(inputs, over) {
  const v = {};
  for (const i of inputs) {
    let x = over && Object.prototype.hasOwnProperty.call(over, i.k) ? over[i.k] : i.v;
    const t = i.opts ? 'select' : (i.t || 'number');
    if (t === 'date' && (x === 'today' || !x)) x = today;
    if (t === 'number') x = parseFloat(x) || 0;
    else if (t === 'select') x = (x !== '' && !isNaN(+x)) ? +x : x;
    else if (t === 'checkbox') x = !!x;
    else x = x == null ? '' : String(x);
    v[i.k] = x;
  }
  return v;
}
function run(f, v) { return new Function('v', 'H', 'with (H) { return (' + f + '); }')(v, H); }
function okVal(x) {
  if (x === undefined || x === null) return false;
  if (typeof x === 'number') return isFinite(x);
  if (typeof x === 'boolean') return true;
  const s = String(x); return s !== '' && !/NaN|undefined|Infinity|\[object/.test(s);
}
for (const j of jobs) {
  const keys = new Set(j.in.map(i => i.k));
  for (const i of j.in) if (i.opts && !i.opts.some(o => o[0] == i.v)) bad.push(`${j.slug}: default of ${i.k} is not one of its options`);
  const v = vals(j.in);
  j.out.forEach((o, n) => {
    for (const m of o.f.matchAll(/\bv\.([A-Za-z_]\w*)/g)) if (!keys.has(m[1])) bad.push(`${j.slug}: output ${n} uses unknown input v.${m[1]}`);
    let r; try { r = run(o.f, v); } catch (e) { bad.push(`${j.slug}: output ${n} throws: ${e.message}`); return; }
    if (!okVal(r)) bad.push(`${j.slug}: output ${n} (${o.en}) gives ${r} with default inputs`);
  });
  (j.tests || []).forEach((t, ti) => {
    const [over, exp] = t;
    const vv = vals(j.in, over);
    for (const [n, want] of Object.entries(exp)) {
      const o = j.out[+n]; if (!o) { bad.push(`${j.slug}: test ${ti} names missing output ${n}`); continue; }
      let r; try { r = run(o.f, vv); } catch (e) { bad.push(`${j.slug}: test ${ti} output ${n} throws: ${e.message}`); continue; }
      if (typeof want === 'number') {
        const got = typeof r === 'number' ? r : parseFloat(String(r).replace(/[^0-9.\-eE]/g, ''));
        const tol = Math.max(0.011, Math.abs(want) * 0.002);
        if (!(Math.abs(got - want) <= tol)) bad.push(`${j.slug}: test ${ti} output ${n} = ${r}, expected ${want}`);
      } else if (!String(r).includes(String(want))) bad.push(`${j.slug}: test ${ti} output ${n} = "${r}", expected to contain "${want}"`);
    }
  });
}
console.log(bad.join('\n'));
