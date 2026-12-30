// Shared behaviour for the editorial theme
(function () {
  var header = document.querySelector('.header');
  if (header) {
    var onScroll = function () {
      if (window.scrollY > 12) header.classList.add('scrolled');
      else header.classList.remove('scrolled');
    };
    window.addEventListener('scroll', onScroll, { passive: true });
    onScroll();
  }

  // Mobile menu (pages that use #hamburger / #mobileMenu)
  var burger = document.getElementById('hamburger');
  var menu = document.getElementById('mobileMenu');
  if (burger && menu && !burger.dataset.bound) {
    burger.dataset.bound = '1';
    burger.addEventListener('click', function () {
      menu.classList.toggle('active');
    });
  }

  // Header search (pages that have the search pill)
  var input = document.getElementById('searchInput') || document.getElementById('headerSearchInput');
  var btn = document.getElementById('headerSearchBtn');
  function go() {
    if (!input) return;
    var v = (input.value || '').trim();
    if (!v) return;
    if (window.location.pathname.indexOf('shop.php') !== -1) {
      var url = new URL(window.location.href);
      url.searchParams.set('search', v);
      url.searchParams.set('page', '1');
      window.location.href = url.toString();
    } else {
      window.location.href = 'shop.php?search=' + encodeURIComponent(v);
    }
  }
  if (btn && !btn.dataset.bound) {
    btn.dataset.bound = '1';
    btn.addEventListener('click', go);
  }
  if (input && !input.dataset.bound) {
    input.dataset.bound = '1';
    input.addEventListener('keypress', function (e) {
      if (e.key === 'Enter') { e.preventDefault(); go(); }
    });
  }
})();
