document.addEventListener("DOMContentLoaded", function () {
  if (window.location.pathname.includes("/trabajos/")) {
    document.querySelectorAll(".menu-trabajos").forEach(function (element) {
      element.classList.add("item-current-selected");
    });
  }
});
