
document.addEventListener("DOMContentLoaded", function () {
    console.log("CareBed Hospital System Loaded Successfully!");

    const button = document.querySelector(".btn");

    if (button) {
        button.addEventListener("click", function () {
            console.log("Explore Beds button clicked!");
        });
    }
});
