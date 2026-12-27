// SPDX-License-Identifier: GPL-3.0-only
// Exercise real Chromium keyboard navigation, not script-induced focus.
// No dependencies; uses Node's built-in local WebSocket/Fetch.
import {spawn} from "node:child_process";
import {mkdtemp, readFile, rm} from "node:fs/promises";
import {tmpdir} from "node:os";
import {join, resolve} from "node:path";
import {pathToFileURL} from "node:url";
import {setTimeout as delay} from "node:timers/promises";
const [binary, fixture] = process.argv.slice(2);
if (!binary || !fixture || typeof WebSocket !== "function") throw Error("Chromium, fixture and Node WebSocket required");
const profile = await mkdtemp(join(tmpdir(),"ytb-keyboard-"));
const chrome = spawn(binary, ["--headless","--no-sandbox","--disable-gpu","--disable-background-networking","--disable-dev-shm-usage","--window-size=390,844","--remote-debugging-port=0","--remote-debugging-address=127.0.0.1","--user-data-dir="+profile,"about:blank"], {stdio:["ignore","ignore","pipe"]});
let tail = "", ws, sequence = 0;
chrome.stderr.on("data", chunk => {tail = (tail+chunk).slice(-2000);});
async function until(fn, timeout = 15000) {
  const end=Date.now()+timeout;
  do { try { const result=await fn(); if(result) return result; } catch {} await delay(50); } while(Date.now()<end && chrome.exitCode===null);
  throw Error("Timed out waiting for Chromium");
}
try {
  const port = await until(async ()=>(await readFile(join(profile,"DevToolsActivePort"),"utf8")).split("\n")[0]);
  const page = await until(async ()=>(await (await fetch("http://127.0.0.1:"+port+"/json/list")).json()).find(x=>x.type==="page"));
  ws = new WebSocket(page.webSocketDebuggerUrl);
  await new Promise((ok, fail) => {
    const timeout=setTimeout(()=>fail(Error("CDP connection timeout")),8000);
    ws.addEventListener("open",()=>{clearTimeout(timeout);ok();},{once:true});
    ws.addEventListener("error",()=>{clearTimeout(timeout);fail(Error("CDP connection failed"));},{once:true});
  });
  const pending = new Map();
  ws.addEventListener("message", ev => {
    const msg=JSON.parse(ev.data), p=pending.get(msg.id);
    if(p){pending.delete(msg.id);clearTimeout(p.timer);msg.error?p.reject(Error(msg.error.message)):p.resolve(msg.result);}
  });
  function cmd(method, params={}) {
    return new Promise((resolve,reject)=>{
      const id=++sequence, timer=setTimeout(()=>{pending.delete(id);reject(Error("CDP timeout: "+method));},8000);
      pending.set(id,{resolve,reject,timer});ws.send(JSON.stringify({id,method,params}));
    });
  }
  async function value(expression) {
    const q=await cmd("Runtime.evaluate",{expression,returnByValue:true});
    if(q.exceptionDetails) throw Error("JavaScript evaluation failed: "+expression);
    return q.result.value;
  }
  await cmd("Page.enable");
  await cmd("Page.bringToFront");
  await cmd("Emulation.setFocusEmulationEnabled",{enabled:true});
  await cmd("Page.navigate",{url:pathToFileURL(resolve(fixture)).href});
  await until(async()=>await value("document.body?.dataset.result === 'pass'"));
  // Move focus via trusted CDP Tab key messages. No synthetic CSS forcing.
  let found=false;
  for(let i=0;i<8;i++){
    await cmd("Input.dispatchKeyEvent",{type:"rawKeyDown",key:"Tab",code:"Tab",windowsVirtualKeyCode:9,nativeVirtualKeyCode:9});
    await cmd("Input.dispatchKeyEvent",{type:"keyUp",key:"Tab",code:"Tab",windowsVirtualKeyCode:9,nativeVirtualKeyCode:9});
    if(await value("document.activeElement?.getAttribute('href') === '/default'")) {found=true;break;}
  }
  if(!found) throw Error("Tab navigation did not reach the themed button");
  const state=await value("(()=>{const e=document.activeElement,s=getComputedStyle(e);return {visible:e.matches(':focus-visible'),style:s.outlineStyle,width:s.outlineWidth,shadow:s.boxShadow};})()");
  if(!state.visible || state.style!=="solid" || state.width!=="2px" || !state.shadow.includes("rgb(17, 17, 17)"))
    throw Error("Keyboard focus style failed: "+JSON.stringify(state));
  console.log("Chromium trusted Tab navigation and two-tone focus: passed");
} catch(e) {
  console.error(e.message,tail);
  process.exitCode=1;
} finally {
  ws?.close();
  chrome.kill("SIGTERM");
  await Promise.race([new Promise(r=>chrome.once("exit",r)),delay(1000)]);
  await rm(profile,{recursive:true,force:true}).catch(()=>{});
}
