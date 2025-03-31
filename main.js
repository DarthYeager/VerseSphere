$(document).ready(function(){
    $('.fa-bars').click(function(){
        $(this).toggleClass('fa-times');
    });
    $(window).on('scroll load', function(){
        $('.fa-bars').removeClass('fa-times');
        $('.navbars').removeClass('nav-toggle');

        if($(window).scrollTop() > 30){
            $('header').addClass('header-active');
        }
        else{
            $('header').removeClass('header-active');
        }
        $('section').each(function(){
            var top = $(window).scrollTop();
            var id = $(this).attr('id');
            var height = $(this).offset().top = 200;
            if(top >= offset + top && top < height + offset){
                $('.navbar ul li a').removeClass('active');
                $('.navbar').find('[href="#' + id + '"]').addClass('active');
            }
        });
    });
});

function redirectToLogin(event) {
    event.preventDefault();
    alert("You need to log in first!");
    window.location.href = "login.php";
}

let profile = document.querySelector('.header .flex .profile');
document.querySelector('#user-btn').onclick = () =>{
   profile.classList.toggle('active');
   searchForm.classList.remove('active');
   navbar.classList.remove('active');
}

document.addEventListener("DOMContentLoaded", () => {
    const userBtn = document.getElementById("user-btn");
    const userBox = document.querySelector(".user-box");
    if (userBtn) {
        userBtn.addEventListener("click", () => {
            userBox.classList.toggle("active");
        });
        document.addEventListener("click", (e) => {
            if (!userBox.contains(e.target) && e.target !== userBtn) {
                userBox.classList.remove("active");
            }
        });
    }
});

$(document).ready(function(){
    let fullText = `Lorem ipsum dolor sit amet consectetur adipisicing elit. Debitis atque harum numquam accusamus dignissimos ducimus! Velit autem aliquid repellat. Consequuntur nisi, fugit est aspernatur praesentium eius numquam corporis voluptatum blanditiis.`;
    let previewText = fullText.split(" ").slice(0, 20).join(" ") + "...";
    let expanded = false;
    $('#aboutText').text(previewText);
    $('#toggleButton').click(function(){
        console.log("Button clicked!");
        if(!expanded) {
            $('#aboutText').text(fullText);
            $(this).text("Show Less");
        }
        else {
            $('#aboutText').text(previewText);
            $(this).text("Learn More");
        }
        expanded = !expanded;
    });
});