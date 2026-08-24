"""Krayinローカルにログイン→日本語ロケール設定→検証スクショ撮影。"""
import asyncio, base64, os, json, sys
os.environ.setdefault("ANONYMIZED_TELEMETRY", "false")
os.environ.setdefault("BROWSER_USE_CLOUD_SYNC", "false")
sys.path.insert(0, "/home/kojima/work/browser_agent")
from browser_use import BrowserSession, BrowserProfile
OUT = "/home/kojima/work/krayin/.dev/shots"
BASE = "http://127.0.0.1:18377"

async def js(bs, expr):
    s = await bs.get_or_create_cdp_session()
    r = await s.cdp_client.send.Runtime.evaluate(
        params={"expression": expr, "returnByValue": True, "awaitPromise": True}, session_id=s.session_id)
    return (r.get("result") or {}).get("value")

async def shot(bs, name):
    png = await bs.take_screenshot()
    if isinstance(png, str): png = base64.b64decode(png)
    open(f"{OUT}/{name}", "wb").write(png)
    print("shot:", name)

async def typein(bs, sel, text):
    ok = await js(bs, f"""(()=>{{const e=document.querySelector({sel!r}); if(!e) return false;
        e.focus(); return true}})()""")
    if ok:
        s = await bs.get_or_create_cdp_session()
        await s.cdp_client.send.Input.insertText(params={"text": text}, session_id=s.session_id)
    return ok

async def main():
    bs = BrowserSession(browser_profile=BrowserProfile(
        headless=False, chromium_sandbox=False,
        args=["--disable-blink-features=AutomationControlled", "--window-size=1440,900"]))
    await bs.start()
    await bs.navigate_to(f"{BASE}/admin/login")
    await asyncio.sleep(5)
    print("email入力:", await typein(bs, 'input[name="email"]', "admin@example.com"))
    print("pw入力:", await typein(bs, 'input[name="password"]', "admin123"))
    await js(bs, """(()=>{const b=[...document.querySelectorAll('button')].find(x=>/Sign In|サインイン/.test(x.innerText||'')); if(b)b.click(); return 1})()""")
    await asyncio.sleep(6)
    url = await bs.get_current_page_url()
    print("ログイン後URL:", url)
    if "login" in url:
        body = await js(bs, "document.body.innerText.slice(0,200)")
        print("ログイン失敗画面:", (body or "").replace(chr(10), ' ')[:150]); await bs.stop(); return
    # 環境設定 > 一般 でロケールを日本語へ
    await bs.navigate_to(f"{BASE}/admin/configuration/general")
    await asyncio.sleep(5)
    await shot(bs, "config_before.png")
    opts = await js(bs, """JSON.stringify([...document.querySelectorAll('select')].map(s=>({n:s.getAttribute('name'),o:[...s.options].map(o=>o.value+':'+o.text)})))""")
    print("select一覧:", (opts or "")[:600])
    # 日本語optionを選択
    r = await js(bs, """(()=>{
        for (const s of document.querySelectorAll('select')) {
            for (const o of s.options) {
                if (o.value === 'ja' || /日本語/.test(o.text)) { s.value = o.value;
                    s.dispatchEvent(new Event('change', {bubbles:true})); return 'ja選択:'+(s.getAttribute('name')||''); }
            }
        }
        return 'jaオプションなし'})()""")
    print(r)
    await js(bs, """(()=>{const b=[...document.querySelectorAll('button')].find(x=>/Save Configuration|設定を保存/.test(x.innerText||'')); if(b)b.click(); return 1})()""")
    await asyncio.sleep(6)
    # ダッシュボード(ja)
    await bs.navigate_to(f"{BASE}/admin/dashboard")
    await asyncio.sleep(5)
    t = await js(bs, "document.body.innerText.slice(0,300)")
    print("ダッシュボード文言:", (t or "").replace(chr(10), ' ')[:200])
    await shot(bs, "dashboard_ja.png")
    # リード(かんばん)
    await bs.navigate_to(f"{BASE}/admin/leads")
    await asyncio.sleep(6)
    await shot(bs, "leads_ja.png")
    # 連絡先(個人)
    await bs.navigate_to(f"{BASE}/admin/contacts/persons")
    await asyncio.sleep(5)
    await shot(bs, "persons_ja.png")
    # 設定画面
    await bs.navigate_to(f"{BASE}/admin/settings")
    await asyncio.sleep(5)
    await shot(bs, "settings_ja.png")
    try: await bs.stop()
    except Exception: pass

asyncio.run(main())
