document.addEventListener("DOMContentLoaded", function () {
    const flash = document.getElementById("flash-message");

    if (flash) {
        setTimeout(() => {
            flash.classList.add("show");
        }, 100);

        setTimeout(() => {
            flash.classList.remove("show");
        }, 3000);
        setTimeout(() => {
            flash.remove();
        }, 3600);
    }
});
