document.querySelectorAll(".qty").forEach(function (box) {
  var input = box.querySelector("input");
  var minus = box.querySelector('[data-step="-1"]');
  var plus = box.querySelector('[data-step="1"]');
  var min = parseInt(input.min || "1", 10);
  var max = parseInt(input.max || "999", 10);

  function sync() {
    var v = parseInt(input.value || String(min), 10);
    if (isNaN(v) || v < min) v = min;
    if (v > max) v = max;
    input.value = v;
    minus.disabled = v <= min;
    plus.disabled = v >= max;
  }

  minus.addEventListener("click", function () {
    input.value = (parseInt(input.value, 10) || min) - 1;
    sync();
  });
  plus.addEventListener("click", function () {
    input.value = (parseInt(input.value, 10) || min) + 1;
    sync();
  });
  input.addEventListener("change", sync);
  sync();
});
