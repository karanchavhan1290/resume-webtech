function switchTab(sectionId, clickedButton) {
      var sections = document.querySelectorAll(".view-section");
      for (var i = 0; i < sections.length; i++) {
        sections[i].classList.remove("active");
      }

      var buttons = document.querySelectorAll(".nav-tab");
      for (var j = 0; j < buttons.length; j++) {
        buttons[j].classList.remove("active");
      }

      document.getElementById(sectionId).classList.add("active");
      if (clickedButton) {
        clickedButton.classList.add("active");
      }

      window.scrollTo({ top: 0, behavior: "smooth" });
    }

    function openTabById(sectionId) {
      var targetBtn = document.querySelector('.nav-tab[data-tab="' + sectionId + '"]');
      switchTab(sectionId, targetBtn);
    }

    function printPage() {
      window.print();
    }

    document.addEventListener("DOMContentLoaded", function () {
      var yearEl = document.getElementById("currentYear");
      if (yearEl) {
        yearEl.textContent = new Date().getFullYear();
      }

      var contactForm = document.getElementById("contactForm");
      var formStatus = document.getElementById("formStatus");

      if (contactForm) {
        contactForm.addEventListener("submit", function (event) {
          event.preventDefault();
          var senderName = document.getElementById("sender-name").value.trim();
          formStatus.textContent = "Thank you, " + senderName + "! Your message has been recorded.";
          contactForm.reset();
        });
      }
    });
