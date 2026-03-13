$(document).ready(function () {
  function toggleCardField() {
    let paymentMethod = $("#checkoutform-payment_method").val();
    if (paymentMethod === "card") {
      $("#card-number").show();
    } else {
      $("#card-number").hide();
    }
  }

  toggleCardField();
  $("#checkoutform-payment_method").on("change", toggleCardField);
});
