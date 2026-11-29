if ('serviceWorker' in navigator) {
  window.addEventListener('load', () => navigator.serviceWorker.register('/sw.js').catch(() => {}));
}
let deferred;
window.addEventListener('beforeinstallprompt', e => {
  e.preventDefault(); deferred = e;
  if (document.getElementById('tera-install') || localStorage.getItem('tera-install-dismissed')) return;
  const b = document.createElement('div');
  b.id = 'tera-install';
  b.style.cssText = 'position:fixed;bottom:76px;left:12px;right:12px;z-index:9999;background:#0F5138;color:#fff;border-radius:16px;padding:12px 16px;display:flex;gap:10px;align-items:center;justify-content:space-between;font-family:Cairo,Tahoma,sans-serif;box-shadow:0 8px 24px rgba(0,0,0,.25)';
  b.innerHTML = '<span>ثبّت تطبيق تيره على موبايلك</span><span><button id="ti-yes" style="background:#E8B84A;border:0;border-radius:10px;padding:8px 14px;font-weight:700;font-family:inherit">تثبيت</button> <button id="ti-no" style="background:transparent;color:#fff;border:0;font-size:20px">×</button></span>';
  document.body.appendChild(b);
  document.getElementById('ti-yes').onclick = async () => { b.remove(); deferred.prompt(); await deferred.userChoice; deferred = null; };
  document.getElementById('ti-no').onclick = () => { b.remove(); localStorage.setItem('tera-install-dismissed', '1'); };
});
