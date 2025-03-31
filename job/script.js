document.addEventListener("DOMContentLoaded", function () {
    let navbar = document.querySelector(".header .flex .navbar");
    let menuBtn = document.querySelector("#menu-btn");
    let numberInputs = document.querySelectorAll("input[type='number']");
    menuBtn.addEventListener("click", () => {
        navbar.classList.toggle("active");
    });
    window.addEventListener("scroll", () => {
        navbar.classList.remove("active");
    });
    numberInputs.forEach(input => {
        input.addEventListener("input", () => {
            if (input.value.length > input.maxLength) {
                input.value = input.value.slice(0, input.maxLength);
            }
        });
    });
    const filterForm = document.querySelector("#jobFilterForm");
    const jobContainer = document.querySelector(".box-container");
    filterForm.addEventListener("input", () => {
        let formData = new FormData(filterForm);

        fetch("filter_jobs.php", {
            method: "POST",
            body: formData
        })
        .then(response => response.text())
        .then(data => {
            jobContainer.innerHTML = data;
        })
        .catch(error => console.error("Error:", error));
    });
});