var coll = document.getElementsByClassName("collapsible");
var i;

for (i = 0; i < coll.length; i++) {
  coll[i].addEventListener("click", function() {
    this.classList.toggle("active");
    var content = this.nextElementSibling;
    if (content.style.display === "block") {
      content.style.display = "none";
    } else {
      content.style.display = "block";
    }
  });
}

document.querySelectorAll(".radio-toggle").forEach(function(radio) {
  radio.addEventListener("click", function() {
      if (this.checked) {
          if (this.dataset.clicked === "true") {
              this.checked = false; // Uncheck when clicked again
              this.dataset.clicked = "false";
          } else {
              this.dataset.clicked = "true";
          }
      }
  });
});



