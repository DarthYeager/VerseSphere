const searchBar = document.querySelector(".search input");
const searchIcon = document.querySelector(".search button");
const allAdmins = document.querySelector(".all_admins");
let lastContent = allAdmins.innerHTML.trim();
searchBar.onkeyup = ()=>{
    let searchOn = searchBar.value.trim();
    if(searchOn != ""){
        searchBar.classList.add("active");
    }
    else{
        searchBar.classList.remove("active");
    }
    let xhr = new XMLHttpRequest();
    xhr.open("POST", "../admin_chat/php/search.php", true);
    xhr.onload = ()=>{
        if(xhr.readyState === XMLHttpRequest.DONE && xhr.status === 200){
            let data = xhr.response.trim();
            if (allAdmins.innerHTML.trim() !== data) {
                allAdmins.innerHTML = data;
                lastContent = data;
            }
        }
    }
    xhr.setRequestHeader("content-type", "application/x-www-form-urlencoded");
    xhr.send("searchOn=" + encodeURIComponent(searchOn));
}
setInterval(() => {
    let xhr = new XMLHttpRequest();
    xhr.open("GET", "../admin_chat/php/home.php", true);
    xhr.onload = () => {
        if (xhr.readyState === XMLHttpRequest.DONE && xhr.status === 200) {
            let data = xhr.response.trim();
            if (!searchBar.classList.contains("active") && lastContent !== data) {
                console.log("🔄 Updating Data!");
                console.log("New Data:", data);
                console.log("Last Content:", lastContent);
                allAdmins.innerHTML = data || "<p>No Admins are available to chat</p>";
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
