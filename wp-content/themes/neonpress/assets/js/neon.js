(function () {
  function ready(fn) {
    if (document.readyState !== 'loading') {
      fn();
    } else {
      document.addEventListener('DOMContentLoaded', fn);
    }
  }

  ready(function () {
    var loginButtons = document.querySelectorAll('[data-np-login-open="true"]');
    var modal = document.querySelector('.np-modal');
    var close = document.querySelector('[data-np-login-close="true"]');

    if (loginButtons && modal) {
      loginButtons.forEach(function (btn) {
        btn.addEventListener('click', function () {
          modal.classList.add('open');
        });
      });
    }

    if (close && modal) {
      close.addEventListener('click', function () {
        modal.classList.remove('open');
      });
    }

    if (modal) {
      modal.addEventListener('click', function (e) {
        if (e.target === modal) {
          modal.classList.remove('open');
        }
      });
    }
  });
})();

