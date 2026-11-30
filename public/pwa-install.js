if ('serviceWorker' in navigator) {
  window.addEventListener('load', () => navigator.serviceWorker.register('/sw.js').catch(() => {}));
}

(function () {
  const root = document.documentElement;
  const standalone = () => window.matchMedia('(display-mode: standalone)').matches || window.navigator.standalone === true;
  const isIOS = /iphone|ipad|ipod/i.test(navigator.userAgent) || (navigator.platform === 'MacIntel' && navigator.maxTouchPoints > 1);
  const store = {
    get(k) { try { return localStorage.getItem(k); } catch (e) { return null; } },
    set(k, v) { try { localStorage.setItem(k, v); } catch (e) {} },
    del(k) { try { localStorage.removeItem(k); } catch (e) {} },
  };
  let deferred = null;

  // Install buttons (class .install-btn) show whenever the app is not already installed.
  function refresh() { root.classList.toggle('can-install', !standalone() && !store.get('tera-installed')); }
  refresh();

  function steps() {
    if (isIOS) return ['اضغط زرار المشاركة (المربع اللي فيه سهم لفوق) في سفاري', 'اختار "Add to Home Screen" (إضافة إلى الشاشة الرئيسية)', 'اضغط Add'];
    return ['افتح قايمة المتصفح (النقط التلاتة)', 'اختار "Install app" أو "Add to Home screen" (تثبيت التطبيق)', 'لو مش ظاهرة: افتح الموقع من كروم أو سفاري مش من جوه واتساب أو فيسبوك'];
  }

  function modal() {
    if (document.getElementById('tera-install-help')) return;
    const m = document.createElement('div');
    m.id = 'tera-install-help';
    m.style.cssText = 'position:fixed;inset:0;z-index:10000;background:rgba(0,0,0,.55);display:flex;align-items:flex-end;justify-content:center;padding:16px;font-family:Cairo,Tahoma,sans-serif';
    m.innerHTML = '<div style="background:var(--card,#fff);color:var(--ink,#22302A);border-radius:20px;padding:18px;width:100%;max-width:400px;direction:rtl;line-height:1.9"><h3 style="margin:0 0 6px;font-size:16px">ثبّت تطبيق تيره</h3><ol style="margin:0 18px 12px;padding:0;font-size:13.5px">' + steps().map(s => '<li>' + s + '</li>').join('') + '</ol><button type="button" style="width:100%;background:#0F5138;color:#fff;border:0;border-radius:12px;padding:11px;font:700 14px Cairo,Tahoma,sans-serif">تمام</button></div>';
    m.onclick = e => { if (e.target === m || e.target.tagName === 'BUTTON') m.remove(); };
    document.body.appendChild(m);
  }

  async function install() {
    if (deferred) {
      const p = deferred; deferred = null;
      p.prompt();
      try { await p.userChoice; } catch (e) {}
      const b = document.getElementById('tera-install'); if (b) b.remove();
    } else {
      modal();
    }
  }

  // Works for buttons rendered later by Livewire navigation too.
  document.addEventListener('click', e => {
    const t = e.target.closest && e.target.closest('.install-btn');
    if (!t) return;
    e.preventDefault();
    install();
  });
  document.addEventListener('livewire:navigated', refresh);

  window.addEventListener('appinstalled', () => { store.set('tera-installed', '1'); deferred = null; refresh(); const b = document.getElementById('tera-install'); if (b) b.remove(); });

  function banner(label) {
    if (document.getElementById('tera-install') || standalone()) return;
    const at = parseInt(store.get('tera-install-dismissed-at') || '0', 10);
    if (at && Date.now() - at < 3 * 24 * 3600 * 1000) return;
    const b = document.createElement('div');
    b.id = 'tera-install';
    b.style.cssText = 'position:fixed;bottom:76px;left:12px;right:12px;z-index:9999;background:#0F5138;color:#fff;border-radius:16px;padding:12px 16px;display:flex;gap:10px;align-items:center;justify-content:space-between;font-family:Cairo,Tahoma,sans-serif;box-shadow:0 8px 24px rgba(0,0,0,.25)';
    b.innerHTML = '<span>' + label + '</span><span><button id="ti-yes" style="background:#E8B84A;border:0;border-radius:10px;padding:8px 14px;font-weight:700;font-family:inherit">تثبيت</button> <button id="ti-no" style="background:transparent;color:#fff;border:0;font-size:20px">×</button></span>';
    document.body.appendChild(b);
    document.getElementById('ti-yes').onclick = () => { b.remove(); install(); };
    document.getElementById('ti-no').onclick = () => { b.remove(); store.set('tera-install-dismissed-at', String(Date.now())); };
  }

  window.addEventListener('beforeinstallprompt', e => {
    e.preventDefault(); deferred = e;
    store.del('tera-installed');
    refresh();
    banner('ثبّت تطبيق تيره على موبايلك');
  });

  // iPhone/Safari never fires beforeinstallprompt: show the banner with steps instead.
  if (isIOS && !standalone()) {
    window.addEventListener('load', () => setTimeout(() => banner('ثبّت تيره على الشاشة الرئيسية'), 2500));
  }
})();
