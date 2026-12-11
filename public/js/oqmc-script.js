(function () {
  "use strict";

  function formatCurrency(val) {
    if (isNaN(val)) {
      return "$0";
    }
    var rounded = Math.round(Math.abs(val)).toLocaleString("en-US");
    return (val < 0 ? "-$" : "$") + rounded;
  }

  function initCalculator(wrap) {
    var rule = wrap.querySelector(".oqmc-rule");
    var arv = wrap.querySelector(".oqmc-arv");
    var rehab = wrap.querySelector(".oqmc-rehab");
    var wsFee = wrap.querySelector(".oqmc-ws-fee");
    var flipperResult = wrap.querySelector(".oqmc-flipper-result");
    var wsResult = wrap.querySelector(".oqmc-ws-result");
    var plus = wrap.querySelector(".oqmc-rule-plus");
    var minus = wrap.querySelector(".oqmc-rule-minus");

    if (!rule || !arv || !rehab || !flipperResult) {
      return;
    }

    function num(input) {
      return parseFloat(input.value) || 0;
    }

    function calculate() {
      var flipperMAO = (num(arv) * num(rule)) / 100 - num(rehab);
      flipperResult.textContent = formatCurrency(flipperMAO);
      flipperResult.classList.toggle("oqmc-negative", flipperMAO < 0);

      if (wsFee && wsResult) {
        var wsMAO = flipperMAO - num(wsFee);
        wsResult.textContent = formatCurrency(wsMAO);
        wsResult.classList.toggle("oqmc-negative", wsMAO < 0);
      }
    }

    function stepRule(delta) {
      var next = Math.min(99, Math.max(1, (parseInt(rule.value, 10) || 0) + delta));
      rule.value = next;
      calculate();
    }

    if (plus) {
      plus.addEventListener("click", function () {
        stepRule(5);
      });
    }
    if (minus) {
      minus.addEventListener("click", function () {
        stepRule(-5);
      });
    }

    [rule, arv, rehab, wsFee].forEach(function (input) {
      if (input) {
        input.addEventListener("input", calculate);
        input.addEventListener("change", calculate);
      }
    });

    calculate();
  }

  function init() {
    document.querySelectorAll(".oqmc-wrap").forEach(initCalculator);
  }

  if (document.readyState === "loading") {
    document.addEventListener("DOMContentLoaded", init);
  } else {
    init();
  }
})();
