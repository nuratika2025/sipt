function toast(msg, type) {
  var t = document.createElement('div');
  t.className = 'toast ' + (type || 'ok');
  t.innerHTML = '<b>' + (type === 'err' ? 'Perhatian' : 'Berhasil') + '</b><span></span>';
  t.lastChild.textContent = msg;
  t.onclick = function () { t.remove(); };
  document.getElementById('toasts').appendChild(t);
  setTimeout(function () { t.classList.add('out'); setTimeout(function () { t.remove(); }, 300); }, 4500);
}
function confirmBox(msg, yes) {
  var o = document.createElement('div');
  o.className = 'overlay';
  o.innerHTML = '<div class="modal"><h3>Konfirmasi</h3><p></p><div class="act"><button class="ghost" data-n>Batal</button><button class="danger" data-y>Ya, lanjutkan</button></div></div>';
  o.querySelector('p').textContent = msg;
  document.body.appendChild(o);
  o.querySelector('[data-n]').onclick = function () { o.remove(); };
  o.querySelector('[data-y]').onclick = function () { o.remove(); yes(); };
}
document.addEventListener('submit', function (e) {
  var f = e.target;
  if (f.dataset.confirm && !f.dataset.ok) {
    e.preventDefault();
    confirmBox(f.dataset.confirm, function () { f.dataset.ok = 1; f.submit(); });
  }
});
document.querySelectorAll('.err').forEach(function (el) { toast(el.textContent, 'err'); el.remove(); });
