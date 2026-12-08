import { init } from "shareon";
import "shareon/css";

init();

$(function () {
  const shareContainer = document.querySelector(".shareon");
  const maxButton = document.querySelector("#share-max");

  const url = shareContainer.dataset.url || window.location.href;
  const title = shareContainer.dataset.title || document.title;
  const text = `${title}\n${url}`;

  maxButton.href =
    "https://max.ru/:share?text=" + encodeURIComponent(text);

  if (window.matchMedia("(max-width: 767px)").matches) {
    $('#share-toggle').on("click", function () {
      if ($('#share-links').hasClass('hidden')) {
        $('#share-links').removeClass('hidden')
      } else {
        $('#share-links').addClass('hidden')
      }
    })
  } else {
    $('#share').on("mouseenter mouseleave", function (event) {
      $('#share-links').toggleClass('hidden')
    })

  }
});