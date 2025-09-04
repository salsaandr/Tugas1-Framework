import './bootstrap';

document.addEventListener("DOMContentLoaded", () => {
    const title = document.querySelector(".title");
    title.addEventListener("click", () => {
        alert("Halo! Kamu sedang belajar Laravel 🚀");
    });
});
