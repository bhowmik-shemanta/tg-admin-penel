document.addEventListener("DOMContentLoaded", function () {
    // 1. Live Range Slider Value
    const rangeInput = document.getElementById("cache_ttl");
    const ttlDisplay = document.getElementById("ttl-display");
    if (rangeInput) {
        rangeInput.addEventListener("input", (e) => (ttlDisplay.textContent = e.target.value));
    }

    // 2. Password / API Key Toggle
    const toggleBtn = document.getElementById("toggle-api-visibility");
    const apiInput = document.getElementById("api_key");
    if (toggleBtn && apiInput) {
        toggleBtn.addEventListener("click", () => {
            const isPass = apiInput.type === "password";
            apiInput.type = isPass ? "text" : "password";
            toggleBtn.textContent = isPass ? "Hide" : "Show";
        });
    }

    // 3. Unsaved Changes Detector
    const form = document.querySelector(".cssp-form-card");
    const unsavedMsg = document.getElementById("unsaved-msg");
    if (form) {
        form.addEventListener("change", () => unsavedMsg.classList.add("visible"));
        form.addEventListener("input", () => unsavedMsg.classList.add("visible"));
    }
});
