document.addEventListener("DOMContentLoaded", function () {
    let navbar = document.querySelector(".header .flex .navbar");
    let menuBtn = document.querySelector("#menu-btn");
    let numberInputs = document.querySelectorAll("input[type='number']");
    if (menuBtn) {
        menuBtn.addEventListener("click", () => {
            navbar.classList.toggle("active");
        });
    }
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
    if (filterForm && jobContainer) {
        filterForm.addEventListener("input", () => {
            let formData = new FormData(filterForm);
            fetch("filter_jobs.php", {
                method: "POST",
                body: formData
            })
            .then(response => response.text())
            .then(data => {
                console.log("Received:", data);
                jobContainer.innerHTML = data;
            })
            .catch(error => console.error("Error:", error));        
        });
    }
    const pdfInputs = document.querySelectorAll("input[name='documents[]']");
    pdfInputs.forEach(pdfInput => {
        pdfInput.addEventListener("change", function () {
            for (let file of this.files) {
                if (file.type !== "application/pdf") {
                    alert("Only PDF files are allowed!");
                    this.value = "";
                    break;
                }
            }
        });
    });
    const otherInfoTextarea = document.querySelector("textarea[name='other']");
    if (otherInfoTextarea) {
        const charCountDisplay = document.createElement("small");
        charCountDisplay.style.display = "block";
        charCountDisplay.style.color = "#666";
        charCountDisplay.textContent = "0/500 characters";
        otherInfoTextarea.parentNode.appendChild(charCountDisplay);
        otherInfoTextarea.addEventListener("input", function () {
            const maxLength = 500;
            if (this.value.length > maxLength) {
                this.value = this.value.slice(0, maxLength);
            }
            charCountDisplay.textContent = `${this.value.length}/${maxLength} characters`;
        });
    }
    const applicationForm = document.querySelector(".application-form form");
    if (applicationForm) {
        applicationForm.addEventListener("submit", function (event) {
            const declarationCheckbox = document.querySelector("input[name='declaration']");
            if (!declarationCheckbox.checked) {
                alert("You must declare that the information provided is true.");
                event.preventDefault();
            }
        });
    }
});

document.addEventListener("DOMContentLoaded", () => {
    const userBtn = document.getElementById("user-btn");
    const employeeBox = document.querySelector(".employee-box");
    if (userBtn) {
        userBtn.addEventListener("click", () => {
            employeeBox.classList.toggle("active");
        });
        document.addEventListener("click", (e) => {
            if (!employeeBox.contains(e.target) && e.target !== userBtn) {
                employeeBox.classList.remove("active");
            }
        });
    }
});