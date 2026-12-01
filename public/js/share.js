/* Share a place or the app: the phone's own share sheet where there is one,
   WhatsApp otherwise. The button is a real link, so sharing works even if this
   file never loads, is blocked, or the browser has no share sheet.

   Every share gets its own short ?s= code. WhatsApp keeps a preview per URL
   for a long time, so a fresh code makes it fetch the page again and rebuild
   the card instead of showing an old one. The server already puts a code in
   the link when the page renders (that is the no-JS path); here we renew it
   on every tap. */
(function () {
  function data(el) {
    return {
      title: el.getAttribute('data-share-title') || document.title,
      text: el.getAttribute('data-share-text') || '',
      url: el.getAttribute('data-share-url') || location.href
    };
  }

  function code() {
    return Math.random().toString(36).slice(2, 7);
  }

  function freshen(url) {
    var s = code();
    if (window.URL) {
      try {
        var u = new URL(url, location.href);
        u.searchParams.set('s', s);
        return u.toString();
      } catch (e) {}
    }
    return url + (url.indexOf('?') === -1 ? '?' : '&') + 's=' + s;
  }

  function waUrl(d) {
    var message = (d.text ? d.text + '\n' : '') + d.url;
    return 'https://wa.me/?text=' + encodeURIComponent(message);
  }

  document.addEventListener('click', function (event) {
    var node = event.target;
    if (node && node.nodeType === 3) node = node.parentElement;
    var button = node && node.closest ? node.closest('[data-share]') : null;
    if (!button) return;

    var d = data(button);
    d.url = freshen(d.url);

    var native = window.isSecureContext && typeof navigator.share === 'function';

    if (native) {
      event.preventDefault();
      navigator.share({ title: d.title, text: d.text, url: d.url }).catch(function (error) {
        if (error && error.name === 'AbortError') return;
        window.open(waUrl(d), '_blank', 'noopener');
      });
      return;
    }

    if (button.tagName === 'A') {
      // Follow the link, but with the renewed code.
      button.setAttribute('href', waUrl(d));
      return;
    }

    event.preventDefault();
    window.open(waUrl(d), '_blank', 'noopener');
  });
})();
