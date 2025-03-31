const searchBar = document.querySelector(".search input");
const searchIcon = document.querySelector(".search button");
const allUsers = document.querySelector(".all_users");
let lastContent = allUsers.innerHTML.trim();
searchBar.onkeyup = () => {
    let searchOn = searchBar.value.trim();
    if (searchOn !== "") {
        searchBar.classList.add("active");
    }
    else {
        searchBar.classList.remove("active");
    }
    let xhr = new XMLHttpRequest();
    xhr.open("POST", "../chat/php/search.php", true);
    xhr.onload = () => {
        if (xhr.readyState === XMLHttpRequest.DONE && xhr.status === 200) {
            let data = xhr.response.trim();
            if (allUsers.innerHTML.trim() !== data) {
                allUsers.innerHTML = data;
                lastContent = data;
            }
        }
    };
    xhr.setRequestHeader("content-type", "application/x-www-form-urlencoded");
    xhr.send("searchOn=" + encodeURIComponent(searchOn));
};

setInterval(() => {
    let xhr = new XMLHttpRequest();
    xhr.open("GET", "../chat/php/home.php", true);
    xhr.onload = () => {
        if (xhr.readyState === XMLHttpRequest.DONE && xhr.status === 200) {
            let data = xhr.response.trim();
            if (!searchBar.classList.contains("active") && lastContent !== data) {
                console.log("🔄 Updating Data!");
                console.log("New Data:", data);
                console.log("Last Content:", lastContent);
                allUsers.innerHTML = data || "<p>No Users are available to chat</p>";
                lastContent = data;
            }
        }
    };
    xhr.onerror = () => {
        console.error("Request to home.php failed.");
        clearInterval(this);
    };
    xhr.send();
}, 500);
