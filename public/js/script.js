const btn = document.getElementById("menu-btn");
const mobileBtn = document.getElementById("menu-btn-mobile");
const mobileMenu = document.getElementById("mobile-menu");

btn.addEventListener("click", () => {
  mobileMenu.classList.toggle("hidden");
});
mobileBtn.addEventListener("click", () => {
  mobileMenu.classList.toggle("hidden");
});

const homeFromSignup = document.getElementById("home-button-reg");
if (homeFromSignup) {
  homeFromSignup.addEventListener("click", () => {
    window.location.href = "/";
  });
}

// Showing signup success/error messages
const form = document.getElementById("signupForm");
const messages = document.getElementById("messages");
if (form) {
  form.addEventListener("submit", function (e) {
    e.preventDefault(); // stop page reload

    const formData = new FormData(form);

    fetch("../public/index.php?page=auth&mode=signup", {
      method: "POST",
      body: formData,
    })
      .then((res) => res.json())
      .then((data) => {
        messages.innerHTML = ""; // clear old messages

        // --- Invalid form: show errors and keep values ---
        if (!data.success) {
          for (const [key, msg] of Object.entries(data.errors)) {
            messages.innerHTML += `<div class="bg-red-600 text-white p-2 rounded-md text-center font-semibold">${msg}</div>`;
          }

          // Restore values in form
          for (const [key, value] of Object.entries(data.values)) {
            const input = form.querySelector(`[name="${key}"]`);
            if (input) input.value = value;
          }
        } else {
          // --- Success ---
          messages.innerHTML = `<div class="success">${data.message}</div>`;
          form.reset();
        }
      });
  });
}

// Showing login error messages or redirecting on success

const loginForm = document.getElementById("loginForm");
const loginMessages = document.getElementById("login-messages");
console.log("Form at JS load:", document.getElementById("loginForm"));
if (loginForm) {
  loginForm.addEventListener("submit", function (e) {
    e.preventDefault(); // stop page reload

    const formData = new FormData(loginForm);

    fetch("/individual_pj/public/shop/auth/login", {
      method: "POST",
      body: formData,
      credentials: "same-origin",
    })
      .then((res) => res.json())
      .then((data) => {
        loginMessages.innerHTML = ""; // clear old messages

        // --- Invalid form: show errors and keep values ---
        if (!data.success) {
          for (const [key, msg] of Object.entries(data.errors)) {
            loginMessages.innerHTML += `<div class="bg-red-600 text-white p-2 rounded-md text-center font-semibold">${msg}</div>`;
          }

          // Restore values in form
          for (const [key, value] of Object.entries(data.values)) {
            const input = loginForm.querySelector(`[name="${key}"]`);
            if (input) input.value = value;
          }
        } else {
          // --- Success ---
          if (data.role === "admin") {
            window.location.href =
              "/individual_pj/public/admin/dashboard/view";
            return;
          }
          window.location.href = "/individual_pj/public/shop/home/index";
        }
      });
  });
}

// Get wards based on selected city
city_element = document.getElementById("city");
if (city_element) {
  city_element.addEventListener("change", function () {
    const cityId = this.value;

    fetch("../app/controllers/get_wards.php?city_id=" + cityId)
      .then((res) => res.json())
      .then((data) => {
        let wardDropdown = document.getElementById("ward");
        wardDropdown.innerHTML =
          '<option value="" disabled selected>Choose a ward/commune</option>';

        data.forEach((w) => {
          wardDropdown.innerHTML += `<option value="${w.id}">${w.ward_name}</option>`;
        });
      });
  });
}
city_update = document.getElementById("city-update");
if (city_update) {
  city_update.addEventListener("change", function () {
    const cityId = this.value;

    fetch("../app/controllers/get_wards.php?city_id=" + cityId)
      .then((res) => res.json())
      .then((data) => {
        let wardDropdown = document.getElementById("ward-update");
        wardDropdown.innerHTML =
          '<option value="" disabled selected>Choose a ward/commune</option>';

        data.forEach((w) => {
          wardDropdown.innerHTML += `<option value="${w.id}">${w.ward_name}</option>`;
        });
      });
  });
}
// Logo click redirects to home
const logoAndName = document.getElementById("logo-and-name");
if (logoAndName) {
  logoAndName.addEventListener("click", () => {
    window.location.href = "../../shop/home/index";
  });
}

const viewMapBtn = document.querySelectorAll(".view-map");
if (viewMapBtn) {
  viewMapBtn.forEach((btn) => {
    btn.addEventListener("click", () => {
      window.location.href = "/individual_pj/public/shop/map/view?site=1";
    });
  });
}

// Buttons logic to show different sites of the shop
const siteButtons = document.querySelectorAll(".site-button");
siteButtons.forEach((button) => {
  button.addEventListener("click", () => {
    window.location.href =
      "/individual_pj/public/shop/map/view?site=" +
      button.getAttribute("data-site-id");
  });
});

// Edit Profile button logic
const editProfileBtn = document.getElementById("edit-profile");
if (editProfileBtn) {
  editProfileBtn.addEventListener("click", () => {
    window.location.href =
      "../public/index.php?page=profile&action=update_profile";
  });
}

const saveProfileBtn = document.getElementById("save-profile");
if (saveProfileBtn) {
  saveProfileBtn.addEventListener("click", () => {
    console.log("Save profile clicked");
    window.location.href = "../public/index.php?page=profile";
  });
}
