const searchBar = document.querySelector(".search input"),
searchIcon = document.querySelector(".search button"),
allAdmins = document.querySelector(".all_admins");
searchBar.onkeyup = ()=>{
    let searchOn = searchBar.value;
    if(searchOn != ""){
        searchBar.classList.add("active");
    }
    else{
        searchBar.classList.remove("active");
    }
    let xhr = new XMLHttpRequest();
    xhr.open("POST", "php/search.php", true);
    xhr.onload = ()=>{
        if(xhr.readyState === XMLHttpRequest.DONE){
            if(xhr.status === 200){
                let data = xhr.response;
                allAdmins.innerHTML = data;
            }
        }
    }
    xhr.setRequestHeader("content-type", "application/x-www-form-urlencoded");
    xhr.send("searchOn=" + searchOn);
}
setInterval(() => {
    let xhr = new XMLHttpRequest();
    xhr.open("GET", "php/home.php", true);
    xhr.onload = () => {
        if (xhr.readyState === XMLHttpRequest.DONE && xhr.status === 200) {
            let data = xhr.response.trim();
            if (!searchBar.classList.contains("active") && allAdmins.innerHTML.trim() !== data) {
                allAdmins.innerHTML = data !== "" ? data : "<p>No admins are available to chat</p>";
            }
        }
    };
    xhr.onerror = () => {
        console.error("Request to home.php failed.");
        clearInterval(this);
    };
    xhr.send();
}, 500);
