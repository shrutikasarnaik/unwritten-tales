document.addEventListener("DOMContentLoaded", function () {
    console.log("📜 Reading Mode Script Loaded");

    // Get elements
    const darkModeBtn = document.querySelector("#settingsMenu button");
    const fontSelect = document.getElementById("fontSelect");
    const textSizeInput = document.getElementById("textSize");

    // Load saved settings from localStorage
    if (localStorage.getItem("darkMode") === "enabled") {
        document.body.classList.add("dark-mode");
    }

    if (localStorage.getItem("selectedFont")) {
        document.body.style.fontFamily = localStorage.getItem("selectedFont");
        fontSelect.value = localStorage.getItem("selectedFont");
    }

    if (localStorage.getItem("fontSize")) {
        document.body.style.fontSize = localStorage.getItem("fontSize") + "px";
        textSizeInput.value = localStorage.getItem("fontSize");
    }

    // Toggle Dark Mode
    darkModeBtn.addEventListener("click", function () {
        document.body.classList.toggle("dark-mode");
        if (document.body.classList.contains("dark-mode")) {
            localStorage.setItem("darkMode", "enabled");
        } else {
            localStorage.setItem("darkMode", "disabled");
        }
        console.log("🌙 Dark mode toggled");
    });

    // Change Font
    fontSelect.addEventListener("change", function () {
        document.body.style.fontFamily = fontSelect.value;
        localStorage.setItem("selectedFont", fontSelect.value);
        console.log("🔤 Font changed to:", fontSelect.value);
    });

    // Change Text Size
    textSizeInput.addEventListener("input", function () {
        document.body.style.fontSize = textSizeInput.value + "px";
        localStorage.setItem("fontSize", textSizeInput.value);
        console.log("🔠 Text size changed to:", textSizeInput.value + "px");
    });
});
